-- Paste this into phpMyAdmin (http://localhost:8081) → app_db → SQL tab → Go.
-- Safe to re-run any time — drops and recreates the table from scratch.

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50) NOT NULL,
    pass VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    contact_email VARCHAR(255) NULL
);

INSERT INTO users (user, pass) VALUES ('John', 'bishnu');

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