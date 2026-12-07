-- COMP1841 Coursework - Student Q&A Forum
-- Import in phpMyAdmin. Running it again DROPs and recreates the tables.
CREATE DATABASE IF NOT EXISTS COMP1841_CW DEFAULT CHARACTER SET utf8mb4;
USE COMP1841_CW;

DROP TABLE IF EXISTS question;
DROP TABLE IF EXISTS module;
DROP TABLE IF EXISTS author;

CREATE TABLE author (
  id    INT          NOT NULL AUTO_INCREMENT,
  name  VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE module (
  id         INT          NOT NULL AUTO_INCREMENT,
  moduleName VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE question (
  id           INT  NOT NULL AUTO_INCREMENT,
  questiontext TEXT NOT NULL,
  questiondate DATE NOT NULL,
  image        VARCHAR(255) DEFAULT NULL,   -- file name inside the images/ folder
  authorid     INT  NOT NULL,
  moduleid     INT  NOT NULL,
  PRIMARY KEY (id),
  -- Deleting an author also deletes their questions
  FOREIGN KEY (authorid) REFERENCES author(id) ON DELETE CASCADE,
  -- A module cannot be deleted while it still has questions
  FOREIGN KEY (moduleid) REFERENCES module(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO author (name, email) VALUES
('Alice Smith',   'alice@example.com'),
('Bob Jones',     'bob@example.com'),
('Charlie Brown', 'charlie@example.com');

INSERT INTO module (moduleName) VALUES
('Web Programming 1'),
('Databases'),
('Software Engineering');

INSERT INTO question (questiontext, questiondate, image, authorid, moduleid) VALUES
('How do I connect to MySQL with PDO on XAMPP?',                  '2026-10-05', 'pdo-error.png', 1, 1),
('What is the difference between include and require?',           '2026-10-08', NULL, 2, 1),
('What does ON DELETE CASCADE do on a foreign key?',              '2026-10-12', 'cascade-diagram.png', 3, 2),
('Should I use INNER JOIN or LEFT JOIN to list all authors?',     '2026-10-15', NULL, 1, 2),
('When should I use a UML sequence diagram?',                     '2026-10-20', 'sequence-diagram.png', 2, 3);
