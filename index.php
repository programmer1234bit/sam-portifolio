<?php
session_start();
// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';
$username = $_SESSION['username'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sam Tech Hub - Professional Content Management System</title>
    <style>
        /*
        =============================
        BASE & VARIABLES
        =============================
        */
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --darker-bg: #050505;
            --accent-color: #8a2be2;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --section-padding: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* =============================
        LIQUID BACKGROUND EFFECT
        ============================= */
        .liquid-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .liquid-drop {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, var(--accent-color), transparent);
            filter: blur(3px);
            animation: float-up 12s infinite ease-in-out;
        }

        .liquid-drop:nth-child(1) {
            width: 200px;
            height: 200px;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 15s;
        }

        .liquid-drop:nth-child(2) {
            width: 150px;
            height: 150px;
            left: 70%;
            animation-delay: 3s;
            animation-duration: 12s;
        }

        .liquid-drop:nth-child(3) {
            width: 180px;
            height: 180px;
            left: 40%;
            animation-delay: 6s;
            animation-duration: 18s;
        }

        .liquid-drop:nth-child(4) {
            width: 120px;
            height: 120px;
            left: 85%;
            animation-delay: 9s;
            animation-duration: 10s;
        }

        @keyframes float-up {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.3;
            }

            90% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /* =============================
        NAVIGATION
        ============================= */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 255, 253, 0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--glow-color);
            text-decoration: none;
            text-shadow: 0 0 10px var(--glow-color);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--glow-color);
            text-shadow: 0 0 5px var(--glow-color);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--glow-color);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            box-shadow: 0 0 15px var(--glow-color);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--glow-color);
            color: var(--dark-bg);
        }

        .btn-primary:hover {
            background: transparent;
            color: var(--glow-color);
        }

        /* =============================
        HERO SECTION
        ============================= */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 10;
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            padding: 2rem;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--glow-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: glow-pulse 2s ease-in-out infinite alternate;
        }

        @keyframes glow-pulse {
            from {
                filter: drop-shadow(0 0 20px var(--glow-color));
            }

            to {
                filter: drop-shadow(0 0 30px var(--accent-color));
            }
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-large {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        /* =============================
        SECTIONS
        ============================= */
        section {
            padding: var(--section-padding) 0;
            position: relative;
            z-index: 10;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--glow-color);
            text-shadow: 0 0 10px var(--glow-color);
        }

        /* =============================
        FEATURES SECTION
        ============================= */
        .features {
            background: var(--darker-bg);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: rgba(0, 255, 253, 0.05);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--glow-color);
            box-shadow: 0 10px 30px rgba(0, 255, 253, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--glow-color);
        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .feature-description {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* =============================
        STATS SECTION
        ============================= */
        .stats {
            background: linear-gradient(135deg, var(--dark-bg), var(--darker-bg));
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--glow-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* =============================
        TECHNOLOGY SECTION
        ============================= */
        .tech-stack {
            background: var(--darker-bg);
        }

        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
        }

        .tech-item {
            background: rgba(138, 43, 226, 0.1);
            border: 1px solid rgba(138, 43, 226, 0.3);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
        }

        .tech-item:hover {
            transform: scale(1.05);
            border-color: var(--accent-color);
            box-shadow: 0 5px 20px rgba(138, 43, 226, 0.3);
        }

        .tech-name {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .tech-level {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* =============================
        CTA SECTION
        ============================= */
        .cta {
            text-align: center;
            background: linear-gradient(135deg, var(--darker-bg), var(--dark-bg));
        }

        .cta h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--glow-color);
        }

        .cta p {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        /* =============================
        FOOTER
        ============================= */
        footer {
            background: var(--darker-bg);
            padding: 2rem 0;
            text-align: center;
            border-top: 1px solid rgba(0, 255, 253, 0.1);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--glow-color);
        }

        /* =============================
        RESPONSIVE DESIGN
        ============================= */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .features-grid,
            .stats-grid,
            .tech-grid {
                grid-template-columns: 1fr;
            }
        }

        /* =============================
        SCROLL INDICATOR
        ============================= */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--glow-color), var(--accent-color));
            transform-origin: left;
            transform: scaleX(0);
            z-index: 1001;
            transition: transform 0.3s;
        }
    </style>
</head>

<body>
    <!-- Liquid Background -->
    <div class="liquid-bg">
        <div class="liquid-drop"></div>
        <div class="liquid-drop"></div>
        <div class="liquid-drop"></div>
        <div class="liquid-drop"></div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator" id="scrollIndicator"></div>

    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="#hero" class="logo">Sam Tech Hub</a>
            <ul class="nav-links">
                <li><a href="#features">Features</a></li>
                <li><a href="#stats">Statistics</a></li>
                <li><a href="#technology">Technology</a></li>
                <li><a href="public_portfolio.php">Portfolio</a></li>
                <li><a href="#cta">Get Started</a></li>
            </ul>
            <div class="auth-buttons">
                <?php if ($is_logged_in): ?>
                    <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
                    <a href="portfolio.php" class="btn btn-primary">Portfolio</a>
                    <a href="auth.php?action_type=logout" class="btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login</a>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="hero">
        <div class="hero-content">
            <h1>Sam Tech Hub</h1>
            <p>Professional Content Management System with cutting-edge technology and stunning cyberpunk design. Build,
                manage, and share your content with style.</p>
            <div class="hero-buttons">
                <?php if ($is_logged_in): ?>
                    <a href="portfolio.php" class="btn btn-large btn-primary">Go to Portfolio</a>
                    <a href="portfolio.php?action=projects" class="btn btn-large">View Projects</a>
                <?php else: ?>
                    <a href="public_portfolio.php" class="btn btn-large btn-primary">View Portfolio</a>
                    <a href="signup.php" class="btn btn-large">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h2 class="section-title">Powerful Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h3 class="feature-title">Lightning Fast</h3>
                    <p class="feature-description">Optimized performance with smooth animations and instant response
                        times.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Secure</h3>
                    <p class="feature-description">Enterprise-grade security with CSRF protection and encrypted
                        passwords.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3 class="feature-title">Beautiful Design</h3>
                    <p class="feature-description">Stunning cyberpunk theme with liquid animations and modern UI.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">Responsive</h3>
                    <p class="feature-description">Perfect experience on all devices, from mobile to desktop.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Real-time</h3>
                    <p class="feature-description">Live interactions with AJAX-powered like and comment system.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛠️</div>
                    <h3 class="feature-title">Easy Management</h3>
                    <p class="feature-description">Intuitive admin panel for content and user management.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats">
        <div class="container">
            <h2 class="section-title">Platform Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Active Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Articles Published</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Total Interactions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section id="technology" class="tech-stack">
        <div class="container">
            <h2 class="section-title">Technology Stack</h2>
            <div class="tech-grid">
                <div class="tech-item">
                    <div class="tech-name">PHP</div>
                    <div class="tech-level">Expert</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">MySQL</div>
                    <div class="tech-level">Expert</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">JavaScript</div>
                    <div class="tech-level">Advanced</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">CSS3</div>
                    <div class="tech-level">Expert</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">HTML5</div>
                    <div class="tech-level">Expert</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">AJAX</div>
                    <div class="tech-level">Advanced</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">Security</div>
                    <div class="tech-level">Expert</div>
                </div>
                <div class="tech-item">
                    <div class="tech-name">API Design</div>
                    <div class="tech-level">Advanced</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="stats">
        <div class="container">
            <h2 class="section-title">Featured Projects</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">🚀</div>
                    <div class="stat-label">System Architecture</div>
                    <p style="color: var(--text-secondary); margin-top: 1rem;">Advanced backend design, API development,
                        and scalable infrastructure solutions.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">💻</div>
                    <div class="stat-label">Full-Stack Development</div>
                    <p style="color: var(--text-secondary); margin-top: 1rem;">End-to-end application development with
                        modern technology stacks.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">⚡</div>
                    <div class="stat-label">Performance Optimization</div>
                    <p style="color: var(--text-secondary); margin-top: 1rem;">Database optimization, caching
                        strategies, and high-performance implementations.</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number">🔒</div>
                    <div class="stat-label">Security Implementation</div>
                    <p style="color: var(--text-secondary); margin-top: 1rem;">Enterprise-grade security with
                        authentication, authorization, and data protection.</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 3rem;">
                <?php if ($is_logged_in): ?>
                    <a href="portfolio.php" class="btn btn-large btn-primary">View Full Portfolio</a>
                <?php else: ?>
                    <a href="public_portfolio.php" class="btn btn-large btn-primary">View Portfolio</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="cta">
        <div class="container">
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of users who are already creating amazing content with Sam Tech Hub.</p>
            <?php if ($is_logged_in): ?>
                <div class="hero-buttons">
                    <a href="portfolio.php" class="btn btn-large btn-primary">Go to Portfolio</a>
                    <a href="portfolio.php?action=create_project" class="btn btn-large">Add Project</a>
                </div>
            <?php else: ?>
                <div class="hero-buttons">
                    <a href="signup.php" class="btn btn-large btn-primary">Create Account</a>
                    <a href="login.php" class="btn btn-large">Sign In</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-links">
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
                <a href="articles.php">Articles</a>
                <a href="admin.php">Admin</a>
            </div>
            <p>&copy; 2024 Sam Tech Hub. Built with ❤️ and cutting-edge technology.</p>
        </div>
    </footer>

    <script>
        // Smooth scroll indicator
        window.addEventListener('scroll', () => {
            const scrollPercentage = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            document.getElementById('scrollIndicator').style.transform = `scaleX(${scrollPercentage / 100})`;
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-content');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
                hero.style.opacity = 1 - (scrolled / 600);
            }
        });

        // Add animation on scroll for feature cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease-out forwards';
                }
            });
        }, observerOptions);

        // Observe all feature cards and stat cards
        document.querySelectorAll('.feature-card, .stat-card, .tech-item').forEach(el => {
            observer.observe(el);
        });

        // Add fadeInUp animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>