<?php
// =========================================================================
// SETUP_COMPLETE.PHP - Complete Database Setup for Portfolio System
// Creates all necessary tables for Sam Tech Hub
// =========================================================================

require_once 'config/config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS `sam_tech_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db(DB_NAME);
    
    echo "<h3>🔧 Setting up Sam Tech Hub Database...</h3>";
    
    // 1. Users Table
    $sql_users = "
        CREATE TABLE IF NOT EXISTS `users` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            reset_token VARCHAR(255) NULL,
            token_expiry DATETIME NULL,
            role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'user',
            profile_image VARCHAR(255) DEFAULT 'default-avatar.png',
            linkedin_url VARCHAR(255) NULL,
            github_username VARCHAR(100) NULL,
            resume_url VARCHAR(255) NULL,
            bio TEXT NULL,
            engineering_philosophy TEXT NULL
        )
    ";
    
    if ($conn->query($sql_users)) {
        echo "✅ Users table created successfully<br>";
    } else {
        echo "❌ Error creating users table: " . $conn->error . "<br>";
    }
    
    // 2. Articles Table (Updated for Portfolio)
    $sql_articles = "
        CREATE TABLE IF NOT EXISTS `articles` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            summary TEXT NOT NULL,
            content LONGTEXT NOT NULL,
            difficulty ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
            category VARCHAR(50),
            author_id INT(11) NOT NULL,
            views INT(11) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            published BOOLEAN DEFAULT 1,
            article_type ENUM('technical_breakdown', 'code_review', 'research_note', 'engineering_insight') NOT NULL DEFAULT 'technical_breakdown',
            github_repo_url VARCHAR(500) NULL,
            code_snippets JSON NULL,
            CONSTRAINT fk_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ";
    
    if ($conn->query($sql_articles)) {
        echo "✅ Articles table created successfully<br>";
    } else {
        echo "❌ Error creating articles table: " . $conn->error . "<br>";
    }
    
    // 3. Videos Table (Updated for Portfolio)
    $sql_videos = "
        CREATE TABLE IF NOT EXISTS `videos` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            video_url VARCHAR(500) NOT NULL,
            video_platform ENUM('youtube', 'vimeo', 'dailymotion', 'custom') NOT NULL DEFAULT 'youtube',
            video_id VARCHAR(100) NULL,
            thumbnail_url VARCHAR(500),
            duration INT(11),
            category VARCHAR(50),
            difficulty ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
            author_id INT(11) NOT NULL,
            views INT(11) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            published BOOLEAN DEFAULT 1,
            video_type ENUM('architecture_walkthrough', 'code_deep_dive', 'deployment_demo', 'performance_test', 'feature_showcase') NOT NULL DEFAULT 'architecture_walkthrough',
            CONSTRAINT fk_video_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ";
    
    if ($conn->query($sql_videos)) {
        echo "✅ Videos table created successfully<br>";
    } else {
        echo "❌ Error creating videos table: " . $conn->error . "<br>";
    }
    
    // 4. Article Interactions Table
    $sql_interactions = "
        CREATE TABLE IF NOT EXISTS `article_interactions` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            article_id INT(11) NOT NULL,
            user_id INT(11) NOT NULL,
            interaction_type ENUM('like', 'love', 'comment') NOT NULL,
            comment_text LONGTEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_article FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_like_love (article_id, user_id, interaction_type)
        )
    ";
    
    if ($conn->query($sql_interactions)) {
        echo "✅ Article interactions table created successfully<br>";
    } else {
        echo "❌ Error creating article interactions table: " . $conn->error . "<br>";
    }
    
    // 5. Projects Table (Portfolio Core)
    $sql_projects = "
        CREATE TABLE IF NOT EXISTS `projects` (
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
        )
    ";
    
    if ($conn->query($sql_projects)) {
        echo "✅ Projects table created successfully<br>";
    } else {
        echo "❌ Error creating projects table: " . $conn->error . "<br>";
    }
    
    // 6. Case Studies Table
    $sql_case_studies = "
        CREATE TABLE IF NOT EXISTS `case_studies` (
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
        )
    ";
    
    if ($conn->query($sql_case_studies)) {
        echo "✅ Case studies table created successfully<br>";
    } else {
        echo "❌ Error creating case studies table: " . $conn->error . "<br>";
    }
    
    // 7. Project Media Table
    $sql_project_media = "
        CREATE TABLE IF NOT EXISTS `project_media` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            project_id INT(11) NOT NULL,
            media_type ENUM('screenshot', 'diagram', 'demo_video', 'architecture_image') NOT NULL,
            file_url VARCHAR(500) NOT NULL,
            caption TEXT,
            display_order INT(11) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_media_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
        )
    ";
    
    if ($conn->query($sql_project_media)) {
        echo "✅ Project media table created successfully<br>";
    } else {
        echo "❌ Error creating project media table: " . $conn->error . "<br>";
    }
    
    // 8. Services Table
    $sql_services = "
        CREATE TABLE IF NOT EXISTS `services` (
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
        )
    ";
    
    if ($conn->query($sql_services)) {
        echo "✅ Services table created successfully<br>";
    } else {
        echo "❌ Error creating services table: " . $conn->error . "<br>";
    }
    
    // 9. Testimonials Table
    $sql_testimonials = "
        CREATE TABLE IF NOT EXISTS `testimonials` (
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
        )
    ";
    
    if ($conn->query($sql_testimonials)) {
        echo "✅ Testimonials table created successfully<br>";
    } else {
        echo "❌ Error creating testimonials table: " . $conn->error . "<br>";
    }
    
    // 10. Resources Table
    $sql_resources = "
        CREATE TABLE IF NOT EXISTS `resources` (
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            url VARCHAR(500) NOT NULL,
            resource_type ENUM('documentation', 'tool', 'library', 'reference', 'download', 'course') NOT NULL,
            category VARCHAR(50),
            article_id INT(11) NULL,
            video_id INT(11) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_resource_article FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            CONSTRAINT fk_resource_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
        )
    ";
    
    if ($conn->query($sql_resources)) {
        echo "✅ Resources table created successfully<br>";
    } else {
        echo "❌ Error creating resources table: " . $conn->error . "<br>";
    }
    
    // Create Indexes for Performance
    $indexes = [
        "CREATE INDEX idx_projects_author ON projects(author_id)",
        "CREATE INDEX idx_projects_published ON projects(published, featured)",
        "CREATE INDEX idx_case_studies_author ON case_studies(author_id)",
        "CREATE INDEX idx_case_studies_published ON case_studies(published, featured)",
        "CREATE INDEX idx_services_author ON services(author_id)",
        "CREATE INDEX idx_services_published ON services(published, featured)",
        "CREATE INDEX idx_testimonials_author ON testimonials(author_id)",
        "CREATE INDEX idx_testimonials_published ON testimonials(published, featured)",
        "CREATE INDEX idx_project_media_project ON project_media(project_id, display_order)"
    ];
    
    foreach ($indexes as $index) {
        if ($conn->query($index)) {
            echo "✅ Index created: " . substr($index, 0, 30) . "...<br>";
        } else {
            echo "❌ Error creating index: " . $conn->error . "<br>";
        }
    }
    
    // Create default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $check_admin = "SELECT id FROM users WHERE username = 'admin'";
    $result = $conn->query($check_admin);
    
    if ($result->num_rows === 0) {
        $insert_admin = "INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@samtech.com', ?, 'admin')";
        $stmt = $conn->prepare($insert_admin);
        $stmt->bind_param("s", $admin_password);
        $stmt->execute();
        echo "✅ Default admin user created (Username: admin, Email: admin@samtech.com, Password: admin123)<br>";
    } else {
        echo "✅ Admin user already exists.<br>";
    }
    
    echo "<br><h3>🎉 Sam Tech Hub Database Setup Complete!</h3>";
    echo "<p>Your strategic technical portfolio system is now ready.</p>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>📝 <a href='login.php'>Login with admin/admin123</a></li>";
    echo "<li>🚀 <a href='portfolio.php'>Go to Portfolio Dashboard</a></li>";
    echo "<li>🏠 <a href='index.php'>View Home Page</a></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    die("❌ Setup failed: " . $e->getMessage());
}

$conn->close();
?>
