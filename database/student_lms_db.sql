CREATE DATABASE IF NOT EXISTS `student_lms_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `student_lms_db`;

CREATE TABLE IF NOT EXISTS `students` (
  `nic` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `course` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `students` (`nic`, `name`, `address`, `tel`, `course`) VALUES
  ('200011223344', 'Sahan Gunasekara', '15 Union Place, Colombo 02', '+1-555-0301', 'Computer Science'),
  ('200122334455', 'Malsha De Silva', '62 High Level Road, Nugegoda', '+1-555-0302', 'Software Engineering'),
  ('199933445566', 'Ravindu Perera', '104 Galle Road, Dehiwala', '+1-555-0303', 'Data Science'),
  ('200244556677', 'Nethmi Fernando', '29 Temple Road, Maharagama', '+1-555-0304', 'Computer Science'),
  ('200055667788', 'Chathura Dissanayake', '83 Peradeniya Road, Kandy', '+1-555-0305', 'Software Engineering'),
  ('200166778899', 'Oshadi Ranasinghe', '41 Main Street, Negombo', '+1-555-0306', 'Computer Science'),
  ('199877889900', 'Lahiru Jayasinghe', '77 Beach Road, Matara', '+1-555-0307', 'Data Science'),
  ('200388990011', 'Dilmi Pathirana', '19 Station Road, Gampaha', '+1-555-0308', 'Cyber Security');
