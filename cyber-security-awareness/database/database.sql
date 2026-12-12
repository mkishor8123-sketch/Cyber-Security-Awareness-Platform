CREATE DATABASE IF NOT EXISTS cyber_security_awareness CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cyber_security_awareness;

CREATE TABLE IF NOT EXISTS admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS scam_reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NULL,
  email VARCHAR(190) NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  incident_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS feedback (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NULL,
  email VARCHAR(190) NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question TEXT NOT NULL,
  option_a VARCHAR(255) NOT NULL,
  option_b VARCHAR(255) NOT NULL,
  option_c VARCHAR(255) NOT NULL,
  option_d VARCHAR(255) NOT NULL,
  correct_option CHAR(1) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_correct_option CHECK (correct_option IN ('A','B','C','D'))
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_results (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NULL,
  score TINYINT UNSIGNED NOT NULL,
  total_questions TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_option) VALUES
('Which sign may indicate a phishing email?', 'It comes from a familiar friend only', 'It asks for urgent action and personal details', 'It has no links', 'It is sent during office hours', 'B'),
('A caller says you are under digital arrest. What should you do?', 'Transfer money to verify identity', 'Share your OTP', 'Disconnect and report to official authorities', 'Install the app they recommend', 'C'),
('Which app source is generally safer?', 'Unknown links on social media', 'Official app stores with verified publisher details', 'Modified APK files', 'Pop-up download buttons', 'B'),
('Which URL is more secure?', 'http://example.com', 'https://example.com', 'example-login-security.com', 'example.com@malicious.test', 'B'),
('What is the safest response to an unexpected request for an OTP?', 'Share it if the caller is polite', 'Share it only with family', 'Never share it; contact the organization directly', 'Post it privately online', 'C'),
('Which password practice is strongest?', 'Use one password everywhere', 'Use a unique, long password and password manager', 'Use your date of birth', 'Write it on social media', 'B');
