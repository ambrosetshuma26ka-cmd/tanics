-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2026 at 05:13 PM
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
-- Database: `tanics`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile_picture` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_code` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `profile_picture`, `created_at`, `reset_code`) VALUES
(1, 'admin', '$2y$10$W39BJa9Vs3D0xXr4qLY5tu0Z/ju0eI/CMfb.U/hOjGphu2vjWofE.', 'KondwaniTshuma@gmail.com', 'default.jpg', '2025-02-03 14:56:06', '171537');

-- --------------------------------------------------------

--
-- Table structure for table `admin_schedule`
--

CREATE TABLE `admin_schedule` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `busy_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_schedule`
--

INSERT INTO `admin_schedule` (`id`, `admin_id`, `busy_date`, `reason`, `created_at`) VALUES
(1, 1, '2025-02-28', NULL, '2025-02-28 12:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `meeting_type` enum('Face-to-Face','Online') NOT NULL,
  `meeting_location` varchar(255) DEFAULT NULL,
  `zoom_link` varchar(255) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Booked','Completed','Cancelled') DEFAULT 'Booked',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_name`, `email`, `meeting_type`, `meeting_location`, `zoom_link`, `appointment_date`, `appointment_time`, `status`, `created_at`) VALUES
(1, 'Kondwani Tshuma', 'KondwaniTshuma@gmail.com', 'Online', NULL, NULL, '2025-03-03', '08:00:00', 'Booked', '2025-02-28 12:21:17');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `picture` varchar(200) DEFAULT NULL,
  `surname` varchar(56) DEFAULT NULL,
  `phone` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author_name` varchar(255) DEFAULT NULL,
  `author_email` varchar(255) DEFAULT NULL,
  `author_picture` varchar(255) DEFAULT NULL,
  `blog_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `phone`) VALUES
(1, 'A', 'KondwaniTshuma@gmail.com', '01'),
(3, 'B', 'b@gmail.com', '02'),
(4, 'c', 'C@gmail.com', '03'),
(5, 'D', 'D@gmail.com', '04'),
(6, 'E', 'E@gmail.com', '05'),
(7, 'F', 'F@gmail.com', '06'),
(8, 'G', 'G@gmail.com', '06'),
(9, 'H', 'H@gmail.com', '07'),
(10, 'I', 'I@gmail.com', '09'),
(11, 'j', 'J@gmail.com', '10'),
(12, 'k`', 'K@gmail.com', '11'),
(13, 'L', 'L@Gmail.com', '12'),
(14, 'M', 'M@Gmail.com', '13'),
(15, 'N', 'N@Gmail.com', '14');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_content`
--

CREATE TABLE `homepage_content` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage_content`
--

INSERT INTO `homepage_content` (`id`, `title`, `description`, `image_path`, `created_at`) VALUES
(1, 'Structural Engineering Division', 'Our Structural Engineering division crafts resilient bridges and buildings using state-of-the-art analysis and materials: guaranteeing safety, compliance, and long-term performance.', 'uploads/1740666823_67c077c74eaaf.jpg', '2025-02-26 09:27:46'),
(4, 'Civil Engineering Division', 'Our Civil Engineering division transforms visions into functional infrastructure: managing everything from site development and earthworks to roads, drainage, and utilities; delivering projects on time, on budget, and to the highest standards.', 'uploads/1740668877_67c07fcd6441e.jpg', '2025-02-26 09:34:56'),
(6, 'Mechanical Engineering Division', 'Elevate your operations with the Mechanical Engineering Division’s bespoke systems; engineered for peak efficiency, reliability, and seamless integration across automotive, aerospace, energy, and manufacturing sectors.', 'uploads/pexels-pixabay-33192.jpg', '2025-02-27 15:29:58'),
(7, 'Electrical Engineering Division', 'Power your future with the Electrical Engineering Division’s innovative solutions; expertly designing and implementing power generation, transmission, and automation to ensure uninterrupted performance and scalable growth.', 'uploads/pexels-pixabay-236089.jpg', '2025-02-27 15:33:07');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `budget` decimal(15,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `client_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `budget`, `start_date`, `end_date`, `client_id`) VALUES
(1, 'Project 1', 12162162.00, '2024-01-01', '2024-12-31', 1),
(2, 'Project 2', 12162162.00, '2024-01-01', '2024-12-31', 3),
(3, 'Project 3', 12162162.00, '2024-01-01', '2024-12-31', 4),
(4, 'Project 4', 12162162.00, '2024-01-01', '2024-12-31', 5),
(5, 'Project 5', 12162162.00, '2024-01-01', '2024-12-31', 6),
(6, 'Project 6', 12162162.00, '2024-01-01', '2024-12-31', 7),
(7, 'Project 7', 12162162.00, '2024-01-01', '2024-12-31', 8),
(8, 'Project 8', 12162162.00, '2024-01-01', '2024-12-31', 9),
(9, 'Project 9', 12162162.00, '2024-01-01', '2024-12-31', 10),
(10, 'Project 10', 12162162.00, '2024-01-01', '2024-12-31', 11),
(11, 'Project 11', 12162162.00, '2024-01-01', '2024-12-31', 12),
(12, 'Project 12', 12162162.00, '2024-01-01', '2024-12-31', 13),
(13, 'Project 13', 12162162.00, '2024-01-01', '2024-12-31', 14),
(14, 'Project 14', 12162162.00, '2024-01-01', '2024-12-31', 15),
(15, 'Project 15', 12162162.00, '2024-01-01', '2024-12-31', 1),
(16, 'Project 16', 12162162.00, '2024-01-01', '2024-12-31', 3),
(17, 'Project 17', 12162162.00, '2024-01-01', '2024-12-31', 4),
(18, 'Project 18', 12162162.00, '2024-01-01', '2024-12-31', 5),
(19, 'Project 19', 12162162.00, '2024-01-01', '2024-12-31', 6),
(20, 'Project 20', 12162162.00, '2024-01-01', '2024-12-31', 7),
(21, 'Project 21', 12162162.00, '2024-01-01', '2024-12-31', 8),
(22, 'Project 22', 12162162.00, '2024-01-01', '2024-12-31', 9),
(23, 'Project 23', 12162162.00, '2024-01-01', '2024-12-31', 10),
(24, 'Project 24', 12162162.00, '2024-01-01', '2024-12-31', 11),
(25, 'Project 25', 12162162.00, '2024-01-01', '2024-12-31', 12),
(26, 'Project 26', 12162162.00, '2024-01-01', '2024-12-31', 13),
(27, 'Project 27', 12162162.00, '2024-01-01', '2024-12-31', 14),
(28, 'Project 28', 12162162.00, '2024-01-01', '2024-12-31', 15),
(29, 'Project 29', 12162162.00, '2024-01-01', '2024-12-31', 1),
(30, 'Project 30', 12162162.00, '2024-01-01', '2024-12-31', 3),
(31, 'Project 31', 12162162.00, '2024-01-01', '2024-12-31', 4),
(32, 'Project 32', 12162163.00, '2024-01-01', '2024-12-31', 5),
(33, 'Project 33', 12162163.00, '2024-01-01', '2024-12-31', 6),
(34, 'Project 34', 12162163.00, '2024-01-01', '2024-12-31', 7),
(35, 'Project 35', 12162163.00, '2024-01-01', '2024-12-31', 8),
(36, 'Project 36', 12162163.00, '2024-01-01', '2024-12-31', 9),
(37, 'Project 37', 12162163.00, '2024-01-01', '2024-12-31', 10);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `rating`, `review`, `created_at`) VALUES
(1, 'Kondwani Tshuma', 'KondwaniTshuma@gmail.com', 10, 'Informative  consultation.', '2025-02-07 09:25:22');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `parent_service_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `additional_image1` varchar(255) DEFAULT NULL,
  `additional_image2` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `parent_service_id`, `service_name`, `description`, `image`, `additional_image1`, `additional_image2`, `created_at`, `updated_at`) VALUES
(1, 1, 'Feasibility Studies', 'This involves assessing the technical, financial, and operational viability of a project before execution. Engineers analyse costs, risks, and potential challenges to determine project feasibility', 'pexels-ekaterina-bolovtsova-6077797.jpg', 'pexels-thirdman-8470829.jpg', '', '2025-02-28 09:49:42', '2025-02-28 10:13:19'),
(2, 1, 'Concept Development ', 'Engineers define project objectives, scope, and initial design ideas to align with client needs and industry standards. This phase ensures innovative and efficient solutions before detailed design begins.', 'pexels-yaroslav-shuraev-6281167.jpg', 'pexels-pavel-danilyuk-8000617.jpg', '', '2025-02-28 10:38:09', '2025-02-28 10:38:09'),
(3, 1, 'Value Engineering ', 'A systematic approach to optimizing project costs without compromising quality and performance. Engineers analyse alternative materials, methods, and designs to improve efficiency and reduce expenses.', 'pexels-edge-training-521332405-17668871.jpg', 'pexels-phasha-360-1053446-5063497 (1).jpg', '', '2025-02-28 10:51:32', '2025-02-28 10:51:32'),
(4, 1, 'Engineering Design', 'This phase involves detailed technical drawings, calculations, and specifications for all project components. It ensures compliance with industry standards, safety regulations, and operational requirements.', 'pexels-themob000-30869731.jpg', 'pexels-googledeepmind-18069814.jpg', '', '2025-02-28 10:59:11', '2025-02-28 10:59:11'),
(5, 1, 'Project Life Cycle', 'Engineers oversee all phases, from initiation and planning to execution, monitoring, and closure. This ensures seamless project progression, timely completion, and adherence to budget and quality standards.', 'pexels-cottonbro-6804093.jpg', 'pexels-pixabay-372787.jpg', '', '2025-02-28 11:10:21', '2025-02-28 11:10:21'),
(6, 1, 'Equipment Installation ', 'Supervision and execution of the proper assembly, positioning, and integration of machinery and systems. Engineers ensure correct alignment, connections, and operational readiness.', 'IMG_1011.jpg', 'IMG_0999.JPG', '', '2025-02-28 11:16:46', '2025-02-28 11:16:46'),
(7, 1, 'Testing and Commissioning ', 'A critical phase where installed systems are tested for functionality, performance, and safety before full operation. Engineers verify compliance, troubleshoot issues, and fine-tune the system for optimal performance.', 'IMG_0294.jpg', 'pexels-the-ahnafpiash-5806812.jpg', '', '2025-02-28 11:22:36', '2025-02-28 11:22:36'),
(8, 1, 'Maintenance Planning - Life Cycle ', 'Engineers develop maintenance strategies to extend equipment lifespan, reduce downtime, and ensure continuous efficiency. This includes preventive, predictive, and corrective maintenance programs.', 'IMG_20241121_121326.jpg', 'pexels-suntorn-somtong-386224-1029243.jpg', '', '2025-02-28 11:44:43', '2025-02-28 11:44:43'),
(9, 2, 'Heavy Mobile Fleet Modelling', 'This service focuses on simulating and analysing the performance of large mobile fleets to optimize their operation and maintenance strategies. It helps businesses understand fleet behaviour and predict future needs to enhance decision-making.', 'pexels-rezwan-1145465.jpg', 'pexels-ywanphoto-188679 (1).jpg', '', '2025-02-28 13:02:41', '2025-03-01 12:27:18'),
(10, 2, 'Procurement', 'This service involves sourcing and acquiring the necessary equipment, vehicles, or parts for mobile fleets, ensuring that the right assets are obtained at the best cost and quality. It supports businesses in building and maintaining efficient fleets.', 'pexels-lumierestudiomx-4116203 (1).jpg', 'pexels-monomotte-30846344.jpg', '', '2025-03-01 11:49:42', '2025-03-01 11:49:42'),
(11, 2, 'Life Cycle Costing', 'Life cycle costing analyses the total cost of owning and operating a fleet over its entire lifespan, including purchase, maintenance, fuel, and disposal costs. It helps businesses make informed decisions to minimize long-term expenses.', 'DALL·E 2025-03-01 14.13.19 - A comparative scenario-based infographic illustrating Life Cycle Costing (LCC). The image is divided into two parts_ one side represents a low initial.webp', 'DALL·E 2025-03-01 13.52.54 - A visually engaging infographic illustrating the process of Life Cycle Costing (LCC). The image should include key stages_ acquisition, operation, mai.webp', '', '2025-03-01 12:15:59', '2025-03-01 12:15:59'),
(12, 2, 'Maintenance Planning', 'This service includes the development of structured schedules and strategies for maintaining fleet vehicles to reduce downtime, optimize performance, and extend asset life. It ensures timely interventions based on usage and condition.', 'pexels-pixabay-273167.jpg', 'pexels-pixabay-273167.jpg', '', '2025-03-01 12:38:38', '2025-03-01 12:38:38'),
(13, 2, 'Operational Optimization', 'Operational optimization involves refining fleet operations to maximize productivity, minimize downtime, and ensure cost-effective use of resources. It enhances overall fleet performance by improving processes and resource allocation.', 'pexels-ibrahimboran-3582392.jpg', 'pexels-trupert-25559749.jpg', '', '2025-03-01 12:45:15', '2025-03-01 13:49:45'),
(14, 2, 'Reliability Centred Maintenance', 'This service focuses on designing maintenance plans based on the reliability and criticality of fleet assets, ensuring that each vehicle or equipment is maintained in a way that maximizes its uptime and performance. It prioritizes preventative maintenance to avoid costly failures.', 'pexels-goumbik-577210.jpg', 'pexels-energepic-com-27411-175039.jpg', '', '2025-03-01 13:58:14', '2025-03-01 14:16:28'),
(15, 2, 'Cost and Operational Management', 'This service focuses on controlling and optimizing the expenses associated with fleet operations, including fuel, maintenance, and staffing. It ensures that fleet management stays within budget while maintaining high operational efficiency.', 'pexels-tima-miroshnichenko-6694952.jpg', 'pexels-tima-miroshnichenko-6694952.jpg', '', '2025-03-01 14:06:06', '2025-03-01 14:06:06'),
(16, 2, 'Data Management', 'Data management involves collecting, organizing, and analysing data from fleet operations to make informed decisions. It enhances reporting, monitoring, and tracking fleet performance, helping businesses make data-driven improvements.', 'pexels-pavel-danilyuk-7658191.jpg', 'pexels-pavel-danilyuk-7658191.jpg', '', '2025-03-01 14:21:11', '2025-03-01 14:21:11'),
(17, 3, 'Process Plant Design', 'Our process plant design service delivers innovative and efficient layouts that integrate advanced technologies with industry best practices. We focus on optimizing process flows while ensuring compliance with stringent safety and quality standards.', 'pexels-cristian-rojas-8853500.jpg', 'pexels-tima-miroshnichenko-5846251.jpg', '', '2025-03-01 14:40:07', '2025-03-01 14:40:07'),
(18, 3, 'Equipment Specifications', 'Our equipment specifications are meticulously defined to meet precise operational requirements and performance benchmarks. This detailed approach ensures that every component seamlessly integrates with your overall system design and quality expectations.', 'pexels-ivan-samkov-4458197.jpg', 'pexels-acecranesindia-29470003.jpg', '', '2025-03-01 14:50:02', '2025-03-01 14:50:02'),
(19, 3, 'Equipment Installation', 'Our equipment installation service is carried out by skilled professionals who ensure that every piece of machinery is correctly set up and fully operational. We emphasize precision and adherence to safety protocols to minimize downtime and enhance long-term reliability.', 'IMG_20180713_132723.jpg', 'pexels-pixabay-266583.jpg', '', '2025-03-01 14:58:15', '2025-03-01 15:25:04'),
(20, 3, 'Plant Inspection and Reporting', 'We perform comprehensive plant inspections to identify potential issues and inefficiencies within your operational systems. Detailed reports are then provided, offering actionable insights and recommendations to maintain compliance and optimize performance.', 'IMG_0999.JPG', 'pexels-daniel-andraski-197681005-13065692.jpg', '', '2025-03-01 15:06:09', '2025-03-01 15:06:09'),
(21, 3, 'Structural Integrity Assessment', 'Our structural integrity assessments evaluate the strength and durability of plant infrastructures under various operational conditions. Using advanced diagnostic techniques, we pinpoint potential vulnerabilities to ensure the long-term safety and stability of your facility.', 'IMG_20201002_120314.jpg', 'IMG_20201002_120314.jpg', '', '2025-03-01 15:09:33', '2025-03-01 15:09:33'),
(22, 3, 'Equipment Performance Testing', 'We conduct rigorous equipment performance testing to measure efficiency and reliability under both simulated and real-world conditions. This process helps identify areas for improvement, ensuring that all machinery performs at its peak while meeting safety standards.', 'pexels-it-services-eu-9278798-7639432.jpg', 'pexels-it-services-eu-9278798-7639432.jpg', '', '2025-03-01 15:18:35', '2025-03-01 15:18:35'),
(24, 3, 'Condition Monitoring', 'Our condition monitoring service employs real-time data analysis and advanced sensors to continuously assess the health of critical equipment. This proactive strategy facilitates timely maintenance, reducing the risk of unexpected failures and operational interruptions.', 'IMG_20200715_103640.jpg', 'pexels-mikhail-nilov-8943269.jpg', '', '2025-03-01 15:23:04', '2025-03-01 15:23:04'),
(25, 3, 'Energy Assessment and Improvement', 'We offer energy assessment and improvement services that analyze your facility\'s energy consumption patterns to identify inefficiencies. By implementing targeted upgrades and leveraging innovative technologies, we help reduce costs, enhance energy efficiency, and promote sustainability.', 'pexels-castorlystock-4276158.jpg', 'pexels-pixabay-269318.jpg', '', '2025-03-01 15:29:55', '2025-03-01 15:29:55'),
(26, 4, 'Project Life Cycle Management', 'This service oversees the project from inception to completion, ensuring that each phase is well-coordinated and aligned with strategic objectives. It integrates planning, execution, monitoring, and closure to optimize performance and deliver successful outcomes.', 'pexels-tima-miroshnichenko-6615086.jpg', 'pexels-tima-miroshnichenko-6615294.jpg', '', '2025-03-01 15:56:48', '2025-03-01 15:56:48'),
(27, 4, 'Construction Management', 'This service involves managing the entire construction process, ensuring that projects are executed in line with technical specifications, timelines, and budgets. It provides effective coordination among contractors, suppliers, and stakeholders to deliver high-quality construction results.', 'pexels-pavel-danilyuk-7937315.jpg', 'pexels-davidmcbee-392031.jpg', '', '2025-03-02 08:27:10', '2025-03-02 08:27:10'),
(28, 4, 'Planning and Scheduling', 'This service focuses on creating detailed timelines and allocating resources efficiently to ensure smooth project execution. It identifies critical tasks, dependencies, and milestones to proactively manage potential delays and optimize project flow.', 'pexels-ekaterina-bolovtsova-6193318.jpg', 'pexels-jessbaileydesign-768473.jpg', '', '2025-03-02 08:30:21', '2025-03-02 08:30:21'),
(29, 4, 'Project Cost Engineering', 'This service entails estimating, controlling, and managing the costs associated with a project throughout its lifecycle. It employs analytical and budgeting techniques to ensure financial feasibility and cost-effective delivery while maximizing project value.', 'pexels-rufaro-15049135.jpg', 'pexels-leeloothefirst-8970682.jpg', '', '2025-03-02 08:35:18', '2025-03-02 08:35:18'),
(30, 4, 'Basis of Engineering Design', 'This service establishes the fundamental design criteria and technical standards for a project, ensuring compliance with industry regulations and performance expectations. It forms the foundation for all subsequent engineering and construction activities by providing clear, detailed design parameters.', 'pexels-tima-miroshnichenko-6614747.jpg', 'pexels-pavel-danilyuk-7937323.jpg', '', '2025-03-02 08:45:48', '2025-03-02 08:45:48'),
(31, 4, 'Construction Studies', 'This service evaluates design plans for practicality and ease of construction, identifying potential challenges before the project commences. It bridges the gap between design and construction, leading to improvements in efficiency, safety, and cost-effectiveness.', 'pexels-ekaterina-bolovtsova-7307673.jpg', 'pexels-eva-bronzini-6944702.jpg', '', '2025-03-02 08:49:48', '2025-03-02 08:49:48'),
(32, 4, 'Required Operational Capacity Specifications', 'This service defines the performance and capacity criteria that the final project must achieve to meet operational demands. It sets clear benchmarks for functionality, scalability, and efficiency, ensuring that the completed project performs as intended in its operational phase.', 'pexels-pixabay-159298.jpg', 'pexels-digitalbuggu-171198.jpg', '', '2025-03-02 09:23:13', '2025-03-02 09:23:13'),
(33, 5, 'Asset Management Engineers', 'Asset Management Engineers oversee the lifecycle and performance of critical engineering assets, ensuring optimal reliability and efficiency. They plan, monitor, and implement maintenance strategies to maximize the operational lifespan and cost-effectiveness of equipment.', 'IMG_20200715_103640.jpg', 'pexels-howard-senton-2148272793-30944328.jpg', '', '2025-03-02 09:38:22', '2025-03-02 10:05:41'),
(34, 5, 'Artisans / Technicians', 'Artisans and Technicians provide hands-on expertise, executing repairs, installations, and routine maintenance essential for the seamless operation of engineering systems. Their technical skills ensure that machinery and infrastructure function safely and efficiently.', 'pexels-pixabay-73833.jpg', 'pexels-felipe-silva-1458994757-30928414.jpg', '', '2025-03-02 09:42:20', '2025-03-02 09:57:00'),
(35, 5, 'Operators (Fixed Plant)', 'Operators working at fixed plants manage the continuous operation of stationary facilities, ensuring all systems run smoothly and safely. They perform regular monitoring, routine checks, and troubleshooting to maintain optimal production and operational integrity.', 'pexels-pixabay-459728.jpg', 'pexels-pixabay-208661.jpg', '', '2025-03-02 09:45:09', '2025-03-02 09:45:09'),
(36, 5, 'Operators (Movable Plant)', 'Operators of mobile plants handle mobile equipment, ensuring that machinery designed for transportable applications runs effectively under varying conditions. They are responsible for the safe operation, maintenance, and relocation of machinery to meet dynamic on-site requirements.', 'pexels-tomfisk-2101135.jpg', 'pexels-apasaric-1238864.jpg', '', '2025-03-02 09:49:15', '2025-03-02 09:49:15'),
(37, 5, 'Engineering Support Services', 'Engineering Support Services provide the essential technical, administrative, and logistical assistance required to keep engineering projects on track. They bridge the gap between field operations and management, ensuring resources are effectively coordinated and that projects proceed smoothly.', 'pexels-mikebirdy-190574 (1).jpg', 'pexels-asphotograpy-224924.jpg', '', '2025-03-02 09:52:38', '2025-03-02 09:52:38'),
(38, 6, 'Mechanical Engineer', 'Mechanical Engineers offer consulting services in the design, analysis, and optimization of machinery and mechanical systems. They leverage principles from thermodynamics, fluid dynamics, and material science to ensure efficient, reliable, and innovative solutions.', 'pexels-pixabay-46224.jpg', 'pexels-markusspiske-2027045.jpg', '', '2025-03-02 10:23:29', '2025-03-02 10:23:29'),
(39, 6, 'Electrical Engineers', 'Electrical Engineers provide expert advice on designing, installing, and maintaining electrical systems for various applications. They ensure safe, efficient energy distribution and robust circuitry by applying advanced concepts in electromagnetism and control systems.', 'pexels-pixabay-163100.jpg', 'pexels-pixabay-159201.jpg', '', '2025-03-02 10:26:47', '2025-03-02 10:26:47'),
(40, 6, 'Civil Engineers', 'Civil Engineers deliver consulting services for planning, designing, and overseeing the construction and maintenance of infrastructure projects. Their expertise ensures that roads, bridges, and water systems are safe, sustainable, and resilient to environmental challenges.', 'pexels-pixabay-271667.jpg', 'pexels-life-of-pix-2489.jpg', '', '2025-03-02 10:35:28', '2025-03-02 10:35:28'),
(41, 6, 'Structural Engineers', 'Structural Engineers focus on analysing and designing the load-bearing frameworks of buildings and infrastructure. Their consulting services ensure that structures meet safety standards and withstand environmental stresses through detailed material analysis and rigorous testing.', 'IMG_5656.jpg', 'pexels-wolfgang-weiser-467045605-30917841.jpg', '', '2025-03-02 10:46:51', '2025-03-02 10:46:51'),
(42, 6, 'Fire Protection Systems', 'Consultants in Fire Protection Systems design and evaluate safety measures to mitigate fire risks in buildings and industrial settings. They integrate advanced detection, suppression, and evacuation strategies, ensuring compliance with safety regulations and protecting assets and lives.', 'pexels-robertkso-14824431.jpg', 'pexels-srattha-nualsate-2695613-13060858.jpg', '', '2025-03-02 10:49:22', '2025-03-02 10:49:22'),
(43, 6, 'Metallurgical Engineering', 'Metallurgical Engineering consultants provide expertise in the behaviour and processing of metals and alloys for industrial applications. They help optimize material performance through advanced techniques in heat treatment, quality control, and failure analysis, ensuring cost-effective and durable solutions.', 'pexels-tima-miroshnichenko-6263103.jpg', 'pexels-tima-miroshnichenko-5845906.jpg', '', '2025-03-02 10:51:23', '2025-03-02 10:51:23'),
(44, 6, 'Business Improvement', 'Business Improvement consultants focus on enhancing operational efficiency, process optimization, and overall project performance within engineering firms. They use data-driven strategies to streamline workflows, reduce costs, and implement innovative practices that drive long-term growth and profitability.', 'pexels-weekendplayer-187041.jpg', 'pexels-serpstat-177219-572056.jpg', '', '2025-03-02 10:53:44', '2025-03-02 10:53:44');

-- --------------------------------------------------------

--
-- Table structure for table `slots`
--

CREATE TABLE `slots` (
  `id` int(11) NOT NULL,
  `slot_date` date NOT NULL,
  `slot_time` time NOT NULL,
  `status` enum('Available','Booked','Busy') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slots`
--

INSERT INTO `slots` (`id`, `slot_date`, `slot_time`, `status`) VALUES
(4, '2025-03-02', '08:00:00', 'Available'),
(5, '2025-03-02', '12:00:00', 'Available'),
(6, '2025-03-02', '15:00:00', 'Available'),
(7, '2025-03-03', '08:00:00', 'Available'),
(8, '2025-03-03', '12:00:00', 'Available'),
(9, '2025-03-03', '15:00:00', 'Available'),
(10, '2025-03-04', '08:00:00', 'Available'),
(11, '2025-03-04', '12:00:00', 'Available'),
(12, '2025-03-04', '15:00:00', 'Available'),
(13, '2025-03-05', '08:00:00', 'Available'),
(14, '2025-03-05', '12:00:00', 'Available'),
(15, '2025-03-05', '15:00:00', 'Available'),
(16, '2025-03-06', '08:00:00', 'Available'),
(17, '2025-03-06', '12:00:00', 'Available'),
(18, '2025-03-06', '15:00:00', 'Available'),
(19, '2025-03-07', '08:00:00', 'Available'),
(20, '2025-03-07', '12:00:00', 'Available'),
(21, '2025-03-07', '15:00:00', 'Available'),
(22, '2025-03-09', '08:00:00', 'Available'),
(23, '2025-03-09', '12:00:00', 'Available'),
(24, '2025-03-09', '15:00:00', 'Available'),
(25, '2025-03-10', '08:00:00', 'Available'),
(26, '2025-03-10', '12:00:00', 'Available'),
(27, '2025-03-10', '15:00:00', 'Available'),
(28, '2025-03-11', '08:00:00', 'Available'),
(29, '2025-03-11', '12:00:00', 'Available'),
(30, '2025-03-11', '15:00:00', 'Available'),
(31, '2025-03-12', '08:00:00', 'Available'),
(32, '2025-03-12', '12:00:00', 'Available'),
(33, '2025-03-12', '15:00:00', 'Available'),
(34, '2025-03-13', '08:00:00', 'Available'),
(35, '2025-03-13', '12:00:00', 'Available'),
(36, '2025-03-13', '15:00:00', 'Available'),
(37, '2025-03-14', '08:00:00', 'Available'),
(38, '2025-03-14', '12:00:00', 'Available'),
(39, '2025-03-14', '15:00:00', 'Available'),
(40, '2025-03-16', '08:00:00', 'Available'),
(41, '2025-03-16', '12:00:00', 'Available'),
(42, '2025-03-16', '15:00:00', 'Available'),
(43, '2025-03-17', '08:00:00', 'Available'),
(44, '2025-03-17', '12:00:00', 'Available'),
(45, '2025-03-17', '15:00:00', 'Available'),
(46, '2025-03-18', '08:00:00', 'Available'),
(47, '2025-03-18', '12:00:00', 'Available'),
(48, '2025-03-18', '15:00:00', 'Available'),
(49, '2025-03-19', '08:00:00', 'Available'),
(50, '2025-03-19', '12:00:00', 'Available'),
(51, '2025-03-19', '15:00:00', 'Available'),
(52, '2025-03-20', '08:00:00', 'Available'),
(53, '2025-03-20', '12:00:00', 'Available'),
(54, '2025-03-20', '15:00:00', 'Available'),
(55, '2025-03-21', '08:00:00', 'Available'),
(56, '2025-03-21', '12:00:00', 'Available'),
(57, '2025-03-21', '15:00:00', 'Available'),
(58, '2025-03-23', '08:00:00', 'Available'),
(59, '2025-03-23', '12:00:00', 'Available'),
(60, '2025-03-23', '15:00:00', 'Available'),
(61, '2025-03-24', '08:00:00', 'Available'),
(62, '2025-03-24', '12:00:00', 'Available'),
(63, '2025-03-24', '15:00:00', 'Available'),
(64, '2025-03-25', '08:00:00', 'Available'),
(65, '2025-03-25', '12:00:00', 'Available'),
(66, '2025-03-25', '15:00:00', 'Available'),
(67, '2025-03-26', '08:00:00', 'Available'),
(68, '2025-03-26', '12:00:00', 'Available'),
(69, '2025-03-26', '15:00:00', 'Available'),
(70, '2025-03-27', '08:00:00', 'Available'),
(71, '2025-03-27', '12:00:00', 'Available'),
(72, '2025-03-27', '15:00:00', 'Available'),
(73, '2025-03-28', '08:00:00', 'Available'),
(74, '2025-03-28', '12:00:00', 'Available'),
(75, '2025-03-28', '15:00:00', 'Available'),
(76, '2025-03-30', '08:00:00', 'Available'),
(77, '2025-03-30', '12:00:00', 'Available'),
(78, '2025-03-30', '15:00:00', 'Available'),
(79, '2025-03-31', '08:00:00', 'Available'),
(80, '2025-03-31', '12:00:00', 'Available'),
(81, '2025-03-31', '15:00:00', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `subscribed_at`) VALUES
(1, 'KondwaniTshuma@gmail.com', '2025-02-28 12:35:47');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `admin_schedule`
--
ALTER TABLE `admin_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `homepage_content`
--
ALTER TABLE `homepage_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_service_id` (`parent_service_id`);

--
-- Indexes for table `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_schedule`
--
ALTER TABLE `admin_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
