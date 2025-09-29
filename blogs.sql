-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2024 at 01:46 PM
-- Server version: 8.0.34
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blogs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminId` int NOT NULL,
  `username` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contactNumber` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminId`, `username`, `password`, `email`, `contactNumber`) VALUES
(1, 'admin123', '$2y$10$vnywiltQrlHrCdDHFZp.su8fLBOxG2jCpojOpjz2NE8YNDWiTIPCW', 'admin123@gmail.com', 123);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int NOT NULL,
  `post_id` int NOT NULL,
  `userID` int NOT NULL,
  `name` varchar(300) NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `post_id`, `userID`, `name`, `comment`) VALUES
(3, 4, 8, 'test', 'This information nicely captures the diverse and dynamic journey of an IT student, balancing technical learning, hands-on experience, and adaptation to the evolving tech landscape.'),
(4, 4, 10, 'Lester', 'Hello, the content is nice! I want to see more of this type of content!'),
(5, 17, 10, 'Lester', 'Quantum Computing is really interesting!'),
(6, 4, 10, 'Lester', 'Creative!'),
(7, 4, 16, 'MarkLester', 'This is a good content!');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `like_id` int NOT NULL,
  `post_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`like_id`, `post_id`, `user_id`) VALUES
(329, 17, 10),
(334, 4, 10),
(335, 18, 10),
(336, 4, 8),
(337, 4, 11),
(338, 4, 16),
(339, 4, 17),
(340, 17, 17),
(341, 4, 18);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `author` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `title`, `content`, `author`, `date`, `category`, `image`) VALUES
(4, '<p><strong>Life of an IT Student</strong></p>', '<p>The life of an IT student is a dynamic journey characterized by technical learning, problem-solving, and constant adaptation. Engaging in diverse disciplines such as programming, networking, and cybersecurity, students immerse themselves in a world of coding challenges and practical projects. Hands-on experience through internships and competitions sharpens their skills while staying updated with evolving technologies remains a priority. Collaboration within teams fosters effective communication skills, essential for future professional endeavors. Balancing coursework, projects, and personal life requires adept time management. Building a professional network through tech events and online communities enhances career prospects in a field offering diverse paths like software development and cybersecurity. Overall, the life of an IT student is defined by a passion for innovation and a commitment to mastering the ever-changing landscape of technology.</p>', 'Mark Lester', '2024-05-16', 'Informative', 'IT.png'),
(17, '<h3><strong>The Rise of Quantum Computing: Revolutionizing Technology</strong></h3>', '<p>Quantum computing has the potential to revolutionize technology by solving complex problems that traditional computers cannot handle. These powerful machines use quantum mechanics principles to perform computations at unprecedented speeds. Quantum computing has the potential to transform a variety of industries, including drug discovery and cryptography. As tech titans and startups compete to create the first fully functional quantum computer, the implications for science, business, and everyday life are profound. This article looks at the current state of quantum computing, its potential applications, and the challenges that lie ahead.</p>', 'Richard Miguel', '2024-01-05', 'Technology', 'Quantum Computing_1.png'),
(18, '<h3><strong>5G Technology: Connecting the World at Lightning Speed</strong></h3>', '<p>The introduction of 5G technology ushers in a new era of connectivity, with faster speeds, lower latency, and increased capacity over previous mobile networks. This advancement is expected to transform industries such as healthcare, automotive, and entertainment by enabling innovations such as remote surgery, self-driving vehicles, and immersive virtual reality experiences. This article delves into the technical aspects of 5G, its potential benefits, and the challenges of global adoption. We also address concerns about health and privacy, providing a balanced perspective on this transformative technology.</p>', 'Daniel Ciriaco', '2024-04-29', 'Technology', '5G.png'),
(19, '<h3><strong>Cybersecurity in the Digital Age: Protecting Data in an Interconnected World</strong></h3>', '<p>With the growing reliance on digital technologies, cybersecurity has become a top priority for individuals, businesses, and governments. Cyber threats are evolving, becoming more sophisticated and harmful. This article looks at the latest cybersecurity trends, such as advanced threat detection, AI-powered security solutions, and the value of a proactive security posture. We look at real-world examples of cyberattacks, the consequences of data breaches, and the safeguards being implemented to protect sensitive information. Understanding the changing nature of cyber threats and how to combat them is critical for navigating the digital age safely.</p>', 'Gilbert Mactal', '2024-04-23', 'CyberSecurity', 'CyberSecurity.png'),
(21, '<h3><strong>Smart Cities: Technology\'s Role in Urban Transformation</strong></h3>', '<p>The concept of smart cities is becoming a reality as cities integrate advanced technologies to improve infrastructure, improve public services, and promote long-term growth. Smart cities use IoT, AI, and big data to optimize traffic management, reduce energy consumption, and improve residents\' quality of life. This article looks at the innovative solutions that are being implemented in cities around the world, as well as the benefits and challenges they face, such as cybersecurity and data privacy concerns. Learn how technology is transforming the urban landscape for a smarter, more efficient future.</p>', 'Aaron Ristan', '2024-05-02', 'Technology', 'techcities.png'),
(22, '<h3><strong>Blockchain Beyond Bitcoin: Decentralizing the Future</strong></h3>', '<p>While Bitcoin brought blockchain technology to the forefront, its potential extends far beyond cryptocurrencies. Blockchain offers a decentralized, secure method for recording transactions, which can transform industries such as finance, supply chain management, and healthcare. This article investigates how blockchain is being utilized to enhance transparency, reduce fraud, and improve efficiency in various sectors. We explore real-world applications, from digital identities to smart contracts, and discuss the future prospects and regulatory hurdles of this groundbreaking technology.</p>', 'Alfred', '2024-01-05', 'Cryptocurrency', 'bitcoin.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userID` int NOT NULL,
  `name` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userID`, `name`, `email`, `username`, `password`) VALUES
(8, 'Testing Testing', 'test@gmail.com', 'test', '$2y$10$SPxdO6g1hnJH8QflddEzi.cLeF6tDiTTi4twXhlUf/5LQ.edtP6lG'),
(10, 'Mark Lester', 'ml@gmail.com', 'Lester', '$2y$10$6Hx7uOICrnZk7IKC2exuBukzvqGHftMNHtTcmGaExD7PHij9UbE3y'),
(18, 'Mark Lester Guevarra ', 'marklester@gmail.com', 'LesterMark', '$2y$10$PyLo9uXHDQKD3AA014hWkObR7.Pzbb6zDE6lu6HgUAbdWluQ2dWEy');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminId`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`like_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `like_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=342;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
