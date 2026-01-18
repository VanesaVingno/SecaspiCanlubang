-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 09:13 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `secaspi`
--

-- --------------------------------------------------------

--
-- Table structure for table `addtocart`
--

CREATE TABLE `addtocart` (
  `cartId` int(10) NOT NULL,
  `userId` int(10) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `productName` varchar(255) NOT NULL,
  `productColor` varchar(255) NOT NULL,
  `productQuantity` varchar(255) NOT NULL,
  `dateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  `productPrice` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addtocart`
--

INSERT INTO `addtocart` (`cartId`, `userId`, `firstName`, `lastName`, `productName`, `productColor`, `productQuantity`, `dateAdded`, `productPrice`) VALUES
(1, 7, 'Abigail', 'Compesino', 'SECASPI Caps', 'hat1.jpg', '1', '2024-05-20 01:00:25', 0),
(2, 7, 'Abigail', 'Compesino', 'Tote Bag', 'bag1.jpg', '1', '2024-05-20 01:02:18', 0),
(3, 7, 'Abigail', 'Compesino', 'SECASPI Caps', 'hat2.jpg', '1', '2024-05-20 01:02:38', 0),
(4, 7, 'Abigail', 'Compesino', 'Tote Bag', 'bag1.jpg', '1', '2024-05-20 01:05:41', 0),
(6, 7, 'Abigail', 'Compesino', 'SECASPI Caps', 'hat3.jpg', '1', '2024-05-20 01:07:43', 350),
(7, 7, 'Abigail', 'Compesino', 'Tote Bag', 'bag1.jpg', '4', '2024-05-20 03:11:50', 100),
(8, 7, 'Abigail', 'Compesino', 'Tote Bag', 'bag1.jpg', '1', '2024-05-20 03:34:52', 100),
(9, 9, 'Alexa Kaye', 'Compesino', 'SECASPI Caps', 'hat1.jpg', '1', '2024-05-20 03:41:32', 350),
(10, 7, 'Vanesa', 'Vingno', 'SECASPI Caps', 'hat3.jpg', '1', '2025-07-28 19:41:42', 350),
(11, 7, 'Vanesa', 'Vingno', 'SECASPI Caps', 'hat3.jpg', '4', '2025-07-28 19:54:10', 350);

-- --------------------------------------------------------

--
-- Table structure for table `adoption`
--

CREATE TABLE `adoption` (
  `adoptionId` int(11) NOT NULL,
  `animalName` varchar(255) NOT NULL,
  `applicationDate` date NOT NULL,
  `name` varchar(255) NOT NULL,
  `age` int(10) NOT NULL,
  `emailAddress` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `contactNo` varchar(255) NOT NULL,
  `profession` varchar(255) NOT NULL,
  `fbName` varchar(255) NOT NULL,
  `fbLink` varchar(255) NOT NULL,
  `data1` varchar(255) NOT NULL,
  `data2` varchar(255) NOT NULL,
  `data3` varchar(255) NOT NULL,
  `data4` varchar(255) NOT NULL,
  `data5` varchar(255) NOT NULL,
  `data6` varchar(255) NOT NULL,
  `data7` varchar(255) NOT NULL,
  `data8` varchar(255) NOT NULL,
  `data9` varchar(255) NOT NULL,
  `data10` varchar(255) NOT NULL,
  `data11` varchar(255) NOT NULL,
  `data12` varchar(255) NOT NULL,
  `data13` varchar(255) NOT NULL,
  `data14` varchar(255) NOT NULL,
  `data15` varchar(255) NOT NULL,
  `data16` varchar(255) NOT NULL,
  `data17` varchar(255) NOT NULL,
  `data18` varchar(255) NOT NULL,
  `data19` varchar(255) NOT NULL,
  `data20` varchar(255) NOT NULL,
  `data21` varchar(255) NOT NULL,
  `data22` varchar(255) NOT NULL,
  `data23` varchar(255) NOT NULL,
  `data24` varchar(255) NOT NULL,
  `data25` varchar(255) NOT NULL,
  `data26` varchar(255) NOT NULL,
  `data27` varchar(255) NOT NULL,
  `data28` varchar(255) NOT NULL,
  `data29` varchar(255) NOT NULL,
  `data30` varchar(255) NOT NULL,
  `data31` varchar(255) NOT NULL,
  `checkbox` varchar(255) NOT NULL DEFAULT '',
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption`
--

INSERT INTO `adoption` (`adoptionId`, `animalName`, `applicationDate`, `name`, `age`, `emailAddress`, `location`, `contactNo`, `profession`, `fbName`, `fbLink`, `data1`, `data2`, `data3`, `data4`, `data5`, `data6`, `data7`, `data8`, `data9`, `data10`, `data11`, `data12`, `data13`, `data14`, `data15`, `data16`, `data17`, `data18`, `data19`, `data20`, `data21`, `data22`, `data23`, `data24`, `data25`, `data26`, `data27`, `data28`, `data29`, `data30`, `data31`, `checkbox`, `status`) VALUES
(1, '', '2024-05-18', '', 12, 'hanabi@gmail.com', 'Batangas', '123', '1dsfdsf', 'fdfds', 'dfdsfsdf', 'dfdsf', 'No', 'dfdsf', 'No', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsdf', 'dfdf', 'dfdsf', 'dff', 'dfdsf', 'dfsdf', 'dfdf', 'dff', 'dfsdf', 'dfsdf', 'dfsf', 'dfsdf', 'dfsdf', 'dfsd', 'dfsdf', 'dfsdf', 'dfdsf', 'dfsf', 'dfsdf', 'dfsdf', 'on', ''),
(2, '', '2024-05-18', '', 12, 'hanabi@gmail.com', 'Batangas', '123', '1dsfdsf', 'fdfds', 'dfdsfsdf', 'dfdsf', 'No', 'dfdsf', 'No', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsf', 'dfsdf', 'dfdf', 'dfdsf', 'dff', 'dfdsf', 'dfsdf', 'dfdf', 'dff', 'dfsdf', 'dfsdf', 'dfsf', 'dfsdf', 'dfsdf', 'dfsd', 'dfsdf', 'dfsdf', 'dfdsf', 'dfsf', 'dfsdf', 'dfsdf', 'on', ''),
(3, '', '2024-05-18', '', 21, 'abigailedillo2002@gmail.com', 'Batangas', '09471264939', 'Student', 'Abigail Compesino Edillo', 'none', 'dfdsf', 'Yes', '2024-05-18', '3', '16b78b28-7067-4d03-a5e9-5cc081c3f8b8.jfif', 'dfsf', 'dfsdf', 'Yes', 'dfsf', 'Yes', 'sdfsf', 'No', 'dfdf', 'Yes', 'Yes', 'Yes', 'dfsdf', 'dfdf', 'dff', 'dfsdf', 'dfsf', 'No', 'dsfsdf', 'Yes', 'dfsd', '0', 'dfsdf', 'dfsf', 'dfsf', 'dsfsf', 'dfdsf', 'on', ''),
(31, 'Orca', '2025-07-23', 'Vanesa Vingno', 23, 'vingnovanesa@gmail.com', 'Purok 6', '09956781921', 'Student, 4rth Year ', 'Vanesa Vingno ', 'https://www.facebook.com/vingnovanesa', 'Im a Dog lover', 'No', 'N/A', 'Detached House (with fence/gate)', '', 'Parents', '6', 'No', 'N/A', 'Yes', 'N/A', 'No', 'NA', 'Yes', 'Yes', 'No', 'NA', 'I will bring it', 'maamo', '5', 'ddabab', 'No', 'NA', 'Yes', '2', 'Inside the house ONLY', 'insidee', 'wddada', 'asdad', 'adad', '', 'on', ''),
(33, 'Kaybee', '2025-07-25', 'Vanesa Vingno', 23, 'vingnovanesa@gmail.com', 'Camp Vicente Lim ', '09956781921', 'Student ', 'Vanesa Vingno ', 'https://www.facebook.com/vingnovanesa', 'Im a Dog lover', 'No', 'N/A', 'Detached House (with fence/gate)', '', 'Parents', '6', 'No', 'N/A', 'Yes', 'N/A', 'Yes', 'NA', 'Yes', 'Yes', 'Yes', 'NA', 'I will bring it', 'maamo', '5', 'ddabab', 'Yes', 'NA', 'Yes', '2', 'Inside the house ONLY', 'insidee', 'wddada', 'asdad', 'adad', '', 'on', 'Approved'),
(34, 'Kylie', '2025-08-28', 'Vanesa Vingno', 14, 'vingnovanesa@gmail.com', 'Purok 6, Camp Vicente Lim, Mayapa Calamba, Laguna', '09956781921', '4rth year', 'Vanesa Vingno', 'https://www.facebook.com/vingnovanesa', 'ilike ', 'No', '', 'Detached House (with fence/gate)', '', 'parents', '6', 'No', '', 'Yes', '', 'No', '', 'Yes', 'Yes', 'Yes', '', 'i will bring', 'maamo', '6', 'eawrwrwe', 'Yes', 'rwrwr', 'Yes', '', 'Inside the house ONLY', 'wrqwrqw', '', '', '', '', 'on', 'Approved'),
(35, 'Lenny', '2025-08-28', 'Gnlyn Esleigue', 22, 'esleiguegnlyn@gmail.com', 'Bagumbayan, Tanauan City Batangas', '09706003856', 'Student', 'Gnlyn M. Esleigue', 'https://www.facebook.com/share/16L3a6tLbv/?mibextid=wwXIfr', 'I love animals.', 'No', '', 'Detached House (with fence/gate)', '', 'My family ', '3years', 'No', '', 'Yes', '', 'No', '', 'No', 'No', 'No', '', 'I’ll bring them with me. ', 'Wild', 'A two or three hours', 'If I go to vacation, I’ll bring them with me. If it’s emergency, I’ll make sure that the place they stay on are safe.', 'No', '', 'Yes', 'All cats, 9 in total and one dog.', 'Inside/Outside the house', 'In the terrace.', 'YES', '', '', '', 'on', ''),
(36, 'Shadow', '2025-08-28', 'Jd Claveria ', 20, 'joycedenise121@gmail.com', 'Calamba ', '09658965765', 'college student', 'n/a', 'n/a', 'i love pets', 'No', '', 'Townhouse (with fence/gate)', '', 'parents', 'n/a', 'No', 'n/a', 'Yes', 'n/a', 'No', 'n/a', 'No', 'No', 'Yes', 'N/a', 'n/a', 'n/a', 'n/a', 'n/a', 'No', 'n/a', 'No', 'n/a', 'Inside/Outside the house', 'n/a', 'n/a', 'n/a', 'n/a', '', 'on', ''),
(37, 'Kylie', '2025-09-28', 'Vanesa Vingno', 23, 'vingnovanesa@gmail.com', 'Purok 6, Camp Vicente Lim, Mayapa Calamba, Laguna', '09956781921', 'Student, 4rth Year ', 'Vanesa Vingno ', 'https://www.facebook.com/vingnovanesa', 'Im a Dog lover', 'Yes', 'N/A', 'Detached House (with fence/gate)', '', 'Parents', '6', 'Yes', 'N/A', 'Yes', 'N/A', 'Yes', 'NA', 'Yes', 'Yes', 'Yes', 'NA', 'I will bring it', 'maamo', '5', 'ddabab', 'Yes', 'NA', 'Yes', '2', 'Inside the house ONLY', 'insidee', 'wddada', 'asdad', 'adad', '', 'on', ''),
(38, 'Luna', '2025-10-27', 'Gnlyn Esleigue', 22, 'johngniel.esleigue09@gmail.com', 'Bagumbayan Batangas', '09888737461', 'A college Student', 'Gnlyn M. Esleigue', 'https://www.facebook.com/share/1JXGK1vNYm/?mibextid=wwXIfr', 'I love animals, I want to have my own. ', 'No', 'N/A', 'Detached House (with fence/gate)', '', 'My family', 'more than 3 years', 'No', '', 'Yes', '', 'No', '', 'No', 'Yes', 'No', '', 'I tag them along with us. ', 'Wild', '2 hours', 'I’ll bring them to me if its not possible I’ll make sure there’s someone who will look after them.', 'No', '', 'Yes', 'Dog', 'Inside/Outside the house', 'Inside our house.', 'Yes', '', 'yes', '', 'on', ''),
(39, 'Tiger', '2025-11-03', 'Jd Claveria ', 20, 'joycedenise121@gmail.com', 'Calamba ', '09658965765', 'college student', 'n/a', 'n/a', 'i love pets', 'No', '', 'Detached House (with fence/gate)', '', 'parents', 'n/a', 'No', 'n/a', 'Yes', 'n/a', 'No', 'n/a', 'No', 'No', 'No', 'N/a', 'n/a', 'n/a', 'n/a', 'n/a', 'No', 'n/a', 'No', '', 'Inside the house ONLY', 'n/a', 'n/a', 'n/a', '', '', 'on', ''),
(40, 'Kylie', '2025-11-09', 'Vanesa Vingno', 14, 'vanesavingno@gmail.com', 'Purok 6, Camp Vicente Lim, Mayapa, Calamba Laguna', '09956781923', '4th year', 'Vanesa Vingno', 'https://www.facebook.com/vingnovanesa', 'ilike ', 'Yes', '', 'Detached House (with fence/gate)', '', 'parents', '6', 'No', '', 'Yes', '', 'Yes', 'hkih', 'Yes', 'No', 'Yes', '', 'i will bring', 'maamo', '6', 'eawrwrwe', 'No', 'rwrwr', 'No', '', 'Inside the house ONLY', 'wrqwrqw', '', '', '.', '', 'on', ''),
(41, 'Kylie', '2025-12-09', 'paul manzanero', 12, 'johnangeloaustin013@gmail.com', 'dasdas', '09564654654', 'dasd', 'dasdas', 'dasdsa', 'dasd', 'No', 'dasdas', 'Condominium', '', 'dasdsadas', 'asda', 'Yes', 'dasdsad', 'Yes', 'asdsadasdasdsadas', 'Yes', 'dasdasd', 'No', 'Yes', 'Yes', 'dasdasdas', 'asdasdasdasd', 'asdasdasd', 'asdasdasdasd', 'asdsdad', 'Yes', 'asdasdasdasds', 'No', 'asdasdas', 'Inside the house ONLY', 'asdasdsadas', 'asdasdasdas', 'asd', 'asdasdsa', '', 'on', '');

-- --------------------------------------------------------

--
-- Table structure for table `animal`
--

CREATE TABLE `animal` (
  `animalId` int(50) NOT NULL,
  `animalName` varchar(200) NOT NULL,
  `species` varchar(255) NOT NULL,
  `personality` varchar(255) DEFAULT NULL,
  `breed` varchar(200) NOT NULL,
  `gender` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `age` varchar(50) NOT NULL,
  `birthday` date NOT NULL,
  `intakeType` varchar(255) NOT NULL,
  `intakeDate` date NOT NULL,
  `conditions` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `antiRabies` varchar(255) NOT NULL,
  `vaccine` varchar(255) NOT NULL,
  `neutered` varchar(255) NOT NULL,
  `deticked` varchar(255) NOT NULL,
  `dewormed` varchar(255) NOT NULL,
  `image` varchar(200) NOT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `approve` varchar(255) NOT NULL,
  `nfTagId` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `personality_field` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`personality_field`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `animal`
--

INSERT INTO `animal` (`animalId`, `animalName`, `species`, `personality`, `breed`, `gender`, `status`, `age`, `birthday`, `intakeType`, `intakeDate`, `conditions`, `description`, `antiRabies`, `vaccine`, `neutered`, `deticked`, `dewormed`, `image`, `qr_code`, `approve`, `nfTagId`, `updated_at`, `personality_field`) VALUES
(18, 'Kylie', 'Dog', 'playful, curious, adventurous', '', 'Female', 'Adopted', '2 years old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Kaybee is a hit and run victim at Quezon City. She was brought to the shelter after failed attempt by a rescuer to release her back to the street as someone neighbors\' filed a complain and requested city pound to capture her. She is now happy and thriving at the shelter, but we want a happy ending for KAYBEE, a loving home where she will be part of a FAMILY.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/adoptable1.jpg', 'assets/img/uploads/qr/18_QR.png', '', 'FF0F3944B90000', '2025-09-27 15:16:43', NULL),
(19, 'Goofy', 'Dog', 'playful, loyal, energetic', '', 'Male', 'Adoptable', '11-month old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Well known to our followers as his eyes are colors are strikingly brown.  Dumped outside the shelter, and is about 11 month year old. Still a pup and had already experienced mankind\'s cruelty. Let\'s help GUCCI turn his life around, adopt him and let him be part of your family.\r\n', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Goofy.png', 'assets/img/uploads/qr/19_QR.png', '', NULL, '2025-09-27 15:16:49', NULL),
(20, 'Smiling Maria', 'Dog', 'happy, friendly, social', '', 'Female', 'Adoptable', '1 year old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Dumped with her sibs last year as puppies. She is about 1 year old now and ready to be part of a family. She has a happy disposition and friends to all. Let us not allow Maria to grow old at the shelter. HOME is the BEST PLACE for every RESCUE.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Maria.jpg', 'assets/img/uploads/qr/20_QR.png', '', NULL, '2025-09-27 15:16:57', NULL),
(21, 'Leonora', 'Dog', 'timid, gentle, loving', '', 'Female', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Dumped with her sibs last year as puppies. She is about 1 year old now and ready to be part of a family. She is quite timid at first, but once you gain her trust, she is a bundle of Joy and will be a great addition to your family.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Leonora.jpg', 'assets/img/uploads/qr/21_QR.png', '', NULL, '2025-09-27 15:17:05', NULL),
(22, 'Polly', 'Dog', NULL, '', 'Male', 'Adoptable', '10 years old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'He has been with us for about 6 years.\r\nAlthough he is a senior, approximately 10 years of age, we are still hoping that  a family will take him and  allow him to stay, sleep, snooze inside the house.  Juan is not accustomed staying out of the house,  all he needs a quiet space for him to spends hours snoozing,  laying down and sleeping.\r\nWe don\'t want Juan to spend his last years without a HOME. ', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Polly.png', 'assets/img/uploads/qr/22_QR.png', '', NULL, '2025-09-27 15:17:16', NULL),
(23, 'Julio', 'Dog', NULL, '', 'Male', 'Adoptable', '1 year old', '0000-00-00', 'Abandoned', '2023-03-02', 'Healthy', 'Entered the shelter with her sibs Julia, as abandoned puppies last March 2023. We really want to have them adopted out as pair, as they are bonded. But we know its will be very hard to look for an adopter. We are now open to have them adopted separately. He is now ready to face a BRAND NEW WORLD.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Julio.jpg', 'assets/img/uploads/qr/23_QR.png', '', NULL, '2025-09-27 15:17:29', NULL),
(43, 'Konsi', 'Dog', 'calm, affectionate, loyal', '', 'Male', 'Adoptable', '2 years old', '0000-00-00', 'Abandoned', '2025-06-24', 'Healthy', 'Konsi is a gentle and affectionate dog with a heart full of love. Despite a rough start, Konsi has grown into a loyal companion who thrives on human connection. With soulful eyes and a calm personality, he enjoys quiet walks, belly rubs, and curling up beside you after a long day. ', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/animals/Konsi.png', 'assets/img/uploads/qr/43_QR.png', '', NULL, '2025-09-27 15:17:41', NULL),
(57, 'Luna', 'Cat', 'calm, affectionate, gentle', '', 'Female', 'Adopted', '2 months', '2025-05-14', 'Stray', '2025-05-10', 'Healthy', 'Soft as moonlight and twice as graceful, Luna is a calm, affectionate cat who loves head rubs and quiet cuddles', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b2192e1d3a_Luna.png', 'assets/img/uploads/qr/57_QR.png', '', NULL, '2025-11-12 05:36:19', NULL),
(58, 'Milo', 'Cat', 'playful, curious, adventurous', '', 'Male', 'Adoptable', '5 months old', '2025-02-28', 'Abandoned', '2025-06-11', 'Healthy', 'Meet Milo, a lively little adventurer with a heart full of curiosity and a nose for discovery! Whether he\'s chasing shadows, peeking into cabinets, or pouncing on a toy mouse, Milo turns every day into an exciting expedition. He\'s incredibly smart, always alert, and loves interactive playtime with his humans. ', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b220f83dd0_Milo.png', 'assets/img/uploads/qr/58_QR.png', '', NULL, '2025-09-27 15:18:04', NULL),
(59, 'Mochi', 'Cat', 'sweet, cuddly, calm', '', 'Female', 'Adoptable', '4 months old', '2025-05-30', 'Stray', '0000-00-00', 'Healthy', 'Just like her name, Mochi is soft, sweet, and irresistibly lovable. With her gentle purrs and big, loving eyes, she brings instant comfort to anyone around her. Mochi enjoys cozy naps, light playtime, and quiet companionship. She’s not the loudest in the room, but her presence is pure peace. Perfect for someone who wants a calm, cuddly companion to share serene moments and soft snuggles.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b22639b5d6_Mochi.png', 'assets/img/uploads/qr/59_QR.png', '', NULL, '2025-09-27 15:18:14', NULL),
(60, 'Binx', 'Cat', 'confident, clever, mischievous', '', 'Male', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'With sleek black fur and eyes that seem to know all your secrets, Binx is the definition of cool and confident. He moves with silent grace, like a little shadow gliding through your home. But don’t let his mysterious looks fool you — Binx is a total sweetheart once he warms up. He loves chin scratches, cozy corners, and watching the world from high perches. Loyal, clever, and just a little mischievous, Binx is the perfect mix of mystery and heart.\r\n\r\n', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b22e4a18de_Binx.png', 'assets/img/uploads/qr/60_QR.png', '', NULL, '2025-09-27 15:18:23', NULL),
(61, 'Shadow', 'Cat', 'loyal, affectionate, low-key', '', 'Male', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Shadow becomes a deeply affectionate companion who follows you room to room like a silent little bodyguard. He loves calm environments, soft bedding, and the occasional chin rub. If you\'re looking for a devoted, low-key friend who bonds for life, Shadow is your perfect match.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b23163e477_Shadow.png', 'assets/img/uploads/qr/61_QR.png', '', NULL, '2025-09-27 15:18:32', NULL),
(62, 'Ziggy', 'Cat', 'curious, fearless, playful', '', 'Female', 'Adoptable', '2 months', '2025-05-30', 'Born in Care', '0000-00-00', 'Healthy', 'He’s curious, fearless, and always ready to entertain. Ziggy is also a lovebug at heart, pausing his antics just long enough to nuzzle into your arms for a cuddle. If your home needs more joy, more laughter, and more purrs, Ziggy is your guy.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b235197948_Ziggy.png', 'assets/img/uploads/qr/62_QR.png', '', NULL, '2025-09-27 15:18:41', NULL),
(63, 'Pumpkin', 'Cat', 'playful, goofy, affectionate', '', 'Female', 'Adoptable', '1 year old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Pumpkin is as warm and delightful as a fall afternoon! With his bright orange coat and playful spirit, he’s always up to something silly — chasing after leaves, rolling off furniture, or trying to “help” you work. He’s a clumsy little goofball with a huge heart and an even bigger purr. Pumpkin thrives on attention, loves belly rubs, and will happily nap in your lap after a burst of zoomies. ', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b23c88d1db_Pumpkin.png', 'assets/img/uploads/qr/63_QR.png', '', NULL, '2025-09-27 15:18:50', NULL),
(64, 'Lenny', 'Cat', 'patient, calm, loyal', '', 'Female', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', ' Lenny is a sensitive soul who bonds deeply with his humans. He’s incredibly patient, great with quiet families, and always happy to sit beside you and just be. If you need a steady, soothing companion, Lenny is your guy.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b240068571_Lenny.png', 'assets/img/uploads/qr/64_QR.png', '', NULL, '2025-09-27 15:18:59', NULL),
(65, 'Gwenny', 'Cat', 'calm, kind, gentle', '', 'Female', 'Pending', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Gwenny is the definition of calm and kind. With his big paws and even bigger heart, he’s a laid-back sweetheart who prefers peaceful days filled with naps, soft pets, and slow blinks of love. He may look tough at first glance, but don’t be fooled', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b2447ca7c5_Gwenny.png', 'assets/img/uploads/qr/65_QR.png', '', NULL, '2025-10-08 10:24:50', NULL),
(66, 'Vice', 'Dog', 'protective, brave, loyal', '', 'Female', 'Pending', '2 months old', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Vice is all heart and muscle — a loyal, brave, and powerful companion who takes his job as your protector seriously. With alert eyes and a confident stance, he’s always ready to guard, guide, and love his people fiercely.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b2878baf74_Vice.png', 'assets/img/uploads/qr/66_QR.png', '', NULL, '2025-11-29 17:38:21', NULL),
(67, 'Thor', 'Dog', 'bold, confident, playful', '', 'Male', 'Adoptable', '6', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Thor may only have one eye, but he has a whole heart full of love to give. Rescued near the shelter after being hurt by an unknown attacker, he fought hard to survive and his strength shows in his gentle, loyal nature.\r\n\r\nNow about 5–6 years old, Thor is calm, affectionate, and loves being around people. He does well with cats and just needs a bit of supervision around other dogs. Despite everything he has endured, he’s ready to be someone’s loyal and loving companion.\r\n\r\nUpdated: neutered, 5-in-1 vaccine, anti-rabies shot.\r\n\r\n(summary): brave, gentle, loyal, affectionate, resilient, calm', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b28a0bf9d9_Thor.jpg', 'assets/img/uploads/qr/67_QR.png', '', NULL, '2025-11-26 15:09:43', NULL),
(68, 'Taal', 'Dog', 'gentle, observant, quiet', '', 'Female', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Taal is a quiet yet intense soul, with eyes that seem to hold the calm and power of a sleeping volcano. Gentle and observant, he forms deep bonds with those who take the time to earn his trust.\r\n\r\n', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b28dae9406_Taal.jpg', 'assets/img/uploads/qr/68_QR.png', '', NULL, '2025-09-27 15:19:34', NULL),
(69, 'Ruffles', 'Dog', NULL, '', 'Male', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b2903e0469_Ruffles_.jpg', 'assets/img/uploads/qr/69_QR.png', '', NULL, '2025-09-27 15:19:43', NULL),
(70, 'Rein', 'Dog', NULL, '', 'Male', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b292be50f6_Rein.jpg', 'assets/img/uploads/qr/70_QR.png', '', NULL, '2025-09-27 15:20:05', NULL),
(71, 'Mimi', 'Dog', NULL, '', 'Female', 'Adoptable', '', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Mimi arrived at Seacspi as a tiny 2-month-old puppy, abandoned right outside the shelter. She grew up to be a gentle and timid girl who often stays in the background, watching quietly. Though shy at first, she is truly friendly once she feels safe. She just needs a patient person who will let her open up in her own time.\r\n\r\nShe is now being featured as adoptable for the first time. Mimi is vaccinated, spayed, and healthy. She has some food aggression, but it can be managed with guidance. She gets along with cats, dogs, and humans.\r\n\r\nMimi is a soft, calm companion who wants a peaceful home and someone who will make her feel secure and loved.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/688b293e14db9_Mimi.jpg', 'assets/img/uploads/qr/71_QR.png', '', NULL, '2025-11-26 15:21:47', NULL),
(158, 'CJ', 'Dog', NULL, '', 'Male', 'Pending', '8', '2025-02-26', 'Return to Rescue', '2025-08-26', 'Healthy', 'CJ is a cheerful and energetic dog who loves to play and spend time with people. With his friendly nature and lively spirit, he quickly becomes everyone’s favorite companion.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761466197_26.png', 'assets/img/uploads/qr/158_QR.png', '', NULL, '2025-11-29 17:26:21', NULL),
(160, 'Geely', 'Dog', NULL, '', 'Male', 'Adopted', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Harana is a calm and affectionate cat who loves to lounge and soak up the sun. She enjoys gentle cuddles and has a soft, soothing purr that can melt anyone’s heart.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761536701_add.png', 'assets/img/uploads/qr/160_QR.png', '', NULL, '2025-10-27 03:45:01', NULL),
(161, 'Harana', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '2020-09-06', 'Stray', '2018-05-01', 'Healthy', 'Harana is a calm and affectionate cat who loves to lounge and soak up the sun. She enjoys gentle cuddles and has a soft, soothing purr that can melt anyone’s heart.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761536848_69.png', 'assets/img/uploads/qr/161_QR.png', '', NULL, '2025-10-27 03:47:28', NULL),
(162, 'Nova', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '2024-07-17', 'Abandoned', '2024-03-28', 'Healthy', 'Meet Nova! He’s an active and curious cat who loves to explore and play. Nova enjoys cuddle time just as much as quiet moments on his own. With his bright eyes and charming personality, he’s sure to bring warmth and joy to your home.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761537489_68.png', 'assets/img/uploads/qr/162_QR.png', '', NULL, '2025-10-27 03:58:09', NULL),
(163, 'Shiny', 'Cat', NULL, '', 'Male', 'Adoptable', '1', '2024-04-20', 'Stray', '2024-09-05', 'Healthy', 'Shinny is a lovable boy with a gentle heart and a calm spirit. He enjoys curling up in cozy spots and purring softly when someone’s nearby. Though a bit shy at first, Shinny quickly warms up and shows his sweet, affectionate side. He’s the kind of cat who will brighten your days with quiet companionship and endless love. “Quiet charm, endless affection.”', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761537947_67.png', 'assets/img/uploads/qr/163_QR.png', '', NULL, '2025-10-27 04:05:47', NULL),
(164, 'Blossom', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '2024-05-14', 'Abandoned', '2024-09-10', 'Healthy', 'Blossom is full of curiosity and loves discovering new places and people. Whether it’s climbing, exploring, or playing with toys, he brings energy and excitement to every moment. He’s a little explorer with a big heart! \"Curious and Adventurous\"', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761538239_66.png', 'assets/img/uploads/qr/164_QR.png', '', NULL, '2025-10-27 04:10:39', NULL),
(165, 'Tala', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '2024-04-22', 'Stray', '2024-09-12', 'Healthy', 'She’s gentle, quiet, and loves simple moments like sitting beside you or curling up for a nap. She’s not too clingy, but she’ll always be there when you need company.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761538630_64.png', 'assets/img/uploads/qr/165_QR.png', '', NULL, '2025-10-27 04:17:10', NULL),
(166, 'Sora', 'Cat', NULL, '', 'Female', 'Adoptable', '1', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Sora is the perfect mix of playful and independent. She enjoys spending time with you but also loves her quiet moments. A gentle, well-balanced cat who’ll bring warmth and calm to any home.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761538875_63.png', 'assets/img/uploads/qr/166_QR.png', '', NULL, '2025-10-27 04:21:15', NULL),
(167, 'Dalisay', 'Cat', NULL, '', 'Female', 'Adoptable', '1', '2024-04-18', 'Abandoned', '2024-09-10', 'Healthy', 'Dalisay is the one. She’s calm, gentle, and has a loving nature that makes her easy to bond with. Dalisay enjoys quiet cuddles, cozy naps, and soft head scratches. She’s the kind of cat who brings peace and comfort to any home — a perfect companion for someone who wants warmth, loyalty, and gentle affection every day.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761539235_62.png', 'assets/img/uploads/qr/167_QR.png', '', NULL, '2025-10-27 04:27:15', NULL),
(168, 'Saffroni', 'Cat', NULL, '', 'Male', 'Adoptable', '1', '2024-03-02', 'Stray', '2024-08-25', 'Healthy', 'Saffroni is a confident and curious cat who loves exploring his surroundings. He has a playful side, especially when chasing toys or watching birds from the window. Though he can be independent at times, he enjoys gentle pets and being near people he trusts. Saffroni’s mix of boldness and affection makes him a wonderful match for someone who appreciates a spirited yet loving companion.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761539450_61.png', 'assets/img/uploads/qr/168_QR.png', '', NULL, '2025-10-27 04:30:50', NULL),
(169, 'Neko', 'Cat', NULL, '', 'Male', 'Adoptable', '2', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Neko is a friendly and easygoing cat who loves attention and playtime. He enjoys chasing toys, exploring his surroundings, and curling up for naps in sunny spots. Always curious but gentle, Neko quickly bonds with people and other pets. He’s the kind of companion who brings warmth and fun to everyday life.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761539820_60.png', 'assets/img/uploads/qr/169_QR.png', '', NULL, '2025-10-27 04:37:00', NULL),
(170, 'Mitch', 'Cat', NULL, '', 'Female', 'Adoptable', '1', '2024-05-10', 'Stray', '2024-09-15', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761539956_59.png', 'assets/img/uploads/qr/170_QR.png', '', NULL, '2025-10-27 04:39:16', NULL),
(171, 'Lilo', 'Cat', NULL, '', 'Male', 'Adoptable', '5', '2024-02-03', 'Abandoned', '2024-08-22', 'Healthy', 'Lilo is a playful and affectionate cat who loves both adventure and cuddles. He enjoys exploring new spaces, chasing toys, and curling up beside you when he’s done playing. Lilo’s friendly and curious nature makes him great with people and other pets. He’s the perfect match for anyone looking for a fun, loyal, and loving companion. (summary): playful, affectionate, curious, loyal, friendly, energetic, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761540594_58.png', 'assets/img/uploads/qr/171_QR.png', '', NULL, '2025-10-27 04:49:54', NULL),
(172, 'Stitch', 'Cat', NULL, '', 'Male', 'Pending', '5', '2024-02-05', 'Stray', '2024-08-22', 'Healthy', 'Stitch is a curious and energetic cat with a big personality. He loves to play, climb, and explore every corner of his surroundings. Despite his playful energy, he’s also affectionate and enjoys being close to people once he settles down. Stitch is a loyal and loving companion — perfect for someone who wants a fun, active cat with lots of heart. (summary): energetic, curious, playful, affectionate, loyal, adventurous, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761540769_57.png', 'assets/img/uploads/qr/172_QR.png', '', NULL, '2025-10-27 04:52:49', NULL),
(173, 'Whisky', 'Cat', NULL, '', 'Female', 'Adoptable', '2', '2024-06-08', 'Abandoned', '2024-09-18', 'Healthy', 'Whisky is a sweet and affectionate cat who loves attention and cozy cuddles. She enjoys sunbathing by the window, gentle playtime, and being near people she trusts. With her calm and loving nature, Whisky brings warmth and comfort to any home. She’s the perfect companion for someone looking for a loyal, peaceful, and caring furry friend.\r\n\r\nPersonality (summary): affectionate, gentle, calm, loyal, caring, friendly, peaceful', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761541007_56.png', 'assets/img/uploads/qr/173_QR.png', '', NULL, '2025-10-27 04:56:47', NULL),
(175, 'Ginger', 'Cat', NULL, '', 'Female', 'Adoptable', '5', '2024-08-20', 'Born in Care', '2024-09-25', 'Healthy', 'Ginger is a bright and lively cat with a playful spirit and a curious heart. She loves chasing toys, exploring new spaces, and showing affection through gentle rubs and soft purrs. Ginger quickly bonds with people and enjoys being the center of attention. With her cheerful personality and loving nature, she’s the perfect furry friend to fill your home with joy.\r\n\r\nPersonality (summary): playful, curious, affectionate, cheerful, lively, friendly, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761541190_55.png', 'assets/img/uploads/qr/175_QR.png', '', NULL, '2025-10-27 04:59:50', NULL),
(176, 'Ronda', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '2024-03-14', 'Abandoned', '2024-07-10', 'Healthy', 'Ronda is a loyal and affectionate dog with a gentle heart and playful energy. She loves going for walks, spending time outdoors, and being around people. Despite her past as a rescue, she’s full of trust and love — always ready to greet you with a wagging tail. Ronda is intelligent, obedient, and eager to please, making her the perfect companion for an active and caring family.\r\n\r\nPersonality (summary): loyal, affectionate, playful, gentle, intelligent, friendly, obedient', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761541397_54.png', 'assets/img/uploads/qr/176_QR.png', '', NULL, '2025-10-27 05:03:17', NULL),
(177, 'Jaja', 'Dog', NULL, '', 'Male', 'Adoptable', '2', '2023-02-25', 'Abandoned', '2024-08-05', 'Healthy', 'Jaja is a cheerful and energetic dog who loves to play, run, and explore. He’s always excited to meet new people and has a friendly, outgoing personality. Jaja enjoys being outdoors, going for walks, and learning new tricks — especially when treats are involved! With his bright spirit and loyal nature, Jaja would make a wonderful addition to any loving and active home.\r\n\r\nPersonality (summary): energetic, playful, friendly, loyal, curious, cheerful, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761541653_53.png', 'assets/img/uploads/qr/177_QR.png', '', NULL, '2025-10-27 05:07:33', NULL),
(178, 'Spider', 'Dog', NULL, '', 'Male', 'Pending', '3', '2022-01-12', 'Stray', '2024-07-08', 'Healthy', 'Spider is an active and alert dog with a brave heart and a loyal spirit. He loves outdoor adventures, running around open spaces, and playing fetch. Though full of energy, he’s also affectionate and enjoys being close to people he trusts. Spider is smart, protective, and full of personality — the perfect companion for someone who enjoys an active lifestyle and a faithful furry friend by their side.\r\n\r\nPersonality (summary): active, loyal, brave, affectionate, energetic, intelligent, protective', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761541847_52.png', 'assets/img/uploads/qr/178_QR.png', '', NULL, '2025-11-26 15:38:23', NULL),
(179, 'Hope', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2023-03-10', 'Abandoned', '2024-07-12', 'Healthy', 'Hope is a gentle and affectionate dog who quickly wins hearts with his calm and loving nature. He enjoys peaceful walks, soft pats, and spending quiet time with people. Despite his rescue story, Hope remains trusting, kind, and full of warmth. He’s loyal, easy to train, and always eager to please — a true companion who lives up to his name.\r\n\r\n(summary): gentle, affectionate, calm, loyal, trusting, kind, friendly', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761542148_51.png', 'assets/img/uploads/qr/179_QR.png', '', NULL, '2025-10-27 05:15:48', NULL),
(180, 'Pogi', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '2023-05-18', 'Return to Rescue', '2024-05-01', 'Healthy', 'Pogi is a charming and cheerful dog who lives up to his name! He’s playful, outgoing, and loves being around people. Whether it’s a walk in the park or a good belly rub, Pogi is always ready for fun and affection. His friendly personality and bright energy make him a perfect fit for families or anyone looking for a loving and loyal companion.\r\n\r\n(summary): playful, friendly, cheerful, affectionate, loyal, energetic, charming', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761542313_50.png', 'assets/img/uploads/qr/180_QR.png', '', NULL, '2025-10-27 05:18:33', NULL),
(181, 'Nemo', 'Dog', NULL, '', 'Male', 'Pending', '3', '2023-03-18', 'Stray', '2024-09-10', 'Healthy', 'Nemo is a playful and curious dog with a big heart and an even bigger personality. He loves to explore, chase toys, and make new friends — both human and furry. Despite his adventurous side, he’s also a cuddler who enjoys quiet moments and gentle pets. Nemo’s friendly and loyal nature makes him the perfect match for anyone looking for an energetic yet affectionate companion.\r\n\r\n (summary): playful, curious, loyal, affectionate, energetic, friendly, adventurous', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761542480_49.png', 'assets/img/uploads/qr/181_QR.png', '', NULL, '2025-11-29 17:31:58', NULL),
(183, 'Husky', 'Dog', NULL, '', 'Male', 'Adopted', '3', '2022-05-01', 'Owner Surrender', '2023-07-16', 'Healthy', 'Husky is a striking and energetic dog with a bold spirit and a heart full of loyalty. He loves outdoor adventures, long walks, and playtime — especially when there’s room to run. True to his breed, he’s intelligent, alert, and enjoys being part of a pack. Husky is best suited for an active owner who can match his energy and give him the attention he deserves. With proper care and love, he’ll be your most loyal and adventurous companion.\r\n\r\n(summary): energetic, loyal, intelligent, alert, playful, adventurous, confident', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761542678_48.png', 'assets/img/uploads/qr/183_QR.png', '', NULL, '2025-10-27 05:24:38', NULL),
(184, 'Julia', 'Dog', NULL, '', 'Female', 'Adoptable', '3', '2022-02-12', 'Stray', '2024-08-05', 'Healthy', 'Julia is a gentle and affectionate dog with a loving personality that shines through her soft eyes and calm demeanor. She enjoys belly rubs, short walks, and quiet moments by your side. Though she can be shy at first, once she feels safe, she’s incredibly loyal and caring. Julia is the perfect companion for someone who wants a sweet, peaceful, and devoted furry friend.\r\n\r\nPersonality (summary): gentle, affectionate, loyal, shy, calm, loving, peaceful', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761542783_47.png', 'assets/img/uploads/qr/184_QR.png', '', NULL, '2025-10-27 05:26:23', NULL),
(185, 'Juan Tamad', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2022-05-18', 'Return to Rescue', '2024-06-08', 'Healthy', 'Juan Tamad might have a funny name, but he’s one of the most chill and lovable dogs you’ll meet! He enjoys long naps, sunny spots, and slow walks around the yard. Despite his laid-back personality, he shows bursts of playful energy when it’s time for treats or play. Perfect for someone who wants an easygoing and affectionate companion to relax with at home.\r\n\r\n (summary): calm, lazy, affectionate, playful, friendly, easygoing, relaxed', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761543036_46.png', 'assets/img/uploads/qr/185_QR.png', '', NULL, '2025-10-27 05:30:36', NULL),
(187, 'Snow', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2023-05-02', 'Stray', '2024-05-18', 'Healthy', 'Snow is a gentle and loyal dog who loves spending time with people. He enjoys playtime outdoors but also appreciates quiet moments by your side. A perfect companion for anyone looking for a calm and loving friend.\r\n\r\n (summary): gentle, loyal, playful', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761543688_45.png', 'assets/img/uploads/qr/187_QR.png', '', NULL, '2025-10-27 05:41:28', NULL),
(188, 'Coco', 'Dog', NULL, '', 'Male', 'Adoptable', '2', '2023-04-05', 'Return to Rescue', '2024-09-10', 'Healthy', 'Coco is a cheerful and friendly dog who loves attention and playtime. He enjoys being around people and has an energetic charm that makes everyone smile. A great match for an active fur parent who enjoys fun walks and happy company.\r\n\r\n(summary): playful, friendly, energetic', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761543867_44.png', 'assets/img/uploads/qr/188_QR.png', '', NULL, '2025-10-27 05:44:27', NULL),
(189, 'Tiger', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2023-01-20', 'Abandoned', '2024-08-14', 'Healthy', 'Tiger is a brave and loyal dog with a strong yet gentle heart. He enjoys outdoor adventures and loves being part of an active routine. A perfect companion for someone who values courage and companionship in one furry friend.\r\n\r\n (summary): loyal, brave, energetic', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761544044_42.png', 'assets/img/uploads/qr/189_QR.png', '', NULL, '2025-10-27 05:47:25', NULL),
(190, 'Kobi', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2023-02-28', 'Owner Surrender', '2024-09-18', 'Healthy', 'Kobi is a smart and affectionate dog who loves learning new tricks and spending time with people. He enjoys walks, playtime, and being part of a loving home. Perfect for anyone looking for a loyal and well-behaved companion.\r\n\r\n(summary): intelligent, affectionate, loyal', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761544189_41.png', 'assets/img/uploads/qr/190_QR.png', '', NULL, '2025-10-27 05:49:49', NULL),
(191, 'Hapi', 'Dog', NULL, '', 'Female', 'Adoptable', '2', '2023-05-12', 'Stray', '2024-09-20', 'Healthy', 'Hapi is a cheerful and loving dog who brings joy wherever she goes. She adores playtime and cuddles, always ready to brighten your day with her happy spirit. A wonderful match for families or anyone who wants a fun and affectionate companion.\r\n\r\n (summary): playful, cheerful, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761544369_40.png', 'assets/img/uploads/qr/191_QR.png', '', NULL, '2025-10-27 05:52:49', NULL),
(192, 'Eudora', 'Dog', NULL, '', 'Female', 'Pending', '3', '2023-03-15', 'Stray', '2024-08-10', 'Healthy', 'Eudora is a friendly and energetic dog who loves exploring new places and meeting people. He enjoys playtime outdoors and quickly warms up to anyone willing to give him attention and affection.\r\n\r\nTraits: Loyal, playful, affectionate', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761544575_39.png', 'assets/img/uploads/qr/192_QR.png', '', NULL, '2025-11-29 17:24:15', NULL),
(194, 'Winter', 'Dog', NULL, '', 'Male', 'Adoptable', '2', '2023-04-10', 'Return to Rescue', '2024-10-05', 'Healthy', 'Winter’s story is a heartbreaking example of abandonment, but he has transformed into one of the happiest dogs in the shelter. After being left during a free spay/neuter event in 2024, his owner never returned. Winter spent weeks crying and searching for the person who left him behind.\r\n\r\nBut once he realized he was safe, he slowly opened up showing a bright, cheerful personality that wins everyone over. Now, Winter is ready for a brand-new chapter with a family who will never leave him again. He’s loyal, loving, and eager to start his true forever journey.\r\n\r\n(summary): loyal, affectionate, resilient, cheerful, hopeful, loving', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761544956_36.png', 'assets/img/uploads/qr/194_QR.png', '', NULL, '2025-11-26 15:14:56', NULL),
(196, 'Chimi', 'Dog', NULL, '', 'Male', 'Adoptable', '1', '2023-08-22', 'Abandoned', '2024-09-12', 'Healthy', 'Chimi is a lively and friendly dog who loves playing and making new friends. She enjoys outdoor adventures and is always ready to bring joy and energy to her family. A perfect match for active households looking for a cheerful companion.\r\n\r\n(summary): playful, friendly, energetic', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761545267_35.png', 'assets/img/uploads/qr/196_QR.png', '', NULL, '2025-10-27 06:07:47', NULL),
(197, 'Lucky', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '2023-06-18', 'Stray', '2024-05-19', 'Healthy', 'Lucky is a loving and energetic dog who brightens every room he enters. He enjoys playful games, meeting new friends, and cuddling after a fun day. Perfect for families or individuals who want a loyal and happy companion.\r\n\r\n (summary): energetic, loving, loyal', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761545487_34.png', 'assets/img/uploads/qr/197_QR.png', '', NULL, '2025-10-27 06:11:30', NULL),
(198, 'Honey', 'Dog', NULL, '', 'Female', 'Adoptable', '3', '2023-12-09', 'Owner Surrender', '2024-01-25', 'Healthy', 'Honey is a gentle and affectionate dog who loves cuddles and quiet moments with her humans. She enjoys short walks, gentle playtime, and being a loyal companion to those she trusts. A perfect match for families or anyone seeking a loving and calm friend.\r\n\r\n(summary): affectionate, gentle, loyal', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761545609_33.png', 'assets/img/uploads/qr/198_QR.png', '', NULL, '2025-10-27 06:13:29', NULL),
(199, 'Kitty', 'Dog', NULL, '', 'Female', 'Adoptable', '2', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Kitty is a playful and curious dog who loves exploring her surroundings and meeting new friends. She enjoys interactive games, cuddles, and is always ready to bring joy to her family. A great companion for active households or anyone looking for an energetic and affectionate dog.\r\n\r\n(summary): playful, curious, affectionate', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761545785_32.png', 'assets/img/uploads/qr/199_QR.png', '', NULL, '2025-10-27 06:16:25', NULL),
(200, 'Cardo', 'Dog', NULL, '', 'Male', 'Pending', '1', '2022-05-14', 'Stray', '2024-08-03', 'Healthy', 'Cardo is a lively and loyal dog who loves spending time with people and exploring new surroundings. He enjoys playful games, short walks, and bonding with his humans. A perfect companion for families or anyone looking for a fun and devoted friend.\r\n\r\n(summary): loyal, playful, friendly', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761546714_31.png', 'assets/img/uploads/qr/200_QR.png', '', NULL, '2025-11-26 15:38:49', NULL),
(202, 'Rosa', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '2023-03-03', 'Return to Rescue', '2024-08-10', 'Healthy', 'Rosa is a sweet and gentle dog with a calm and caring nature. She enjoys quiet walks, soft pets, and being close to people she trusts. Rosa would be a perfect companion for someone looking for a loyal and loving friend.\r\n\r\n(summary): gentle, calm, affectionate', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761716272_28.png', 'assets/img/uploads/qr/202_QR.png', '', NULL, '2025-10-29 05:37:52', NULL),
(203, 'Gucci', 'Dog', NULL, '', 'Male', 'Pending', '2', '2023-03-25', 'Stray', '2024-09-05', 'Healthy', 'Gucci is a confident and charming dog with a playful streak. He enjoys attention, loves to show off his personality, and quickly bonds with people who treat him kindly. A great companion for someone who wants an energetic and friendly pet.\r\n\r\n (summary): playful, confident, friendly', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1761716447_27.png', 'assets/img/uploads/qr/203_QR.png', '', NULL, '2025-11-10 02:18:00', NULL),
(204, 'Humpy', 'Dog', NULL, '', 'Male', 'Adoptable', '1', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Found severely emaciated during the pandemic, Humpy was abandoned with a note stating his owner could no longer feed him. His recovery is truly a miracle-after two months in rehabilitation, he blossomed into a healthy, hopeful young dog ready to give love again.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763830447_9.png', 'assets/img/uploads/qr/204_QR.png', '', NULL, '2025-11-22 16:54:07', NULL),
(205, 'Daga', 'Dog', NULL, '', 'Male', 'Adoptable', '3', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Illegally kept at the shelter as a tiny puppy, he was overlooked for 3 years. He got named \"Daga\" because when he came in, he looked like a little rat. Nevertheless, he is super friendly.\r\n', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763830597_7.png', 'assets/img/uploads/qr/205_QR.png', '', NULL, '2025-11-22 16:56:37', NULL),
(207, 'Janssen', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '\r\nLocked in a cage, no opening, no food, no water, just darkness. After months of rehabilitation, Janssen is now healthy and friendly and proof that even the worst beginnings can lead to hopeful futures.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763830843_10.png', 'assets/img/uploads/qr/207_QR.png', '', NULL, '2025-11-22 17:00:43', NULL),
(208, 'Maya', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Abandoned in Taguig when her humans moved away, she cried for days until a rescuer heard her cry. She is a heartbreaking example of loyalty not returned but she still loves gently and openly.\r\n', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763831098_8.png', 'assets/img/uploads/qr/208_QR.png', '', NULL, '2025-11-22 17:04:58', NULL),
(209, 'Olive', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Arrived at the shelter extremely thin and weak, almost unrecognizable as a dog. With care and proper feeding, she blossomed into a cuddly, affectionate companion who loves indoor comfort.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763831616_6.png', 'assets/img/uploads/qr/209_QR.png', '', NULL, '2025-11-22 17:13:36', NULL),
(210, 'Sansha', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Skinny and full of fleas when abandoned, these sisters are timid but loving once they feel safe. Puppies have so much potential with the right family.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763831770_11.png', 'assets/img/uploads/qr/210_QR.png', '', NULL, '2025-11-22 17:16:10', NULL),
(211, 'Maison', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Dumped in a shelter with siblings, being only 3 weeks old, and crying non-stop due to hunger. He was bottle-fed and grew up knowing the shelter as his home. Now, he is dreaming of having a real family.', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1763831962_12.png', 'assets/img/uploads/qr/211_QR.png', '', NULL, '2025-11-22 17:19:22', NULL),
(212, 'Talisay', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Talisay may have had a rough start, but he’s grown into one of the sweetest and most hopeful pups in the shelter. Rescued during the Taal eruption, he arrived with a heavy chain around his neck—so heavy that walking was almost impossible. The moment it was removed, Talisay bolted with pure joy, finally tasting freedom for the first time. Since then, he has embraced life with a bright and optimistic spirit.\r\n\r\nTalisay is an 8-month-old, friendly young dog who loves to explore, stretch his legs, and enjoy the company of both people and fellow dogs. He has a playful side, but he’s also gentle and eager to form bonds with anyone who shows him kindness. Perfect for someone looking for a loving, energetic companion who’s ready to leave his past behind and start a new chapter.\r\n\r\n(summary): energetic, friendly, hopeful, playful, affectionate, resilient', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764166117_5.png', 'assets/img/uploads/qr/212_QR.png', '', NULL, '2025-11-26 14:08:37', NULL),
(213, 'Woody', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Woody may have been let down before, but he’s one of the most gentle and hopeful souls you’ll ever meet. He was found tied outside the shelter hungry, confused, and so thin his ribs were showing. Despite everything he went through, Woody never lost his sweetness. With care and time, he has slowly blossomed into a loving and trusting dog again. Now, Woody is ready for a fresh start and a family who will never abandon him. He enjoys quiet moments, soft pats, and being close to people who make him feel safe. A perfect companion for someone who wants a loyal, calm, and affectionate friend by their side.\r\n\r\n(summary): gentle, affectionate, calm, trusting, hopeful, loyal', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764166283_4.png', 'assets/img/uploads/qr/213_QR.png', '', NULL, '2025-11-26 14:14:29', NULL),
(214, 'Poquito', 'Dog', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Poquito may be small, but he has one of the biggest and brightest personalities in the shelter. He came in as a Taal rescue, trembling and clinging to his sister Poquita so scared that their video touched the hearts of many. But with time, love, and patience, Poquito has completely shaken off his past and grown into a cheerful little firecracker. \r\nAt 8 months old, Poquito is full of energy and charm. He loves chasing cats (who often end up becoming his playmates), and he confidently tags along with the big dogs as if he’s one of them. His tiny size never holds him back if anything, it makes him even more lovable. The older dogs treat him like their baby brother, letting him follow them around and forgiving his puppy mischief. Poquito is perfect for someone who wants a lively, affectionate, and endlessly amusing companion who brings joy wherever he goes.\r\n\r\n(summary): energetic, playful, cheerful, confident, affectionate, social', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764166456_3.png', 'assets/img/uploads/qr/214_QR.png', '', NULL, '2025-11-26 14:14:16', NULL),
(215, 'Snicker', 'Dog', NULL, '', 'Male', 'Pending', '2', '2023-09-27', 'Return to Rescue', '2024-10-15', 'Healthy', 'Snicker is a smart and curious dog who loves learning new tricks and exploring his surroundings. He enjoys interactive play, short walks, and spending quality time with his humans. A wonderful companion for families or anyone who enjoys a clever and affectionate dog. (summary): intelligent, curious, affectionate', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764167228_Simple Modern Minimalist Circle Design Studio Logo (1).png', 'assets/img/uploads/qr/215_QR.png', '', NULL, '2025-11-26 15:37:21', NULL),
(216, 'Mira', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Mira is one of the bravest souls you’ll ever meet a true survivor with a heart that refuses to give up. Her scarred snout tells the story of her past as a dog-meat trade victim, rescued from danger in Vista Verde, Cainta. She spent two long years in rehabilitation, slowly learning to trust again, until she was finally adopted in 2018. But during a surprise welfare check, Mira was found thin, flea-infested, and being fed spoiled leftovers. Without hesitation, the shelter took her back because Mira deserves nothing less than real love.\r\n\r\nToday, she has healed, inside and out, and is once again ready to find a family worthy of her gentle spirit. Mira may be cautious at first, but she warms up quickly and shows her sweet, affectionate nature. She is friendly with humans, dogs, and cats, and she carries herself with quiet strength. Her scar may remain, but it only reflects her courage proof that even after everything, she is still full of love to give.\r\n\r\n(summary): gentle, resilient, cautious, sweet, brave, affectionate', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764168165_1.png', 'assets/img/uploads/qr/216_QR.png', '', NULL, '2025-11-26 14:43:08', NULL),
(217, 'Louis', 'Dog', NULL, '', 'Male', 'Pending', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Louis may have had a rough start, but he’s grown into one of the sweetest and most affectionate pups in the shelter. Abandoned with his two siblings, he quickly learned to trust again and now loves nothing more than cuddles and belly rubs.\r\n\r\nHe adjusts easily to new places and people, making him a perfect companion for anyone looking for a loving, gentle dog who just wants to be close.\r\n\r\n(summary): affectionate, friendly, adaptable, gentle, cuddly', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764168387_2.png', 'assets/img/uploads/qr/217_QR.png', '', NULL, '2025-11-29 17:29:42', NULL),
(218, 'Nala', 'Dog', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Nala may be shy at first, but she’s one of the sweetest dogs waiting for her chance to shine. Abandoned outside the shelter at just 2 months old, she grew up quietly in the background and often overlooked simply because she’s gentle and reserved.\r\n\r\nNow finally featured as adoptable, Nala is ready for a family who will notice her soft heart and give her the love she’s always deserved. With patience and kindness, she blossoms into a loyal, affectionate companion.\r\n\r\n(summary): shy, gentle, sweet, overlooked, affectionate, loyal', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764168800_nala.png', 'assets/img/uploads/qr/218_QR.png', '', NULL, '2025-11-26 14:53:20', NULL),
(219, 'Tisay', 'Dog', NULL, '', 'Female', 'Pending', '3', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', 'Tisay is a gentle girl with a quiet strength, rescued from the streets of Calamba when she was just 6 months old. She was dazed, scared, and completely unable to fend for herself—but with time and care, she has grown into a calm and sweet companion.\r\n\r\nTisay is still a bit wary at first, but she warms up beautifully once she feels safe. She just needs someone patient who can show her the kindness she has always deserved.\r\n\r\n(summary): gentle, cautious, sweet, calm, shy, resilient', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764169412_TISAY.png', 'assets/img/uploads/qr/219_QR.png', '', NULL, '2025-11-29 17:37:45', NULL),
(220, 'Palen', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441150_77.png', 'assets/img/uploads/qr/220_QR.png', '', NULL, '2025-11-29 18:34:39', NULL),
(221, 'Sisi', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441266_99.png', 'assets/img/uploads/qr/221_QR.png', '', NULL, '2025-11-29 18:34:26', NULL),
(222, 'Muni', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'No', 'No', 'No', 'No', 'No', 'assets/img/uploads/animals/1764441344_78.png', 'assets/img/uploads/qr/222_QR.png', '', NULL, '2025-11-29 18:35:44', NULL),
(223, 'Myra', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'No', 'No', 'No', 'No', 'No', 'assets/img/uploads/animals/1764441393_79.png', 'assets/img/uploads/qr/223_QR.png', '', NULL, '2025-11-29 18:36:33', NULL),
(224, 'Manda', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441450_98.png', 'assets/img/uploads/qr/224_QR.png', '', NULL, '2025-11-29 18:37:30', NULL),
(225, 'Dayong', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441510_97.png', 'assets/img/uploads/qr/225_QR.png', '', NULL, '2025-11-29 18:38:30', NULL),
(226, 'Mandy', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441545_80.png', 'assets/img/uploads/qr/226_QR.png', '', NULL, '2025-11-29 18:39:05', NULL),
(227, 'Sanji', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441632_96.png', 'assets/img/uploads/qr/227_QR.png', '', NULL, '2025-11-29 18:40:32', NULL),
(228, 'Mando', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441685_81.png', 'assets/img/uploads/qr/228_QR.png', '', NULL, '2025-11-29 18:41:25', NULL),
(229, 'Yulo', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441720_95.png', 'assets/img/uploads/qr/229_QR.png', '', NULL, '2025-11-29 18:42:01', NULL);
INSERT INTO `animal` (`animalId`, `animalName`, `species`, `personality`, `breed`, `gender`, `status`, `age`, `birthday`, `intakeType`, `intakeDate`, `conditions`, `description`, `antiRabies`, `vaccine`, `neutered`, `deticked`, `dewormed`, `image`, `qr_code`, `approve`, `nfTagId`, `updated_at`, `personality_field`) VALUES
(230, 'Dee', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441745_82.png', 'assets/img/uploads/qr/230_QR.png', '', NULL, '2025-11-29 18:42:25', NULL),
(231, 'Migs', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441775_94.png', 'assets/img/uploads/qr/231_QR.png', '', NULL, '2025-11-29 18:42:55', NULL),
(232, 'Shara', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441809_83.png', 'assets/img/uploads/qr/232_QR.png', '', NULL, '2025-11-29 18:43:29', NULL),
(233, 'Dusty', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441869_93.png', 'assets/img/uploads/qr/233_QR.png', '', NULL, '2025-11-29 18:44:29', NULL),
(234, 'Dannie', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764441906_84.png', 'assets/img/uploads/qr/234_QR.png', '', NULL, '2025-11-29 18:45:06', NULL),
(235, 'Kitten', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442013_92.png', 'assets/img/uploads/qr/235_QR.png', '', NULL, '2025-11-29 18:46:55', NULL),
(237, 'Bina', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442082_85.png', 'assets/img/uploads/qr/237_QR.png', '', NULL, '2025-11-29 18:48:02', NULL),
(238, 'Lita', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442170_91.png', 'assets/img/uploads/qr/238_QR.png', '', NULL, '2025-11-29 18:49:30', NULL),
(239, 'Rasa', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442204_90.png', 'assets/img/uploads/qr/239_QR.png', '', NULL, '2025-11-29 18:50:05', NULL),
(240, 'Dayna', 'Cat', NULL, '', 'Male', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442242_86.png', 'assets/img/uploads/qr/240_QR.png', '', NULL, '2025-11-29 18:50:42', NULL),
(241, 'Tala', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Stray', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442299_89.png', 'assets/img/uploads/qr/241_QR.png', '', NULL, '2025-11-29 18:51:39', NULL),
(242, 'Dropie', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442332_100.png', 'assets/img/uploads/qr/242_QR.png', '', NULL, '2025-11-29 18:52:12', NULL),
(243, 'Hope', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Return to Rescue', '0000-00-00', 'Healthy', '', 'No', 'No', 'No', 'No', 'No', 'assets/img/uploads/animals/1764442418_87.png', 'assets/img/uploads/qr/243_QR.png', '', NULL, '2025-11-29 18:53:38', NULL),
(244, 'Romi', 'Cat', NULL, '', 'Female', 'Adoptable', '0', '0000-00-00', 'Abandoned', '0000-00-00', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/1764442456_88.png', 'assets/img/uploads/qr/244_QR.png', '', NULL, '2025-11-29 18:54:16', NULL),
(246, 'dasdsa', 'Dog', NULL, '', 'Male', 'Adoptable', '12', '2025-12-09', 'Stray', '2025-12-09', 'Healthy', '', 'Yes', 'Yes', 'Yes', 'Yes', 'Yes', 'assets/img/uploads/animals/default.jpg', NULL, '', NULL, '2025-12-09 05:58:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `design_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `design_id`, `qty`, `created_at`) VALUES
(1, 0, 4, 2, 1, '2025-08-26 08:15:32');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `post_id` int(30) NOT NULL,
  `comment` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `post_id`, `comment`, `date_created`) VALUES
(1, 1, 4, 'test', '2020-11-18 01:41:36'),
(2, 1, 4, '1', '2020-11-18 01:42:41'),
(3, 1, 3, 'sample only', '2020-11-18 01:47:22'),
(4, 1, 4, '123', '2020-11-18 02:03:06'),
(5, 1, 4, 'w', '2020-11-18 02:03:54'),
(6, 1, 4, 'test', '2020-11-18 02:04:05'),
(7, 1, 4, 'ww', '2020-11-18 02:04:59'),
(1, 1, 4, 'test', '2020-11-18 01:41:36'),
(2, 1, 4, '1', '2020-11-18 01:42:41'),
(3, 1, 3, 'sample only', '2020-11-18 01:47:22'),
(4, 1, 4, '123', '2020-11-18 02:03:06'),
(5, 1, 4, 'w', '2020-11-18 02:03:54'),
(6, 1, 4, 'test', '2020-11-18 02:04:05'),
(7, 1, 4, 'ww', '2020-11-18 02:04:59');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `donation_date` date DEFAULT NULL,
  `message` text DEFAULT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `name`, `email`, `amount`, `donation_date`, `message`, `transaction_id`, `created_at`) VALUES
(2, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(3, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(4, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(5, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(6, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(7, '', '', 0.00, NULL, NULL, '', '2025-08-15 04:36:50'),
(8, 'kia', 'kia@gmail.com', 150.00, '2025-08-15', 'test1', '3KY73137616566040', '2025-08-15 04:44:33'),
(9, 'denise', 'kia@gmail.com', 100.00, '2025-08-15', 'test2', '2TW98928F3818243N', '2025-08-15 05:03:32'),
(10, 'joy', 'kia@gmail.com', 500.00, '2025-08-16', 'test3', '4PB3450313240825T', '2025-08-15 05:13:14'),
(11, 'kj', 'kia@gmail.com', 200.00, '2025-08-16', 'test3', '2K934130A94279055', '2025-08-15 05:14:32'),
(12, 'jd', 'kia@gmail.com', 1500.00, '2025-08-16', 'test7', '1FD7247380600102V', '2025-08-15 05:21:07'),
(13, 'kisha', 'kia@gmail.com', 100.00, '2025-08-15', 'testing', '9DA001252G825402X', '2025-08-15 05:27:20'),
(14, 'joycee', 'kia@gmail.com', 100.00, '2025-08-16', 'sample', '6SC1390794700492X', '2025-08-15 05:36:29'),
(15, 'Andrie', 'kia@gmail.com', 500.00, '2025-08-15', 'try', '5B553002AJ9263947', '2025-08-15 07:11:45'),
(16, 'Joyce Denise', 'kia@gmail.com', 50.00, '2025-08-15', 'tryyyy ulit', '66J04995CS5788112', '2025-08-15 07:36:38'),
(17, 'Joyce Denise', 'kia@gmail.com', 250.00, '2025-08-18', 'testing', '4AF83776FM9146407', '2025-08-18 05:48:23'),
(18, 'jd', 'kia@gmail.com', 100.00, '2025-08-23', 'sample', '7VN880749E2705251', '2025-08-23 03:46:49'),
(19, 'han', 'hana@gmail.com', 50.00, '2025-08-23', 'test', '3HM391770W091290M', '2025-08-23 04:24:43'),
(20, 'secret', 'vingnovanesa@gmail.com', 100.00, '2025-08-23', 'Inyo na po yan', '4CK723602A540571R', '2025-08-23 05:13:10'),
(21, 'Vanesa', 'vingnovanesa@gmail.com', 200.00, '2025-08-23', 'Gshhshshhshs', '0BV69763K5180325N', '2025-08-23 05:43:18'),
(22, 'jm', 'jm@gmail.com', 100.00, '2025-08-23', 'test', '45V223719C891873L', '2025-08-23 06:03:22'),
(23, 'Kelvin ', 'sb-vysko45315651@personal.example.com', 1000.00, '2025-08-23', 'Hsjsbesjjnaganqgw', '24C571986C5339600', '2025-08-23 11:46:46'),
(24, 'Jd', 'jd@gmail.com', 100.00, '2025-08-23', 'Test', '4BB96842PY8352309', '2025-08-23 11:51:19'),
(25, 'Kelvin', 'sb-vysko45315651@personal.example.com', 1000.00, '2025-08-23', 'Hajahbwjqgn', '5XC2745688990573D', '2025-08-23 11:52:32'),
(26, 'leean', 'leean@gmail.com', 50.00, '2025-08-25', 'test', '5EU183077J1949701', '2025-08-25 09:00:34'),
(27, 'zel', 'zel@gmail.com', 100.00, '2025-08-25', 'test', '63A75732LS863030E', '2025-08-25 10:23:23'),
(28, 'test', 'test@gmail.com', 100.00, '2025-08-25', 'test', '15R74634A56720023', '2025-08-25 10:48:30'),
(29, 'james', 'james@gmail.com', 100.00, '2025-08-25', 'testdrive', '5BG99271A5482151H', '2025-08-25 11:16:22'),
(30, 'Volunteer', 'volunteerorg@gmail.com', 500.00, '2025-08-25', 'sample', '3JR09494A1610135R', '2025-08-25 11:30:54'),
(31, 'Denise', 'Denise@gmail.com', 100.00, '2025-08-25', 'Testing ', '3B1153132Y893893K', '2025-08-25 11:58:36'),
(32, 'van', 'vanesa@gmail.com', 100.00, '2025-08-26', 'test', '1EC12985436322145', '2025-08-26 02:53:27'),
(33, 'Joseph', 'joseph@gmail.com', 50.00, '2025-08-26', 'sample', '0GX233640J766543R', '2025-08-26 02:57:38'),
(34, 'Jd', 'jd@gmail.com', 100.00, '2025-08-26', 'Test', '5HM03379H3497812R', '2025-08-26 03:19:33'),
(35, 'jaja', 'jaja@gmail.com', 50.00, '2025-08-26', 'test', '9MV9012978439684D', '2025-08-26 08:47:11'),
(36, 'Andrie', 'Andrie@gmail.com', 100.00, '2025-08-27', 'sandbox testing', '8GK09130SW211590L', '2025-08-27 01:51:47'),
(37, 'Joyce', 'joyce@gmail.com', 100.00, '2025-08-28', 'Testing', '9LC41202XU918572G', '2025-08-28 01:17:29'),
(38, 'Kia', 'Kia@gmail.com', 50.00, '2025-08-28', 'testing', '9SL11869KR0983935', '2025-08-28 04:12:53');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `eventId` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `event_date` date NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `adminId` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`eventId`, `title`, `description`, `event_date`, `image`, `adminId`, `created_at`) VALUES
(14, 'A Queen with a Heart', 'Ms. Universe Latvia 2024, Marija Vicinska, has chosen SECASPI as her official charity cause for Miss Universe! 🐾💖 She visited our shelter, spent time with our rescues, and even donated food for our cats and dogs. Her kindness truly shines! ✨', '2024-06-12', '1758076219_Picture3.jpg', 8, '2025-09-17 02:30:19');

-- --------------------------------------------------------

--
-- Table structure for table `event_images`
--

CREATE TABLE `event_images` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `featured_animals`
--

CREATE TABLE `featured_animals` (
  `id` int(11) NOT NULL,
  `animalId` int(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `featured_animals`
--

INSERT INTO `featured_animals` (`id`, `animalId`, `created_at`) VALUES
(7, 22, '2025-08-24 08:37:41'),
(9, 20, '2025-08-25 04:02:10'),
(11, 57, '2025-08-28 20:50:50'),
(12, 19, '2025-08-29 08:08:06');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `postId` int(10) NOT NULL,
  `imagePath` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `post_id` int(30) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `post_id`, `date_created`) VALUES
(4, 1, 3, '2020-11-18 00:42:55'),
(8, 1, 8, '2020-11-18 10:28:02'),
(9, 1, 4, '2020-11-18 11:12:18'),
(4, 1, 3, '2020-11-18 00:42:55'),
(8, 1, 8, '2020-11-18 10:28:02'),
(9, 1, 4, '2020-11-18 11:12:18');

-- --------------------------------------------------------

--
-- Table structure for table `newsfeed`
--

CREATE TABLE `newsfeed` (
  `id` int(100) NOT NULL,
  `username` varchar(255) NOT NULL,
  `postTime` datetime NOT NULL DEFAULT current_timestamp(),
  `postText` varchar(2500) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsfeed`
--

INSERT INTO `newsfeed` (`id`, `username`, `postTime`, `postText`, `image`) VALUES
(14, 'Abigail Edillo', '2024-05-01 02:27:23', 'Brevity, conciseness refer to the use of few words in speaking. Brevity emphasizes the short duration of speech: a response reduced to extreme brevity. Conciseness emphasizes compactness of expression: Her prose is clear in spite of great conciseness.', 'img/66318c6b4b416.png'),
(15, 'Abi', '2024-05-01 02:28:30', 'sdffdsf', 'img/66318caebe593.png'),
(16, 'Abi', '2024-05-01 02:30:22', 'dfsf', 'img/66318d1e795b7.png'),
(17, 'Abigail Edillo', '2024-05-01 02:32:12', 'Brevity, conciseness refer to the use of few words in speaking. Brevity emphasizes the short duration of speech: a response reduced to extreme brevity. Conciseness emphasizes compactness of expression: Her prose is clear in spite of great conciseness.', 'img/66318d8ca464d.jpg'),
(18, 'abi', '2024-05-01 02:32:44', 'dfsfsdf', 'img/66318dac3e624.png'),
(19, 'Abigail Edillo', '2024-05-01 02:33:59', 'ewrwerw', 'img/66318df75c6f2.png'),
(20, 'dfsf', '2024-05-01 02:38:26', 'dfdsfdf', 'img/66318f02493b9.jpg'),
(21, 'Abigail', '2024-05-01 09:47:19', 'TEST', ''),
(22, 'Abigail', '2024-05-01 09:47:42', 'Hello', 'canvas-image.png'),
(23, 'rwee', '2024-05-01 03:49:57', 'gdfgdf', 'img/66319fc514d67.png'),
(24, 'tfsdgsdf', '2024-05-02 11:54:51', 'dfsdfsdfdsfdf', 'img/663362eb971fd.png'),
(25, 'Abigail Edillo', '2024-05-02 12:29:03', 'gdfgdfgfdg', 'img/66336aef4f0ae.jpg'),
(26, 'Abigail Edillo', '2024-05-04 06:56:57', 'A genetically modified animal is one whose genetic material has been altered by adding, changing or removing certain DNA sequences in a way that does not occur naturally. This process is carried out to introduce a new trait or change a characteristic such as the disease resistance of an animal.', 'img/6635c01909bf6.png'),
(27, 'tgedgert', '2024-05-04 06:59:31', 'rtet', 'img/6635c0b314b63.jpg'),
(28, 'guhujgh', '2024-05-04 08:15:05', 'ughiugu', 'img/6635d269df7f7.png'),
(29, 'dsaf', '2024-05-04 08:19:02', 'dfsdf', 'img/6635d356d95b9.png');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `target` enum('user','admin') DEFAULT 'user',
  `type` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `userId`, `target`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(36, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.', 1, '2025-10-11 11:11:11'),
(37, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.', 1, '2025-10-11 13:15:23'),
(38, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.\n\nWe’re sorry, but your appointment has been disapproved for the following reason:\nhindi available ang shelter\n\nPlease review and reschedule if necessary. Thank you for your understanding.', 1, '2025-10-11 13:15:42'),
(39, 8, 'user', '', 'Appointment Approved', '<b>Your appointment has been approved.</b><br><br>Congratulations!  Your appointment has been approved. Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-11 13:22:09'),
(40, 8, 'user', '', 'Appointment Approved', '<b>Your appointment has been approved.</b> Congratulations! Your appointment has been approved. Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-11 13:34:44'),
(41, 8, 'user', '', 'Appointment Approved', '<b>Your appointment has been approved.</b> Congratulations! Your appointment has been approved. Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-11 13:34:50'),
(44, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved. We’re sorry, but your appointment has been disapproved for the following reason: <b>wwwwwwwwww</b> Please review and reschedule if necessary. Thank you for your understanding.', 1, '2025-10-11 13:36:25'),
(45, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved. Congratulations! Your appointment has been approved. Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-12 02:28:31'),
(46, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved. We’re sorry, but your appointment has been disapproved for the following reason: <b>hjvjv</b> Please review and reschedule if necessary. Thank you for your understanding.', 1, '2025-10-12 02:29:03'),
(48, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.\nayoko', 1, '2025-10-15 05:45:06'),
(50, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-15 09:14:06'),
(51, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> vxdgggggggh', 1, '2025-10-15 09:15:06'),
(53, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-10-15 09:48:18'),
(65, 57, 'admin', 'appointment', 'BRIDAL SHOWER AND BIRTHDAY CELEBRATION', '  set an appointment request to visit in the shelter for BRIDAL SHOWER AND BIRTHDAY CELEBRATION', 1, '2025-10-31 13:58:19'),
(67, 22, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-05 09:09:53'),
(68, 22, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-05 09:10:00'),
(69, 22, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-05 09:10:07'),
(70, 22, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-05 09:10:13'),
(71, 57, 'admin', 'appointment', 'ddddddddddd', '  set an appointment request to visit in the shelter for ddddddddddd', 1, '2025-11-10 03:07:17'),
(72, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 1, '2025-11-10 03:07:38'),
(73, 57, 'admin', 'appointment', 'jn', '<b>Vanesa Vingno</b> set an appointment request for <b>jn</b><br>\r\n        Date: Nov 10, 2025 01:58 PM to Nov 10, 2025 01:58 PM', 1, '2025-11-10 05:58:30'),
(74, 57, 'admin', 'appointment', 'jnhh', '<b>Vanesa Vingno</b> set an appointment request for <b>jnhh</b><br>\r\n        Date: Nov 10, 2025 01:58 PM to Nov 10, 2025 01:58 PM', 1, '2025-11-10 06:01:31'),
(75, 57, 'admin', 'appointment', 'xas', '<b>Vanesa Vingno</b> set an appointment request for <b>xas</b><br>\r\n        Date: Nov 12, 2025 08:22 AM to Nov 12, 2025 08:22 AM', 1, '2025-11-12 00:22:16'),
(76, 65, 'admin', 'appointment', 'xas', '<b>Vanesa Vingno</b> set an appointment request for <b>xas</b><br>\r\n        Date: Nov 12, 2025 08:22 AM to Nov 12, 2025 08:22 AM', 1, '2025-11-12 00:22:16'),
(77, 57, 'admin', 'appointment', 'gd', '<b>Vanesa Vingno</b> set an appointment request for <b>gd</b><br>\r\n        Date: Nov 12, 2025 08:27 AM to Nov 12, 2025 08:27 AM', 1, '2025-11-12 00:27:32'),
(78, 65, 'admin', 'appointment', 'gd', '<b>Vanesa Vingno</b> set an appointment request for <b>gd</b><br>\r\n        Date: Nov 12, 2025 08:27 AM to Nov 12, 2025 08:27 AM', 1, '2025-11-12 00:27:32'),
(79, 57, 'admin', 'appointment', 'sssdd', '<b>Vanesa Vingno</b> set an appointment request for <b>sssdd</b><br>\r\n        Date: Nov 12, 2025 08:39 AM to Nov 12, 2025 08:39 AM', 1, '2025-11-12 00:39:52'),
(80, 65, 'admin', 'appointment', 'sssdd', '<b>Vanesa Vingno</b> set an appointment request for <b>sssdd</b><br>\r\n        Date: Nov 12, 2025 08:39 AM to Nov 12, 2025 08:39 AM', 1, '2025-11-12 00:39:52'),
(81, 57, 'admin', 'appointment', '77', '<b>Vanesa Vingno</b> set an appointment request for <b>77</b><br>\r\n        Date: Nov 12, 2025 08:59 AM to Nov 12, 2025 08:59 AM', 1, '2025-11-12 00:59:15'),
(82, 65, 'admin', 'appointment', '77', '<b>Vanesa Vingno</b> set an appointment request for <b>77</b><br>\r\n        Date: Nov 12, 2025 08:59 AM to Nov 12, 2025 08:59 AM', 1, '2025-11-12 00:59:15'),
(83, 57, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\n        Date: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 01:00:34'),
(84, 65, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\n        Date: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 01:00:34'),
(85, 57, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\nDate: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 02:00:05'),
(86, 65, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\nDate: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 02:00:05'),
(87, 57, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\nDate: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 02:00:14'),
(88, 65, 'admin', 'appointment', 'dfv', '<b>Vanesa Vingno</b> set an appointment request for <b>dfv</b><br>\r\nDate: Nov 12, 2025 09:00 AM to Nov 12, 2025 09:00 AM', 1, '2025-11-12 02:00:14'),
(89, 57, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:35'),
(90, 65, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:35'),
(91, 57, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:40'),
(92, 65, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:40'),
(93, 57, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:44'),
(94, 65, 'admin', 'appointment', 'rrr', '<b>Vanesa Vingno</b> set an appointment request for <b>rrr</b><br>\r\nDate: Nov 12, 2025 10:00 AM to Nov 12, 2025 04:00 AM', 1, '2025-11-12 02:00:44'),
(98, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>AX</b><br>\r\n                              Date: Nov 14, 2025 01:29 PM to Nov 14, 2025 01:29 PM', 1, '2025-11-14 05:29:34'),
(99, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>ry</b><br>\r\n                              Date: Nov 14, 2025 01:49 PM to Nov 14, 2025 01:49 PM', 1, '2025-11-14 05:49:36'),
(100, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>etfst</b><br>\r\n                              Date: Nov 14, 2025 01:59 PM to Nov 14, 2025 01:59 PM', 1, '2025-11-14 05:59:42'),
(101, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-14 06:00:17'),
(102, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-14 06:10:29'),
(103, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-14 06:10:33'),
(104, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>as</b><br>\r\n                              Date: Nov 14, 2025 02:11 PM to Dec 06, 2025 02:11 PM', 1, '2025-11-14 06:11:02'),
(105, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>dddd</b><br>\r\n                              Date: Nov 14, 2025 02:12 PM to Nov 14, 2025 02:12 PM', 1, '2025-11-14 06:12:02'),
(106, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>ddddddg</b><br>\r\n                              Date: Nov 14, 2025 03:28 PM to Nov 14, 2025 03:28 PM', 1, '2025-11-14 07:28:07'),
(107, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>zvsdg</b><br>\r\n                              Date: Nov 25, 2025 04:27 PM to Nov 25, 2025 04:27 PM', 1, '2025-11-25 08:27:49'),
(108, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>rgdr</b><br>\r\n                              Date: Nov 25, 2025 04:47 PM to Nov 25, 2025 04:48 PM', 1, '2025-11-25 08:47:55'),
(109, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-25 08:48:09'),
(110, 57, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> hghhtyrt', 0, '2025-11-25 08:49:00'),
(111, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-11-25 09:54:20'),
(112, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>eweww</b><br>\r\n                              Date: Nov 27, 2025 09:21 PM to Nov 27, 2025 09:21 PM', 1, '2025-11-27 13:21:02'),
(113, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>efe</b><br>\r\n                              Date: Nov 28, 2025 11:14 PM to Nov 28, 2025 11:14 PM', 1, '2025-11-28 15:14:05'),
(114, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>fb</b><br>\r\n                              Date: Nov 28, 2025 11:39 PM to Nov 28, 2025 11:39 PM', 1, '2025-11-28 15:39:22'),
(115, 8, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> gggggg', 0, '2025-11-28 15:40:14'),
(116, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 05:58:22'),
(117, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>sd</b><br>\r\n                              Date: Dec 03, 2025 01:59 PM to Dec 03, 2025 02:01 PM', 1, '2025-12-03 06:01:04'),
(118, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 06:01:34'),
(119, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 06:01:39'),
(120, 57, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> cfgtg', 0, '2025-12-03 07:24:11'),
(121, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 07:40:51'),
(122, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>dfxhb</b><br>\r\n                              Date: Dec 03, 2025 03:41 PM to Dec 03, 2025 03:41 PM', 1, '2025-12-03 07:41:26'),
(123, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 07:47:51'),
(124, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 07:53:40'),
(125, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 07:53:45'),
(126, 57, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-03 08:07:41'),
(127, 57, 'user', '', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> ,nn', 0, '2025-12-03 08:07:51'),
(128, 57, 'admin', 'appointment', 'New Appointment Request', '<b>paul manzanero</b> set an appointment request for <b>das</b><br>\r\n                              Date: Dec 01, 2025 07:50 PM to Nov 30, 2025 07:50 PM', 1, '2025-12-03 11:50:02'),
(129, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>asxsas</b><br>\r\n                              Date: Dec 04, 2025 08:50 AM to Dec 04, 2025 08:50 AM', 1, '2025-12-04 00:50:08'),
(130, 8, 'user', '', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-04 01:00:30'),
(131, 8, 'user', 'appointment_status', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-04 01:40:18'),
(132, 8, 'user', 'appointment_status', 'Appointment Disapproved', 'Your appointment has been disapproved.<br><br><strong>Reason:</strong> a', 0, '2025-12-04 01:40:26'),
(133, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Vanesa Vingno</b> set an appointment request for <b>dxcsz</b><br>\r\n                              Date: Dec 04, 2025 01:25 PM to Dec 04, 2025 01:25 PM', 1, '2025-12-04 05:25:13'),
(134, 8, 'user', 'appointment_status', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-04 05:25:28'),
(135, 57, 'user', 'appointment_status', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-04 05:28:55'),
(136, 57, 'admin', 'appointment', 'New Appointment Request', '<b>Bry Zyx</b> set an appointment request for <b>alamats</b><br>\r\n                              Date: Dec 05, 2025 06:02 AM to Dec 04, 2025 09:05 AM', 1, '2025-12-04 08:00:39'),
(137, 68, 'user', 'appointment_status', 'Appointment Approved', 'Your appointment has been approved.<br><br>Please make sure to arrive on time. We look forward to seeing you!', 0, '2025-12-04 08:01:39'),
(138, 57, 'admin', 'appointment', 'New Appointment Request', '<b>paul manzanero</b> set an appointment request for <b>d</b><br>\r\n                              Date: Dec 09, 2025 03:13 PM to Dec 09, 2025 03:13 PM', 0, '2025-12-09 07:13:31'),
(139, 57, 'admin', 'appointment', 'New Appointment Request', '<b>paul manzanero</b> set an appointment request for <b>das</b><br>\r\n                              Date: Dec 09, 2025 03:25 PM to Dec 09, 2025 03:25 PM', 0, '2025-12-09 07:25:35');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total`, `payment_method`, `status`, `created_at`) VALUES
(1, 8, 330.00, 'COD', 'Pending', '2025-08-26 11:13:27'),
(2, 9, 400.00, 'cod', 'Pending', '2025-08-27 10:37:27'),
(3, 9, 400.00, 'paymongo', 'Pending', '2025-08-27 10:57:01'),
(4, 9, 950.00, 'paymongo', 'Pending', '2025-08-27 11:18:13'),
(5, 9, 330.00, 'paymongo', 'Pending', '2025-08-27 11:21:06'),
(6, 9, 400.00, 'paymongo', 'Pending', '2025-08-27 11:41:45'),
(7, 8, 4780.00, 'cod', 'Pending', '2025-08-29 04:13:00'),
(8, 8, 330.00, 'cod', 'Pending', '2025-08-29 06:28:28'),
(9, 8, 330.00, 'cod', 'Pending', '2025-08-29 07:21:40'),
(10, 8, 330.00, 'cod', 'Pending', '2025-08-29 08:01:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `design_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `design_id`, `qty`, `price`) VALUES
(1, 1, 5, 9, 1, 330.00),
(2, 2, 4, 18, 1, 400.00),
(3, 3, 4, 18, 1, 400.00),
(4, 4, 4, 18, 1, 400.00),
(5, 4, 4, 18, 1, 400.00),
(6, 4, 7, 22, 1, 150.00),
(7, 5, 5, 7, 1, 330.00),
(8, 6, 4, 18, 1, 400.00),
(9, 7, 5, 5, 2, 330.00),
(10, 7, 5, 5, 2, 330.00),
(11, 7, 5, 5, 2, 330.00),
(12, 7, 4, 18, 3, 400.00),
(13, 7, 4, 18, 3, 400.00),
(14, 7, 4, 28, 1, 400.00),
(15, 8, 5, 8, 1, 330.00),
(16, 9, 5, 7, 1, 330.00),
(17, 10, 5, 8, 1, 330.00);

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `text` varchar(255) NOT NULL,
  `created` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(30) NOT NULL,
  `user_id` int(30) NOT NULL,
  `content` text NOT NULL,
  `type` int(11) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `type`, `date_created`) VALUES
(4, 1, 'asdasdasd\r\nasda\r\nsdasd\r\nasd\r\nasd\r\nasd\r\nasd\r\nasdasd\r\nasd', 0, '2020-11-18 00:01:29'),
(4, 1, 'asdasdasd\r\nasda\r\nsdasd\r\nasd\r\nasd\r\nasd\r\nasd\r\nasdasd\r\nasd', 0, '2020-11-18 00:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `main_image` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `main_image`, `price`, `quantity`, `created_at`) VALUES
(4, 'SECASPI (Second Chance Aspin Shelter Philippines Incorporated) - CAP', 'uploads/cap1.webp', 400.00, -4, '2025-08-26 01:23:57'),
(5, ' Throw pillow case/bag SECASPI (Second Chance Aspin Shelter Philippines Incorporated)', 'uploads/pillow3.webp', 330.00, 9, '2025-08-26 02:14:01'),
(7, 'TOTE BAG - SECASPI (Second Chance Aspin Shelter Philippines Incorporated) ', 'uploads/bag1.webp', 150.00, 9, '2025-08-26 05:17:14');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_path`) VALUES
(2, 4, 'uploads/cap2.webp'),
(5, 5, 'uploads/pillow4.webp'),
(7, 5, 'uploads/pillow2.webp'),
(8, 5, 'uploads/pillow1.webp'),
(9, 5, 'uploads/pillow5.webp'),
(18, 4, 'uploads/cap4.webp'),
(21, 7, 'uploads/bag2.webp'),
(22, 7, 'uploads/bag3.webp'),
(23, 7, 'uploads/bag4.webp'),
(24, 7, 'uploads/bag5.webp'),
(28, 4, 'uploads/cap3.webp');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_list`
--

CREATE TABLE `schedule_list` (
  `id` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule_list`
--

INSERT INTO `schedule_list` (`id`, `userId`, `title`, `description`, `start_datetime`, `end_datetime`, `status`, `created_at`, `updated_at`, `reason`) VALUES
(28, 22, 'rgdrg', 'gdgdrg', '2025-08-21 10:45:00', '2025-08-21 10:45:00', 'Approved', '2025-08-21 02:46:01', '2025-11-05 09:09:53', ''),
(29, 22, ' cxvdgd', 'gdghdh', '2025-08-21 11:39:00', '2025-08-21 11:39:00', 'Approved', '2025-08-21 03:39:56', '2025-11-05 09:10:00', ''),
(31, 22, 'rt', 'rter', '2025-08-21 11:41:00', '2025-08-21 11:41:00', 'Approved', '2025-08-21 03:41:13', '2025-11-05 09:10:07', ''),
(33, 22, ' vj', 'hgjfgf', '2025-08-21 12:24:00', '2025-08-21 12:24:00', 'Approved', '2025-08-21 04:24:51', '2025-11-05 09:10:13', ''),
(34, 22, 'awdwf', 'werwe', '2025-08-21 14:12:00', '2025-08-21 14:12:00', 'Approved', '2025-08-21 06:12:52', '2025-08-29 07:32:19', ''),
(37, 22, '78i7i67i67', 'i67utujftthftyt', '2025-08-21 14:26:00', '2025-08-21 14:26:00', 'Pending', '2025-08-21 06:26:18', '2025-08-21 06:26:18', NULL),
(39, 22, 'reyyyyyyyyyyyyy', 'r5uuuuuuu', '2025-08-21 14:35:00', '2025-08-21 14:35:00', 'Pending', '2025-08-21 06:35:14', '2025-08-21 06:35:14', NULL),
(41, 24, 'Pet program visitation', 'Feeding program', '2025-08-23 12:00:00', '2025-08-22 17:12:00', 'Pending', '2025-08-22 06:12:51', '2025-08-22 06:12:51', NULL),
(47, 8, 'volunteer', 'want to visit ', '2025-08-29 14:26:00', '2025-08-29 16:27:00', 'Disapproved', '2025-08-29 06:27:03', '2025-10-12 02:29:03', 'hjvjv'),
(48, 8, ' volunteer', 'whghh', '2025-08-29 15:59:00', '2025-08-29 17:59:00', 'Disapproved', '2025-08-29 08:00:01', '2025-10-15 05:45:06', 'ayoko'),
(49, 8, 'yrsee', 'eeesy4', '2025-10-15 17:06:00', '2025-10-15 17:06:00', 'Approved', '2025-10-15 09:10:52', '2025-10-15 09:48:18', ''),
(51, 8, 'ytju', 'tut8', '2025-10-16 14:28:00', '2025-10-16 14:28:00', 'Pending', '2025-10-16 06:28:46', '2025-10-16 06:28:46', NULL),
(54, 8, 'ddddddddddd', 'dddddddd', '2025-11-10 11:07:00', '2025-11-10 11:07:00', 'Approved', '2025-11-10 03:07:17', '2025-11-10 03:07:38', ''),
(57, 8, 'xas', 'wdddd', '2025-11-12 08:22:00', '2025-11-12 08:22:00', 'Pending', '2025-11-12 00:22:16', '2025-11-12 00:22:16', NULL),
(58, 8, 'gd', 'dg', '2025-11-12 08:27:00', '2025-11-12 08:27:00', 'Pending', '2025-11-12 00:27:32', '2025-11-12 00:27:32', NULL),
(59, 8, 'sssdd', 'dddd', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:39:52', '2025-11-12 00:39:52', NULL),
(60, 8, 'sssdd', 'dddd', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:42:46', '2025-11-12 00:42:46', NULL),
(61, 8, 'sssdd', 'dddd', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:49:12', '2025-11-12 00:49:12', NULL),
(62, 8, 'sssdd', 'dddd', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:49:20', '2025-11-12 00:49:20', NULL),
(63, 8, 'sssdd', 'dddd', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:55:05', '2025-11-12 00:55:05', NULL),
(64, 8, 'sssdddh', 'dddddh', '2025-11-12 08:39:00', '2025-11-12 08:39:00', 'Pending', '2025-11-12 00:55:14', '2025-11-12 00:55:14', NULL),
(66, 8, 'dfv', 'dfv', '2025-11-12 09:00:00', '2025-11-12 09:00:00', 'Pending', '2025-11-12 01:00:34', '2025-11-12 01:00:34', NULL),
(67, 8, 'dfv', 'dfv', '2025-11-12 09:00:00', '2025-11-12 09:00:00', 'Pending', '2025-11-12 02:00:05', '2025-11-12 02:00:05', NULL),
(68, 8, 'dfv', 'dfv', '2025-11-12 09:00:00', '2025-11-12 09:00:00', 'Pending', '2025-11-12 02:00:14', '2025-11-12 02:00:14', NULL),
(69, 8, 'rrr', 'rrrrrrr', '2025-11-12 10:00:00', '2025-11-12 04:00:00', 'Pending', '2025-11-12 02:00:35', '2025-11-12 02:00:35', NULL),
(70, 8, 'rrr', 'rrrrrrr', '2025-11-12 10:00:00', '2025-11-12 04:00:00', 'Pending', '2025-11-12 02:00:40', '2025-11-12 02:00:40', NULL),
(71, 8, 'rrr', 'rrrrrrr', '2025-11-12 10:00:00', '2025-11-12 04:00:00', 'Pending', '2025-11-12 02:00:44', '2025-11-12 02:00:44', NULL),
(72, 8, 'e', 'e', '2025-11-12 10:04:00', '2025-11-12 10:04:00', 'Pending', '2025-11-12 02:04:21', '2025-11-12 02:04:21', NULL),
(73, 8, 'wef', 'weeeeee', '2025-11-14 09:33:00', '2025-11-14 09:33:00', 'Pending', '2025-11-14 01:33:08', '2025-11-14 01:33:08', NULL),
(74, 8, 'wef', 'weeeeee', '2025-11-14 09:33:00', '2025-11-14 09:33:00', 'Pending', '2025-11-14 01:40:07', '2025-11-14 01:40:07', NULL),
(83, 57, 'AX', 'das', '2025-11-14 13:29:00', '2025-11-14 13:29:00', 'Approved', '2025-11-14 05:29:34', '2025-11-14 06:00:17', ''),
(84, 57, 'ry', 'yyyryyyyyyyyy', '2025-11-14 13:49:00', '2025-11-14 13:49:00', 'Pending', '2025-11-14 05:49:36', '2025-11-14 05:49:36', NULL),
(85, 57, 'etfst', 'errrrt', '2025-11-14 13:59:00', '2025-11-14 13:59:00', 'Approved', '2025-11-14 05:59:42', '2025-11-14 06:10:33', ''),
(86, 57, 'as', 'as', '2025-11-14 14:11:00', '2025-12-06 14:11:00', 'Pending', '2025-11-14 06:11:02', '2025-11-14 06:11:02', NULL),
(87, 57, 'dddd', 'dddddddd', '2025-11-14 14:12:00', '2025-11-14 14:12:00', 'Pending', '2025-11-14 06:12:02', '2025-11-14 06:12:02', NULL),
(89, 57, 'zvsdg', 'sgrgr', '2025-11-25 16:27:00', '2025-11-25 16:27:00', 'Pending', '2025-11-25 08:27:49', '2025-11-25 08:27:49', NULL),
(90, 57, 'rgdr', 'drgggg', '2025-11-25 16:47:00', '2025-11-25 16:48:00', 'Approved', '2025-11-25 08:47:55', '2025-11-25 09:54:20', ''),
(91, 8, 'eweww', 'eweewew', '2025-11-27 21:21:00', '2025-11-27 21:21:00', 'Pending', '2025-11-27 13:21:02', '2025-11-27 13:21:02', NULL),
(92, 8, 'efe', 'e', '2025-11-28 23:14:00', '2025-11-28 23:14:00', 'Pending', '2025-11-28 15:14:05', '2025-11-28 15:14:05', NULL),
(93, 8, 'fb', 'xfbh', '2025-11-28 23:39:00', '2025-11-28 23:39:00', 'Approved', '2025-11-28 15:39:22', '2025-12-03 05:58:22', ''),
(95, 57, 'dfxhb', 'xfhhhhhhhhh', '2025-12-03 15:41:00', '2025-12-03 15:41:00', 'Disapproved', '2025-12-03 07:41:26', '2025-12-03 08:07:51', ',nn'),
(97, 8, 'asxsas', 'xas', '2025-12-04 08:50:00', '2025-12-04 08:50:00', 'Approved', '2025-12-04 00:50:08', '2025-12-04 05:25:28', ''),
(98, 57, 'dxcsz', 'szdxc', '2025-12-04 13:25:00', '2025-12-04 13:25:00', 'Approved', '2025-12-04 05:25:13', '2025-12-04 05:28:55', ''),
(99, 68, 'alamats', 'oeasdasd', '2025-12-05 06:02:00', '2025-12-04 09:05:00', 'Approved', '2025-12-04 08:00:39', '2025-12-04 08:01:39', ''),
(100, 67, 'd', 'sdasdas', '2025-12-09 15:13:00', '2025-12-09 15:13:00', 'Pending', '2025-12-09 07:13:31', '2025-12-09 07:13:31', NULL),
(101, 67, 'das', 'dsadas', '2025-12-09 15:25:00', '2025-12-09 15:25:00', 'Pending', '2025-12-09 07:25:35', '2025-12-09 07:25:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `id` int(10) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upload`
--

INSERT INTO `upload` (`id`, `name`, `image`) VALUES
(1, 'Abi', '66317f8eab9b3.jpg'),
(2, 'Abigial', '66317fcf757e2.png'),
(3, 'Abi', '663182205e1ce.jpg'),
(4, 'Abi', '6631822a5bb8f.jpg'),
(5, 'efgfrg', '6631843cd290d.png'),
(6, 'fdsdsfs', '6631846bea468.png'),
(7, 'fdsdsfs', '663184a5eb5aa.png'),
(8, 'dfsf', '663184cdaa1df.png'),
(9, 'fdsgd', '6631854186534.png'),
(10, 'fdsgd', '663185464d7dd.png'),
(11, 'hvbjhvjh', '66318550d329c.png'),
(12, 'tgret', '66318576873e5.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(100) NOT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `gender` varchar(200) NOT NULL,
  `birthday` date NOT NULL,
  `emailAddress` varchar(100) NOT NULL,
  `contactNo` varchar(20) NOT NULL,
  `maritalStatus` varchar(200) NOT NULL,
  `citizenship` varchar(100) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'user',
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `profileImage` varchar(255) DEFAULT 'user.png',
  `otp_code` varchar(6) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `firstName`, `lastName`, `gender`, `birthday`, `emailAddress`, `contactNo`, `maritalStatus`, `citizenship`, `type`, `username`, `password`, `photo`, `location`, `profileImage`, `otp_code`, `is_verified`) VALUES
(8, 'Vanesa', 'Vingno', '1', '2002-02-14', 'vingnovanesa@gmail.com', '09956781921', '2', 'Filipino', 'user', 'Vanesa Vingno', '$2y$10$RELkTVIysE5f5pin8uaoVO9viokkoPxFfUeOOcKGjgitQU2FFamZ6', '', 'Purok 6, Camp Vicente Lim, Mayapa Calamba, Laguna', '1762238316_a20ae4eb-68dd-47df-b35b-4da530f1c7a4.jpg', NULL, 0),
(19, 'joseph', 'Castillo', '0', '2025-08-02', 'josephmichael171921@gmail.com', '09931439590', '0', 'Filipino', 'user', 'joseph24', '$2y$10$21i8ktUKrp3nZI2WrNY1Se01E0ika4/rzv0Sj/khvumHIYMxQUSDO', '', NULL, NULL, NULL, 0),
(22, 'Joyce', 'Claveria', '1', '2003-09-18', 'jdclaveria@gmail.com', '09956781921', '1', 'Filipino', 'user', 'Joyce', '$2y$10$QyH5RsVeNJ4hUV2HHSs47u1tNOH4uJIUT/LcBK0HIcsDobtNc3Vk6', '', '', '1759036646_a20ae4eb-68dd-47df-b35b-4da530f1c7a4.jpg', NULL, 0),
(24, 'Jd', 'Claveria ', '1', '2003-08-22', 'joycedenise121@gmail.com', '09658965765', '0', 'Pinoy', 'user', 'Jd', '$2y$10$eF3WYfj1rtjXPdItWcaoe.WkICeNKQtOE4YS3XVPxdYLGxWuLpAEq', '', 'Calamba ', '1762232752_logo.png', NULL, 0),
(27, 'Kelvin ', 'Molino', '0', '2000-11-16', 'molinokelvinandrie@gmail.com', '09786546765', '0', 'Filipino ', 'user', 'Kelvin11', '$2y$10$FYKZB0Qse0hCeT9wRqoQi.bqIam1zVl0WwIe0Ga2RLZ5b42UsViIi', '', 'Calamba', NULL, NULL, 0),
(33, 'Kia', 'K', '1', '2025-10-15', 'kia@gmail.com', '09765877643', '0', 'Filipino', 'user', 'Kia2', '$2y$10$SVIVhNLbtpf4kVUKBbs7yeyr5aaf3T.NssURB748R.7U/gGfOEDRi', '', 'Calamba', 'user.png', NULL, 0),
(35, 'sda', ':>', '0', '2005-06-02', 'seandave.alba@gmail.com', '09604730500', '0', 'Filipino', 'user', 'SDAHEHEZ', '$2y$10$CGRoAAPSfw7LRQDaW73h9.sZd5lRwvz0zw3m0ONsRgy6IkfoWMl.K', '', 'San Pedro Laguna', 'user.png', NULL, 0),
(38, 'GNLYN', 'ESLEIGUE', '1', '2003-05-19', 'esleiguegnlyn@gmail.com', '09706003856', '0', 'Filipino', 'user', 'gnn', '$2y$10$xVxBdBBGZ52bqN05NLcNW.5R6z5RjiESnJFTHT81UcfjUyjF5OGmS', '', 'Bagumbayan, Tanauan City Batangas', 'user.png', NULL, 0),
(40, 'Jalem Louise', 'Grapani', '0', '2004-03-17', 'jalemgrapani354@gmail.com', '09321312381', '0', 'Filipino', 'user', 'jluis', '$2y$10$4R8N/FC2HAzZG95iQBSFmeEuIfbHoJccKgjWDdNgy/3FtUVjMoNxS', '', 'Calamba, Laguna', 'user.png', NULL, 0),
(56, 'Vanesa', 'Vingno', '1', '2025-10-26', 'elmerjohnamper5@gmail.com', '09956781931', '0', '6dese3w', 'user', 'EJ', '$2y$10$gpnioJbMuyO9.VCzccWr2O/1lan6lKUR2qcC39t.rvQo2OkwYdzuC', '', '36666', 'user.png', NULL, 0),
(57, 'Vanesa', 'Vingno', '1', '2002-02-26', 'vanesavingno@gmail.com', '09956781923', '1', 'Filipino', 'admin', 'Super Admin', '$2y$10$ygk5oGssuAjHyhHcu6q5Z.L.V8NgklmmSoY3Tg4p8oZXFrimCnJ.G', '', 'Purok 6, Camp Vicente Lim, Mayapa, Calamba Laguna', 'user.png', NULL, 0),
(58, 'Den', 'Clav', '1', '2025-10-26', 'matrixpad62@gmail.com', '09828283282', '0', 'Filipino', 'user', 'Den05', '$2y$10$IsPUVcIZWFaWZL/KqXWqZeORJ3mHCmuja7jHEVUiF6UiJSlucJgk.', '', 'Calamba', '1761651315_IMG_20251025_225007_098.jpg', NULL, 0),
(59, 'Gnlyn', 'Esleigue', '1', '2003-05-19', 'johngniel.esleigue09@gmail.com', '09888737461', '0', 'Filipino', 'user', 'Gnlynn', '$2y$10$T4XXJqvuIC/IVWh79qP3/evRPtL12jfHpNlcb9Bc23gxmhkOGhYlq', '', 'Bagumbayan Batangas', '1764756554_593521040_1216227573716712_2851678504779479992_n.jpg', NULL, 0),
(60, 'Ermel', 'Corpus', '0', '2005-04-06', 'corpusermel604@gmail.com', '09991214877', '0', 'Filipino', 'user', 'Ermel', '$2y$10$5FkoR7TM5LBsmtfKdXsmOeUKLrfy7sEJg9lOeutM5a1i9ycCgzpsu', '', 'Sto. Tomas', 'user.png', NULL, 0),
(61, 'Eunea Jean', 'Tañada', '1', '2006-06-23', 'eunea.jean23@gmail.com', '09304170526', '0', 'Filipino', 'user', 'Uneaesque', '$2y$10$2qIxt3SmJxLJALIiIZCjw.cNAPBm05eJd9sYTgGZnNqsHRlzvnOue', '', 'Batangas', 'user.png', NULL, 0),
(63, 'K', 'Castillo', '0', '2025-11-04', 'neptr114@gmail.com', '09948775117', '1', 'Filipino', 'user', 'neptr', '$2y$10$LbNcH9PyQ1k34DouG2J4.u7rPOztKU7JTfF.H4c1Owop/XaaQA1O.', '', 'Calamba', 'user.png', NULL, 0),
(64, 'Kim', 'Roxas', '1', '2004-11-26', 'shanekimsmy@gmail.com', '09958915476', '0', 'Filipino', 'user', '@zen', '$2y$10$MiMgCN.ur69wB6MeaABlOOVpQi5euPTPoG1QlLrBqn0f9XzxwPSJW', '', 'Sto. Tomas City, Batangas, Philippines', 'user.png', NULL, 0),
(65, 'Cherry', 'Licup', '1', '1973-08-11', 'Secaspi.cherrylicup@gmail.com', '09956781925', '0', 'Filipino', 'admin', 'admin', '$2y$10$MiMgCN.ur69wB6MeaABlOOVpQi5euPTPoG1QlLrBqn0f9XzxwPSJW', '', 'location', 'user.png', NULL, 0),
(66, 'Joseph Michael', 'Castillo', '0', '2003-04-28', 'castillojoseph140@gmail.com', '09931435310', '0', 'Filipino', 'user', 'joseph', '$2y$10$cfUcgYpbYffwduPxdFDNau0qS4EvzKTFYEc7StdVOxAgBeWPAlaGe', '', 'Tanauan', 'user.png', NULL, 0),
(67, 'paul', 'manzanero', '0', '2007-12-03', 'johnangeloaustin013@gmail.com', '09564654654', '0', 'filipino', 'user', 'pol0123', '$2y$10$MiMgCN.ur69wB6MeaABlOOVpQi5euPTPoG1QlLrBqn0f9XzxwPSJW', '', 'dasdas', 'user.png', NULL, 0),
(68, 'Bry', 'Zyx', '1', '1922-03-01', 'bebpaz@calambacity.gov.ph', '09292949694', '2', 'catholic', 'user', 'bhoxbry', '$2y$10$p6eJTKQxh.VjLXhqSgfbfOG7XXIJOLn7Pmc0/Ogeo1CN04JRUhhPy', '', 'gedli', 'user.png', NULL, 0),
(69, 'Darwin', 'Brotonel', '0', '2003-09-24', 'darwin.brotonel07@gmail.com', '09284716205', '0', 'Filipino', 'user', 'ChizWiz', '$2y$10$28tNiX9sJyfNoMK.g.J80el7fOH0AOc1G4R4JBorEdzTJs48M0L6W', '', 'Batangas', 'user.png', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_notif`
--

CREATE TABLE `user_notif` (
  `id` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addtocart`
--
ALTER TABLE `addtocart`
  ADD PRIMARY KEY (`cartId`);

--
-- Indexes for table `adoption`
--
ALTER TABLE `adoption`
  ADD PRIMARY KEY (`adoptionId`);

--
-- Indexes for table `animal`
--
ALTER TABLE `animal`
  ADD PRIMARY KEY (`animalId`),
  ADD UNIQUE KEY `nfTagId` (`nfTagId`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`eventId`);

--
-- Indexes for table `event_images`
--
ALTER TABLE `event_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `featured_animals`
--
ALTER TABLE `featured_animals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_featured_animal` (`animalId`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsfeed`
--
ALTER TABLE `newsfeed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `schedule_list`
--
ALTER TABLE `schedule_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`);

--
-- Indexes for table `user_notif`
--
ALTER TABLE `user_notif`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userId` (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addtocart`
--
ALTER TABLE `addtocart`
  MODIFY `cartId` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `adoption`
--
ALTER TABLE `adoption`
  MODIFY `adoptionId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `animal`
--
ALTER TABLE `animal`
  MODIFY `animalId` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `eventId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `event_images`
--
ALTER TABLE `event_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `featured_animals`
--
ALTER TABLE `featured_animals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `newsfeed`
--
ALTER TABLE `newsfeed`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `schedule_list`
--
ALTER TABLE `schedule_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `user_notif`
--
ALTER TABLE `user_notif`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_images`
--
ALTER TABLE `event_images`
  ADD CONSTRAINT `event_images_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`eventId`) ON DELETE CASCADE;

--
-- Constraints for table `featured_animals`
--
ALTER TABLE `featured_animals`
  ADD CONSTRAINT `fk_featured_animal` FOREIGN KEY (`animalId`) REFERENCES `animal` (`animalId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedule_list`
--
ALTER TABLE `schedule_list`
  ADD CONSTRAINT `schedule_list_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE;

--
-- Constraints for table `user_notif`
--
ALTER TABLE `user_notif`
  ADD CONSTRAINT `user_notif_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
