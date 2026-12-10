USE quiz_game;

CREATE TABLE IF NOT EXISTS ai_question_pending (
    ai_question_id INT AUTO_INCREMENT PRIMARY KEY,
    question_hash CHAR(64) NOT NULL UNIQUE,
    question_text VARCHAR(255) NOT NULL,
    difficulty ENUM('easy','medium','hard') NOT NULL,
    category VARCHAR(60) NOT NULL,
    choices_json LONGTEXT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    source ENUM('manual','automatic') NOT NULL DEFAULT 'manual',
    generation_session VARCHAR(64) NOT NULL,
    created_by INT NULL,
    reviewed_by INT NULL,
    reviewed_at DATETIME NULL,
    rejection_reason VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ai_pending_status (status),
    INDEX idx_ai_pending_session (generation_session),
    CONSTRAINT fk_ai_pending_creator FOREIGN KEY (created_by) REFERENCES player(player_id) ON DELETE SET NULL,
    CONSTRAINT fk_ai_pending_reviewer FOREIGN KEY (reviewed_by) REFERENCES player(player_id) ON DELETE SET NULL
);
