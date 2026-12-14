CREATE TABLE IF NOT EXISTS users (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50) NOT NULL,
    pass VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Entries table for the Thought Log dashboard (dashboard.php / entries.php)

CREATE TABLE IF NOT EXISTS entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    situation TEXT,
    mood_before TINYINT,
    thought TEXT,
    facts_for TEXT,
    facts_against TEXT,
    bigger_picture TEXT,
    mood_after TINYINT,
    alternative_action TEXT,
    is_draft TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SET @widen_pass = IF(EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'users'
      AND column_name = 'pass' AND data_type = 'varchar'
      AND character_maximum_length < 255
), 'ALTER TABLE users MODIFY COLUMN pass VARCHAR(255) NOT NULL', 'SELECT 1');
PREPARE migrate_pass FROM @widen_pass;
EXECUTE migrate_pass;
DEALLOCATE PREPARE migrate_pass;
