<?php
// =========================================================================
// PUBLIC PORTFOLIO - Visible to all visitors (no login required)
// =========================================================================
require_once __DIR__ . '/public_functions.php';

$projects = get_published_projects(20);
$case_studies = get_published_case_studies(10);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sam Tech Hub - Engineering Portfolio</title>
    <meta name="description"
        content="Full-stack software engineer portfolio showcasing technical projects, case studies, and system architecture expertise.">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --glow: #00fffd;
            --glow-dim: rgba(0, 255, 253, 0.15);
            --purple: #8a2be2;
            --purple-dim: rgba(138, 43, 226, 0.15);
            --bg: #060608;
            --surface: #0c0c10;
            --surface-2: #14141a;
            --text: #ffffff;
            --text-dim: #8a8a9a;
            --danger: #ff4757;
            --success: #2ed573;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ===== ANIMATED BACKGROUND ===== */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 255, 253, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 253, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 0;
            pointer-events: none;
        }

        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
            animation: orb-float 15s infinite ease-in-out;
        }

        .bg-orb-1 {
            width: 500px;
            height: 500px;
            background: var(--glow);
            top: -100px;
            left: -100px;
        }

        .bg-orb-2 {
            width: 400px;
            height: 400px;
            background: var(--purple);
            bottom: -100px;
            right: -100px;
            animation-delay: -7s;
        }

        @keyframes orb-float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(30px, 20px);
            }
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            backdrop-filter: blur(20px);
            background: rgba(6, 6, 8, 0.8);
            border-bottom: 1px solid rgba(0, 255, 253, 0.08);
        }

        .nav-brand {
            font-size: 1.3rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--glow), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.3s;
            letter-spacing: 0.5px;
        }

        .nav-links a:hover {
            color: var(--glow);
        }

        .nav-cta {
            padding: 0.6rem 1.5rem;
            border: 1px solid var(--glow);
            border-radius: 50px;
            color: var(--glow) !important;
            transition: all 0.3s !important;
        }

        .nav-cta:hover {
            background: var(--glow) !important;
            color: var(--bg) !important;
            box-shadow: 0 0 20px rgba(0, 255, 253, 0.3);
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6rem 2rem 4rem 2rem;
            position: relative;
            z-index: 1;
        }

        .hero-inner {
            max-width: 1200px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-text {
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: var(--glow-dim);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--glow);
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--glow), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            font-size: 1.15rem;
            color: var(--text-dim);
            line-height: 1.7;
            margin-bottom: 2rem;
            max-width: 500px;
        }

        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--glow);
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Profile photo */
        .hero-photo {
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
        }

        .photo-wrapper {
            position: relative;
            width: 350px;
            height: 350px;
        }

        .photo-ring {
            position: absolute;
            inset: -15px;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: var(--glow);
            border-right-color: var(--purple);
            animation: ring-spin 8s linear infinite;
        }

        .photo-ring-2 {
            inset: -30px;
            border-top-color: var(--purple);
            border-right-color: var(--glow);
            animation-direction: reverse;
            animation-duration: 12s;
        }

        @keyframes ring-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .profile-img {
            width: 350px;
            height: 350px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(0, 255, 253, 0.3);
            box-shadow: 0 0 40px rgba(0, 255, 253, 0.15), 0 0 80px rgba(138, 43, 226, 0.1);
        }

        .profile-placeholder {
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--glow-dim), var(--purple-dim));
            border: 3px solid rgba(0, 255, 253, 0.3);
            box-shadow: 0 0 40px rgba(0, 255, 253, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            color: var(--glow);
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-glow {
            padding: 0.9rem 2rem;
            background: linear-gradient(135deg, var(--glow), #00ccca);
            color: var(--bg);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-glow:hover {
            box-shadow: 0 0 30px rgba(0, 255, 253, 0.4);
            transform: translateY(-3px);
        }

        .btn-outline {
            padding: 0.9rem 2rem;
            background: transparent;
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            border-color: var(--glow);
            color: var(--glow);
        }

        /* ===== SECTION ===== */
        .section {
            padding: 6rem 2rem;
            position: relative;
            z-index: 1;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-label {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: var(--purple-dim);
            border: 1px solid rgba(138, 43, 226, 0.2);
            border-radius: 50px;
            font-size: 0.75rem;
            color: var(--purple);
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--text-dim);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== PROJECT CARDS ===== */
        .projects-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
        }

        .project-card {
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .project-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 1px;
            background: linear-gradient(135deg, transparent, rgba(0, 255, 253, 0.2), transparent);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .project-card:hover::before {
            opacity: 1;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            padding: 2rem 2rem 0;
        }

        .card-featured {
            display: inline-block;
            padding: 0.2rem 0.7rem;
            background: rgba(0, 255, 253, 0.1);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 50px;
            font-size: 0.7rem;
            color: var(--glow);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            color: var(--text);
        }

        .card-body {
            padding: 0 2rem;
        }

        .card-desc {
            color: var(--text-dim);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .tech-tag {
            padding: 0.3rem 0.8rem;
            background: var(--surface-2);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            font-size: 0.75rem;
            color: var(--text-dim);
            font-family: 'JetBrains Mono', monospace;
        }

        .card-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            gap: 1rem;
        }

        .card-link {
            padding: 0.5rem 1.2rem;
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 8px;
            color: var(--glow);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s;
        }

        .card-link:hover {
            background: var(--glow);
            color: var(--bg);
        }

        /* ===== CASE STUDY CARDS ===== */
        .case-studies-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
        }

        .case-card {
            background: linear-gradient(135deg, var(--surface), var(--surface-2));
            border: 1px solid rgba(138, 43, 226, 0.15);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.4s;
        }

        .case-card:hover {
            transform: translateY(-5px);
            border-color: rgba(138, 43, 226, 0.4);
            box-shadow: 0 15px 50px rgba(138, 43, 226, 0.1);
        }

        .case-label {
            display: inline-block;
            padding: 0.2rem 0.7rem;
            background: var(--purple-dim);
            border-radius: 50px;
            font-size: 0.7rem;
            color: var(--purple);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .case-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .case-desc {
            color: var(--text-dim);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .case-outcomes {
            padding: 1rem;
            background: rgba(0, 255, 253, 0.03);
            border-left: 3px solid var(--glow);
            border-radius: 0 8px 8px 0;
            font-size: 0.9rem;
            color: var(--text-dim);
        }

        .case-outcomes strong {
            color: var(--glow);
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-dim);
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text);
        }

        /* ===== CONTACT CTA ===== */
        .cta-section {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 4rem 3rem;
            background: linear-gradient(135deg, var(--glow-dim), var(--purple-dim));
            border: 1px solid rgba(0, 255, 253, 0.1);
            border-radius: 25px;
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta-desc {
            color: var(--text-dim);
            margin-bottom: 2rem;
            font-size: 1.05rem;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-dim);
            font-size: 0.85rem;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            position: relative;
            z-index: 1;
        }

        /* ===== ANIMATIONS ===== */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .hero-inner {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text {
                order: 2;
            }

            .hero-photo {
                order: 1;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-desc {
                margin: 0 auto 2rem;
            }

            .hero-stats {
                justify-content: center;
            }

            .hero-buttons {
                justify-content: center;
            }

            .photo-wrapper {
                width: 250px;
                height: 250px;
            }

            .profile-img,
            .profile-placeholder {
                width: 250px;
                height: 250px;
                font-size: 5rem;
            }

            .projects-grid,
            .case-studies-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-brand">⚡ Sam Tech Hub</div>
        <ul class="nav-links">
            <li><a href="#projects">Projects</a></li>
            <li><a href="#case-studies">Case Studies</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="login.php" class="nav-cta">Login</a></li>
        </ul>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-text fade-up">
                <span class="hero-badge">🚀 Full-Stack Engineer</span>
                <h1 class="hero-title">
                    Building the <span class="highlight">Future</span><br>
                    One System at a Time
                </h1>
                <p class="hero-desc">
                    I engineer scalable, resilient software systems. From distributed architectures
                    to elegant UIs — I turn complex problems into clean, maintainable solutions.
                </p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn-glow">View My Work</a>
                    <a href="#contact" class="btn-outline">Get In Touch</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">
                            <?php echo count($projects); ?>
                        </span>
                        <span class="stat-label">Projects</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">
                            <?php echo count($case_studies); ?>
                        </span>
                        <span class="stat-label">Case Studies</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">3+</span>
                        <span class="stat-label">Years Exp</span>
                    </div>
                </div>
            </div>

            <div class="hero-photo fade-up">
                <div class="photo-wrapper">
                    <div class="photo-ring"></div>
                    <div class="photo-ring photo-ring-2"></div>
                    <?php if (file_exists(__DIR__ . '/uploads/profile.jpg')): ?>
                        <img src="uploads/profile.jpg" alt="Sam - Software Engineer" class="profile-img">
                    <?php elseif (file_exists(__DIR__ . '/uploads/profile.png')): ?>
                        <img src="uploads/profile.png" alt="Sam - Software Engineer" class="profile-img">
                    <?php else: ?>
                        <div class="profile-placeholder">S</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <section class="section" id="projects">
        <div class="section-header fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Engineering Projects</h2>
            <p class="section-subtitle">Technical projects showcasing system design, architecture decisions, and
                problem-solving expertise</p>
        </div>

        <?php if (empty($projects)): ?>
            <div class="empty-state fade-up">
                <h3>Projects Coming Soon</h3>
                <p>New engineering projects are being documented. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="projects-grid">
                <?php foreach ($projects as $p): ?>
                    <div class="project-card fade-up">
                        <div class="card-header">
                            <?php if ($p['featured']): ?>
                                <span class="card-featured">⭐ Featured</span>
                            <?php endif; ?>
                            <h3 class="card-title">
                                <?php echo htmlspecialchars($p['title']); ?>
                            </h3>
                        </div>
                        <div class="card-body">
                            <p class="card-desc">
                                <?php echo htmlspecialchars(substr($p['problem_statement'] ?? $p['solution_overview'] ?? '', 0, 180)); ?>...
                            </p>
                            <?php
                            $tech = json_decode($p['tech_stack'] ?? '[]', true);
                            if (!empty($tech) && is_array($tech)):
                                ?>
                                <div class="tech-tags">
                                    <?php foreach (array_slice($tech, 0, 5) as $t): ?>
                                        <span class="tech-tag">
                                            <?php echo htmlspecialchars(is_array($t) ? ($t['name'] ?? '') : $t); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <?php if (!empty($p['github_url'])): ?>
                                <a href="<?php echo htmlspecialchars($p['github_url']); ?>" target="_blank" class="card-link">GitHub
                                    →</a>
                            <?php endif; ?>
                            <?php if (!empty($p['demo_url'])): ?>
                                <a href="<?php echo htmlspecialchars($p['demo_url']); ?>" target="_blank" class="card-link">Live
                                    Demo →</a>
                            <?php endif; ?>
                            <?php if (!empty($p['live_preview_url'])): ?>
                                <a href="<?php echo htmlspecialchars($p['live_preview_url']); ?>" target="_blank"
                                    class="card-link">Preview →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- CASE STUDIES SECTION -->
    <section class="section" id="case-studies">
        <div class="section-header fade-up">
            <span class="section-label">Deep Dives</span>
            <h2 class="section-title">Case Studies</h2>
            <p class="section-subtitle">In-depth analyses of architectural decisions, trade-offs, and outcomes from
                real-world projects</p>
        </div>

        <?php if (empty($case_studies)): ?>
            <div class="empty-state fade-up">
                <h3>Case Studies Coming Soon</h3>
                <p>Detailed case studies are being written. Stay tuned!</p>
            </div>
        <?php else: ?>
            <div class="case-studies-grid">
                <?php foreach ($case_studies as $cs): ?>
                    <div class="case-card fade-up">
                        <?php if ($cs['featured']): ?>
                            <span class="case-label">⭐ Featured Study</span>
                        <?php else: ?>
                            <span class="case-label">📋 Case Study</span>
                        <?php endif; ?>
                        <h3 class="case-title">
                            <?php echo htmlspecialchars($cs['title']); ?>
                        </h3>
                        <p class="case-desc">
                            <?php echo htmlspecialchars(substr($cs['context'] ?? '', 0, 200)); ?>...
                        </p>
                        <?php if (!empty($cs['outcomes'])): ?>
                            <div class="case-outcomes">
                                <strong>Outcomes:</strong>
                                <?php echo htmlspecialchars(substr($cs['outcomes'], 0, 150)); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- CONTACT CTA -->
    <section class="section" id="contact">
        <div class="cta-section fade-up">
            <h2 class="cta-title">Let's Build Something Great</h2>
            <p class="cta-desc">Interested in collaborating or have a project in mind? I'd love to hear from you.</p>
            <a href="mailto:sam@samtechhub.com" class="btn-glow">📩 Get In Touch</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>©
            <?php echo date('Y'); ?> Sam Tech Hub. Engineered with precision.
        </p>
    </footer>

    <!-- Scroll Animation -->
    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
</body>

</html>