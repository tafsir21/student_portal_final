-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 11:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_protal`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_info`
--

CREATE TABLE `company_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_info`
--

INSERT INTO `company_info` (`id`, `user_id`, `company_name`, `industry`, `website`, `description`, `address`, `phone`, `created_at`, `updated_at`) VALUES
(1, 2, 'Evoarc', 'Gaming', 'https://time.is/IST', '', 'Adarsha High School, Donia - 1236, Dhaka', '01608067408', '2025-12-01 02:19:53', '2025-12-01 02:19:53'),
(10, 10, 'Pathao', 'Tech/Logistics', 'https://pathao.com', 'Pathao is the #1 super app in Bangladesh for ride-sharing, food delivery, and logistics.', 'Gulshan-1, Dhaka', '09678100100', '2025-12-02 22:02:20', '2025-12-02 22:02:20'),
(11, 11, 'Brain Station 23', 'Software Development', 'https://brainstation-23.com', 'A leading software development company in Bangladesh serving global clients.', 'Mohakhali DOHS, Dhaka', '01711223344', '2025-12-02 22:02:20', '2025-12-02 22:02:20'),
(12, 12, 'bKash Limited', 'Fintech', 'https://www.bkash.com', 'bKash provides mobile financial services and payment solutions to millions.', 'Shadhinata Tower, Jahangir Gate, Dhaka', '16247', '2025-12-02 22:02:20', '2025-12-02 22:02:20'),
(13, 13, '10 Minute School', 'EdTech', 'https://10minuteschool.com', 'The largest online educational platform in Bangladesh.', 'Karwan Bazar, Dhaka', '01800000000', '2025-12-02 22:02:20', '2025-12-02 22:02:20'),
(14, 14, 'ShopUp', 'E-commerce/B2B', 'https://shopup.com.bd', 'Bangladesh’s leading full-stack B2B commerce platform for small businesses.', 'Tejgaon I/A, Dhaka', '09678777777', '2025-12-02 22:02:20', '2025-12-02 22:02:20');

-- --------------------------------------------------------

--
-- Table structure for table `cv_education`
--

CREATE TABLE `cv_education` (
  `id` int(11) NOT NULL,
  `cv_id` int(11) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `start_date` varchar(50) DEFAULT NULL,
  `end_date` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv_education`
--

INSERT INTO `cv_education` (`id`, `cv_id`, `institution`, `degree`, `start_date`, `end_date`, `description`) VALUES
(3, 1, 'A.K School and college', 'SCC', '2018', '2021', 'GAP: 4.98'),
(4, 1, 'Khilgaon Govt College', 'HSC', '2022', '2023', 'GAP: 4.00'),
(5, 1, 'IST', 'B.Sc in Computer Scince', '2023', '2028', '');

-- --------------------------------------------------------

--
-- Table structure for table `cv_experience`
--

CREATE TABLE `cv_experience` (
  `id` int(11) NOT NULL,
  `cv_id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `start_date` varchar(50) DEFAULT NULL,
  `end_date` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv_experience`
--

INSERT INTO `cv_experience` (`id`, `cv_id`, `company_name`, `job_title`, `location`, `start_date`, `end_date`, `description`) VALUES
(1, 1, 'Evoarc', '3d Artist and Game Developer', '', '2025', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `cv_master`
--

CREATE TABLE `cv_master` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `professional_title` varchar(255) DEFAULT NULL COMMENT 'e.g. Software Engineer',
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `github` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `skills` text DEFAULT NULL COMMENT 'Comma separated',
  `languages` text DEFAULT NULL COMMENT 'Comma separated',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cv_master`
--

INSERT INTO `cv_master` (`id`, `user_id`, `full_name`, `professional_title`, `phone`, `address`, `linkedin`, `github`, `website`, `summary`, `skills`, `languages`, `updated_at`) VALUES
(1, 1, 'MD Tafsir Rahman', 'Software Developer', '01608067408', 'Adarsha High School, Donia - 1236, Dhaka', 'https://www.linkedin.com/in/adro', 'https://www.github.com/in/adro', 'https://www.tafsir-adro.com/in/adro', '', 'PHP, JavaScript, HTML-5, CSS-3, SQL, C#, Blender', 'English, Bangla, Hindi, Urdu', '2025-12-02 19:04:10');

-- --------------------------------------------------------

--
-- Table structure for table `job_postings`
--

CREATE TABLE `job_postings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `job_type` enum('Full Time','Part Time','Contract','Remote','Internship') NOT NULL DEFAULT 'Full Time',
  `location` varchar(150) NOT NULL,
  `salary_range` varchar(100) DEFAULT NULL COMMENT 'e.g., 50k-80k BDT',
  `description` longtext NOT NULL COMMENT 'Includes responsibilities & requirements',
  `skills` varchar(500) DEFAULT NULL COMMENT 'Comma separated',
  `vacancy` int(11) DEFAULT 1,
  `deadline` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_postings`
--

INSERT INTO `job_postings` (`id`, `company_id`, `job_title`, `job_type`, `location`, `salary_range`, `description`, `skills`, `vacancy`, `deadline`, `is_active`, `created_at`) VALUES
(3, 1, 'Junior 3D Modeler', 'Full Time', 'Donia, Dhaka', '25k-35k', 'Create low-poly assets for mobile games. Must know Blender and Substance Painter.', 'Blender, Maya, ZBrush', 2, '2026-02-15', 1, '2025-12-02 22:02:20'),
(4, 1, 'Unity Game Developer', 'Remote', 'Remote', '40k-60k', 'Looking for a C# developer to build hyper-casual games. Experience with physics engine required.', 'C#, Unity, Physics, Algorithms', 1, '2026-03-01', 1, '2025-12-02 22:02:20'),
(5, 10, 'Backend Engineer (Go)', 'Full Time', 'Gulshan-1, Dhaka', '80k-120k', 'Design and implement scalable microservices using Go. Experience with high-traffic systems needed.', 'Go, Docker, Kubernetes, SQL', 3, '2026-04-10', 1, '2025-12-02 22:02:20'),
(6, 10, 'Data Analyst Intern', 'Internship', 'Gulshan-1, Dhaka', '15k-20k', 'Assist the data team in analyzing ride trends. SQL and Python knowledge is a plus.', 'Python, SQL, Excel, Data Viz', 5, '2026-01-30', 1, '2025-12-02 22:02:20'),
(7, 11, 'SQA Engineer', 'Full Time', 'Mohakhali, Dhaka', '40k-60k', 'Manual and Automation testing for web applications. Selenium experience preferred.', 'Selenium, Manual Testing, Bug Reporting', 4, '2026-02-28', 1, '2025-12-02 22:02:20'),
(8, 11, 'React Native Developer', 'Contract', 'Mohakhali, Dhaka', '60k-90k', 'Develop cross-platform mobile apps for international clients.', 'React Native, JavaScript, Redux', 2, '2026-03-15', 1, '2025-12-02 22:02:20'),
(9, 11, '.NET Developer', 'Full Time', 'Mohakhali, Dhaka', '50k-80k', 'Backend development using ASP.NET Core.', 'C#, .NET Core, SQL Server', 2, '2026-03-20', 1, '2025-12-02 22:02:20'),
(10, 12, 'Management Trainee (Tech)', 'Full Time', 'Jahangir Gate, Dhaka', '70k-85k', 'Fast-track career program for fresh CS graduates. Rotation across multiple engineering teams.', 'Leadership, Problem Solving, Basic Coding', 10, '2026-01-25', 1, '2025-12-02 22:02:20'),
(11, 12, 'Cyber Security Specialist', 'Full Time', 'Jahangir Gate, Dhaka', '100k-150k', 'Monitor and secure financial transaction infrastructure. CISSP certification preferred.', 'Network Security, Ethical Hacking, Linux', 1, '2026-05-01', 1, '2025-12-02 22:02:20'),
(12, 13, 'Video Editor', 'Part Time', 'Karwan Bazar, Dhaka', '15k-25k', 'Edit educational content for social media. Must be proficient in Premiere Pro.', 'Premiere Pro, After Effects', 3, '2026-02-10', 1, '2025-12-02 22:02:20'),
(13, 13, 'Content Writer (English)', 'Remote', 'Remote', '20k-30k', 'Write scripts for English learning videos and blogs.', 'Creative Writing, English, Copywriting', 2, '2026-02-15', 1, '2025-12-02 22:02:20'),
(14, 13, 'Sales Executive', 'Full Time', 'Karwan Bazar, Dhaka', '20k + Comm', 'Call students and parents to sell course subscriptions.', 'Communication, Sales, Negotiation', 10, '2026-03-01', 1, '2025-12-02 22:02:20'),
(15, 14, 'Supply Chain Intern', 'Internship', 'Tejgaon, Dhaka', '12k', 'Learn how logistics and inventory management work in a B2B startup.', 'Excel, Management, Logistics', 4, '2026-02-01', 1, '2025-12-02 22:02:20'),
(16, 14, 'HR Executive', 'Full Time', 'Tejgaon, Dhaka', '35k-45k', 'Manage recruitment and employee onboarding processes.', 'HR Management, Recruitment, MS Office', 1, '2026-03-10', 1, '2025-12-02 22:02:20');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `has_time_limit` tinyint(1) DEFAULT 0,
  `time_limit_minutes` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `subject_id`, `name`, `has_time_limit`, `time_limit_minutes`, `created_at`) VALUES
(10, 2, 'Basic C Programming Test', 1, 15, '2025-12-02 21:25:35'),
(11, 3, 'Motion and Force', 1, 20, '2025-12-02 21:25:35'),
(12, 4, 'English Literature & Grammar', 0, 0, '2025-12-02 21:25:35'),
(13, 5, 'Accounting Principles 101', 1, 30, '2025-12-02 21:25:35');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` int(11) NOT NULL,
  `result_id` int(11) NOT NULL,
  `quiz_question_id` int(11) NOT NULL,
  `selected_option_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_answers`
--

INSERT INTO `quiz_answers` (`id`, `result_id`, `quiz_question_id`, `selected_option_id`) VALUES
(31, 4, 104, 21),
(32, 4, 105, 25),
(33, 4, 106, 27),
(34, 5, 101, 9),
(35, 5, 102, 12),
(36, 5, 103, 17);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_options`
--

CREATE TABLE `quiz_options` (
  `id` int(11) NOT NULL,
  `quiz_question_id` int(11) NOT NULL,
  `option_text` varchar(500) NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_options`
--

INSERT INTO `quiz_options` (`id`, `quiz_question_id`, `option_text`, `is_correct`) VALUES
(8, 101, '%c', 0),
(9, 101, '%d', 1),
(10, 101, '%f', 0),
(11, 101, '%s', 0),
(12, 102, 'int *ptr;', 1),
(13, 102, 'int ptr;', 0),
(14, 102, 'pointer int;', 0),
(15, 102, '*int ptr;', 0),
(16, 103, 'Do-While Loop', 0),
(17, 103, 'For Loop', 1),
(18, 103, 'None of the above', 0),
(19, 104, 'Joule', 0),
(20, 104, 'Newton', 1),
(21, 104, 'Pascal', 0),
(22, 104, 'Watt', 0),
(23, 105, 'Inertia', 1),
(24, 105, 'Momentum', 0),
(25, 105, 'Energy', 0),
(26, 105, 'Gravity', 0),
(27, 106, 'Speed', 0),
(28, 106, 'Mass', 0),
(29, 106, 'Velocity', 1),
(30, 106, 'Distance', 0),
(31, 107, 'Charles Dickens', 0),
(32, 107, 'William Shakespeare', 1),
(33, 107, 'Jane Austen', 0),
(34, 107, 'Mark Twain', 0),
(35, 108, 'She go to school.', 0),
(36, 108, 'She goes to school.', 1),
(37, 108, 'She going to school.', 0),
(38, 109, 'Sad', 0),
(39, 109, 'Joyful', 1),
(40, 109, 'Angry', 0),
(41, 110, 'Assets = Liabilities + Equity', 1),
(42, 110, 'Assets = Liabilities - Equity', 0),
(43, 110, 'Equity = Assets + Liabilities', 0),
(44, 111, 'Liquidity', 1),
(45, 111, 'Magnitude', 0),
(46, 111, 'Alphabetical', 0);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `point_per_question` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question`, `point_per_question`) VALUES
(101, 10, 'Which format specifier is used for integers in C?', 1),
(102, 10, 'What is the correct way to declare a pointer?', 1),
(103, 10, 'Which loop is known as an entry-controlled loop?', 1),
(104, 11, 'What is the unit of Force?', 1),
(105, 11, 'Newton’s First Law is also known as the law of?', 1),
(106, 11, 'Which of the following is a vector quantity?', 1),
(107, 12, 'Who wrote \"Hamlet\"?', 1),
(108, 12, 'Identify the correct sentence structure.', 1),
(109, 12, 'What is the synonym of \"Happy\"?', 1),
(110, 13, 'What is the basic accounting equation?', 1),
(111, 13, 'Assets are usually listed in order of?', 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_results`
--

CREATE TABLE `quiz_results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `time_taken_seconds` int(11) NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quiz_results`
--

INSERT INTO `quiz_results` (`id`, `user_id`, `quiz_id`, `score`, `time_taken_seconds`, `submitted_at`) VALUES
(4, 1, 11, 0, 6, '2025-12-02 21:25:54'),
(5, 1, 10, 3, 34, '2025-12-02 22:03:38');

-- --------------------------------------------------------

--
-- Table structure for table `student_info`
--

CREATE TABLE `student_info` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ssc_gpa` decimal(3,2) DEFAULT NULL,
  `hsc_gpa` decimal(3,2) DEFAULT NULL,
  `bachelor_cgpa` decimal(3,2) DEFAULT NULL,
  `masters_cgpa` decimal(3,2) DEFAULT NULL,
  `preferred_location` varchar(150) DEFAULT NULL,
  `preferred_subject` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_info`
--

INSERT INTO `student_info` (`id`, `user_id`, `ssc_gpa`, `hsc_gpa`, `bachelor_cgpa`, `masters_cgpa`, `preferred_location`, `preferred_subject`, `created_at`) VALUES
(1, 1, 3.52, 3.50, 2.50, 0.00, 'Dhaka', 'science', '2025-11-30 19:42:54');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `university_id` int(11) NOT NULL,
  `total_seat` int(11) NOT NULL DEFAULT 0,
  `group_type` enum('science','arts','commerce','all') NOT NULL DEFAULT 'all',
  `duration_years` int(2) DEFAULT 4,
  `tuition_fee` decimal(10,2) DEFAULT NULL,
  `min_ssc_gpa` decimal(3,2) DEFAULT NULL,
  `min_hsc_gpa` decimal(3,2) DEFAULT NULL,
  `min_bachelor_cgpa` decimal(3,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `university_id`, `total_seat`, `group_type`, `duration_years`, `tuition_fee`, `min_ssc_gpa`, `min_hsc_gpa`, `min_bachelor_cgpa`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Computer Science & Engineering', 1, 60, 'science', 4, 12000.00, 5.00, 5.00, NULL, 1, '2025-12-02 20:40:07', '2025-12-02 20:40:07'),
(3, 'Physics', 1, 80, 'science', 4, 10000.00, 4.50, 4.50, NULL, 1, '2025-12-02 20:40:07', '2025-12-02 20:40:07'),
(4, 'English Literature', 1, 100, 'arts', 4, 8000.00, 4.00, 4.00, NULL, 1, '2025-12-02 20:40:07', '2025-12-02 20:40:07'),
(5, 'Accounting', 1, 150, 'commerce', 4, 9000.00, 4.50, 4.50, NULL, 1, '2025-12-02 20:40:07', '2025-12-02 20:40:07'),
(6, 'MBA (Evening)', 1, 60, 'all', 2, 80000.00, NULL, NULL, 3.00, 1, '2025-12-02 20:40:07', '2025-12-02 20:40:07'),
(7, 'Computer Science & Engineering', 2, 120, 'science', 4, 15000.00, 5.00, 5.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(8, 'Electrical & Electronic Engineering', 2, 180, 'science', 4, 15000.00, 5.00, 5.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(9, 'Civil Engineering', 2, 200, 'science', 4, 15000.00, 4.80, 5.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(10, 'Architecture', 2, 50, 'science', 5, 18000.00, 4.50, 4.50, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(11, 'B.Sc in CSE', 3, 300, 'science', 4, 850000.00, 3.50, 3.50, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(12, 'BBA', 3, 400, 'commerce', 4, 780000.00, 3.00, 3.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(13, 'Pharmacy', 3, 100, 'science', 4, 820000.00, 4.00, 4.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(14, 'Masters in Public Health', 3, 50, 'all', 2, 350000.00, NULL, NULL, 2.50, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(15, 'Computer Science & Engineering', 4, 250, 'science', 4, 900000.00, 3.50, 3.50, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(16, 'Bachelor of Architecture', 4, 40, 'science', 5, 1050000.00, 3.00, 3.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(17, 'LLB (Law)', 4, 80, 'arts', 4, 750000.00, 3.00, 3.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(18, 'Biotechnology', 4, 60, 'science', 4, 800000.00, 4.00, 4.00, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(19, 'Computer Science & Engineering', 5, 130, 'science', 4, 14000.00, 4.80, 4.80, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(20, 'Mechanical Engineering', 5, 130, 'science', 4, 14000.00, 4.50, 4.50, NULL, 1, '2025-12-02 20:40:08', '2025-12-02 20:40:08'),
(21, 'Computer Science & Engineering', 6, 100, 'science', 4, 3000.00, 3.50, 3.50, 0.00, 1, '2025-12-02 20:42:33', '2025-12-02 20:42:33'),
(22, 'Electronics and Communication Engineering', 6, 120, 'science', 4, 3500.00, 3.50, 3.50, 0.00, 1, '2025-12-02 20:43:32', '2025-12-02 20:43:32'),
(23, 'Institute of Information Technology (IIT)', 20, 60, 'science', 4, 18000.00, 5.00, 5.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(24, 'Economics', 20, 80, 'all', 4, 12000.00, 4.50, 4.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(25, 'Pharmacy', 20, 50, 'science', 4, 15000.00, 4.80, 4.80, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(26, 'International Relations', 20, 70, 'arts', 4, 10000.00, 4.00, 4.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(27, 'Law', 21, 110, 'all', 4, 10000.00, 4.50, 4.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(28, 'Applied Physics', 21, 60, 'science', 4, 12000.00, 4.75, 4.75, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(29, 'Mass Communication and Journalism', 21, 50, 'arts', 4, 9000.00, 4.00, 4.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(30, 'Computer Science & Engineering', 22, 120, 'science', 4, 16000.00, 4.80, 5.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(31, 'Mechatronics Engineering', 22, 60, 'science', 4, 16000.00, 4.80, 5.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(32, 'Civil Engineering', 22, 120, 'science', 4, 16000.00, 4.50, 4.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(33, 'BBA (Bachelor of Business Administration)', 23, 350, 'commerce', 4, 750000.00, 3.50, 3.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(34, 'Computer Science & Engineering', 23, 200, 'science', 4, 800000.00, 3.50, 3.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(35, 'Media and Communication', 23, 80, 'arts', 4, 650000.00, 3.00, 3.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(36, 'B.Sc in CSE', 24, 400, 'science', 4, 780000.00, 3.25, 3.25, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(37, 'EEE (Electrical & Electronic Engineering)', 24, 300, 'science', 4, 760000.00, 3.25, 3.25, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(38, 'Architecture', 24, 60, 'science', 5, 900000.00, 3.00, 3.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(39, 'Masters in Business Administration (MBA)', 24, 100, 'all', 2, 350000.00, NULL, NULL, 2.75, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(40, 'Textile Engineering', 25, 150, 'science', 4, 600000.00, 4.00, 4.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(41, 'Civil Engineering', 25, 150, 'science', 4, 580000.00, 4.00, 4.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(42, 'Computer Science & Engineering', 25, 150, 'science', 4, 620000.00, 4.50, 4.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(43, 'B.A (Honours) in English', 26, 5000, 'arts', 4, 8000.00, 2.50, 2.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(44, 'Political Science', 26, 6000, 'arts', 4, 7000.00, 2.50, 2.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(45, 'Accounting', 26, 7000, 'commerce', 4, 7500.00, 3.00, 3.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(46, 'Zoology', 26, 4000, 'science', 4, 9000.00, 3.00, 3.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(47, 'Management', 26, 6000, 'commerce', 4, 7500.00, 2.50, 2.50, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(48, 'Computer Science & Engineering', 27, 100, 'science', 4, 18000.00, 5.00, 5.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(49, 'Software Engineering', 27, 60, 'science', 4, 18000.00, 5.00, 5.00, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56'),
(50, 'Genetic Engineering and Biotechnology', 27, 50, 'science', 4, 18000.00, 4.80, 4.80, NULL, 1, '2025-12-02 21:59:56', '2025-12-02 21:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `university`
--

CREATE TABLE `university` (
  `id` int(11) NOT NULL,
  `university_name` varchar(255) NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `university`
--

INSERT INTO `university` (`id`, `university_name`, `location`, `website`, `created_at`) VALUES
(1, 'University of Dhaka (DU)', 'Dhaka', 'https://www.du.ac.bd', '2025-12-02 20:40:07'),
(2, 'Bangladesh University of Engineering and Technology (BUET)', 'Dhaka', 'https://www.buet.ac.bd', '2025-12-02 20:40:07'),
(3, 'North South University (NSU)', 'Bashundhara, Dhaka', 'http://www.northsouth.edu', '2025-12-02 20:40:07'),
(4, 'BRAC University', 'Mohakhali, Dhaka', 'https://www.bracu.ac.bd', '2025-12-02 20:40:07'),
(5, 'Chittagong University of Engineering & Technology (CUET)', 'Chittagong', 'https://www.cuet.ac.bd', '2025-12-02 20:40:07'),
(6, 'Institute Of Science And Technology', 'Dhaka, Bangladesh', 'https://ist.edu.bd/', '2025-12-02 20:41:53'),
(20, 'Jahangirnagar University (JU)', 'Savar, Dhaka', 'https://juniv.edu', '2025-12-02 21:59:56'),
(21, 'Rajshahi University (RU)', 'Rajshahi', 'http://www.ru.ac.bd', '2025-12-02 21:59:56'),
(22, 'Khulna University of Engineering & Technology (KUET)', 'Khulna', 'https://www.kuet.ac.bd', '2025-12-02 21:59:56'),
(23, 'Independent University, Bangladesh (IUB)', 'Bashundhara, Dhaka', 'http://www.iub.edu.bd', '2025-12-02 21:59:56'),
(24, 'American International University-Bangladesh (AIUB)', 'Kuril, Dhaka', 'https://www.aiub.edu', '2025-12-02 21:59:56'),
(25, 'Ahsanullah University of Science and Technology (AUST)', 'Tejgaon, Dhaka', 'https://www.aust.edu', '2025-12-02 21:59:56'),
(26, 'National University (NU)', 'Gazipur (Affiliated Colleges)', 'http://www.nu.ac.bd', '2025-12-02 21:59:56'),
(27, 'Shahjalal University of Science and Technology (SUST)', 'Sylhet', 'https://www.sust.edu', '2025-12-02 21:59:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `type` enum('student','company') NOT NULL DEFAULT 'student',
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `profile_complete` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `type`, `is_verified`, `profile_complete`, `created_at`, `updated_at`) VALUES
(1, 'user_one', 'user_one@gmail.com', '$2y$10$ALAfEWdYa1MZcFORW3iHGulOs0E.SoNWXMT0Afe1iYIM5TF.V1f1G', 'student', 0, 1, '2025-12-01 01:42:26', '2025-12-01 01:42:54'),
(2, 'company_one', 'company_one@gmail.com', '$2y$10$XvC9rlNbxBDhcQvyI7xJ8.PVqVMheU3W7yWJtQk3HNhLa5WHixY6a', 'company', 0, 1, '2025-12-01 08:19:39', '2025-12-01 08:19:53'),
(10, 'pathao_hr', 'careers@pathao.com', '$2y$10$dummyhashpathao123', 'company', 1, 1, '2025-12-03 04:02:20', '2025-12-03 04:02:20'),
(11, 'brainstation_23', 'hr@brainstation23.com', '$2y$10$dummyhashbrain23', 'company', 1, 1, '2025-12-03 04:02:20', '2025-12-03 04:02:20'),
(12, 'bkash_ltd', 'jobs@bkash.com', '$2y$10$dummyhashbkash456', 'company', 1, 1, '2025-12-03 04:02:20', '2025-12-03 04:02:20'),
(13, 'ten_min_school', 'team@10ms.com', '$2y$10$dummyhash10ms789', 'company', 1, 1, '2025-12-03 04:02:20', '2025-12-03 04:02:20'),
(14, 'shopup_bd', 'talent@shopup.com', '$2y$10$dummyhashshopup00', 'company', 1, 1, '2025-12-03 04:02:20', '2025-12-03 04:02:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_info`
--
ALTER TABLE `company_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `cv_education`
--
ALTER TABLE `cv_education`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cv_id` (`cv_id`);

--
-- Indexes for table `cv_experience`
--
ALTER TABLE `cv_experience`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cv_id` (`cv_id`);

--
-- Indexes for table `cv_master`
--
ALTER TABLE `cv_master`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `job_postings`
--
ALTER TABLE `job_postings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active_deadline` (`is_active`,`deadline`),
  ADD KEY `fk_jobs_company` (`company_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `result_id` (`result_id`),
  ADD KEY `quiz_question_id` (`quiz_question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Indexes for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_question_id` (`quiz_question_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `student_info`
--
ALTER TABLE `student_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `university_id` (`university_id`);

--
-- Indexes for table `university`
--
ALTER TABLE `university`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_info`
--
ALTER TABLE `company_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cv_education`
--
ALTER TABLE `cv_education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cv_experience`
--
ALTER TABLE `cv_experience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cv_master`
--
ALTER TABLE `cv_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `job_postings`
--
ALTER TABLE `job_postings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT for table `quiz_results`
--
ALTER TABLE `quiz_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `student_info`
--
ALTER TABLE `student_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `university`
--
ALTER TABLE `university`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `company_info`
--
ALTER TABLE `company_info`
  ADD CONSTRAINT `company_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cv_education`
--
ALTER TABLE `cv_education`
  ADD CONSTRAINT `cv_edu_fk` FOREIGN KEY (`cv_id`) REFERENCES `cv_master` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cv_experience`
--
ALTER TABLE `cv_experience`
  ADD CONSTRAINT `cv_exp_fk` FOREIGN KEY (`cv_id`) REFERENCES `cv_master` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cv_master`
--
ALTER TABLE `cv_master`
  ADD CONSTRAINT `cv_master_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_postings`
--
ALTER TABLE `job_postings`
  ADD CONSTRAINT `fk_jobs_company` FOREIGN KEY (`company_id`) REFERENCES `company_info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_ibfk_1` FOREIGN KEY (`result_id`) REFERENCES `quiz_results` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_answers_ibfk_2` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `quiz_options_ibfk_1` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_results`
--
ALTER TABLE `quiz_results`
  ADD CONSTRAINT `quiz_results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_results_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_info`
--
ALTER TABLE `student_info`
  ADD CONSTRAINT `student_info_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`university_id`) REFERENCES `university` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
