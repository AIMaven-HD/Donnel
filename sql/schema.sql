CREATE TABLE IF NOT EXISTS respondents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(64) UNIQUE NOT NULL,
    name VARCHAR(255),
    role VARCHAR(255),
    status ENUM('not_started', 'in_progress', 'completed') DEFAULT 'not_started',
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    respondent_id INT NOT NULL,
    section CHAR(1) NOT NULL,
    question_id INT NOT NULL,
    answer TEXT,
    FOREIGN KEY (respondent_id) REFERENCES respondents(id) ON DELETE CASCADE
);

-- Pre-populate with 6 tokens
INSERT INTO respondents (token) VALUES
('token1_abcd'),
('token2_efgh'),
('token3_ijkl'),
('token4_mnop'),
('token5_qrst'),
('token6_uvwx');
