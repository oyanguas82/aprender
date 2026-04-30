CREATE TABLE IF NOT EXISTS learners (
    document VARCHAR(40) NOT NULL PRIMARY KEY,
    first_name VARCHAR(120) NOT NULL,
    last_name VARCHAR(120) NOT NULL,
    status VARCHAR(80) NOT NULL,
    birth_date VARCHAR(40) NOT NULL,
    phone VARCHAR(60) NOT NULL,
    email VARCHAR(160) NOT NULL,
    address VARCHAR(255) NOT NULL,
    eps VARCHAR(120) NOT NULL,
    population_type VARCHAR(120) NOT NULL,
    vulnerability_type VARCHAR(120) NOT NULL,
    disability VARCHAR(120) NOT NULL,
    extra_data JSON NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_results (
    id VARCHAR(80) NOT NULL PRIMARY KEY,
    document VARCHAR(40) NOT NULL,
    lesson_id VARCHAR(80) NOT NULL,
    lesson_title VARCHAR(160) NOT NULL,
    answer TEXT NOT NULL,
    expected_answer TEXT NOT NULL,
    correct TINYINT(1) NOT NULL,
    score INT NOT NULL,
    submitted_at VARCHAR(40) NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_activity_results_document (document),
    INDEX idx_activity_results_lesson (lesson_id),
    CONSTRAINT fk_activity_results_learner
        FOREIGN KEY (document) REFERENCES learners(document)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS learner_imports (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    created_count INT NOT NULL,
    updated_count INT NOT NULL,
    imported_at VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
