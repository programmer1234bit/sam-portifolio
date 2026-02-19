-- Strategic Technical Portfolio Database Schema
-- Transforms Sam Tech Hub into Engineering Portfolio Platform

-- Use existing database
USE `sam_tech_hub`;

-- 1. Update Users Table for Portfolio Features
ALTER TABLE users 
ADD COLUMN linkedin_url VARCHAR(255) NULL AFTER email,
ADD COLUMN github_username VARCHAR(100) NULL AFTER linkedin_url,
ADD COLUMN resume_url VARCHAR(255) NULL AFTER github_username,
ADD COLUMN bio TEXT NULL AFTER resume_url,
ADD COLUMN engineering_philosophy TEXT NULL AFTER bio;

-- 2. Projects Table (Core Portfolio Feature)
CREATE TABLE IF NOT EXISTS projects (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    problem_statement TEXT,
    solution_overview TEXT,
    system_architecture JSON,
    tech_stack JSON,
    github_url VARCHAR(500),
    demo_url VARCHAR(500),
    live_preview_url VARCHAR(500),
    performance_metrics JSON,
    challenges TEXT,
    lessons_learned TEXT,
    featured BOOLEAN DEFAULT FALSE,
    published BOOLEAN DEFAULT TRUE,
    author_id INT(11) NOT NULL,
    views INT(11) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_project_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Case Studies Table (Advanced Technical Analysis)
CREATE TABLE IF NOT EXISTS case_studies (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    context TEXT,
    constraints TEXT,
    architecture_decisions JSON,
    trade_offs TEXT,
    outcomes TEXT,
    performance_metrics JSON,
    project_id INT(11) NULL,
    author_id INT(11) NOT NULL,
    featured BOOLEAN DEFAULT FALSE,
    published BOOLEAN DEFAULT TRUE,
    views INT(11) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_case_study_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    CONSTRAINT fk_case_study_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Update Articles Table for Technical Content
ALTER TABLE articles 
ADD COLUMN article_type ENUM('technical_breakdown', 'code_review', 'research_note', 'engineering_insight') NOT NULL DEFAULT 'technical_breakdown' AFTER title,
ADD COLUMN github_repo_url VARCHAR(500) NULL AFTER article_type,
ADD COLUMN code_snippets JSON NULL AFTER github_repo_url;

-- 5. Project Media Table (Visual Portfolio Assets)
CREATE TABLE IF NOT EXISTS project_media (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    project_id INT(11) NOT NULL,
    media_type ENUM('screenshot', 'diagram', 'demo_video', 'architecture_image') NOT NULL,
    file_url VARCHAR(500) NOT NULL,
    caption TEXT,
    display_order INT(11) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_media_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- 6. Services Table (Client Acquisition)
CREATE TABLE IF NOT EXISTS services (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    service_type ENUM('backend_development', 'api_engineering', 'ai_integration', 'system_optimization', 'devops_deployment') NOT NULL,
    pricing_model JSON,
    duration_estimate VARCHAR(100),
    technologies JSON,
    featured BOOLEAN DEFAULT FALSE,
    published BOOLEAN DEFAULT TRUE,
    author_id INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_service_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 7. Testimonials Table (Social Proof)
CREATE TABLE IF NOT EXISTS testimonials (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(100) NOT NULL,
    client_company VARCHAR(100),
    client_role VARCHAR(100),
    testimonial_text TEXT NOT NULL,
    project_id INT(11) NULL,
    rating INT(11) CHECK (rating >= 1 AND rating <= 5),
    featured BOOLEAN DEFAULT FALSE,
    published BOOLEAN DEFAULT TRUE,
    author_id INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_testimonial_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    CONSTRAINT fk_testimonial_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 8. Update Videos Table for Portfolio Use
ALTER TABLE videos 
ADD COLUMN video_platform ENUM('youtube', 'vimeo', 'dailymotion', 'custom') NOT NULL DEFAULT 'youtube' AFTER video_url,
ADD COLUMN video_id VARCHAR(100) NULL AFTER video_platform,
ADD COLUMN video_type ENUM('architecture_walkthrough', 'code_deep_dive', 'deployment_demo', 'performance_test', 'feature_showcase') NOT NULL DEFAULT 'architecture_walkthrough' AFTER video_id;

-- 9. Create Indexes for Performance
CREATE INDEX idx_projects_author ON projects(author_id);
CREATE INDEX idx_projects_published ON projects(published, featured);
CREATE INDEX idx_case_studies_author ON case_studies(author_id);
CREATE INDEX idx_case_studies_published ON case_studies(published, featured);
CREATE INDEX idx_services_author ON services(author_id);
CREATE INDEX idx_services_published ON services(published, featured);
CREATE INDEX idx_testimonials_author ON testimonials(author_id);
CREATE INDEX idx_testimonials_published ON testimonials(published, featured);
CREATE INDEX idx_project_media_project ON project_media(project_id, display_order);
