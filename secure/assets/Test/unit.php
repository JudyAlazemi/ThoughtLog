<?php
if (PHP_SAPI !== 'cli') exit;

if (!class_exists('PDO')) { class PDO { const FETCH_ASSOC = 2; } }
function get_db() { return new MockDB; }
class MockDB {
    function prepare($sql) { return $this; }
    function execute($args) { $GLOBALS['args'] = $args; return true; }
    function fetch($mode) {
        $GLOBALS['fetched'] = true;
        return ['id'=>42, 'user'=>'Alice', 'pass'=>password_hash('Example8', PASSWORD_DEFAULT)];
    }
}

if (isset($argv[1])) {
    [$page, $_POST] = json_decode($argv[1], true);
    $_SERVER['REQUEST_METHOD'] = 'POST';
    session_save_path(getcwd());
    session_start();
    $_SESSION['csrf'] = 'valid';
    session_write_close();
    ob_start();
    register_shutdown_function(function () use ($page) {
        global $args, $fetched;
        $body = trim(ob_get_clean());
        if (error_get_last()) exit('PHP error');
        if ($body === 'Invalid request' && !isset($args)) exit('blocked');
        if ($page === 'register') {
            if (!isset($args) && str_contains($body,'class="error"')) exit('invalid');
            [$name,$hash] = $args ?? ['', ''];
            if ($name === trim($_POST['user']) && password_verify($_POST['pass'],$hash)) exit('hashed');
        } elseif ($fetched && $args === ['Alice']) {
            if (($_SESSION['user_id'] ?? null) === 42 && ($_SESSION['user'] ?? null) === 'Alice') exit('signed in');
            if (!isset($_SESSION['user_id']) && !isset($_SESSION['user'])) exit('denied');
        }
        echo 'unexpected';
    });
    require getcwd()."/$page.php";
    exit;
}

$tests = [
    ['login','correct password','signed in',[]],
    ['login','wrong password','denied',['pass'=>'wrong']],
    ['register','blank username','invalid',['user'=>'   ']],
    ['register','mismatch','invalid',['confirm'=>'other']]
];
foreach ([50=>'hashed',51=>'invalid'] as $n=>$result)
    $tests[] = ['register',"username $n bytes",$result,['user'=>str_repeat('a',$n)]];
foreach ([7=>'invalid',8=>'hashed',72=>'hashed',73=>'invalid'] as $n=>$result)
    $tests[] = ['register',"password $n bytes",$result,['pass'=>str_repeat('a',$n)]];

$dir = sys_get_temp_dir().'/thoughtlog-'.bin2hex(random_bytes(8));
if (!mkdir($dir,0700) || !chdir($dir)) exit(1);
register_shutdown_function(function () use ($dir) {
    foreach (glob("$dir/*") as $file) unlink($file);
    chdir(__DIR__);
    rmdir($dir);
});
if (!touch('db.php')) exit(1);
foreach (['register','login'] as $page) {
    if (!copy(__DIR__."/../src/$page.php", "$page.php")) exit(1);
    $tests[] = [$page,'missing CSRF','blocked',['csrf'=>null]];
    $tests[] = [$page,'wrong CSRF','blocked',['csrf'=>'wrong']];
}
$passed = 0;
$cmd = escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__);
foreach ($tests as [$page,$label,$expected,$changes]) {
    $data = $changes + ['user'=>'Alice','pass'=>'Example8','csrf'=>'valid'];
    $data['confirm'] ??= $data['pass'];
    $input = array_filter($data, fn($v) => $v !== null);
    $actual = exec($cmd.' '.escapeshellarg(json_encode([$page,$input])), $output, $status);
    $ok = $status === 0 && $actual === $expected;
    $passed += (int)$ok;
    echo $ok ? "PASS  $page $label ($actual)\n" : "FAIL  $page $label expected $expected, got $actual\n";
}
echo "$passed / ".count($tests)." passed\n";
exit($passed === count($tests) ? 0 : 1);
