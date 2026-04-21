CREATE DATABASE quiz_db;

USE quiz_db;

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255),
    option1 VARCHAR(100),
    option2 VARCHAR(100),
    option3 VARCHAR(100),
    option4 VARCHAR(100),
    correct_option INT
);

CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100),
    score INT,
    total_questions INT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Questions
INSERT INTO questions (question, option1, option2, option3, option4, correct_option) VALUES
('What is the capital of India?', 'Mumbai', 'Delhi', 'Chennai', 'Kolkata', 2),
('2 + 2 = ?', '3', '4', '5', '6', 2),
('Which language runs in browser?', 'Java', 'C', 'Python', 'JavaScript', 4);