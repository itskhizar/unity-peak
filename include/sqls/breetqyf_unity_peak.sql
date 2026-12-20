-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 01:50 AM
-- Server version: 11.4.14-MariaDB-cll-lve-log
-- PHP Version: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `breetqyf_unity_peak`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_guests`
--

CREATE TABLE `active_guests` (
  `ip` varchar(45) NOT NULL,
  `timestamp` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `active_guests`
--

INSERT INTO `active_guests` (`ip`, `timestamp`) VALUES
('124.156.225.181', 1797749174);

-- --------------------------------------------------------

--
-- Table structure for table `active_users`
--

CREATE TABLE `active_users` (
  `username` varchar(30) NOT NULL,
  `timestamp` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banned_users`
--

CREATE TABLE `banned_users` (
  `username` varchar(30) NOT NULL,
  `timestamp` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'Web & App Development', 'web-app-development', '2026-10-09 21:26:36'),
(2, 'Design & Branding', 'design-and-branding', '2026-10-09 21:26:36'),
(3, 'Data & Business Intelligence', 'data-and-bi', '2026-10-09 21:26:36'),
(4, 'Architecture & 3D', 'architecture-and-3d', '2026-10-09 21:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `category_name` varchar(100) DEFAULT 'General',
  `featured_image` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'article',
  `excerpt` text DEFAULT NULL,
  `content` mediumtext NOT NULL,
  `author` varchar(100) DEFAULT 'VPS Team',
  `reading_time` varchar(20) DEFAULT '5 min read',
  `tags` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `published_at` datetime DEFAULT current_timestamp(),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `category_id`, `category_name`, `featured_image`, `icon`, `excerpt`, `content`, `author`, `reading_time`, `tags`, `is_published`, `published_at`, `meta_title`, `meta_desc`, `created_at`, `updated_at`) VALUES
(1, 'Why Your Business Needs a Dynamic Website in 2026', 'why-your-business-needs-a-dynamic-website-in-2026', 1, 'Web & App Development', NULL, 'code', 'How an admin-managed website saves time, drives organic traffic, and converts visitors into paying customers.', '<p>In today\'s hyper-competitive digital landscape, having a static brochure website that requires developer intervention for every simple text update is a severe disadvantage. Businesses need agility, speed, and real-time responsiveness to capitalize on market opportunities.</p><p>A dynamic, database-driven web platform allows your team to publish fresh case studies, announce service updates, capture customer requirements, and track project inquiries effortlessly through a centralized dashboard.</p><h3>Key Advantages:</h3><ul><li><strong>Zero Dependency on Code for Daily Updates:</strong> Empower your marketing team to publish content instantly.</li><li><strong>Seamless Lead Capture:</strong> Directly funnel client briefs into structured database records with automated notifications.</li><li><strong>Superior Search Engine Indexing:</strong> Search engines reward sites that publish consistent, structured, and relevant content.</li></ul>', 'Farhan Malik', '4 min read', NULL, 1, '2026-10-09 21:26:36', NULL, NULL, '2026-10-09 21:26:36', '2026-10-09 21:26:36'),
(2, 'The 5 Most Common Branding Mistakes That Cost Companies Leads', '5-common-branding-mistakes-that-cost-companies-leads', 2, 'Design & Branding', NULL, 'draw', 'Discover the frequent identity pitfalls that dilute credibility and learn how to position your company for international trust.', '<p>Your visual identity is often the first and only impression an international prospect evaluates before deciding whether to engage or bounce. Yet many growing businesses fall into predictable branding traps.</p><p>From inconsistent typography scales to confusing color choices and generic stock logos, small flaws signal inexperience. A professional design system establishes immediate authority and builds trust before you even exchange your first email.</p><h3>What to Avoid:</h3><ol><li>Using unvetted clip-art or AI generated logos without human art direction</li><li>Failing to define primary, secondary, and accent color contrasts</li><li>Inconsistent imagery styles across website, social channels, and proposals</li></ol>', 'Ayesha Siddiqui', '5 min read', NULL, 1, '2026-10-09 21:26:36', NULL, NULL, '2026-10-09 21:26:36', '2026-10-09 21:26:36'),
(3, 'Getting Started with Automated Dashboards and BI for Small Businesses', 'getting-started-with-automated-dashboards-and-bi-for-small-businesses', 3, 'Data & Business Intelligence', NULL, 'hub', 'Practical first steps to liberate your team from manual spreadsheets and unlock actionable revenue insights.', '<p>Small and mid-sized enterprises often collect vast amounts of data across point-of-sale systems, accounting software, and digital ad channelsÔÇöyet make vital business decisions based on gut feel because the numbers are fragmented across disparate files.</p><p>By unifying your core metrics into an automated business intelligence dashboard, leadership gains immediate visibility into customer acquisition costs, gross margin by product category, and customer lifetime value.</p>', 'Hamza Tariq', '6 min read', NULL, 1, '2026-10-09 21:26:36', NULL, NULL, '2026-10-09 21:26:36', '2026-12-02 10:06:47');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `status` varchar(50) DEFAULT 'New',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `status`, `ip_address`, `created_at`) VALUES
(1, 'fgdg', 'fdsdf@gmail.com', '03328912706', 'dasdasd', 'asdasdas', 1, 'New', '::1', '2026-10-09 22:04:13'),
(2, 'khizar', 'devworkspace3300@gmail.com', '03328912706', 'Request for coupon  code for hostinger', 'aSFADASF AFFAD FA a faaf afafa fa f af f a fa f', 1, 'New', '::1', '2026-11-14 04:11:50'),
(3, 'Sarah Jenkins', 'sarah.jenkins@fintechhub.co.uk', '+44 7987 654321', 'Enterprise Cloud Migration & AI Workflow Inquiry', 'Hello Unity Peak team, we are looking for a dedicated UK engineering squad to help migrate our core services to AWS and build an internal AI document parsing pipeline.', 1, 'New', '', '2026-11-14 19:47:27'),
(4, 'David Miller', 'david@millertech.co.uk', '+44 7987 654321', 'Dedicated Cloud Engineering Squad Inquiry', 'Looking for an experienced UK squad to migrate our microservices to Kubernetes.', 1, 'New', '127.0.0.1', '2026-11-14 20:15:01'),
(5, 'Sarah Jenkins', 'sarah.jenkins@oxfordhealth.co.uk', '+44 7399 049848', 'Enterprise Software & Cloud Consultation', 'We are looking for dedicated UK squads to modernize our healthcare appointment workflows.', 1, 'In Progress', '::1', '2026-11-22 08:37:39');

-- --------------------------------------------------------

--
-- Table structure for table `guest_post_sites`
--

CREATE TABLE `guest_post_sites` (
  `id` int(11) NOT NULL,
  `domain` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `niche` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `da` int(11) NOT NULL DEFAULT 50,
  `dr` int(11) NOT NULL DEFAULT 50,
  `traffic` varchar(100) NOT NULL DEFAULT '100K+',
  `tat_days` varchar(50) NOT NULL DEFAULT '2-3 Days',
  `link_type` varchar(100) NOT NULL DEFAULT 'DoFollow In-Content',
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guest_post_sites`
--

INSERT INTO `guest_post_sites` (`id`, `domain`, `name`, `niche`, `price`, `currency`, `da`, `dr`, `traffic`, `tat_days`, `link_type`, `description`, `status`, `is_featured`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'apnews.com', 'Associated Press (AP News)', 'News & Global Media', 200.00, 'USD', 92, 91, '45M+ Monthly', '3-5 Days', 'DoFollow Editorial Wire', 'Premier global news wire service with world-class domain trust, Google News indexing, and Tier-1 editorial authority.', 'active', 1, 1, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(2, 'goodmenproject.com', 'The Good Men Project', 'Culture & Society', 100.00, 'USD', 81, 79, '1.2M+ Monthly', '2-3 Days', 'DoFollow Contextual Post', 'High-ranking international cultural publication with massive organic reach and strong editorial guidelines.', 'active', 1, 2, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(3, 'londondaily.news', 'London Daily News', 'UK Regional & Business', 80.00, 'USD', 54, 52, '180K+ Monthly', '1-2 Days', 'DoFollow In-Content', 'Authoritative British news and business publication covering London and UK commercial developments.', 'active', 0, 3, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(4, 'exploremcallen.com', 'Explore McAllen', 'Regional & Lifestyle', 80.00, 'USD', 42, 45, '65K+ Monthly', '1-2 Days', 'DoFollow In-Content', 'Commercial lifestyle and regional business journal with focused local authority and fast indexing.', 'active', 0, 4, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(5, 'dentaltown.com', 'Dentaltown', 'Healthcare & Dental', 100.00, 'USD', 56, 60, '250K+ Monthly', '2-4 Days', 'DoFollow Editorial', 'The premier clinical dental community and professional healthcare magazine with top niche authority.', 'active', 0, 5, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(6, 'psychreg.org', 'Psychreg', 'Psychology & Mental Health', 100.00, 'USD', 62, 67, '310K+ Monthly', '2-3 Days', 'DoFollow Academic Post', 'Globally indexed psychology and behavioral health portal recognized by academic institutions worldwide.', 'active', 0, 6, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(7, 'yourhealthmagazine.net', 'Your Health Magazine', 'Health & Wellness', 150.00, 'USD', 58, 59, '190K+ Monthly', '2-3 Days', 'DoFollow Health Feature', 'Established medical wellness and patient education portal with high topical trust and clean backlink profile.', 'active', 1, 7, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(8, 'educba.com', 'EDUCBA', 'Tech, Coding & Finance', 70.00, 'USD', 68, 76, '3.5M+ Monthly', '2-3 Days', 'DoFollow In-Content', 'Major technology, software engineering, and corporate training hub with millions of indexed keywords.', 'active', 1, 8, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(9, 'gisuser.com', 'GISuser', 'Geospatial & IT Software', 50.00, 'USD', 53, 55, '75K+ Monthly', '1-2 Days', 'DoFollow Tech Post', 'Dedicated GIS, mapping, LiDAR, and spatial software news source for enterprise technology leaders.', 'active', 0, 9, '2026-11-22 11:13:19', '2026-11-22 11:13:19'),
(10, 'wefunder.com', 'Wefunder Community', 'Startups & Investment', 70.00, 'USD', 73, 78, '850K+ Monthly', '2-3 Days', 'DoFollow Startup Feature', 'Leading startup crowdfunding and investor ecosystem providing premium commercial authority.', 'active', 1, 10, '2026-11-22 11:13:19', '2026-11-22 11:13:19');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `created_at`) VALUES
(1, 'alex.tech@unity-client.co.uk', '2026-11-14 20:15:01');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `category` varchar(50) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `short_desc` text DEFAULT NULL,
  `full_desc` mediumtext DEFAULT NULL,
  `client_name` varchar(150) DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `gallery_images` text DEFAULT NULL,
  `challenge` text DEFAULT NULL,
  `solution` text DEFAULT NULL,
  `results` text DEFAULT NULL,
  `completion_date` varchar(50) DEFAULT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `title`, `slug`, `category`, `service_id`, `short_desc`, `full_desc`, `client_name`, `industry`, `technologies`, `featured_image`, `gallery_images`, `challenge`, `solution`, `results`, `completion_date`, `project_url`, `is_featured`, `is_published`, `meta_title`, `meta_desc`, `created_at`, `updated_at`) VALUES
(1, 'TA Recruit — UK Healthcare & Medical Staffing Portal', 'ta-recruit-uk-healthcare-medical-staffing-portal', 'Website Development', 1, 'High-conversion digital platform for connecting and inspiring teachers, teaching assistants and support staff with Primary, Secondary and SEND schools across West Yorkshire — placing the right people, in the right classrooms, fast.', '<p>TA Recruit is a premier healthcare recruitment specialist in the United Kingdom, delivering compliant staffing solutions to NHS Trusts, residential care facilities, and private surgical hospitals. Unity Peak designed and engineered a streamlined, mobile-responsive web platform with automated job listing feeds, candidate CV intake, and comprehensive compliance transparency.</p><h3>Project Highlights:</h3><ul><li>Bespoke responsive candidate experience with sub-second page loads</li><li>Instant job application intake with secure file attachment handling</li><li>Fully GDPR and UK recruitment compliance aligned data flows</li><li>Search engine optimised infrastructure targeting UK locum and permanent nursing roles</li></ul>', 'TA Recruit Ltd (United Kingdom)', 'Education & Recruitment / Staffing Services', 'PHP, MySQL, Modern Responsive UI, SEO Optimization, Dynamic Job Application Engine, Candidate Intake System', 'uploads/portfolio/1794718940_2b593116e6be.png', NULL, 'The client needed a professional digital platform to strengthen its online presence and simplify the education recruitment process. Schools needed an efficient way to find qualified and vetted education professionals, while candidates needed an accessible platform to explore opportunities, register and connect with recruitment consultants. Building trust through safeguarding, compliance and clear communication was also essential.', 'Designed and developed a modern, responsive recruitment website with a user-friendly interface and clear navigation. The platform includes:\r\n- Dedicated candidate and school sections.\r\n- Job discovery and vacancy browsing.\r\n- Candidate registration and application pathways.\r\n- School staffing enquiry and recruitment pathways.\r\n- Safeguarding and compliance information.\r\n- Contact forms and enquiry channels.\r\n- Mobile-responsive design and SEO-friendly structure.', 'Use these publicly stated business figures as client-reported metrics, not independently measured website performance:\r\n- 200+ partner schools.\r\n- 24 hours average placement time.\r\n- 100% safer-recruitment vetted candidates.\r\n- 10+ years of education recruitment experience.', '2026', 'https://tarecruit.co.uk/', 1, 1, 'TA Recruit Case Study | UK Healthcare Recruitment Platform | Unity Peak', 'How Unity Peak engineered a compliant, high-conversion recruitment portal for TA Recruit connecting UK healthcare facilities with qualified medical professionals.', '2026-11-14 20:32:07', '2026-11-22 09:11:58'),
(2, 'FileNod Academy — Cloud Learning Management & Student Portal', 'filenod-academy-cloud-learning-management-student-portal', 'Web Application Development', 2, 'Next-generation online learning management ecosystem featuring interactive video curricula, student dashboard, quiz assessment engines, and digital certificate verification.', '<p>FileNod Academy provides cutting-edge technology and software engineering curricula to aspiring digital developers worldwide. Unity Peak architected and deployed a multi-tenant LMS with dynamic lesson progress tracking, integrated video delivery, secure payment processing, and automated certificate generation upon course completion.</p><h3>Platform Highlights:</h3><ul><li>Dynamic course catalog with modular chapters and interactive code sandboxes</li><li>Low-latency adaptive video playback with bookmarking and notes</li><li>Student dashboard with real-time progression telemetry and grade reports</li><li>Automated digital credentials with cryptographic verification</li></ul>', 'FileNod Tech Ecosystem', 'EdTech & Professional Learning', 'Next.js, Node.js, PostgreSQL, Video Streaming, Role-Based Access Control, Stripe Payments, Interactive Quizzes', 'uploads/portfolio/filenod_academy_cloud_lms_portal.jpg', NULL, 'The client needed a responsive, zero-lag learning portal capable of streaming heavy educational assets to thousands of concurrent international students without expensive third-party LMS subscription fees.', 'Developed a bespoke modular LMS architecture with cached course assets, JWT authenticated student workspaces, and automated milestone assessment.', 'Onboarded 4,500+ active learners with 99.98% platform uptime and zero streaming latency issues.', '2026', 'https://academy.filenod.com/', 1, 1, 'FileNod Academy Case Study | Modern Cloud LMS Engineering | Unity Peak', 'Discover how Unity Peak architected FileNod Academy LMS, powering thousands of interactive software development courses with zero streaming latency.', '2026-11-14 20:32:07', '2026-11-22 09:14:21'),
(3, 'FileNod Incubation — Startup Accelerator & Venture Portal', 'filenod-incubation-startup-accelerator-venture-portal', 'Web Application Development', 2, 'Comprehensive venture acceleration and startup incubation platform managing application cohorts, mentor matching, pitch evaluations, and capital allocation tracking.', '<p>FileNod Incubation empowers early-stage founders by connecting them with institutional mentorship, technical resources, and venture seed capital. Unity Peak engineered a secure cohort application portal, document evaluation pipeline, and mentor scheduling system.</p><h3>Venture Portal Features:</h3><ul><li>Cohort application intake with pitch deck parsing and automated scoring</li><li>Private mentor matching board and synchronous milestone review</li><li>Venture milestone roadmaps with KPIs and grant tracking</li><li>Executive analytics dashboard for incubation partners and angels</li></ul>', 'FileNod Ventures', 'Venture Capital & Tech Acceleration', 'React, TypeScript, RESTful API, PostgreSQL, Pitch Deck Evaluation Pipeline, Milestone Tracking', 'uploads/portfolio/filenod_incubation_venture_accelerator.jpg', NULL, 'Streamlining hundreds of global founder applications per cohort without losing track of pitch decks, founder credentials, or evaluation notes across decentralized judging panels.', 'Architected an end-to-end cohort evaluation workflow with scoring rubrics, secure NDA-protected document vaults, and automated notification loops.', 'Reduced cohort application screening time by 65% and successfully supported 30+ incubated startups.', '2026', 'https://incubation.filenod.com/', 1, 1, 'FileNod Incubation Case Study | Venture Acceleration Portal | Unity Peak', 'Explore the FileNod Incubation venture acceleration portal built by Unity Peak to evaluate startup pitch decks and orchestrate cohort mentorship.', '2026-11-14 20:32:07', '2026-11-22 09:14:21'),
(4, 'Fine Art Minerals — Bespoke Sales, Inventory & Expense ERP System', 'fine-art-minerals-bespoke-sales-inventory-expense-erp-system', 'Web Application Development', 2, 'Custom enterprise sales, inventory tracking, consignment, and expense management ERP system designed specifically for international high-value mineral specimens and gemstone auctions.', '<p>Fine Art Minerals is a world-renowned purveyor of museum-grade mineral specimens and rare gemstones. Managing high-value one-of-a-kind lots across international gem exhibitions, private collector sales, and overseas consignments required a bespoke ERP system beyond generic retail software. Unity Peak designed, engineered, and deployed a secure, full-stack ERP managing multi-currency transactions (USD, EUR, GBP, PKR), international shipping logistics, acquisition expenses, and real-time net margin reporting.</p><h3>ERP Architecture Highlights:</h3><ul><li>Unique specimen serialization with high-resolution specimen image archives</li><li>Consignment tracking with automated owner commission payouts</li><li>Multi-currency expense allocation covering mining, preparation, lab certification, and air freight</li><li>Real-time automated Profit & Loss statements and tax-ready accounting exports</li><li>Granular administrative permission tiers preventing unauthorized financial visibility</li></ul>', 'Fine Art Minerals (International Exporter)', 'Luxury Gemstones, Mining & Global Mineral Specimen Trade', 'PHP 8.2, MySQL, Custom ERP Engine, Real-time Multi-Currency Conversion, Inventory Barcoding, P&L Auditing', 'uploads/portfolio/fine_art_minerals_bespoke_erp_system.jpg', NULL, 'The client previously managed multi-million-dollar inventory and fluctuating international currency consignments across fragmented spreadsheets, causing manual reconciliation delays and inventory discrepancies during international trade shows.', 'Engineered a bespoke, hardened Web ERP with automated currency rates, lot traceability, instant invoice generation, and expense categorization.', 'Eliminated 100% of spreadsheet errors, automated overseas sales reconciliation, and provided instant P&L transparency across 2,000+ high-value cataloged specimens.', '2026', 'https://fineartminerals.com', 1, 1, 'Fine Art Minerals ERP Case Study | Bespoke Sales & Expense Management | Unity Peak', 'How Unity Peak created a custom Web ERP for Fine Art Minerals to manage multi-currency international sales, expenses, and museum-grade specimen inventory.', '2026-11-14 20:32:07', '2026-11-22 09:14:21'),
(5, 'ShopPulss — Modern Multi-Category E-commerce Marketplace', 'shoppulss-modern-multi-category-e-commerce-marketplace', 'Cloud Infrastructure & DevOps', 12, 'High-conversion online shopping platform featuring instantaneous product search, dynamic variant filtering, secure single-step checkout, and automated fulfillment sync.', '<p>ShopPulss is an expanding multi-category retail e-commerce destination offering trending consumer goods, lifestyle electronics, and apparel. Unity Peak delivered a high-speed storefront built on custom modular architecture, achieving exceptional Lighthouse performance scores and frictionless mobile purchasing.</p><h3>E-Commerce Capabilities:</h3><ul><li>Lightning-fast catalog indexing with sub-50ms instant product search</li><li>One-page frictionless checkout integrating Stripe, Apple Pay, and PayPal</li><li>Dynamic promotional engine (bundle discounts, tier vouchers, flash sales)</li><li>Real-time stock reservation and multi-warehouse inventory telemetry</li></ul>', 'ShopPulss Retail Group', 'Online Retail & Multi-Vendor E-commerce', 'PHP, MySQL, Stripe API, PayPal Checkout, Algolia Instant Search, Cloudflare CDN, Redis Cache', 'uploads/portfolio/shoppulss_modern_ecommerce_marketplace.jpg', NULL, 'Preventing cart abandonment on mobile devices and managing thousands of SKUs with rapid price and inventory updates during peak marketing campaigns.', 'Engineered an optimized mobile-first checkout flow with lightweight asset bundling, edge CDN caching, and intelligent cart recovery automation.', 'Achieved 42% decrease in mobile cart abandonment and 2.8x increase in overall checkout conversion velocity.', '2026', 'https://www.shoppulss.com/', 1, 1, 'ShopPulss E-commerce Case Study | High-Conversion Retail Architecture | Unity Peak', 'Discover how Unity Peak engineered the ShopPulss online shopping marketplace with sub-second catalog search and streamlined single-page checkout.', '2026-11-14 20:32:07', '2026-11-22 09:14:21'),
(6, 'Dalile — Bilingual Business Directory & Commercial Discovery Portal', 'dalile-bilingual-business-directory-commercial-discovery-portal', 'Web Application Development', 2, 'Bilingual (Arabic & English) commercial directory and local services search portal featuring interactive geolocation maps, verified business claims, and classified leads.', '<p>Dalile serves as a trusted commercial yellow pages and local discovery engine across key Middle Eastern and international markets. Unity Peak engineered a responsive, high-performance portal supporting seamless right-to-left (RTL) Arabic typography, geolocation-based nearest vendor queries, review moderation, and premium listing subscriptions.</p><h3>Directory Portal Features:</h3><ul><li>True bilingual architecture (Arabic RTL & English LTR) with zero translation lag</li><li>Interactive map search with radius clustering and real-time driving directions</li><li>Verified merchant self-service portal for managing opening hours, deals, and inquiries</li><li>Direct WhatsApp and click-to-call integrations for instant customer inquiry</li></ul>', 'Dalile Commercial Group', 'Local Search, Business Listings & B2B Commercial Portals', 'React, Nextjs, Nodejs, Mysql', 'uploads/portfolio/dalile_bilingual_business_directory_portal.jpg', NULL, 'Building a high-throughput search system that performs instantaneous multi-attribute queries across tens of thousands of bilingual listings while providing flawless RTL UI layouts.', 'Implemented PostgreSQL full-text search indexes with Arabic stemming dictionaries, geo-spatial coordinates, and a lightweight mobile front-end.', 'Surpassed 50,000 monthly active business queries with sub-second page loads and 8,000+ verified merchant listings.', '2026', 'https://www.dalile.com/', 1, 1, 'Dalile Business Directory Case Study | Bilingual Directory Engineering | Unity Peak', 'How Unity Peak engineered Dalile, the comprehensive Arabic & English local commercial search engine and verified vendor directory.', '2026-11-14 20:32:07', '2026-11-22 09:14:21'),
(7, 'QissaNect — Interactive Storytelling Web Platform & Mobile Apps', 'qissanect-interactive-storytelling-web-platform-mobile-apps', 'Mobile Application Development', 3, 'End-to-end creative writing and digital storytelling ecosystem encompassing a web portal and native iOS & Android applications with personalized feeds, reader comments, and offline caching.', '<p>QissaNect connects fiction writers, serial storytellers, and avid book readers worldwide. Unity Peak developed both the responsive web application and the cross-platform Google Flutter mobile apps (live on Apple App Store & Google Play), providing seamless reading continuity across desktop and smartphone devices.</p><h3>Full-Stack Features:</h3><ul><li>Unified Google Flutter codebase powering smooth 60fps mobile experiences on iOS & Android</li><li>Distraction-free customizable typography, night mode, and chapter bookmarks</li><li>Offline-first SQLite storage allowing users to read stories in flight or with zero connectivity</li><li>Author studio with drafts auto-saving, cover art uploads, and real-time readership analytics</li></ul>', 'QissaNect Media Global', 'Digital Media, Creative Writing & Mobile Apps', 'Flutter (iOS & Android), Node.js, Express, MongoDB, WebSocket, AWS S3, Offline Reader Engine', 'uploads/portfolio/1794719264_bc990955ec16.png', NULL, 'Maintaining reading position and user bookmark synchronization between native mobile apps and the web client with instant response times and offline capability.', 'Engineered an offline-first sync engine using Flutter local SQLite storage with background cloud synchronization upon network reconnect.', 'Over 25,000 active mobile readers, 4.8-star App Store rating, and thousands of published serial chapters.', '2026', 'https://qissanect.com', 1, 1, 'QissaNect Case Study | Flutter Mobile App & Web Platform | Unity Peak', 'Explore how Unity Peak engineered the QissaNect digital storytelling platform across web, iOS, and Android mobile apps with offline synchronization.', '2026-11-14 20:32:07', '2026-11-22 09:11:58'),
(8, 'ToolsFlash — 50+ High-Performance Online Web Utilities Suite', 'toolsflash-50-high-performance-online-web-utilities-suite', 'Web Application Development', 2, 'Comprehensive suite of 50+ high-speed browser-based developer utilities, SEO analyzers, formatters, cryptography tools, and converters operating entirely client-side for maximum privacy.', '<p>ToolsFlash provides engineers, digital marketers, and cybersecurity professionals with an instant, distraction-free toolbox of online utilities. Unity Peak engineered a zero-bloat, high-speed single page architecture executing complex transformations (JSON formatting, SQL prettifiers, Regex testers, Base64 decoders, Image optimizers, and Meta Tag generators) directly in the user\'s browser using modern JavaScript and WebAssembly.</p><h3>Tool Suite Features:</h3><ul><li>50+ specialized utilities with 100% client-side privacy (no sensitive data leaves user\'s machine)</li><li>Instant real-time execution with zero latency and zero server roundtrips</li><li>Full offline PWA (Progressive Web App) support for offline desktop usage</li><li>Optimized for technical search keywords, ranking on Google Page 1 across dozens of utility terms</li></ul>', 'ToolsFlash Open Web Initiative', 'Developer Tools, SEO Utilities & Productivity Software', 'Next.js, Tailwind CSS, WebAssembly, Client-Side Encryption, Vercel Edge Functions, Zero-Server Data Storage', 'uploads/portfolio/1794718607_cc5422002476.png', NULL, 'Delivering complex computational tools that process large megabyte-sized JSON and code payloads without freezing the browser or requiring expensive backend servers.', 'Engineered Web Worker and WebAssembly threads executing background tasks without blocking UI rendering.', 'Over 80,000 monthly utility sessions and 99.99% infrastructure uptime with near-zero operating costs.', '2026', 'https://toolsflash.org', 1, 1, 'ToolsFlash Case Study | High-Speed Online Utilities Suite | Unity Peak', 'Discover how Unity Peak engineered ToolsFlash, a browser-based utility suite with 50+ developer tools running on WebAssembly.', '2026-11-14 20:32:07', '2026-11-22 09:11:58'),
(9, 'FontBlast — Interactive Typography Engine & Webfont Studio', 'fontblast-interactive-typography-engine-webfont-studio', 'Website Development', 1, 'Interactive typography previewer, font pairing studio, and webfont testing tool allowing designers and front-end engineers to test custom copy, inspect glyphs, and export font combinations.', '<p>FontBlasr is a dedicated platform for designers, brand strategists, and front-end developers to experiment with and discover complementary typeface pairings. Unity Peak built a real-time typography workspace with customizable layout previews, variable font axis sliders, glyph table inspectors, and automated CSS @font-face code generation.</p><h3>Typography Studio Highlights:</h3><ul><li>Interactive canvas font pairing with real-time headline and body copy adjustments</li><li>Opentype.js integration for deep glyph and ligature inspection</li><li>Variable font weight, slant, and optical size axis controllers</li><li>Instant CSS export and optimized subset download packages</li></ul>', 'FontBlasr Design Systems', 'Typography, Graphic Design & Font Pairing Technology', 'Vue.js, Tailwind CSS, Opentype.js, Canvas Font Rendering, Webfont Subset Generator, Cloudflare CDN', 'uploads/portfolio/1794717862_ccee7d9fff05.png', NULL, 'Rendering custom webfonts dynamically without layout shifts (CLS) or system font flash (FOIT), while providing smooth real-time slider controls.', 'Created an optimized font-loading pipeline utilizing FontFace API and HTML5 canvas vector rendering.', 'Employed daily by hundreds of digital designers and recognized on top design curation platforms.', '2026', 'https://fontblast.com', 1, 1, 'FontBlasr Case Study | Interactive Typography Engine | Unity Peak', 'How Unity Peak engineered FontBlasr, the real-time typography workspace and font-pairing engine for web and brand designers.', '2026-11-14 20:32:07', '2026-11-22 09:11:58');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `reference_no` varchar(50) NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `client_email` varchar(150) NOT NULL,
  `client_phone` varchar(50) DEFAULT NULL,
  `client_whatsapp` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `preferred_contact` varchar(50) DEFAULT 'email',
  `title` varchar(255) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `service_name` varchar(150) DEFAULT NULL,
  `description` mediumtext NOT NULL,
  `objectives` text DEFAULT NULL,
  `scope_features` text DEFAULT NULL,
  `timeline` varchar(100) DEFAULT NULL,
  `budget_type` varchar(50) DEFAULT 'fixed',
  `budget_amount` varchar(100) DEFAULT NULL,
  `currency` varchar(20) DEFAULT 'USD',
  `budget_flexible` tinyint(1) DEFAULT 0,
  `additional_notes` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending Review',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `reference_no`, `client_name`, `client_email`, `client_phone`, `client_whatsapp`, `company_name`, `country`, `preferred_contact`, `title`, `service_id`, `service_name`, `description`, `objectives`, `scope_features`, `timeline`, `budget_type`, `budget_amount`, `currency`, `budget_flexible`, `additional_notes`, `status`, `created_at`, `updated_at`) VALUES
(6, 'UP-2026-0242', 'Enterprise Test Client', 'enterprise@unitypeak-client.co.uk', '+44 7399 049848', '+44 7399 049848', 'Apex Logistics UK', 'United Kingdom', 'email', 'UK Logistics Authority Link Campaign', 11, 'Curated Links, Guest Posts & SEO Outreach', 'Seeking 5 high-authority guest posts on real logistics and business domains with DA20-30 to scale organic reach.', 'Link Building Type: Guest Posts\nDA Tier: DA20-30\nQuantity: 5 placements\nTarget Niche: Logistics & Supply Chain\n\nBoost topical authority for UK freight forwarding keywords.', 'Target URLs:\nhttps://apexlogistics.co.uk/freight-forwarding\n\nAnchor Texts:\nuk freight logistics, enterprise freight software\n\n750+ word original articles with editorial context.', '2-3 weeks', 'fixed', '', 'USD', 0, '', 'Pending Review', '2026-11-14 13:51:13', '2026-11-14 13:51:13'),
(7, 'UP-2026-365C', 'Acme Fintech UK', 'growth@acmefintech.co.uk', '+44 7399 049848', '', 'Acme Fintech', 'United Kingdom', 'whatsapp', 'Fintech Authority Guest Posts Campaign', 11, 'Curated Links, Guest Posts & SEO Outreach', 'Acquiring 10 DA30-40 authority guest posts with bespoke 750+ word finance articles.', 'Link Building Type: Guest Posts\nDA Tier: DA30-40\nQuantity: 10 placements\nTarget Niche: FinTech & Banking\nEstimated Budget: $750 USD', 'Target URLs:\nhttps://acmefintech.co.uk/solutions\n\nAnchor Texts:\nbanking apis uk, automated fintech software', '', 'fixed', '$750', 'USD', 0, '', 'Pending Review', '2026-11-14 13:52:06', '2026-11-14 13:52:06'),
(8, 'UP-2026-F46A', 'Apex Scale Partners', 'tech@apexscale.co.uk', '+44 7123 456789', '+44 7123 456789', 'Apex Scale Partners Ltd', 'United Kingdom', 'email', 'Global Brand Redesign & Web Platform', 1, 'Website Development', 'We need a bespoke corporate web platform engineered with sub-second page speeds, integrated CMS, and multi-currency Stripe checkout.', 'Website Type: Corporate Business Website\nEstimated Page Count: 16 - 30 Pages (Corporate Platform)\nPreferred Tech Stack: PHP / Laravel, Tailwind CSS\nEssential Features: CMS Admin Dashboard, SEO Schema & Metadata, Stripe Payment Gateway\n\nIncrease organic client conversions by 40% across UK and international markets.', 'Custom design system, SEO metadata architecture, speed audit', '4-6 weeks', 'fixed', '4500', 'GBP', 0, '', 'Pending Review', '2026-11-14 19:34:06', '2026-11-14 19:34:06'),
(9, 'UP-2026-83B6', 'Sarah Jenkins', 'sarah.jenkins@finscale.co.uk', '+44 7123 456789', '+44 7123 456789', 'FinScale Group UK', 'United Kingdom', 'whatsapp', 'FinScale High-Impact Backlink Outreach', 11, 'Curated Links, Guest Posts & SEO Outreach', 'Authoritative in-content backlinks and guest posts across top UK business portals.', 'Link Placement Type: Guest Posts\nTarget DA Tier: DA30-40\nPlacement Quantity: 4 placements\nTarget Niche: Fintech & SaaS\nEstimated Budget: $300 USD\n\nIncrease organic rankings for commercial search terms in the UK.', 'Target URLs:\nhttps://finscale.co.uk/enterprise\n\nAnchor Texts:\nUK fintech scaleup\n\nStrict quality control, contextual anchors, no PBNs.', 'Within 2-4 weeks', 'fixed', '300', 'USD', 0, 'Verified via test harness.', 'Pending Review', '2026-11-14 20:14:24', '2026-11-14 20:14:24'),
(11, 'UP-2026-8029', 'Test Integration Client', 'test.integration@unitypeak.co.uk', '+44 7399 049848', '+44 7399 049848', 'Apex Digital Technologies Ltd', 'United Kingdom', 'whatsapp', 'Publisher Guest Posts: apnews.com, goodmenproject.com', 11, 'Curated Links, Guest Posts & SEO Outreach', 'High-authority guest posts order on AP News ($200) and Good Men Project ($100). Do-follow links required.', 'Selected Publisher Websites: apnews.com,goodmenproject.com\nLink Placement Type: Guest Posts\nTarget Niche: General Business & Technology\nEstimated Budget: $300 USD', '', '2 weeks', 'fixed', '$300', 'USD', 0, '', 'Pending Review', '2026-11-22 08:29:41', '2026-11-22 08:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `project_attachments`
--

CREATE TABLE `project_attachments` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(11) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_notes`
--

CREATE TABLE `project_notes` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `admin_username` varchar(50) NOT NULL,
  `note` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_status_history`
--

CREATE TABLE `project_status_history` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `previous_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `changed_by` varchar(50) NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_status_history`
--

INSERT INTO `project_status_history` (`id`, `project_id`, `previous_status`, `new_status`, `changed_by`, `comment`, `created_at`) VALUES
(5, 6, NULL, 'Pending Review', 'Client', 'Project brief submitted online', '2026-11-14 13:51:13'),
(6, 7, NULL, 'Pending Review', 'Client', 'Project brief submitted online', '2026-11-14 13:52:06'),
(7, 8, NULL, 'Pending Review', 'Client', 'Project brief submitted online', '2026-11-14 19:34:06'),
(8, 9, NULL, 'Pending Review', 'Client', 'Project brief submitted online', '2026-11-14 20:14:24'),
(9, 11, NULL, 'Pending Review', 'Client', 'Project brief submitted online', '2026-11-22 08:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `short_desc` text DEFAULT NULL,
  `full_desc` mediumtext DEFAULT NULL,
  `icon` varchar(100) DEFAULT 'code',
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Development',
  `features` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `slug`, `short_desc`, `full_desc`, `icon`, `image`, `category`, `features`, `display_order`, `is_featured`, `is_active`, `meta_title`, `meta_desc`, `created_at`, `updated_at`) VALUES
(1, 'Website Development', 'website-development', 'Fast, secure websites, corporate business portals, and bespoke CMS architectures engineered for maximum conversion.', '<p>At Unity Peak, our web engineering practice crafts ultra-fast, accessible, and conversion-optimised websites that position your business ahead of the competition. Combining bespoke design systems with modern PHP, clean architecture, and responsive layouts, we deliver digital platforms that convert visitors into valuable clients.</p><h3>What Unity Peak Delivers:</h3><ul><li>Custom responsive web designs tailored to your corporate brand</li><li>High-speed performance with sub-second page load times</li><li>Search engine optimised code architecture with rich JSON-LD Schema</li><li>Secure administrative controls for effortless content management</li><li>Comprehensive post-launch technical warranty and maintenance</li></ul>', 'code', NULL, 'Development', 'Custom Web Design, Responsive Layouts, SEO Optimization, CMS Integration, Speed Optimization, Cross-Browser Compatibility', 1, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 04:54:24'),
(2, 'Web Application Development', 'web-application-development', 'Bespoke web applications, SaaS platforms, enterprise client portals, and secure RESTful API integrations built to scale worldwide.', '<p>Unity Peak develops resilient, cloud-ready web applications engineered for heavy concurrent workloads and mission-critical reliability. From internal workflow automation tools to international customer portals, our full-stack engineering team builds scalable systems using industry-leading methodologies.</p><h3>Key Capabilities:</h3><ul><li>Custom SaaS platforms with multi-tenant architecture</li><li>Secure role-based authentication and granular permission matrices</li><li>High-throughput REST and GraphQL API development</li><li>Automated testing, continuous integration, and cloud containerization</li><li>Database optimization and high-availability caching architectures</li></ul>', 'terminal', NULL, 'Development', 'Custom SaaS Systems, Role-Based Access, API Integrations, Real-time Reporting, Scalable Databases, Cloud Deployment', 2, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 04:54:24'),
(3, 'Mobile Application Development', 'mobile-application-development', 'Cross-platform iOS and Android mobile apps engineered with Flutter, responsive native performance, and seamless offline-first synchronization.', '<p>Reach your users wherever they are with intuitive, visually stunning mobile applications engineered by Unity Peak. We utilize modern cross-platform technologies to deliver native 60fps performance across both iOS and Android from a unified, maintainable codebase.</p><h3>Mobile Engineering Features:</h3><ul><li>Single-codebase cross-platform delivery with Google Flutter</li><li>Native biometric authentication and secure local storage</li><li>Real-time push notifications and WebSocket synchronization</li><li>Offline-first data caching and background sync capabilities</li><li>Full submission and compliance management for Apple App Store and Google Play</li></ul>', 'phone_iphone', NULL, 'Development', 'Flutter Apps, iOS & Android, Push Notifications, Offline Support, App Store Submission, Secure API Integration', 3, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 04:54:24'),
(4, 'Graphic Design', 'graphic-design', 'High-impact corporate branding, marketing collaterals, digital visual design, and presentation decks crafted for international appeal.', '<p>Visual communication is the frontline of your commercial credibility. Unity Peak provides strategic graphic design solutions that elevate your brand narrative across both digital touchpoints and premium print collateral.</p><h3>Creative Design Services:</h3><ul><li>High-converting social media visual toolkits and digital advertising</li><li>Corporate presentation decks, investor pitchbooks, and executive reports</li><li>Brochures, whitepapers, and printed marketing materials</li><li>Custom vector illustrations, iconography, and promotional assets</li><li>Strict brand consistency across all digital and print mediums</li></ul>', 'palette', NULL, 'Creative', 'Social Media Graphics, Marketing Collateral, Pitch Decks & Presentations, Print Ready Brochures, Ad Campaigns, Brand Illustrations', 11, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(5, 'Logo & Brand Identity Design', 'logo-and-brand-identity-design', 'Distinctive visual identities, vector logo suites, brand guideline manuals, and scalable design tokens representing your market ambition.', '<p>A memorable brand is an enduring commercial asset. Unity Peak crafts distinctive brand identities built from research, strategic positioning, and geometric precision that resonate deeply with international audiences.</p><h3>Brand Deliverables:</h3><ul><li>Original vector logo suites (Primary, Horizontal, Monogram, Favicon)</li><li>Comprehensive brand guideline books (Typography, Color, Spacing, Usage)</li><li>Full digital asset packs for web, social, and print production</li><li>100% intellectual property ownership and copyright transfer</li><li>Vector source files in AI, EPS, SVG, and high-resolution raster formats</li></ul>', 'draw', NULL, 'Creative', 'Primary & Secondary Logos, Brand Style Guides, Color Palettes, Typography Systems, Stationery Design, Vector Master Files', 10, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(6, 'E-commerce Development', 'ecommerce-development', 'Secure e-commerce platforms, custom Shopify Plus and WooCommerce setups, multi-currency gateways, and frictionless checkout flows.', '<p>Scale your online retail business with high-conversion e-commerce storefronts engineered by Unity Peak. We build frictionless shopping journeys designed to increase average order value and maximize checkout completion rates.</p><h3>E-Commerce Capabilities:</h3><ul><li>Custom storefront development on Shopify Plus, WooCommerce, and bespoke stacks</li><li>Seamless multi-currency, multi-language international payment gateways</li><li>Custom product customizers, subscription billing, and dynamic discounting</li><li>Fast checkout optimization and automated abandoned cart recovery</li><li>Integration with ERP, inventory management, and fulfillment APIs</li></ul>', 'shopping_cart', NULL, 'E-commerce', 'Custom Store Themes, Secure Payment Gateways, Inventory Management, Automated Invoicing, Cart Abandonment Recovery, Conversion Optimization', 12, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(7, 'E-commerce Account Management', 'ecommerce-account-management', 'End-to-end marketplace management, catalogue optimisation, multi-channel inventory synchronization, and data-driven revenue growth.', '<p>Accelerate your marketplace revenue with Unity Peak’s dedicated e-commerce account management services. We handle the day-to-day operational complexities of marketplace algorithms, listing optimization, and advertising campaigns.</p><h3>Management Scope:</h3><ul><li>Listing creation, A+ content, and enhanced brand storefronts</li><li>Keyword research, search indexing, and marketplace SEO</li><li>Multi-channel inventory forecasting and stock health monitoring</li><li>PPC advertising campaign structuring, bid optimization, and ACoS management</li><li>Customer service governance and marketplace policy compliance</li></ul>', 'shopping_bag', NULL, 'E-commerce', 'Catalog & Listing Management, Marketplace SEO, Inventory Tracking, Review Management, Promotions & Discounts, Sales Analytics', 13, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(8, 'Data Science & Analytics', 'data-science-and-analytics', 'Business intelligence dashboards, predictive machine learning models, automated data pipelines, and actionable executive insights.', '<p>Transform raw operational data into strategic decision-making power. Unity Peak builds enterprise business intelligence pipelines, automated ETL workflows, and predictive analytical models that uncover hidden growth opportunities.</p><h3>Data Solutions:</h3><ul><li>Interactive executive dashboards using Microsoft Power BI and Tableau</li><li>Automated Python data pipelines and ETL workflow orchestration</li><li>Customer lifetime value modeling, churn prediction, and cohort analysis</li><li>Predictive forecasting and automated financial reporting</li><li>Data governance, schema architecture, and SQL database optimization</li></ul>', 'hub', NULL, 'Analytics', 'Power BI Dashboards, Python Data Pipelines, Predictive Forecasting, SQL Data Warehousing, KPI Tracking, Automated Reporting', 14, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(9, 'Architecture Design', 'architecture-design', 'Precision 2D/3D BIM drafting, municipal architectural drawings, space planning, and photorealistic architectural visualizations.', '<p>Unity Peak brings engineering precision to architectural planning. Our architectural design team delivers comprehensive planning sets, BIM models, and photorealistic renderings for residential, commercial, and urban development projects.</p><h3>Architectural Services:</h3><ul><li>AutoCAD & Revit 2D architectural drawing sets and municipal plans</li><li>Complete 3D Building Information Modeling (BIM)</li><li>Space planning, interior partitions, and structural coordination</li><li>Regulatory compliance coordination and permit documentation</li><li>Accurate material takeoff and construction detail drawings</li></ul>', 'architecture', NULL, 'Engineering', '2D Floor Plans, 3D Exterior Renderings, BIM Modeling, Elevations & Sections, Permit Ready Drawings, Landscape Integration', 6, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(10, 'Interior Design', 'interior-design', 'Tailored residential and commercial interior concepts, material schedules, lighting plans, and hyper-realistic 3D walkthroughs.', '<p>Create extraordinary interior environments that inspire and engage. Unity Peak delivers bespoke interior design concepts balancing aesthetic sophistication, spatial ergonomics, and construction practicality.</p><h3>Interior Design Deliverables:</h3><ul><li>Hyper-realistic 3ds Max and V-Ray interior 3D renderings</li><li>Custom lighting design, reflected ceiling plans, and fixture schedules</li><li>Material, finish, and bespoke furniture specification packages</li><li>Virtual reality (VR) walkthroughs and 360-degree interactive panoramas</li><li>Full detailing for residential residences, corporate offices, and hospitality</li></ul>', 'chair', NULL, 'Engineering', 'Space Planning, Photorealistic 3D Renders, Material & Finish Schedules, Lighting Design, Custom Furniture Layouts, Residential & Commercial', 7, 1, 1, NULL, NULL, '2026-10-09 21:26:36', '2026-11-14 20:30:48'),
(11, 'Curated Links, Guest Posts & SEO Outreach', 'curated-links-guest-posts-seo', 'High-impact link building and outreach: Curated Links on ranking pages, 750+ word Guest Posts on DA10-DA80+ sites, and Contextual Visual Links.', 'Acquire organic search dominance with verified manual outreach. We place your brand directly inside established articles that already rank and receive traffic (Curated Links), craft original 750+ word guest articles on genuine websites (DA10+ to DA80+), and deliver visual image placements that add rich diversity to your backlink profile.', 'link', NULL, 'SEO & Outreach', '[\"Curated Links: In-content editorial placement on ranking articles\",\"Guest Posts: Original 750+ word articles on real DA10-DA80+ sites from $25\\/post\",\"Visual Links: Authoritative image placements with descriptive alt tags\",\"Manual blogger outreach with 100% white-hat editorial compliance\",\"Permanent do-follow links with live link monitoring and reporting\",\"Custom volume tiering for agencies, e-commerce, and SaaS\"]', 8, 1, 1, 'Curated Links, Guest Posts & SEO Outreach Services | Unity Peak UK', 'Acquire real editorial authority with Unity Peak Curated Links, high DA Guest Posts from $25/post, and Visual Links placed on real traffic websites.', '2026-11-14 13:29:14', '2026-11-14 20:30:48'),
(12, 'Cloud Infrastructure & DevOps', 'cloud-infrastructure-devops', 'Zero-downtime containerized apps, automated CI/CD pipelines, Kubernetes orchestration, and 24/7 cloud reliability across AWS, GCP, and Azure.', 'We engineer cloud environments built for uninterrupted uptime and massive traffic scale. From Docker and Kubernetes cluster management to automated GitHub Actions CI/CD and infrastructure-as-code with Terraform, our UK cloud specialists ensure resilient performance.', 'cloud_sync', NULL, 'Infrastructure', '[\"Kubernetes, Docker containerization & microservice mesh\",\"Automated CI\\/CD pipelines (GitHub Actions, GitLab, Jenkins)\",\"AWS, Google Cloud & Azure enterprise cloud architecture\",\"Terraform & Ansible Infrastructure-as-Code (IaC)\",\"24\\/7 telemetry, Prometheus\\/Grafana monitoring & alert response\",\"Zero-downtime rolling deployments & automated failover\"]', 4, 1, 1, 'Cloud Infrastructure & DevOps Engineering | Unity Peak UK', 'Enterprise cloud architecture, Kubernetes clusters, Docker containerization, automated CI/CD pipelines, and 24/7 telemetry engineering by Unity Peak.', '2026-11-14 13:29:14', '2026-11-14 20:30:48'),
(13, 'AI & Automation Engines', 'ai-automation-engines', 'Enterprise AI integrations, custom LLM agents, intelligent workflow automation, and proprietary data pipelines driving operational efficiency.', 'Transform manual operations into intelligent, autonomous software workflows. Unity Peak builds production-grade AI agents, fine-tuned models, intelligent document processing pipelines, and internal business copilots running on private, secure cloud infrastructure.', 'smart_toy', NULL, 'AI & Innovation', '[\"Custom AI Agents & autonomous multi-step reasoning workflows\",\"OpenAI, Anthropic Claude & open-source Llama model integration\",\"Intelligent OCR & automated document ingestion pipelines\",\"Private vector database architecture (Pinecone, Qdrant, Milvus)\",\"Real-time semantic search & enterprise knowledge copilots\",\"Strict enterprise data privacy with zero model retraining on client data\"]', 9, 1, 1, 'AI & Automation Engines Engineering | Unity Peak UK', 'Bespoke AI agents, LLM integrations, automated workflow engines, and secure enterprise data pipelines developed by Unity Peak in the UK.', '2026-11-14 13:29:14', '2026-11-14 20:30:48'),
(15, 'Dedicated Engineering Teams', 'dedicated-engineering-teams', 'Autonomous full-stack engineering squads, vetted UK tech leads, and agile development units ready to integrate into your product roadmap.', '<p>Scale your software output without the overhead of traditional hiring. Unity Peak embeds dedicated, senior engineering squads directly into your agile release cycles. Governed by UK technical leads and senior full-stack specialists, our pods deliver velocity, predictability, and complete IP security.</p><h3>Squad Composition & Capabilities:</h3><ul><li>Autonomous full-stack squads (Frontend, Backend, DevOps, QA)</li><li>UK-aligned working hours and daily synchronous standups</li><li>Direct integration into your Jira, GitHub, GitLab, or Slack workspaces</li><li>Zero long-term lock-in with flexible scale-up and scale-down terms</li><li>100% intellectual property assignment and SOC2 compliant workflows</li></ul>', 'group_work', NULL, 'Squads', 'Autonomous UK Squads, Senior Tech Leads, Daily Standups, Direct Slack/GitHub Access, Flexible Scaling, 100% IP Ownership', 5, 1, 1, 'Dedicated Engineering Teams & UK Tech Squads | Unity Peak', 'Hire autonomous dedicated engineering squads and senior developers governed by UK standards for rapid software development.', '2026-11-14 20:30:48', '2026-11-14 20:30:48');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'company_name', 'UNITY PEAK', '2026-11-14 03:27:24'),
(2, 'company_tagline', 'Turning Bold Ideas Into Powerful Digital Experiences.', '2026-11-14 03:27:24'),
(3, 'contact_email', 'info@unity-peak.com', '2026-11-29 02:16:39'),
(4, 'contact_phone', '+44 7399 049848', '2026-11-14 03:27:24'),
(5, 'contact_whatsapp', '+44 7399 049848', '2026-11-14 03:27:24'),
(6, 'address', '137 Cricklade Road, Swindon, SN2 1AD, United Kingdom', '2026-11-14 03:27:24'),
(7, 'meta_title', 'Unity Peak | UK Digital Services & Technology Agency', '2026-11-14 03:27:24'),
(8, 'meta_description', 'Unity Peak helps businesses worldwide grow through innovative digital solutions, creative design and technology built for real results.', '2026-11-14 03:27:24'),
(9, 'social_facebook', 'https://facebook.com/unitypeakofficial', '2026-11-14 04:09:08'),
(10, 'social_linkedin', 'https://linkedin.com/company/unity-peak', '2026-11-14 04:09:08'),
(11, 'social_instagram', 'https://instagram.com/unitypeakofficial', '2026-11-14 04:09:08'),
(12, 'maintenance_mode', '', '2026-11-29 02:16:39'),
(16, 'whatsapp_url', 'https://wa.me/447399049848?text=Hello%20Unity%20Peak%2C%20I%20would%20like%20to%20discuss%20a%20project.%20Please%20let%20me%20know%20how%20we%20can%20get%20started.', '2026-11-14 04:09:08'),
(17, 'company_phone', '+44 7399 049848', '2026-11-14 04:09:08'),
(18, 'company_address', '137 Cricklade Road, Swindon, SN2 1AD, United Kingdom', '2026-11-14 04:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `title` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `initials` varchar(10) DEFAULT 'VP',
  `short_intro` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `specialties` text DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `social_linkedin` varchar(255) DEFAULT NULL,
  `social_github` varchar(255) DEFAULT NULL,
  `social_twitter` varchar(255) DEFAULT NULL,
  `portfolio_url` varchar(255) DEFAULT '',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `name`, `slug`, `title`, `image`, `initials`, `short_intro`, `bio`, `specialties`, `skills`, `experience`, `social_linkedin`, `social_github`, `social_twitter`, `portfolio_url`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'Khizar Ahmad', 'khizar-ahmad', 'Full Stack Engineer', 'uploads/team/1794659768_a482e9f17a01.png', 'KA', 'Passionate full-stack engineer with expertise in NestJS, React, and PostgreSQL. I combine systems thinking with clean architecture to deliver production-grade web applications.', 'Passionate full-stack engineer with expertise in NestJS, React, and PostgreSQL. I combine systems thinking with clean architecture to deliver production-grade web applications.', 'System Architecture, Full-Stack Development, Cloud Platforms', 'PHP, MySQL, React, NestJS, PostgreSQL, Docker', NULL, 'https://linkedin.com/in/itskhizar', 'https://github.com/itskhizar', '', 'https://khizarahmad.com', 1, 1, '2026-11-14 05:47:13', '2026-11-14 05:47:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `userid` varchar(32) DEFAULT NULL,
  `userlevel` tinyint(1) UNSIGNED NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `timestamp` int(11) UNSIGNED NOT NULL,
  `parent_directory` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `userid`, `userlevel`, `email`, `timestamp`, `parent_directory`) VALUES
('Admin', '$2y$10$J38WuyDaWsEwLvkPb9VhkuZ7td3do4bhaUlbFkt1Z1S8x9SxVGMD6', '5185f6cc4cc5ae62ab8bfc6d78095d18', 9, 'admin@unitypeak.com', 1797513744, ''),
('khizar', '\\.6UiKFO8equeNTGkd.qu7.ws9VwJ1gF7mjGMpSMZvMgbQ.i/0gG', '77b726600bfc49b1aaf5daa716244bc1', 9, 'admin@unitypeak.com', 1791566427, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_guests`
--
ALTER TABLE `active_guests`
  ADD PRIMARY KEY (`ip`);

--
-- Indexes for table `active_users`
--
ALTER TABLE `active_users`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `banned_users`
--
ALTER TABLE `banned_users`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bcat_slug_unique` (`slug`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_slug_unique` (`slug`),
  ADD KEY `idx_blog_cat` (`category_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg_status` (`status`);

--
-- Indexes for table `guest_post_sites`
--
ALTER TABLE `guest_post_sites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `domain` (`domain`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `news_email_unique` (`email`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `portfolio_slug_unique` (`slug`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_unique` (`reference_no`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_service` (`service_id`);

--
-- Indexes for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project_att` (`project_id`);

--
-- Indexes for table `project_notes`
--
ALTER TABLE `project_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project_note` (`project_id`);

--
-- Indexes for table `project_status_history`
--
ALTER TABLE `project_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_project_hist` (`project_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug_unique` (`slug`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key_unique` (`setting_key`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `guest_post_sites`
--
ALTER TABLE `guest_post_sites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `project_attachments`
--
ALTER TABLE `project_attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_notes`
--
ALTER TABLE `project_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `project_status_history`
--
ALTER TABLE `project_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `project_attachments`
--
ALTER TABLE `project_attachments`
  ADD CONSTRAINT `fk_project_att` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_notes`
--
ALTER TABLE `project_notes`
  ADD CONSTRAINT `fk_project_note` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_status_history`
--
ALTER TABLE `project_status_history`
  ADD CONSTRAINT `fk_project_hist` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
