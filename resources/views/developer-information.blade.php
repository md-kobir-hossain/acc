<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Md. Kobir Hossain - Full Stack Developer</title>
    <link rel="icon" type="image/png" href="images/acc-club.jpg">

    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
:root {
    --primary: #2563eb;
    --secondary: #06b6d4;
    --accent: #8b5cf6;
    --dark: #0f172a;
    --bg-light: #f8fafc;
    --bg-white: #ffffff;
    --text-dark: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --frame-color: #1e293b;
    --frame-width: 100px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    height: 100%;
    overflow: hidden;
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--frame-color);
    color: var(--text-dark);
}

/* Responsive frame padding */
.page-frame {
    position: fixed;
    inset: 0;
    background: var(--frame-color);
    z-index: 1;
    padding: 10px;
}

.page-inner {
    position: relative;
    width: 100%;
    height: 100%;
    background: var(--bg-light);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 0 60px rgba(0, 0, 0, 0.3), inset 0 0 0 1px rgba(255, 255, 255, 0.1);
}

/* Progress indicator */
.progress-container {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: rgba(226, 232, 240, 0.3);
    z-index: 9999;
    border-radius: 20px 20px 0 0;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
    width: 0%;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Section indicator dots */
.section-dots {
    position: fixed;
    right: calc(var(--frame-width) + 40px);
    top: 50%;
    transform: translateY(-50%);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--border);
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.dot::before {
    content: '';
    position: absolute;
    inset: -6px;
    border-radius: 50%;
    border: 2px solid var(--primary);
    opacity: 0;
    transform: scale(0.5);
    transition: all 0.4s ease;
}

.dot.active {
    background: var(--primary);
    transform: scale(1.3);
}

.dot.active::before {
    opacity: 1;
    transform: scale(1);
}

.dot:hover {
    background: var(--secondary);
    transform: scale(1.2);
}

/* Main container */
.scroll-container {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Each section */
.section {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 80px 40px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(60px) scale(0.95);
    transition: all 0.9s cubic-bezier(0.4, 0, 0.2, 1);
    overflow-y: auto;
    overflow-x: hidden;
}

.section.active {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
    z-index: 10;
}

.section.prev {
    transform: translateY(-60px) scale(0.95);
    opacity: 0;
    visibility: hidden;
}

.section-content {
    max-width: 1000px;
    width: 100%;
}

/* Animated background */
.bg-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    background:
        radial-gradient(circle at 20% 30%, rgba(37, 99, 235, 0.04) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(6, 182, 212, 0.04) 0%, transparent 50%),
        var(--bg-light);
    animation: gradientMove 20s ease infinite;
}

@keyframes gradientMove {
    0%, 100% { transform: scale(1) rotate(0deg); }
    50% { transform: scale(1.1) rotate(5deg); }
}

/* Section 1: Hero */
.hero-content {
    text-align: center;
}

.dev-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 24px;
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: 50px;
    font-size: 0.8rem;
    margin-bottom: 32px;
    box-shadow: 0 4px 20px rgba(37, 99, 235, 0.08);
    font-weight: 600;
    color: var(--primary);
    font-family: 'Fira Code', monospace;
    animation: fadeInDown 0.8s ease;
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    50% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
}

h1 {
    font-family: 'Fira Code', monospace;
    font-size: 4rem;
    font-weight: 700;
        margin-bottom: 20px;

    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.1;
    letter-spacing: -2px;
    animation: fadeInUp 0.8s ease 0.2s both;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.hero-subtitle {
    font-size: 1.35rem;
    color: var(--text-muted);
    font-weight: 400;
    max-width: 700px;
    margin: 0 auto 40px;
    animation: fadeInUp 0.8s ease 0.4s both;
}

.hero-subtitle strong {
    color: var(--text-dark);
    font-weight: 600;
}

.scroll-hint {
    margin-top: 60px;
    color: var(--text-muted);
    font-size: 0.85rem;
    animation: fadeInUp 0.8s ease 0.6s both, bounce 2s ease-in-out 1.5s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(10px); }
}

/* Section 2: About */
.about-grid {
    display: grid;
    grid-template-columns: 300px 1.1fr;
    gap: 60px;
    align-items: center;
}

.profile-image-wrapper {
    position: relative;
    width: 280px;
    height: 280px;
    animation: floatImage 6s ease-in-out infinite;
}

@keyframes floatImage {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

.profile-image {
    width: 280px;
    height: 280px;
    border-radius: 24px;
    object-fit: cover;
    position: relative;
    z-index: 2;
    border: 4px solid var(--bg-white);
    box-shadow: 0 20px 60px rgba(37, 99, 235, 0.15);
}

.glow-border {
    position: absolute;
    inset: -4px;
    border-radius: 28px;
    background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
    z-index: 1;
    opacity: 0.6;
    filter: blur(20px);
    animation: glowPulse 3s ease-in-out infinite;
}

@keyframes glowPulse {
    0%, 100% { opacity: 0.4; }
    50% { opacity: 0.8; }
}

.about-details {
    display: grid;
    gap: 10px;
}

.detail-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    background: var(--bg-white);
    border-radius: 14px;
    border: 1px solid var(--border);
    transition: all 0.3s ease;
}

.detail-item:hover {
    border-color: var(--primary);
    transform: translateX(8px);
    box-shadow: 0 8px 24px rgba(37, 99, 235, 0.1);
}

.detail-label {
    font-family: 'Fira Code', monospace;
    font-weight: 700;
    color: var(--primary);
    min-width: 140px;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    color: var(--text-dark);
    font-size: 1rem;
    font-weight: 500;
}

.detail-value a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
}

.social-links {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-top: 12px;
}

.social-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 26px;
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: 12px;
    color: var(--text-dark);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.social-btn:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
}

/* Section 3: Work */
.cards-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 15px;
}

.info-card {
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 30px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.info-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.info-card:hover::before {
    transform: scaleX(1);
}

.info-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(37, 99, 235, 0.15);
    border-color: var(--primary);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    margin-bottom: 24px;
    color: white;
}

.info-card h3 {
    font-size: 1.35rem;
    margin-bottom: 16px;
    color: var(--text-dark);
    font-weight: 600;
}

.info-card p {
    color: var(--text-muted);
    font-size: 0.95rem;
    line-height: 1.8;
}

/* Section 4: Tech Stack */
.tech-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 24px;
    margin-top: 48px;
}

.tech-item {
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 32px 24px;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.tech-item:hover {
    transform: translateY(-8px) scale(1.05);
    border-color: var(--primary);
    box-shadow: 0 15px 45px rgba(37, 99, 235, 0.18);
}

.tech-icon {
    font-size: 3rem;
    margin-bottom: 14px;
    display: block;
    transition: transform 0.4s ease;
}

.tech-item:hover .tech-icon {
    transform: scale(1.2) rotate(5deg);
}

.tech-name {
    font-family: 'Fira Code', monospace;
    font-size: 0.95rem;
    color: var(--text-dark);
    font-weight: 600;
}

/* Section titles */
.section-title {
    font-family: 'Fira Code', monospace;
    font-size: 2.5rem;
    margin-bottom: 6px;
    color: var(--text-dark);
    font-weight: 700;
    text-align: center;
}

.section-subtitle {
    color: var(--text-muted);
    font-size: 1.1rem;
    text-align: center;
    max-width: 650px;
    margin: 0 auto;
}

/* ========== RESPONSIVE BREAKPOINTS ========== */

/* Large tablets / small desktops */
@media (max-width: 1400px) {
    :root { --frame-width: 60px; }
    h1 { font-size: 3.5rem; }
    .section { padding: 70px 35px; }
}

/* Tablets */
@media (max-width: 1024px) {
    :root { --frame-width: 40px; }
    h1 { font-size: 3rem; }
    .section { padding: 60px 30px; }
    .about-grid { grid-template-columns: 280px 1fr; gap: 40px; }
    .profile-image-wrapper, .profile-image { width: 240px; height: 240px; }
    .cards-grid { grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .section-dots { right: calc(var(--frame-width) + 20px); }
}

/* Large phones / small tablets */
@media (max-width: 768px) {
    :root { --frame-width: 20px; }
    .page-inner { border-radius: 16px; }
    h1 { font-size: 2.4rem; letter-spacing: -1px; }
    .hero-subtitle { font-size: 1.1rem; }
    .section { padding: 50px 24px; }
    .section-title { font-size: 2rem; }
    .section-subtitle { font-size: 1rem; }
    
    .about-grid { 
        grid-template-columns: 1fr; 
        gap: 32px; 
        text-align: center; 
    }
    .profile-image-wrapper { 
        margin: 0 auto; 
        width: 200px; 
        height: 200px; 
    }
    .profile-image { 
        width: 200px; 
        height: 200px; 
        margin-top: 0; 
    }
    
    .cards-grid { grid-template-columns: 1fr; gap: 20px; }
    .info-card { padding: 32px 24px; }
    
    .tech-grid { 
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); 
        gap: 16px; 
    }
    .tech-item { padding: 24px 16px; }
    .tech-icon { font-size: 2.5rem; }
    
    .social-links { justify-content: center; }
    .detail-item { flex-direction: column; align-items: flex-start; gap: 8px; }
    .detail-label { min-width: auto; }
    
    .dot { width: 10px; height: 10px; }
    .section-dots { gap: 12px; right: calc(var(--frame-width) + 16px); }
}

/* Small phones */
@media (max-width: 480px) {
    :root { --frame-width: 10px; }
    .page-inner { border-radius: 12px; }
    h1 { font-size: 1.9rem; }
    .hero-subtitle { font-size: 1rem; margin-bottom: 32px; }
    .dev-badge { font-size: 0.7rem; padding: 8px 18px; }
    .section { padding: 40px 16px; }
    .section-title { font-size: 1.75rem; }
    .section-subtitle { font-size: 0.95rem; }
    
    .profile-image-wrapper, .profile-image { width: 180px; height: 180px; }
    
    .info-card { padding: 24px 20px; }
    .card-icon { width: 50px; height: 50px; font-size: 1.5rem; }
    .info-card h3 { font-size: 1.15rem; }
    .info-card p { font-size: 0.9rem; }
    
    .tech-grid { 
        grid-template-columns: repeat(2, 1fr); 
        gap: 12px; 
    }
    .tech-item { padding: 20px 12px; }
    .tech-icon { font-size: 2.2rem; margin-bottom: 10px; }
    .tech-name { font-size: 0.85rem; }
    
    .social-btn { 
        padding: 12px 20px; 
        font-size: 0.85rem;
        flex: 1 1 calc(50% - 8px);
        justify-content: center;
    }
    .social-links { gap: 12px; }
    
    .detail-item { padding: 12px 16px; }
    .detail-label, .detail-value { font-size: 0.85rem; }
    
    .scroll-hint { margin-top: 40px; font-size: 0.8rem; }
}

/* Extra small phones */
@media (max-width: 360px) {
    h1 { font-size: 1.6rem; }
    .section { padding: 32px 12px; }
    .section-title { font-size: 1.5rem; }
    .profile-image-wrapper, .profile-image { width: 160px; height: 160px; }
    .tech-grid { grid-template-columns: repeat(2, 1fr); }
    .social-btn { flex: 1 1 100%; }
}

/* Landscape mode for phones */
@media (max-height: 500px) and (orientation: landscape) {
    :root { --frame-width: 10px; }
    .section { padding: 30px 20px; }
    h1 { font-size: 2rem; margin-bottom: 16px; }
    .hero-subtitle { font-size: 0.95rem; margin-bottom: 20px; }
    .scroll-hint { margin-top: 20px; }
    .profile-image-wrapper, .profile-image { width: 150px; height: 150px; }
    .section-title { font-size: 1.8rem; margin-bottom: 12px; }
    .cards-grid, .tech-grid { margin-top: 32px; }
}
</style>
</head>

<body>
    <div class="page-frame">
        <div class="page-inner">
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>

            <div class="bg-gradient"></div>

            <div class="section-dots" id="sectionDots"></div>

            <div class="scroll-container" id="scrollContainer">
                <!-- Section 1: Hero -->
                <section class="section active" data-section="0">
                    <div class="section-content">
                        <div class="hero-content">
                            <div class="dev-badge">
                                <span class="status-dot"></span>
                                <span>AVAILABLE FOR PROJECTS</span>
                            </div>
                            <h1>&lt;Developer Info /&gt;</h1>
                            <p class="hero-subtitle">Full Stack Developer building <strong>University Club Website</strong> with Laravel & Modern Web Technologies</p>
                            <div class="scroll-hint">
                                <i class="fas fa-mouse"></i> Scroll to explore
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 2: About -->
                <section class="section" data-section="1">
                    <div class="section-content">
                        <h2 class="section-title">About Me</h2>
                        <p class="section-subtitle">Passionate developer crafting digital experiences</p>
                        <div class="about-grid" style="margin-top: 60px;">
                            <div class="profile-image-wrapper">
                                <div class="glow-border"></div>
                                <img src="images/kobir2.png" alt="Md. Kobir Hossain" class="profile-image">
                            </div>
                            <div>
                                <div class="about-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Name</span>
                                        <span class="detail-value">Md. Kobir Hossain</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Role</span>
                                        <span class="detail-value">Full Stack Developer</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">University</span>
                                        <span class="detail-value">Kishoreganj University</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Department</span>
                                        <span class="detail-value">Computer Science & Engineering</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Email</span>
                                        <span class="detail-value"><a href="mailto:kobir.17372@gmail.com">kobir.17372@gmail.com</a></span>
                                    </div>

                                </div>
                                <div class="social-links">
                                    <a href="https://github.com/md-kobir-hossain" target="_blank" class="social-btn">
                                        <i class="fab fa-github"></i>
                                        <span>GitHub</span>
                                    </a>
                                    <a href="https://www.facebook.com/profile.php?id=61586681968946" target="_blank" class="social-btn">
                                        <i class="fab fa-facebook"></i>
                                        <span>Facebook</span>
                                    </a>
<a href="mailto:kobir.17372@gmail.com" target="01986349127" class="social-btn">
    <i class="fas fa-envelope"></i>
    <span>Contact</span>
</a>
                                    <a href="https://md-kobir.netlify.app/" target="_blank" class="social-btn">
                                        <i class="fas fa-briefcase"></i>
                                        <span>Protfolio</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Work -->
                <section class="section" data-section="2">
                    <div class="section-content">
                        <h2 class="section-title">What I Do</h2>
                        <p class="section-subtitle">Building scalable web solutions with modern technologies</p>
                        <div class="cards-grid">
                            <div class="info-card">
                                <div class="card-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <h3>Project Overview</h3>
                                <p>Built a comprehensive club management website for our university community using modern web technologies. The platform enables seamless event management, member registration, and community engagement.</p>
                            </div>

                            <div class="info-card">
                                <div class="card-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <h3>Development Approach</h3>
                                <p>Implemented full-stack architecture with Laravel backend, ensuring robust security, scalable database design, and responsive frontend. Focus on clean code and optimal user experience.</p>
                            </div>

                            <div class="info-card">
                                <div class="card-icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <h3>Key Features</h3>
                                <p>Dynamic content management, user authentication system, event calendar, member dashboard, admin panel, and real-time notifications. Built with performance optimization and mobile-first design.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Tech Stack -->
                <section class="section" data-section="3">
                    <div class="section-content">
                        <h2 class="section-title">Technology Stack</h2>
                        <p class="section-subtitle">Tools and technologies I use to bring ideas to life</p>
                        <div class="tech-grid">
                            <div class="tech-item">
                                <span class="tech-icon">🐘</span>
                                <div class="tech-name">PHP</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">🔺</span>
                                <div class="tech-name">Laravel</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">📄</span>
                                <div class="tech-name">HTML5</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">🎨</span>
                                <div class="tech-name">CSS3</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">⚡</span>
                                <div class="tech-name">JavaScript</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">🗄️</span>
                                <div class="tech-name">MySQL</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">🔧</span>
                                <div class="tech-name">REST API</div>
                            </div>
                            <div class="tech-item">
                                <span class="tech-icon">📱</span>
                                <div class="tech-name">Responsive</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        const sections = document.querySelectorAll('.section');
        const dotsContainer = document.getElementById('sectionDots');
        const progressBar = document.getElementById('progressBar');
        let currentSection = 0;
        let isScrolling = false;
        const totalSections = sections.length;

        // Create navigation dots
        sections.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'dot';
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSection(index));
            dotsContainer.appendChild(dot);
        });

        const dots = document.querySelectorAll('.dot');

        function updateProgress() {
            const progress = ((currentSection + 1) / totalSections) * 100;
            progressBar.style.width = progress + '%';
        }

        function updateDots() {
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSection);
            });
        }

        function goToSection(index) {
            if (isScrolling || index === currentSection) return;

            isScrolling = true;

            // Handle infinite loop
            if (index >= totalSections) index = 0;
            if (index < 0) index = totalSections - 1;

            // Remove active from current
            sections[currentSection].classList.remove('active');
            sections[currentSection].classList.add('prev');

            // Update current
            currentSection = index;

            // Add active to new
            setTimeout(() => {
                sections.forEach(s => s.classList.remove('prev'));
                sections[currentSection].classList.add('active');
                updateDots();
                updateProgress();

                setTimeout(() => {
                    isScrolling = false;
                }, 900);
            }, 50);
        }

        // Wheel event for scroll
        let wheelTimeout;
        document.addEventListener('wheel', (e) => {
            e.preventDefault();

            clearTimeout(wheelTimeout);
            wheelTimeout = setTimeout(() => {
                if (e.deltaY > 0) {
                    goToSection(currentSection + 1);
                } else {
                    goToSection(currentSection - 1);
                }
            }, 50);
        }, { passive: false });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown' || e.key === 'PageDown' || e.key === ' ') {
                e.preventDefault();
                goToSection(currentSection + 1);
            } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
                e.preventDefault();
                goToSection(currentSection - 1);
            }
        });

        // Touch support for mobile
        let touchStartY = 0;
        document.addEventListener('touchstart', (e) => {
            touchStartY = e.touches[0].clientY;
        });

        document.addEventListener('touchend', (e) => {
            const touchEndY = e.changedTouches[0].clientY;
            const diff = touchStartY - touchEndY;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    goToSection(currentSection + 1);
                } else {
                    goToSection(currentSection - 1);
                }
            }
        });

        // Initialize
        updateProgress();
    </script>
</body>

</html>