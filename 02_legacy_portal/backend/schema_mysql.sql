-- ==============================================================================
-- ICAR - National Mission on High Yielding Seeds
-- Production Enterprise Database Schema (MySQL 8.0+ / MariaDB)
-- Aligned with CERT-In Cybersecurity & GIGW 3.0 Guidelines
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `icar_seeds` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `icar_seeds`;

-- -----------------------------------------------------------------------------
-- 1. USERS & ROLE-BASED ACCESS CONTROL (RBAC)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `full_name` VARCHAR(255) NOT NULL,
    `designation` VARCHAR(150),
    `organization` VARCHAR(255) DEFAULT 'Indian Council of Agricultural Research',
    `role` ENUM('SUPER_ADMIN', 'CONTENT_ADMIN', 'CONTENT_EDITOR', 'NODAL_REVIEWER', 'PUBLISHER') NOT NULL DEFAULT 'CONTENT_EDITOR',
    `password_hash` VARCHAR(255) NOT NULL,
    `is_locked` TINYINT(1) DEFAULT 0,
    `is_mfa_enabled` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`email`, `full_name`, `designation`, `organization`, `role`, `password_hash`, `is_locked`, `is_mfa_enabled`) VALUES
('admin@icar.gov.in', 'Dr. Rajesh Sharma', 'Super Administrator & ADG (ICT)', 'ICAR New Delhi', 'SUPER_ADMIN', '$2y$10$DEtIGMruUBSj06uXnXjZ2.QtCJDmKPjTagcTI/CYg3IKv5nhvrIde', 0, 1),
('editor@icar.gov.in', 'Dr. Rameshwar Rao', 'Senior Maize Breeder / Editor', 'ICAR-IIMR Ludhiana', 'CONTENT_EDITOR', '$2y$10$.Cy.K6.3brWD.0Dc1dcKTO0x.1DgvutsnlY51DYKjjV0LKqqN/GKe', 0, 1),
('reviewer@icar.gov.in', 'Dr. S. K. Gupta', 'Principal Scientist & Nodal Reviewer', 'ICAR Crop Science Division', 'NODAL_REVIEWER', '$2y$10$D9z6pFBiswXa1n9gNeuIbeob.jAoW1w1brwwb62ZnBXo3WeH6cNjm', 0, 1),
('publisher@icar.gov.in', 'Dr. Himanshu Pathak', 'Director General (ICAR) & Secretary (DARE)', 'DARE / ICAR Apex Body', 'PUBLISHER', '$2y$10$DmBYaa.QMio8KiHnETvRTukjNKz58n0D6FCIVJgmrpuEhAmfoncne', 0, 1);

-- -----------------------------------------------------------------------------
-- 2. CROP CATEGORIES
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `crop_categories`;
CREATE TABLE `crop_categories` (
    `id` VARCHAR(50) PRIMARY KEY,
    `name_en` VARCHAR(150) NOT NULL,
    `name_hi` VARCHAR(200) NOT NULL,
    `description` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `crop_categories` (`id`, `name_en`, `name_hi`, `description`) VALUES
('grain_hybrids', 'Grain / Field Hybrids', 'सामान्य दाना मक्का संकर', 'High-yielding commercial field hybrids for grain production and industrial starch.'),
('qpm', 'Quality Protein Maize (QPM)', 'उच्च गुणवत्ता प्रोटीन मक्का (QPM)', 'Nutritionally superior maize enriched with essential amino acids lysine and tryptophan.'),
('biofortified_vitA', 'Biofortified Provitamin-A', 'प्रोविटामिन-ए जैव-संवर्धित मक्का', 'Enriched with Provitamin-A beta-carotene to combat micronutrient malnutrition.'),
('specialty_sweet', 'Sweet Corn', 'स्वीट कॉर्न (मीठी मक्का)', 'High sugar cultivars harvested at green stage for fresh consumption and processing.'),
('specialty_baby', 'Baby Corn', 'बेबी कॉर्न', 'Unhusked young ears harvested before fertilization for culinary and export markets.'),
('specialty_pop', 'Popcorn', 'पॉपकॉर्न', 'Flint grains with exceptional popping expansion ratio and kernel quality.');

-- -----------------------------------------------------------------------------
-- 3. SEED VARIETIES
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `seed_varieties`;
CREATE TABLE `seed_varieties` (
    `id` VARCHAR(50) PRIMARY KEY,
    `code` VARCHAR(100) NOT NULL,
    `crop_name_en` VARCHAR(100) NOT NULL DEFAULT 'Maize / Corn (मक्का)',
    `crop_name_hi` VARCHAR(150) NOT NULL DEFAULT 'मक्का',
    `category` VARCHAR(50) NOT NULL,
    `category_hi` VARCHAR(150),
    `variety_name` VARCHAR(100) NOT NULL,
    `growing_season` VARCHAR(100) NOT NULL,
    `season_hi` VARCHAR(150),
    `yield_potential` VARCHAR(50) NOT NULL,
    `average_yield` VARCHAR(50) NOT NULL,
    `maturity_days` INT NOT NULL,
    `maturity_category` VARCHAR(50) NOT NULL,
    `agro_climatic_zone` TEXT NOT NULL,
    `recommended_states` TEXT NOT NULL,
    `notification_number` VARCHAR(100) NOT NULL,
    `notification_date` DATE NOT NULL,
    `breeder_institute` VARCHAR(255) NOT NULL,
    `special_traits` TEXT NOT NULL,
    `disease_resistance` TEXT,
    `is_biofortified` TINYINT(1) DEFAULT 0,
    `protein_content` VARCHAR(255),
    `water_requirement` VARCHAR(100),
    `workflow_status` ENUM('DRAFT', 'IN_REVIEW', 'APPROVED', 'PUBLISHED') NOT NULL DEFAULT 'PUBLISHED',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_variety_cat` (`category`),
    INDEX `idx_variety_status` (`workflow_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `seed_varieties` (`id`, `code`, `crop_name_en`, `crop_name_hi`, `category`, `category_hi`, `variety_name`, `growing_season`, `season_hi`, `yield_potential`, `average_yield`, `maturity_days`, `maturity_category`, `agro_climatic_zone`, `recommended_states`, `notification_number`, `notification_date`, `breeder_institute`, `special_traits`, `disease_resistance`, `is_biofortified`, `protein_content`, `water_requirement`, `workflow_status`) VALUES
('VAR-MAZ-001', 'Pusa Vivek QPM 9 (Biofortified)', 'Maize / Corn (मक्का)', 'मक्का', 'biofortified_vitA', 'जैव-संवर्धित प्रोविटामिन-ए', 'Pusa Vivek QPM 9', 'Kharif & Spring', 'खरीफ एवं बसंत', '68.5 q/ha', '59.2 q/ha', 88, 'Early to Medium', 'Zone I (Himalayan Hills) & Zone II (North Western Plains)', 'Jammu & Kashmir, Himachal Pradesh, Uttarakhand, Punjab, Haryana, Delhi, Western UP', 'S.O. 1708(E)', '2017-05-24', 'ICAR-Indian Agricultural Research Institute (IARI), New Delhi', 'India\'s first multi-biofortified maize rich in Provitamin-A (8.15 ppm beta-carotene), high lysine (0.36%) and tryptophan (0.83%). Prevents night blindness and infant stunting.', 'Turcicum Leaf Blight (TLB), Maydis Leaf Blight (MLB)', 1, 'Lysine: 0.36% | Tryptophan: 0.83% | Provitamin-A: 8.15 ppm', 'Medium (Drought resilient early stage)', 'PUBLISHED'),
('VAR-MAZ-002', 'HQPM 1 (High Quality Protein Maize)', 'Maize / Corn (मक्का)', 'मक्का', 'qpm', 'गुणवत्ता प्रोटीन मक्का (QPM)', 'HQPM 1', 'Kharif, Rabi & Spring', 'खरीफ, रबी एवं बसंत', '75.0 q/ha', '64.5 q/ha', 102, 'Medium to Late', 'All India (Zone I, II, III, IV, V)', 'Punjab, Haryana, Rajasthan, Madhya Pradesh, Uttar Pradesh, Bihar, Karnataka, Andhra Pradesh', 'S.O. 1134(E)', '2007-07-16', 'ICAR-IIMR & CCSHAU Regional Research Station, Karnal', 'National benchmark QPM yellow flint hybrid. Contains nearly double the biological value of normal maize protein due to o2 modifier genes.', 'Downy Mildew, Rust, Stalk Rot', 1, 'Lysine: 0.42% | Tryptophan: 0.94% | Crude Protein: 10.2%', 'Medium (Responsive to irrigation)', 'PUBLISHED'),
('VAR-MAZ-003', 'DMRH 1308 (Field Grain Hybrid)', 'Maize / Corn (मक्का)', 'मक्का', 'grain_hybrids', 'सामान्य दाना मक्का संकर', 'DMRH 1308', 'Kharif', 'खरीफ', '98.4 q/ha', '78.2 q/ha', 96, 'Medium', 'North Western Plains Zone (NWPZ)', 'Punjab, Haryana, Delhi, Western Uttar Pradesh, Rajasthan', 'S.O. 2805(E)', '2019-08-25', 'ICAR-Indian Institute of Maize Research (IIMR), Ludhiana', 'High grain yield single cross hybrid with stay-green trait, excellent root lodging resistance, and bold orange-yellow semi-flint kernels.', 'Resistant to Maydis leaf blight and charcoal rot', 0, 'Standard Feed/Industrial Starch Profile', 'Standard Irrigated', 'PUBLISHED'),
('VAR-MAZ-004', 'Pusa Super Sweet Corn 1', 'Maize / Corn (मक्का)', 'मक्का', 'specialty_sweet', 'स्वीट कॉर्न (मीठी मक्का)', 'Pusa Super Sweet Corn 1', 'Kharif & Spring', 'खरीफ एवं बसंत', '142.0 q/ha (Green Cobs)', '115.0 q/ha (Green Cobs)', 78, 'Extra Early', 'Northern & Central Plains (Zone II & Zone IV)', 'Delhi, Punjab, Haryana, UP, Madhya Pradesh, Maharashtra', 'S.O. 3220(E)', '2020-09-05', 'ICAR-Indian Agricultural Research Institute (IARI), New Delhi', 'High total soluble sugars (TSS > 16%) at green cob stage. Ideal for peri-urban fresh marketing and frozen kernel export industries.', 'Moderately resistant to Banded Leaf and Sheath Blight', 0, 'Total Sugars: 16.8% | Low Starch at Eating Maturity', 'High moisture responsive', 'PUBLISHED'),
('VAR-MAZ-005', 'VL Baby Corn 2', 'Maize / Corn (मक्का)', 'मक्का', 'specialty_baby', 'बेबी कॉर्न', 'VL Baby Corn 2', 'Kharif', 'खरीफ', '22.5 q/ha (Dehusked Baby Ears)', '18.2 q/ha (Dehusked)', 55, 'Extra Early (50-55 days to first pick)', 'Zone I (Hills) & Zone II (Plains)', 'Uttarakhand, HP, Jammu & Kashmir, Punjab, Haryana, Western UP', 'S.O. 124(E)', '2015-01-20', 'ICAR-Vivekananda Parvatiya Krishi Anusandhan Sansthan (VPKAS), Almora', 'Prolific bearer producing 3-4 commercial baby ears per plant. Creamish yellow straight cylindrical kernels with excellent crunchiness.', 'Resistant to Turcicum blight and Helminthosporium leaf spot', 0, 'Rich in dietary fiber and essential minerals (P, Fe)', 'Medium', 'PUBLISHED'),
('VAR-MAZ-006', 'BPCH 6 (Amber Popcorn Hybrid)', 'Maize / Corn (मक्का)', 'मक्का', 'specialty_pop', 'पॉपकॉर्न', 'BPCH 6', 'Kharif & Spring', 'खरीफ एवं बसंत', '42.0 q/ha (Grain)', '34.5 q/ha (Grain)', 85, 'Early', 'Peninsular & Eastern Zones (Zone III & V)', 'Karnataka, Andhra Pradesh, Telangana, Tamil Nadu, Bihar, Odisha', 'S.O. 399(E)', '2021-01-25', 'ICAR-IIMR & Regional Maize Station, Hyderabad', 'Exceptional popping expansion ratio (1:34). Produces tender, butterfly-shaped pop flakes with minimum unpopped kernels (< 2%).', 'Resistant to sorghum downy mildew and Polysora rust', 0, 'Standard Specialty Flint Starch', 'Medium', 'PUBLISHED'),
('VAR-MAZ-007', 'Pusa HM 4 (Single Cross Field Hybrid)', 'Maize / Corn (मक्का)', 'मक्का', 'grain_hybrids', 'सामान्य दाना मक्का संकर', 'Pusa HM 4', 'Kharif', 'खरीफ', '85.2 q/ha', '68.0 q/ha', 82, 'Early', 'Zone II (North Western Plains)', 'Punjab, Haryana, Delhi, Western UP', 'S.O. 211(E)', '2016-02-12', 'ICAR-IARI, New Delhi', 'High yielding early duration single cross hybrid allowing timely sowing of succeeding wheat crop in the Rice-Wheat-Maize cropping system.', 'Resistant to Maydis leaf blight', 0, 'Standard Commercial Grain', 'Medium (Early maturity escapes terminal heat)', 'PUBLISHED'),
('VAR-MAZ-008', 'Shaktiman 5 (High Provitamin-A QPM)', 'Maize / Corn (मक्का)', 'मक्का', 'biofortified_vitA', 'जैव-संवर्धित प्रोविटामिन-ए', 'Shaktiman 5', 'Kharif & Rabi', 'खरीफ एवं रबी', '82.0 q/ha', '66.4 q/ha', 94, 'Medium', 'Zone IV (Central) & Zone V (Peninsular)', 'Madhya Pradesh, Maharashtra, Gujarat, Karnataka, Telangana', 'S.O. 1988(E)', '2018-06-14', 'ICAR-IIMR & Dr. Rajendra Prasad Central Agricultural University, Pusa', 'Dual biofortified hybrid combining high provitamin-A (6.8 ppm) with QPM quality (Lysine 0.38%, Tryptophan 0.88%). Recommended for both poultry feed and human nutritional security.', 'Resistant to Downy Mildew and common rust', 1, 'Provitamin-A: 6.8 ppm | Lysine: 0.38% | Tryptophan: 0.88%', 'Medium', 'PUBLISHED');

-- -----------------------------------------------------------------------------
-- 4. OFFICIAL DOCUMENTS & CIRCULARS
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `official_documents`;
CREATE TABLE `official_documents` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doc_reference_no` VARCHAR(100) NOT NULL UNIQUE,
    `title_en` VARCHAR(500) NOT NULL,
    `title_hi` VARCHAR(500),
    `category` VARCHAR(100) NOT NULL,
    `issuing_authority` VARCHAR(255) NOT NULL,
    `publication_date` DATE NOT NULL,
    `file_format` VARCHAR(10) NOT NULL DEFAULT 'PDF',
    `file_size_bytes` BIGINT NOT NULL DEFAULT 1048576,
    `sha256_checksum` VARCHAR(64) NOT NULL,
    `storage_path` VARCHAR(500) NOT NULL,
    `is_archived` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `official_documents` (`doc_reference_no`, `title_en`, `title_hi`, `category`, `issuing_authority`, `publication_date`, `file_format`, `file_size_bytes`, `sha256_checksum`, `storage_path`) VALUES
('ICAR/SEED/2026/089', 'Central Sub-Committee on Crop Standards Notification of 8 Maize Hybrids', 'फसल मानक केंद्रीय उपसमिति द्वारा 8 मक्का संकरों की अधिसूचना', 'Gazette Notification', 'Ministry of Agriculture & Farmers Welfare', '2026-09-01', 'PDF', 1845210, 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855', 'docs/gazette_maize_2026_089.pdf'),
('IIMR/BREEDER/2026/014', 'National Breeder Seed Allocation Indent Schedule for Kharif 2026-27', 'खरीफ 2026-27 हेतु राष्ट्रीय प्रजनक बीज आवंटन मांग समय-सारणी', 'Circular', 'ICAR-IIMR Ludhiana', '2026-08-20', 'PDF', 945120, '4f53cda18c2baa0c0354bb5f9a3ecbe5ed12ab4d8e11ba873c2f11161202b945', 'docs/breeder_seed_schedule_2026.pdf'),
('DARE/SOP/2026/003', 'Standard Operating Procedure (SOP) for Biofortified Provitamin-A Seed Certification', 'जैव-संवर्धित प्रोविटामिन-ए बीज प्रमाणीकरण हेतु मानक संचालन प्रक्रिया (एसओपी)', 'Technical Guideline', 'Department of Agricultural Research & Education (DARE)', '2026-07-15', 'PDF', 2341500, 'b94d27b9934d3e08a52e52d7da7dabfac484efe37a5380ee9088f7ace2efcde9', 'docs/sop_biofortified_certification_2026.pdf'),
('ICAR/TENDER/2026/041', 'E-Tender for Cold Storage Facility and Seed Processing Plant at ICAR-IIMR', 'भा.कृ.अनु.प.-आईआईएमआर में शीत भंडारण सुविधा एवं बीज प्रसंस्करण संयंत्र हेतु ई-निविदा', 'Tender', 'ICAR-IIMR Ludhiana', '2026-09-10', 'PDF', 812400, 'a591a6d40bf420404a011733cfb7b190d62c65bf0bcda32b57b277d9ad9f146e', 'docs/tender_processing_plant_2026.pdf');

-- -----------------------------------------------------------------------------
-- 5. CITIZEN GRIEVANCES
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `citizen_grievances`;
CREATE TABLE `citizen_grievances` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tracking_id` VARCHAR(50) NOT NULL UNIQUE,
    `complainant_name` VARCHAR(255) NOT NULL,
    `contact_phone` VARCHAR(20),
    `contact_email` VARCHAR(255),
    `state_region` VARCHAR(100) NOT NULL,
    `category` VARCHAR(150) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `detailed_description` TEXT NOT NULL,
    `assigned_nodal_officer` VARCHAR(255),
    `status` ENUM('REGISTERED', 'UNDER_INVESTIGATION', 'RESOLVED', 'CLOSED') DEFAULT 'REGISTERED',
    `resolution_notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `resolved_at` TIMESTAMP NULL,
    INDEX `idx_grv_tracking` (`tracking_id`),
    INDEX `idx_grv_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `citizen_grievances` (`tracking_id`, `complainant_name`, `contact_phone`, `contact_email`, `state_region`, `category`, `subject`, `detailed_description`, `assigned_nodal_officer`, `status`, `resolution_notes`, `created_at`) VALUES
('GRV-MAZ-2026-40196', 'Ramesh Kumar', '9876543210', 'ramesh.farmer@gmail.com', 'Punjab', 'Seed Quality / Germination Failure', 'Germination rate query for Pusa Vivek QPM 9 Kharif batch', 'Purchased certified seed batch PB-26-441. Field germination recorded at 62% against minimum certified standard of 85%. Requesting technical investigation.', 'ICAR-IIMR Ludhiana Seed Testing Lab', 'UNDER_INVESTIGATION', 'Assigned to ICAR-IIMR Ludhiana Seed Testing Lab for seed lot testing.', '2026-09-17 10:15:00'),
('GRV-MAZ-2026-38104', 'Sukhwinder Singh', '9812345678', 'sukhwinder.kvk@nic.in', 'Haryana', 'Breeder / Foundation Seed Availability', 'Request for breeder seed indent allocation for KVK demonstration (HQPM 1)', 'Demonstration trial indent for 15 quintals HQPM 1 submitted to State Seed Corporation, tracking dispatch schedule.', 'ADG (Seeds), ICAR New Delhi', 'RESOLVED', 'Breeder seed allocation order ICAR/SEED/MAIZE/2026/89 issued. Dispatch confirmed via NSC Rohtak.', '2026-09-16 14:30:00'),
('GRV-MAZ-2026-29155', 'Bhikhu Bhai Patel', '9426012345', 'bhikhu.patel@yahoo.co.in', 'Gujarat', 'Spurious / Counterfeit Seed Reporting', 'Suspected uncertified sweet corn seed packets in Anand local market', 'Retailers selling uncertified seed bags labelled as hybrid sweet corn without mandatory certification tags and lot numbers.', 'State Seed Quality Control Inspector, Anand', 'UNDER_INVESTIGATION', 'State Seed Inspector notified for spot sample collection and legal verification.', '2026-09-15 09:20:00');

-- -----------------------------------------------------------------------------
-- 6. ANNOUNCEMENTS & TICKERS
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
    `id` VARCHAR(50) PRIMARY KEY,
    `text_en` TEXT NOT NULL,
    `text_hi` TEXT,
    `category` VARCHAR(100) NOT NULL,
    `status` ENUM('ACTIVE', 'PAUSED') DEFAULT 'ACTIVE',
    `created_date` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `announcements` (`id`, `text_en`, `text_hi`, `category`, `status`, `created_date`) VALUES
('NOT-MAZ-001', 'ICAR-IIMR announces release of biofortified provitamin-A maize hybrids for Kharif 2026 season.', 'भा.कृ.अनु.प.-आईआईएमआर ने खरीफ 2026 हेतु प्रोविटामिन-ए जैव-संवर्धित मक्का संकरों के विमोचन की घोषणा की।', 'Variety Release', 'ACTIVE', '2026-09-17'),
('NOT-MAZ-002', 'Subsidized breeder seed indents open for state seed corporations and certified growers.', 'राज्य बीज निगमों एवं प्रमाणित उत्पादकों हेतु अनुदानित प्रजनक बीज मांग पोर्टल खुला।', 'Breeder Seed', 'ACTIVE', '2026-09-15'),
('NOT-MAZ-003', 'Demonstration trials for High Quality Protein Maize (QPM) underway across 731 Krishi Vigyan Kendras.', '731 कृषि विज्ञान केंद्रों में उच्च गुणवत्ता प्रोटीन मक्का (QPM) के अग्रिम पंक्ति प्रदर्शन जारी।', 'KVK Demonstration', 'ACTIVE', '2026-09-12');

-- -----------------------------------------------------------------------------
-- 7. AUDIT TRAIL LOGS (CERT-In AUDIT REQUIREMENT)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `audit_trail_logs`;
CREATE TABLE `audit_trail_logs` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `event_timestamp` VARCHAR(50) NOT NULL,
    `user_id` VARCHAR(100) NOT NULL,
    `user_role` VARCHAR(50) NOT NULL,
    `action_type` VARCHAR(100) NOT NULL,
    `target_entity` VARCHAR(100) NOT NULL,
    `ip_address` VARCHAR(50) NOT NULL,
    `status` VARCHAR(30) NOT NULL,
    `details_json` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_audit_ts` (`created_at`),
    INDEX `idx_audit_user` (`user_id`),
    INDEX `idx_audit_action` (`action_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_trail_logs` (`event_timestamp`, `user_id`, `user_role`, `action_type`, `target_entity`, `ip_address`, `status`, `details_json`) VALUES
('2026-09-22 12:00:00 IST', 'system', 'Server', 'SERVICE_INITIALIZE', 'DATABASE_SCHEMA', '127.0.0.1', 'SUCCESS', '{"version": "2.6.0-PROD", "platform": "PHP/MySQL"}'),
('2026-09-22 11:42:15 IST', 'admin@icar.gov.in', 'SUPER_ADMIN', 'SECURITY_POLICY_VERIFIED', 'PORTAL_CONFIG', '10.24.110.1 (NICNET)', 'SUCCESS', '{"mode": "CERT-In Baseline Audited"}'),
('2026-09-22 11:30:02 IST', 'editor@icar.gov.in', 'CONTENT_EDITOR', 'VARIETY_STATUS_UPDATE', 'VAR-MAZ-001', '10.24.112.5 (NICNET)', 'SUCCESS', '{"status": "PUBLISHED"}');
