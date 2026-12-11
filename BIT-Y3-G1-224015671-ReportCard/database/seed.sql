-- ============================================================
-- seed.sql : sample data (import AFTER schema.sql)
-- Test accounts:  admin / Admin@123   Emmanuel / Teacher@123   Patrick / Parent@123
-- ============================================================
USE bit_report_card_db;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin',    'admin@school.rw',     '$2y$10$eDO1iQbAyx7UMohg8c3vUeQF4rL/7VZxHV7DW/.Ev2DKtV36TkYKa', 'admin'),
('Emmanuel', 'emmanuel@gmail.com',  '$2y$10$RYrS5fibvcH9yV8zE7Ha2ekqtZAv6Bt2vOn.1ERXdeulnSbJnWpVq', 'teacher'),
('Patrick',  'pazzo@gmail.com',     '$2y$10$j1TOue4nyZEZ7IBt17x4vejRLvuC/0sw/lVQ4G.ZYDYu9Sse/RqB2',   'parent');

INSERT INTO students (reg_number, full_name, class_name, parent_id) VALUES
('224015671', 'Herve TUYIZERE',          'BIT Year 3', 3),
('224015002', 'Aline Uwase',             'BIT Year 3', NULL),
('224015003', 'Jean Claude Niyonzima',   'BIT Year 3', NULL),
('224015004', 'Grace Mukamana',          'BIT Year 2', NULL);

INSERT INTO subjects (name, code) VALUES
('Database Systems',     'DBS'),
('Web Development',      'WEB'),
('Computer Networks',    'NET'),
('Software Engineering', 'SEN'),
('Programming',          'PRG');

INSERT INTO marks (student_id, subject_id, term, marks_obtained, grade, teacher_id) VALUES
(1, 1, 'Term 1', 85, 'A', 2),
(1, 2, 'Term 1', 72, 'B', 2),
(1, 3, 'Term 1', 68, 'C', 2),
(2, 1, 'Term 1', 91, 'A', 2),
(2, 2, 'Term 1', 78, 'B', 2),
(3, 1, 'Term 1', 55, 'D', 2),
(3, 3, 'Term 1', 47, 'E', 2);
