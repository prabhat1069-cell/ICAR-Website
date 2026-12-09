<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Database Connection Layer with Auto-Migration and Fallback
 * Supports MySQL 8.0+ / MariaDB with automatic failover to SQLite
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;
    private static string $driver = 'mysql';

    public static function getConnection(): PDO {
        if (self::$instance !== null) {
            return self::$instance;
        }

        // Try MySQL first
        try {
            $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            // Check if database exists, create if not
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `" . DB_NAME . "`");

            // Check if tables exist, if not import schema
            $tableCheck = $pdo->query("SHOW TABLES LIKE 'seed_varieties'")->fetch();
            if (!$tableCheck) {
                self::importSqlFile($pdo, ROOT_PATH . '/backend/schema_mysql.sql');
            }

            self::$instance = $pdo;
            self::$driver = 'mysql';
            return self::$instance;
        } catch (Throwable $e) {
            // Log MySQL error and fall back to SQLite
            error_log("MySQL connection failed (" . $e->getMessage() . "). Falling back to SQLite.");
            return self::initSqliteFallback();
        }
    }

    public static function getDriver(): string {
        return self::$driver;
    }

    private static function initSqliteFallback(): PDO {
        $sqliteDir = dirname(SQLITE_FILE);
        if (!is_dir($sqliteDir)) {
            @mkdir($sqliteDir, 0777, true);
        }

        $isNew = !file_exists(SQLITE_FILE) || filesize(SQLITE_FILE) === 0;

        $pdo = new PDO('sqlite:' . SQLITE_FILE, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');

        if ($isNew) {
            self::initSqliteSchema($pdo);
        }

        self::$instance = $pdo;
        self::$driver = 'sqlite';
        return self::$instance;
    }

    private static function importSqlFile(PDO $pdo, string $filePath): void {
        if (!file_exists($filePath)) return;
        $sql = file_get_contents($filePath);
        // Remove comments
        $sql = preg_replace('/--.*$/m', '', $sql);
        // Split by semicolons
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                } catch (Throwable $t) {
                    error_log("SQL import statement notice: " . $t->getMessage());
                }
            }
        }
    }

    private static function initSqliteSchema(PDO $pdo): void {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT NOT NULL UNIQUE,
                full_name TEXT NOT NULL,
                designation TEXT,
                organization TEXT DEFAULT 'Indian Council of Agricultural Research',
                role TEXT NOT NULL DEFAULT 'CONTENT_EDITOR',
                password_hash TEXT NOT NULL,
                is_locked INTEGER DEFAULT 0,
                is_mfa_enabled INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS crop_categories (
                id TEXT PRIMARY KEY,
                name_en TEXT NOT NULL,
                name_hi TEXT NOT NULL,
                description TEXT
            );

            CREATE TABLE IF NOT EXISTS seed_varieties (
                id TEXT PRIMARY KEY,
                code TEXT NOT NULL,
                crop_name_en TEXT NOT NULL DEFAULT 'Maize / Corn (मक्का)',
                crop_name_hi TEXT NOT NULL DEFAULT 'मक्का',
                category TEXT NOT NULL,
                category_hi TEXT,
                variety_name TEXT NOT NULL,
                growing_season TEXT NOT NULL,
                season_hi TEXT,
                yield_potential TEXT NOT NULL,
                average_yield TEXT NOT NULL,
                maturity_days INTEGER NOT NULL,
                maturity_category TEXT NOT NULL,
                agro_climatic_zone TEXT NOT NULL,
                recommended_states TEXT NOT NULL,
                notification_number TEXT NOT NULL,
                notification_date TEXT NOT NULL,
                breeder_institute TEXT NOT NULL,
                special_traits TEXT NOT NULL,
                disease_resistance TEXT,
                is_biofortified INTEGER DEFAULT 0,
                protein_content TEXT,
                water_requirement TEXT,
                workflow_status TEXT NOT NULL DEFAULT 'PUBLISHED',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS official_documents (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                doc_reference_no TEXT NOT NULL UNIQUE,
                title_en TEXT NOT NULL,
                title_hi TEXT,
                category TEXT NOT NULL,
                issuing_authority TEXT NOT NULL,
                publication_date TEXT NOT NULL,
                file_format TEXT NOT NULL DEFAULT 'PDF',
                file_size_bytes INTEGER NOT NULL DEFAULT 1048576,
                sha256_checksum TEXT NOT NULL,
                storage_path TEXT NOT NULL,
                is_archived INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS citizen_grievances (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                tracking_id TEXT NOT NULL UNIQUE,
                complainant_name TEXT NOT NULL,
                contact_phone TEXT,
                contact_email TEXT,
                state_region TEXT NOT NULL,
                category TEXT NOT NULL,
                subject TEXT NOT NULL,
                detailed_description TEXT NOT NULL,
                assigned_nodal_officer TEXT,
                status TEXT DEFAULT 'REGISTERED',
                resolution_notes TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                resolved_at DATETIME
            );

            CREATE TABLE IF NOT EXISTS announcements (
                id TEXT PRIMARY KEY,
                text_en TEXT NOT NULL,
                text_hi TEXT,
                category TEXT NOT NULL,
                status TEXT DEFAULT 'ACTIVE',
                created_date TEXT NOT NULL
            );

            CREATE TABLE IF NOT EXISTS audit_trail_logs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                event_timestamp TEXT NOT NULL,
                user_id TEXT NOT NULL,
                user_role TEXT NOT NULL,
                action_type TEXT NOT NULL,
                target_entity TEXT NOT NULL,
                ip_address TEXT NOT NULL,
                status TEXT NOT NULL,
                details_json TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        // Seed baseline users
        $stmtUser = $pdo->prepare("INSERT OR IGNORE INTO users (email, full_name, designation, organization, role, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtUser->execute(['admin@icar.gov.in', 'Dr. Rajesh Sharma', 'Super Administrator & ADG (ICT)', 'ICAR New Delhi', 'SUPER_ADMIN', '$2y$10$DEtIGMruUBSj06uXnXjZ2.QtCJDmKPjTagcTI/CYg3IKv5nhvrIde']);
        $stmtUser->execute(['editor@icar.gov.in', 'Dr. Rameshwar Rao', 'Senior Maize Breeder / Editor', 'ICAR-IIMR Ludhiana', 'CONTENT_EDITOR', '$2y$10$.Cy.K6.3brWD.0Dc1dcKTO0x.1DgvutsnlY51DYKjjV0LKqqN/GKe']);
        $stmtUser->execute(['reviewer@icar.gov.in', 'Dr. S. K. Gupta', 'Principal Scientist & Nodal Reviewer', 'ICAR Crop Science Division', 'NODAL_REVIEWER', '$2y$10$D9z6pFBiswXa1n9gNeuIbeob.jAoW1w1brwwb62ZnBXo3WeH6cNjm']);
        $stmtUser->execute(['publisher@icar.gov.in', 'Dr. Himanshu Pathak', 'Director General (ICAR) & Secretary (DARE)', 'DARE / ICAR Apex Body', 'PUBLISHER', '$2y$10$DmBYaa.QMio8KiHnETvRTukjNKz58n0D6FCIVJgmrpuEhAmfoncne']);

        // Seed seed_varieties
        $stmtVar = $pdo->prepare("INSERT OR IGNORE INTO seed_varieties (id, code, category, category_hi, variety_name, growing_season, season_hi, yield_potential, average_yield, maturity_days, maturity_category, agro_climatic_zone, recommended_states, notification_number, notification_date, breeder_institute, special_traits, disease_resistance, is_biofortified, protein_content, water_requirement, workflow_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtVar->execute(['VAR-MAZ-001', 'Pusa Vivek QPM 9 (Biofortified)', 'biofortified_vitA', 'जैव-संवर्धित प्रोविटामिन-ए', 'Pusa Vivek QPM 9', 'Kharif & Spring', 'खरीफ एवं बसंत', '68.5 q/ha', '59.2 q/ha', 88, 'Early to Medium', 'Zone I (Hills) & Zone II (Plains)', 'Jammu & Kashmir, Himachal Pradesh, Uttarakhand, Punjab, Haryana, Delhi, Western UP', 'S.O. 1708(E)', '2017-05-24', 'ICAR-IARI, New Delhi', 'India\'s first multi-biofortified maize rich in Provitamin-A (8.15 ppm), high lysine and tryptophan.', 'Turcicum Leaf Blight, Maydis Leaf Blight', 1, 'Lysine: 0.36% | Tryptophan: 0.83% | Provitamin-A: 8.15 ppm', 'Medium', 'PUBLISHED']);
        $stmtVar->execute(['VAR-MAZ-002', 'HQPM 1 (High Quality Protein Maize)', 'qpm', 'गुणवत्ता प्रोटीन मक्का (QPM)', 'HQPM 1', 'Kharif, Rabi & Spring', 'खरीफ, रबी एवं बसंत', '75.0 q/ha', '64.5 q/ha', 102, 'Medium to Late', 'All India', 'Punjab, Haryana, Rajasthan, MP, UP, Bihar, Karnataka, AP', 'S.O. 1134(E)', '2007-07-16', 'ICAR-IIMR & CCSHAU Karnal', 'National benchmark QPM yellow flint hybrid with doubled biological protein value.', 'Downy Mildew, Rust', 1, 'Lysine: 0.42% | Tryptophan: 0.94%', 'Medium', 'PUBLISHED']);
        $stmtVar->execute(['VAR-MAZ-003', 'DMRH 1308 (Field Grain Hybrid)', 'grain_hybrids', 'सामान्य दाना मक्का संकर', 'DMRH 1308', 'Kharif', 'खरीफ', '98.4 q/ha', '78.2 q/ha', 96, 'Medium', 'North Western Plains Zone', 'Punjab, Haryana, Delhi, Western UP, Rajasthan', 'S.O. 2805(E)', '2019-08-25', 'ICAR-IIMR Ludhiana', 'High grain yield single cross hybrid with stay-green trait and bold semi-flint kernels.', 'Maydis leaf blight, charcoal rot', 0, 'Standard Feed/Starch', 'Standard Irrigated', 'PUBLISHED']);
        $stmtVar->execute(['VAR-MAZ-004', 'Pusa Super Sweet Corn 1', 'specialty_sweet', 'स्वीट कॉर्न (मीठी मक्का)', 'Pusa Super Sweet Corn 1', 'Kharif & Spring', 'खरीफ एवं बसंत', '142.0 q/ha (Green Cobs)', '115.0 q/ha', 78, 'Extra Early', 'Northern & Central Plains', 'Delhi, Punjab, Haryana, UP, MP, Maharashtra', 'S.O. 3220(E)', '2020-09-05', 'ICAR-IARI, New Delhi', 'High total soluble sugars (TSS > 16%) at green cob stage for fresh market & processing.', 'Banded Leaf and Sheath Blight', 0, 'Total Sugars: 16.8%', 'High moisture responsive', 'PUBLISHED']);

        // Seed announcements
        $stmtNot = $pdo->prepare("INSERT OR IGNORE INTO announcements (id, text_en, text_hi, category, status, created_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtNot->execute(['NOT-MAZ-001', 'ICAR-IIMR announces release of biofortified provitamin-A maize hybrids for Kharif 2026 season.', 'भा.कृ.अनु.प.-आईआईएमआर ने खरीफ 2026 हेतु प्रोविटामिन-ए जैव-संवर्धित मक्का संकरों के विमोचन की घोषणा की।', 'Variety Release', 'ACTIVE', '2026-09-17']);
        $stmtNot->execute(['NOT-MAZ-002', 'Subsidized breeder seed indents open for state seed corporations and certified growers.', 'राज्य बीज निगमों एवं प्रमाणित उत्पादकों हेतु अनुदानित प्रजनक बीज मांग पोर्टल खुला।', 'Breeder Seed', 'ACTIVE', '2026-09-15']);
        $stmtNot->execute(['NOT-MAZ-003', 'Demonstration trials for High Quality Protein Maize (QPM) underway across 731 Krishi Vigyan Kendras.', '731 कृषि विज्ञान केंद्रों में उच्च गुणवत्ता प्रोटीन मक्का (QPM) के अग्रिम पंक्ति प्रदर्शन जारी।', 'KVK Demonstration', 'ACTIVE', '2026-09-12']);

        // Seed sample grievances
        $stmtGrv = $pdo->prepare("INSERT OR IGNORE INTO citizen_grievances (tracking_id, complainant_name, contact_phone, contact_email, state_region, category, subject, detailed_description, assigned_nodal_officer, status, resolution_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtGrv->execute(['GRV-MAZ-2026-40196', 'Ramesh Kumar', '9876543210', 'ramesh.farmer@gmail.com', 'Punjab', 'Seed Quality / Germination Failure', 'Germination rate query for Pusa Vivek QPM 9 Kharif batch', 'Purchased certified seed batch PB-26-441. Field germination recorded at 62%.', 'ICAR-IIMR Ludhiana Seed Testing Lab', 'UNDER_INVESTIGATION', 'Assigned to ICAR-IIMR Ludhiana Seed Testing Lab for lot testing.']);
        $stmtGrv->execute(['GRV-MAZ-2026-38104', 'Sukhwinder Singh', '9812345678', 'sukhwinder.kvk@nic.in', 'Haryana', 'Breeder / Foundation Seed Availability', 'Request for breeder seed indent allocation for KVK demonstration (HQPM 1)', 'Demonstration trial indent for 15 quintals HQPM 1 submitted to State Seed Corporation.', 'ADG (Seeds), ICAR New Delhi', 'RESOLVED', 'Breeder seed allocation order ICAR/SEED/MAIZE/2026/89 issued.']);

        // Seed initial audit log
        $stmtAud = $pdo->prepare("INSERT INTO audit_trail_logs (event_timestamp, user_id, user_role, action_type, target_entity, ip_address, status, details_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmtAud->execute(['2026-09-22 12:00:00 IST', 'system', 'Server', 'DATABASE_INITIALIZED', 'SQLITE_STORAGE', '127.0.0.1', 'SUCCESS', '{"mode": "auto-provisioned"}']);
    }
}

// Convenience global function
function get_db(): PDO {
    return Database::getConnection();
}
