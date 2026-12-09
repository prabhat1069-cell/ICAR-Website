-- ==============================================================================
-- ICAR - National Mission on High Yielding Seeds
-- Production Enterprise Database Schema (PostgreSQL 14+)
-- Aligned with CERT-In Cybersecurity & GIGW 3.0 Governance Guidelines
-- ==============================================================================

-- Enable UUID extension
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- -----------------------------------------------------------------------------
-- 1. ROLE-BASED ACCESS CONTROL (RBAC) & USER AUTHENTICATION
-- -----------------------------------------------------------------------------

CREATE TYPE user_role_enum AS ENUM (
    'SUPER_ADMIN',
    'CONTENT_ADMIN',
    'CONTENT_EDITOR',
    'NODAL_REVIEWER',
    'PUBLISHER',
    'DOCUMENT_MANAGER'
);

CREATE TABLE users (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    email VARCHAR(255) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    designation VARCHAR(150),
    organization VARCHAR(255) DEFAULT 'Indian Council of Agricultural Research',
    role user_role_enum NOT NULL DEFAULT 'CONTENT_EDITOR',
    password_hash VARCHAR(255) NOT NULL, -- Argon2id or bcrypt hash (never plain text)
    failed_login_attempts INT DEFAULT 0,
    is_locked BOOLEAN DEFAULT FALSE,
    locked_until TIMESTAMP WITH TIME ZONE,
    mfa_secret VARCHAR(255),
    is_mfa_enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_users_email ON users(email);

-- -----------------------------------------------------------------------------
-- 2. CROP CATEGORIES & NOTIFIED SEED VARIETIES
-- -----------------------------------------------------------------------------

CREATE TYPE crop_category_enum AS ENUM (
    'cereals',
    'pulses',
    'oilseeds',
    'millets',
    'commercial'
);

CREATE TABLE crop_categories (
    id VARCHAR(50) PRIMARY KEY,
    name_en VARCHAR(100) NOT NULL,
    name_hi VARCHAR(150) NOT NULL,
    description TEXT
);

CREATE TABLE seed_varieties (
    id VARCHAR(50) PRIMARY KEY, -- e.g. VAR-WHT-001
    code VARCHAR(100) NOT NULL,
    crop_name_en VARCHAR(100) NOT NULL,
    crop_name_hi VARCHAR(150) NOT NULL,
    category crop_category_enum NOT NULL,
    variety_name VARCHAR(100) NOT NULL,
    growing_season VARCHAR(50) NOT NULL, -- Kharif, Rabi, Zaid
    yield_potential_q_ha NUMERIC(6, 2) NOT NULL,
    average_yield_q_ha NUMERIC(6, 2) NOT NULL,
    maturity_duration_days INT NOT NULL,
    maturity_category VARCHAR(50) NOT NULL,
    agro_climatic_zone TEXT NOT NULL,
    recommended_states TEXT[] NOT NULL,
    notification_number VARCHAR(100) NOT NULL,
    notification_date DATE NOT NULL,
    breeder_institute VARCHAR(255) NOT NULL,
    special_traits TEXT NOT NULL,
    disease_resistance TEXT,
    is_biofortified BOOLEAN DEFAULT FALSE,
    protein_content VARCHAR(50),
    water_requirement VARCHAR(100),
    gazette_pdf_url VARCHAR(500),
    created_by UUID REFERENCES users(id),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_varieties_category ON seed_varieties(category);
CREATE INDEX idx_varieties_season ON seed_varieties(growing_season);
CREATE INDEX idx_varieties_biofortified ON seed_varieties(is_biofortified);
CREATE INDEX idx_varieties_notif_date ON seed_varieties(notification_date);

-- -----------------------------------------------------------------------------
-- 3. CONTENT APPROVAL WORKFLOW (MAKER-CHECKER ARCHITECTURE)
-- -----------------------------------------------------------------------------

CREATE TYPE workflow_status_enum AS ENUM (
    'DRAFT',
    'IN_REVIEW',
    'APPROVED',
    'PUBLISHED',
    'ARCHIVED'
);

CREATE TABLE content_revisions (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    entity_type VARCHAR(50) NOT NULL, -- 'variety', 'circular', 'press_release'
    entity_id VARCHAR(50) NOT NULL,
    version_number INT NOT NULL DEFAULT 1,
    status workflow_status_enum NOT NULL DEFAULT 'DRAFT',
    payload_json JSONB NOT NULL,
    maker_user_id UUID REFERENCES users(id),
    reviewer_user_id UUID REFERENCES users(id),
    publisher_user_id UUID REFERENCES users(id),
    remarks TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    published_at TIMESTAMP WITH TIME ZONE,
    archived_at TIMESTAMP WITH TIME ZONE
);

CREATE INDEX idx_content_revisions_status ON content_revisions(status);
CREATE INDEX idx_content_revisions_entity ON content_revisions(entity_type, entity_id);

-- -----------------------------------------------------------------------------
-- 4. OFFICIAL DOCUMENTS & CIRCULARS REPOSITORY
-- -----------------------------------------------------------------------------

CREATE TABLE official_documents (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    doc_reference_no VARCHAR(100) UNIQUE NOT NULL,
    title_en VARCHAR(500) NOT NULL,
    title_hi VARCHAR(500),
    category VARCHAR(100) NOT NULL, -- Gazette, Circular, OM, Tender, Report
    issuing_authority VARCHAR(255) NOT NULL,
    publication_date DATE NOT NULL,
    file_format VARCHAR(10) NOT NULL, -- PDF, DOCX, XLSX
    file_size_bytes BIGINT NOT NULL,
    sha256_checksum VARCHAR(64) NOT NULL, -- Anti-tampering document hash
    storage_path VARCHAR(500) NOT NULL,   -- Internal secure object storage pointer
    is_accessible_pdf BOOLEAN DEFAULT TRUE,
    is_archived BOOLEAN DEFAULT FALSE,
    created_by UUID REFERENCES users(id),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_documents_category ON official_documents(category);
CREATE INDEX idx_documents_pub_date ON official_documents(publication_date);

-- -----------------------------------------------------------------------------
-- 5. CITIZEN GRIEVANCES & FARMER INQUIRIES
-- -----------------------------------------------------------------------------

CREATE TYPE grievance_status_enum AS ENUM (
    'REGISTERED',
    'UNDER_INVESTIGATION',
    'RESOLVED',
    'CLOSED'
);

CREATE TABLE citizen_grievances (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    tracking_id VARCHAR(50) UNIQUE NOT NULL, -- e.g. GRV-ICAR-2026-89412
    complainant_name VARCHAR(255) NOT NULL,
    contact_phone VARCHAR(20),
    contact_email VARCHAR(255),
    state_region VARCHAR(100) NOT NULL,
    category VARCHAR(150) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    detailed_description TEXT NOT NULL,
    assigned_nodal_officer VARCHAR(255),
    status grievance_status_enum DEFAULT 'REGISTERED',
    resolution_notes TEXT,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP WITH TIME ZONE
);

CREATE INDEX idx_grievance_tracking ON citizen_grievances(tracking_id);
CREATE INDEX idx_grievance_status ON citizen_grievances(status);

-- -----------------------------------------------------------------------------
-- 6. AUDIT TRAIL LOG (CERT-In AUDIT MANDATORY REQUIREMENT)
-- -----------------------------------------------------------------------------

CREATE TABLE audit_trail_logs (
    id BIGSERIAL PRIMARY KEY,
    event_timestamp TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    user_id VARCHAR(100) NOT NULL,
    user_role VARCHAR(50) NOT NULL,
    action_type VARCHAR(100) NOT NULL,
    target_entity VARCHAR(100) NOT NULL,
    ip_address INET NOT NULL,
    user_agent TEXT,
    status VARCHAR(20) NOT NULL, -- SUCCESS, FAILED, BLOCKED
    details_json JSONB
);

CREATE INDEX idx_audit_timestamp ON audit_trail_logs(event_timestamp);
CREATE INDEX idx_audit_user ON audit_trail_logs(user_id);
CREATE INDEX idx_audit_action ON audit_trail_logs(action_type);
