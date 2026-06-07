CREATE DATABASE IF NOT EXISTS wp_fullstack_test;
USE wp_fullstack_test;

CREATE TABLE tabs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    icon VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tab_id INT NOT NULL,
    badge VARCHAR(255),
    title TEXT NOT NULL,
    button_text VARCHAR(100) DEFAULT 'Learn More',
    image VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tab_id) REFERENCES tabs(id) ON DELETE CASCADE
);

INSERT INTO tabs(title,icon) VALUES
('Learning','learning.png'),
('Technology','technology.png'),
('Communication','communication.png');