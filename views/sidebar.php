<?php
// =========================================================================
// SIDEBAR NAVIGATION COMPONENT
// Included by all portfolio views for consistent navigation
// =========================================================================

$current_action = $_GET['action'] ?? 'dashboard';
$username = $_SESSION['username'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'guest';
?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <span class="logo-icon">⚡</span>
            <span class="logo-text">Sam Tech Hub</span>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">✕</button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">
            <?php echo strtoupper(substr($username, 0, 1)); ?>
        </div>
        <div class="user-info">
            <div class="user-name">
                <?php echo htmlspecialchars($username); ?>
            </div>
            <div class="user-role">
                <?php echo ucfirst($user_role); ?>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="portfolio.php?action=dashboard"
            class="nav-item <?php echo $current_action === 'dashboard' ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span>
            <span class="nav-label">Dashboard</span>
        </a>
        <a href="portfolio.php?action=projects"
            class="nav-item <?php echo in_array($current_action, ['projects', 'create_project', 'edit_project']) ? 'active' : ''; ?>">
            <span class="nav-icon">🚀</span>
            <span class="nav-label">Projects</span>
        </a>
        <a href="portfolio.php?action=case_studies"
            class="nav-item <?php echo in_array($current_action, ['case_studies', 'create_case_study', 'edit_case_study']) ? 'active' : ''; ?>">
            <span class="nav-icon">📋</span>
            <span class="nav-label">Case Studies</span>
        </a>
        <a href="portfolio.php?action=services"
            class="nav-item <?php echo in_array($current_action, ['services', 'create_service']) ? 'active' : ''; ?>">
            <span class="nav-icon">⚙️</span>
            <span class="nav-label">Services</span>
        </a>
        <a href="portfolio.php?action=testimonials"
            class="nav-item <?php echo in_array($current_action, ['testimonials', 'create_testimonial']) ? 'active' : ''; ?>">
            <span class="nav-icon">💬</span>
            <span class="nav-label">Testimonials</span>
        </a>
        <a href="portfolio.php?action=media"
            class="nav-item <?php echo $current_action === 'media' ? 'active' : ''; ?>">
            <span class="nav-icon">🖼️</span>
            <span class="nav-label">Media Library</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/index.php" class="nav-item">
            <span class="nav-icon">🏠</span>
            <span class="nav-label">Home</span>
        </a>
        <a href="<?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/logout.php" class="nav-item nav-logout">
            <span class="nav-icon">🔓</span>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</div>

<!-- Mobile hamburger button -->
<button class="mobile-menu-btn" id="mobileMenuBtn" onclick="toggleSidebar()">
    <span></span><span></span><span></span>
</button>

<style>
    /* =========================================================================
   SIDEBAR STYLES
   ========================================================================= */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, #0d0d0d 0%, #111 50%, #0a0a0a 100%);
        border-right: 1px solid rgba(0, 255, 253, 0.15);
        display: flex;
        flex-direction: column;
        z-index: 1000;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-y: auto;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem 1.2rem;
        border-bottom: 1px solid rgba(0, 255, 253, 0.1);
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .logo-icon {
        font-size: 1.5rem;
        filter: drop-shadow(0 0 8px #00fffd);
    }

    .logo-text {
        font-size: 1.2rem;
        font-weight: 700;
        background: linear-gradient(135deg, #00fffd, #8a2be2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .sidebar-toggle {
        display: none;
        background: none;
        border: none;
        color: #888;
        font-size: 1.3rem;
        cursor: pointer;
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 1.2rem;
        border-bottom: 1px solid rgba(0, 255, 253, 0.08);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00fffd, #8a2be2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
        color: #0a0a0a;
        flex-shrink: 0;
    }

    .user-info {
        line-height: 1.3;
    }

    .user-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: #fff;
    }

    .user-role {
        font-size: 0.75rem;
        color: #00fffd;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-nav {
        flex: 1;
        padding: 0.8rem 0;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.85rem 1.2rem;
        color: #b0b0b0;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.25s ease;
        border-left: 3px solid transparent;
        margin: 2px 0;
    }

    .nav-item:hover {
        color: #00fffd;
        background: rgba(0, 255, 253, 0.05);
        border-left-color: rgba(0, 255, 253, 0.3);
    }

    .nav-item.active {
        color: #00fffd;
        background: rgba(0, 255, 253, 0.08);
        border-left-color: #00fffd;
        font-weight: 600;
    }

    .nav-item.active .nav-icon {
        filter: drop-shadow(0 0 6px #00fffd);
    }

    .nav-icon {
        font-size: 1.15rem;
        width: 24px;
        text-align: center;
    }

    .nav-label {
        white-space: nowrap;
    }

    .sidebar-footer {
        border-top: 1px solid rgba(0, 255, 253, 0.1);
        padding: 0.5rem 0;
    }

    .nav-logout:hover {
        color: #ff4757 !important;
        border-left-color: #ff4757 !important;
        background: rgba(255, 71, 87, 0.05) !important;
    }

    /* Mobile hamburger */
    .mobile-menu-btn {
        display: none;
        position: fixed;
        top: 1rem;
        left: 1rem;
        z-index: 1001;
        background: rgba(0, 255, 253, 0.1);
        border: 1px solid rgba(0, 255, 253, 0.3);
        border-radius: 8px;
        padding: 0.6rem;
        cursor: pointer;
        flex-direction: column;
        gap: 4px;
        width: 42px;
        height: 42px;
        justify-content: center;
        align-items: center;
    }

    .mobile-menu-btn span {
        display: block;
        width: 20px;
        height: 2px;
        background: #00fffd;
        border-radius: 2px;
        transition: 0.3s;
    }

    /* Main content offset */
    .main-content {
        margin-left: 260px;
        min-height: 100vh;
        transition: margin-left 0.3s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
            box-shadow: 5px 0 30px rgba(0, 0, 0, 0.5);
        }

        .sidebar-toggle {
            display: block;
        }

        .mobile-menu-btn {
            display: flex;
        }

        .main-content {
            margin-left: 0 !important;
        }
    }
</style>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('open');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (e) {
        const sidebar = document.getElementById('sidebar');
        const btn = document.getElementById('mobileMenuBtn');
        if (window.innerWidth <= 768 && sidebar.classList.contains('open')) {
            if (!sidebar.contains(e.target) && !btn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        }
    });
</script>