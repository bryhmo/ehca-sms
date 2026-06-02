<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ECWA Hills Christian Academy — A Christ-centred Basic School in Maitama, Abuja. Walk in Wisdom.">
    <title>ECWA Hills Christian Academy — Walk in Wisdom</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet"/>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --primary-blue: #003366;
            --secondary-gold: #FFB81C;
            --accent-red: #CC0000;
            --dark-gray: #2C3E50;
            --light-gray: #F8F9FA;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.6; }
        
        /* Smooth Scroll */
        html { scroll-behavior: smooth; }
        
        /* Top Bar */
        .top-bar { background: var(--dark-gray); color: white; padding: 0.5rem 0; font-size: 0.875rem; }
        
        /* Navigation */
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; transition: all 0.3s; }
        .navbar.scrolled { box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; display: flex; justify-content: space-between; align-items: center; height: 80px; }
        .logo-section { display: flex; align-items: center; gap: 1rem; }
        .logo-img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; }
        .logo-text h1 { font-size: 1.25rem; font-weight: 800; color: var(--primary-blue); margin: 0; }
        .logo-text p { font-size: 0.75rem; color: var(--secondary-gold); font-style: italic; margin: 0; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--dark-gray); font-weight: 600; font-size: 0.95rem; transition: color 0.3s; }
        .nav-links a:hover { color: var(--primary-blue); }
        .btn-primary { background: var(--primary-blue); color: white; padding: 0.75rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 700; transition: all 0.3s; display: inline-block; }
        .btn-primary:hover { background: #002244; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,51,102,0.3); }
        .btn-secondary { background: var(--secondary-gold); color: var(--dark-gray); padding: 0.75rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 700; transition: all 0.3s; display: inline-block; }
        .btn-secondary:hover { background: #E5A519; transform: translateY(-2px); }
        .mobile-menu-btn { display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--primary-blue); }
        
        /* Hero Section */
        .hero { position: relative; height: 90vh; display: flex; align-items: center; background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%); overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><path d="M0 0L50 50L0 100" stroke="rgba(255,255,255,0.03)" stroke-width="2"/><path d="M50 0L100 50L50 100" stroke="rgba(255,255,255,0.03)" stroke-width="2"/></svg>'); opacity: 0.5; }
        .hero-content { position: relative; z-index: 2; max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .hero-text h2 { font-size: 3.5rem; font-weight: 900; color: white; line-height: 1.1; margin-bottom: 1.5rem; }
        .hero-text .highlight { color: var(--secondary-gold); }
        .hero-text p { font-size: 1.25rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem; line-height: 1.8; }
        .hero-buttons { display: flex; gap: 1rem; flex-wrap: wrap; }
        .hero-image { position: relative; }
        .hero-image img { width: 100%; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .hero-badge { position: absolute; background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .hero-badge.top-right { top: -20px; right: -20px; }
        .hero-badge.bottom-left { bottom: -20px; left: -20px; }
        .hero-badge h4 { font-size: 2rem; font-weight: 900; color: var(--primary-blue); margin: 0; }
        .hero-badge p { font-size: 0.875rem; color: #666; margin: 0; }
        
        /* Quick Stats */
        .quick-stats { background: white; padding: 3rem 0; margin-top: -50px; position: relative; z-index: 10; }
        .stats-container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; }
        .stat-card { text-align: center; padding: 2rem; background: var(--light-gray); border-radius: 15px; transition: all 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 3rem; font-weight: 900; color: var(--primary-blue); margin-bottom: 0.5rem; }
        .stat-card p { color: #666; font-weight: 600; }
        
        /* Section Styles */
        .section { padding: 5rem 0; }
        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header .subtitle { color: var(--secondary-gold); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.875rem; margin-bottom: 0.5rem; }
        .section-header h2 { font-size: 2.5rem; font-weight: 900; color: var(--primary-blue); margin-bottom: 1rem; }
        .section-header p { color: #666; font-size: 1.125rem; max-width: 700px; margin: 0 auto; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; }
        
        /* About Section */
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .about-image { position: relative; }
        .about-image img { width: 100%; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .about-content h3 { font-size: 2rem; font-weight: 800; color: var(--primary-blue); margin-bottom: 1.5rem; }
        .about-content p { color: #555; margin-bottom: 1.5rem; line-height: 1.8; }
        .feature-list { list-style: none; margin: 2rem 0; }
        .feature-list li { padding: 0.75rem 0; padding-left: 2rem; position: relative; color: #555; }
        .feature-list li::before { content: '✓'; position: absolute; left: 0; color: var(--secondary-gold); font-weight: 900; font-size: 1.25rem; }
        
        /* Programs Section */
        .programs-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .program-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s; }
        .program-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
        .program-header { padding: 2rem; background: var(--primary-blue); color: white; text-align: center; }
        .program-header h3 { font-size: 2rem; font-weight: 900; margin-bottom: 0.5rem; }
        .program-header p { opacity: 0.9; }
        .program-body { padding: 2rem; }
        .program-body ul { list-style: none; margin-bottom: 1.5rem; }
        .program-body ul li { padding: 0.5rem 0; color: #555; padding-left: 1.5rem; position: relative; }
        .program-body ul li::before { content: '•'; position: absolute; left: 0; color: var(--secondary-gold); font-size: 1.5rem; line-height: 1; }
        
        /* Why Choose Us */
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .feature-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s; border-top: 4px solid var(--secondary-gold); }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.12); }
        .feature-icon { width: 80px; height: 80px; background: var(--light-gray); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem; }
        .feature-card h4 { font-size: 1.5rem; font-weight: 800; color: var(--primary-blue); margin-bottom: 1rem; }
        .feature-card p { color: #666; line-height: 1.7; }
        
        /* Testimonials */
        .testimonials { background: var(--light-gray); }
        .testimonial-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .testimonial-card { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .testimonial-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; }
        .testimonial-avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--secondary-gold); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 900; color: white; }
        .testimonial-info h5 { font-weight: 700; color: var(--primary-blue); margin-bottom: 0.25rem; }
        .testimonial-info p { font-size: 0.875rem; color: #666; }
        .testimonial-text { color: #555; line-height: 1.8; font-style: italic; }
        .rating { color: var(--secondary-gold); font-size: 1.25rem; margin-bottom: 1rem; }
        
        /* News & Events */
        .news-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .news-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s; }
        .news-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .news-image { height: 200px; background: var(--primary-blue); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; }
        .news-content { padding: 2rem; }
        .news-date { color: var(--secondary-gold); font-weight: 700; font-size: 0.875rem; margin-bottom: 0.5rem; }
        .news-content h4 { font-size: 1.25rem; font-weight: 800; color: var(--primary-blue); margin-bottom: 1rem; }
        .news-content p { color: #666; line-height: 1.7; margin-bottom: 1rem; }
        .read-more { color: var(--primary-blue); font-weight: 700; text-decoration: none; }
        .read-more:hover { color: var(--secondary-gold); }
        
        /* CTA Section */
        .cta-section { background: linear-gradient(135deg, var(--primary-blue) 0%, #004080 100%); color: white; padding: 5rem 0; text-align: center; }
        .cta-section h2 { font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; }
        .cta-section p { font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9; }
        
        /* Footer */
        .footer { background: var(--dark-gray); color: white; padding: 4rem 0 2rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-about h3 { font-size: 1.5rem; font-weight: 800; margin-bottom: 1rem; color: var(--secondary-gold); }
        .footer-about p { color: rgba(255,255,255,0.7); line-height: 1.8; margin-bottom: 1rem; }
        .footer-links h4 { font-size: 1.125rem; font-weight: 700; margin-bottom: 1rem; color: var(--secondary-gold); }
        .footer-links ul { list-style: none; }
        .footer-links ul li { margin-bottom: 0.75rem; }
        .footer-links ul li a { color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s; }
        .footer-links ul li a:hover { color: var(--secondary-gold); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem; text-align: center; color: rgba(255,255,255,0.5); }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-content, .about-grid { grid-template-columns: 1fr; }
            .programs-grid, .features-grid, .testimonial-grid, .news-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-container { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .mobile-menu-btn { display: block; }
            .hero-text h2 { font-size: 2.5rem; }
            .programs-grid, .features-grid, .testimonial-grid, .news-grid, .stats-container { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
        }
        
        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in-up { animation: fadeInUp 0.8s ease-out; }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div>📧 info@ehca.edu.ng | 📞 +234 818 502 3677</div>
            <div>📍 Maitama, Abuja, Nigeria</div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 50">
        <div class="nav-container">
            <div class="logo-section">
                <img src="{{ asset('images/logo.png') }}" alt="EHCA Logo" class="logo-img" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Ccircle cx=%2250%22 cy=%2250%22 r=%2240%22 fill=%22%23003366%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22white%22 font-size=%2220%22 font-weight=%22bold%22%3EEHCA%3C/text%3E%3C/svg%3E'">
                <div class="logo-text">
                    <h1>ECWA HILLS CHRISTIAN ACADEMY</h1>
                    <p>"Walk in Wisdom"</p>
                </div>
            </div>
            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#programs">Programs</a>
                <a href="#admissions">Admissions</a>
                <a href="#news">News</a>
                <a href="#contact">Contact</a>
                <a href="{{ route('login') }}" class="btn-primary">Staff Portal</a>
            </div>
            <button class="mobile-menu-btn">☰</button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <div class="hero-text fade-in-up">
                <h2>Empowering <span class="highlight">Future Leaders</span> Through Christ-Centered Education</h2>
                <p>ECWA Hills Christian Academy provides quality education that nurtures academic excellence, spiritual growth, and character development for students from JSS1 to JSS3.</p>
                <div class="hero-buttons">
                    <a href="#admissions" class="btn-primary">Apply Now</a>
                    <a href="#about" class="btn-secondary">Learn More</a>
                </div>
            </div>
            <div class="hero-image fade-in-up">
                <img src="{{ asset('images/campus.jpg') }}" alt="Campus" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22400%22%3E%3Crect width=%22600%22 height=%22400%22 fill=%22%23f0f0f0%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2224%22%3ECampus Image%3C/text%3E%3C/svg%3E'">
                <div class="hero-badge top-right">
                    <h4>15+</h4>
                    <p>Years of Excellence</p>
                </div>
                <div class="hero-badge bottom-left">
                    <h4>500+</h4>
                    <p>Students Enrolled</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="quick-stats">
        <div class="stats-container">
            <div class="stat-card">
                <h3>3</h3>
                <p>Academic Levels<br>(JSS1 - JSS3)</p>
            </div>
            <div class="stat-card">
                <h3>14+</h3>
                <p>Core Subjects<br>Offered</p>
            </div>
            <div class="stat-card">
                <h3>9</h3>
                <p>Class Arms<br>(A, B, C)</p>
            </div>
            <div class="stat-card">
                <h3>100%</h3>
                <p>Christ-Centered<br>Education</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">WHO WE ARE</div>
                <h2>About ECWA Hills Christian Academy</h2>
                <p>A leading Christian institution committed to academic excellence and spiritual development</p>
            </div>
            <div class="about-grid">
                <div class="about-image">
                    <img src="{{ asset('images/about.jpg') }}" alt="About Us" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22400%22%3E%3Crect width=%22600%22 height=%22400%22 fill=%22%23e0e0e0%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23666%22 font-size=%2224%22%3EAbout Image%3C/text%3E%3C/svg%3E'">
                </div>
                <div class="about-content">
                    <h3>Building Tomorrow's Leaders Today</h3>
                    <p>ECWA Hills Christian Academy is a Christ-centered educational institution located in the heart of Maitama, Abuja. We are dedicated to providing quality education that develops the whole child — intellectually, spiritually, morally, and socially.</p>
                    <p>Our mission is to prepare students to be responsible citizens and leaders in society through a comprehensive curriculum that integrates academic excellence with Christian values.</p>
                    <ul class="feature-list">
                        <li>Accredited by Nigerian Educational Authorities</li>
                        <li>Experienced and Qualified Teaching Staff</li>
                        <li>Modern Learning Facilities and Resources</li>
                        <li>Strong Focus on Character Development</li>
                        <li>Active Parent-School Partnership</li>
                        <li>Comprehensive Extracurricular Programs</li>
                    </ul>
                    <a href="#contact" class="btn-primary">Visit Our Campus</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="section" style="background: var(--light-gray);">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">ACADEMIC PROGRAMS</div>
                <h2>Our Educational Programs</h2>
                <p>Comprehensive curriculum designed to prepare students for academic and life success</p>
            </div>
            <div class="programs-grid">
                <div class="program-card">
                    <div class="program-header" style="background: #0066CC;">
                        <h3>JSS 1</h3>
                        <p>Junior Secondary 1</p>
                    </div>
                    <div class="program-body">
                        <p style="margin-bottom: 1.5rem;">Foundation year introducing students to comprehensive secondary education with three class arms.</p>
                        <ul>
                            <li>English Language</li>
                            <li>Mathematics</li>
                            <li>Basic Science</li>
                            <li>Social Studies</li>
                            <li>Computer Studies</li>
                            <li>Christian Religious Studies</li>
                        </ul>
                        <a href="#admissions" class="btn-primary" style="width: 100%; text-align: center;">Learn More</a>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-header" style="background: #CC0000;">
                        <h3>JSS 2</h3>
                        <p>Junior Secondary 2</p>
                    </div>
                    <div class="program-body">
                        <p style="margin-bottom: 1.5rem;">Building on foundations with deeper subject engagement and continuous assessment.</p>
                        <ul>
                            <li>Advanced Mathematics</li>
                            <li>Basic Technology</li>
                            <li>Agricultural Science</li>
                            <li>Business Studies</li>
                            <li>Cultural & Creative Arts</li>
                            <li>Physical & Health Education</li>
                        </ul>
                        <a href="#admissions" class="btn-primary" style="width: 100%; text-align: center;">Learn More</a>
                    </div>
                </div>
                <div class="program-card">
                    <div class="program-header" style="background: #FFB81C; color: #333;">
                        <h3>JSS 3</h3>
                        <p>Junior Secondary 3</p>
                    </div>
                    <div class="program-body">
                        <p style="margin-bottom: 1.5rem;">Final year preparing students for BECE/JSCE examinations with intensive revision.</p>
                        <ul>
                            <li>Exam Preparation</li>
                            <li>Mock Examinations</li>
                            <li>Career Guidance</li>
                            <li>Leadership Development</li>
                            <li>French Language</li>
                            <li>Home Economics</li>
                        </ul>
                        <a href="#admissions" class="btn-primary" style="width: 100%; text-align: center;">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">WHY CHOOSE US</div>
                <h2>What Makes Us Different</h2>
                <p>Discover the advantages of choosing ECWA Hills Christian Academy for your child's education</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h4>Academic Excellence</h4>
                    <p>Rigorous curriculum aligned with national standards, delivered by qualified and experienced teachers committed to student success.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✝️</div>
                    <h4>Christian Values</h4>
                    <p>Faith-based education that integrates biblical principles into every aspect of learning and character development.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏫</div>
                    <h4>Modern Facilities</h4>
                    <p>State-of-the-art classrooms, computer labs, science laboratories, and sports facilities for holistic development.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h4>Qualified Teachers</h4>
                    <p>Dedicated educators with professional qualifications and passion for nurturing young minds to reach their full potential.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h4>Small Class Sizes</h4>
                    <p>Personalized attention with optimal student-teacher ratios ensuring every child receives individual support and guidance.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌟</div>
                    <h4>Character Building</h4>
                    <p>Comprehensive programs focused on developing integrity, leadership, discipline, and social responsibility in students.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section testimonials">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">TESTIMONIALS</div>
                <h2>What Parents & Students Say</h2>
                <p>Hear from our community about their experiences at ECWA Hills Christian Academy</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="rating">★★★★★</div>
                    <p class="testimonial-text">"EHCA has been a blessing to our family. The combination of academic excellence and Christian values has helped our daughter grow into a confident and responsible young lady."</p>
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">MJ</div>
                        <div class="testimonial-info">
                            <h5>Mrs. Johnson</h5>
                            <p>Parent of JSS3 Student</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="rating">★★★★★</div>
                    <p class="testimonial-text">"The teachers at EHCA are exceptional. They genuinely care about each student's progress and go the extra mile to ensure understanding. My son's grades have improved significantly."</p>
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">DA</div>
                        <div class="testimonial-info">
                            <h5>Dr. Adeyemi</h5>
                            <p>Parent of JSS2 Student</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="rating">★★★★★</div>
                    <p class="testimonial-text">"I love the friendly environment and the way teachers make learning fun. The computer lab and science experiments are my favorite parts of school!"</p>
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">SO</div>
                        <div class="testimonial-info">
                            <h5>Sarah Okafor</h5>
                            <p>JSS1 Student</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News & Events -->
    <section id="news" class="section">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">LATEST UPDATES</div>
                <h2>News & Events</h2>
                <p>Stay informed about the latest happenings at ECWA Hills Christian Academy</p>
            </div>
            <div class="news-grid">
                <div class="news-card">
                    <div class="news-image">📅</div>
                    <div class="news-content">
                        <div class="news-date">{{ date('F d, Y') }}</div>
                        <h4>New Academic Session Begins</h4>
                        <p>We are excited to welcome all students back for the new academic session. Registration is now open for new students.</p>
                        <a href="#admissions" class="read-more">Read More →</a>
                    </div>
                </div>
                <div class="news-card">
                    <div class="news-image">🏆</div>
                    <div class="news-content">
                        <div class="news-date">{{ date('F d, Y', strtotime('-7 days')) }}</div>
                        <h4>Students Excel in BECE Exams</h4>
                        <p>Our JSS3 students achieved outstanding results in the recent Basic Education Certificate Examination with 98% pass rate.</p>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
                <div class="news-card">
                    <div class="news-image">🎓</div>
                    <div class="news-content">
                        <div class="news-date">{{ date('F d, Y', strtotime('-14 days')) }}</div>
                        <h4>Annual Graduation Ceremony</h4>
                        <p>Join us in celebrating the achievements of our graduating JSS3 students at our annual graduation ceremony.</p>
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions CTA -->
    <section id="admissions" class="cta-section">
        <div class="container">
            <h2>Ready to Join Our Community?</h2>
            <p>Start your child's journey to academic excellence and spiritual growth today</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="#contact" class="btn-secondary">Schedule a Visit</a>
                <a href="#contact" class="btn-primary" style="background: white; color: var(--primary-blue);">Apply Now</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section" style="background: var(--light-gray);">
        <div class="container">
            <div class="section-header">
                <div class="subtitle">GET IN TOUCH</div>
                <h2>Contact Us</h2>
                <p>We'd love to hear from you. Visit us, call us, or send us a message</p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
                <div>
                    <div style="background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--primary-blue); margin-bottom: 2rem;">Contact Information</h3>
                        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                            <div style="display: flex; gap: 1rem; align-items: start;">
                                <div style="width: 50px; height: 50px; background: var(--light-gray); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">📍</div>
                                <div>
                                    <h4 style="font-weight: 700; color: var(--primary-blue); margin-bottom: 0.25rem;">Address</h4>
                                    <p style="color: #666;">8, Tennessee Crescent, Off Panama Street, Maitama, Abuja, FCT — Nigeria</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 1rem; align-items: start;">
                                <div style="width: 50px; height: 50px; background: var(--light-gray); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">📞</div>
                                <div>
                                    <h4 style="font-weight: 700; color: var(--primary-blue); margin-bottom: 0.25rem;">Phone</h4>
                                    <p style="color: #666;">+234 818 502 3677<br>+234 806 330 3981</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 1rem; align-items: start;">
                                <div style="width: 50px; height: 50px; background: var(--light-gray); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">📧</div>
                                <div>
                                    <h4 style="font-weight: 700; color: var(--primary-blue); margin-bottom: 0.25rem;">Email</h4>
                                    <p style="color: #666;">info@ehca.edu.ng</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 1rem; align-items: start;">
                                <div style="width: 50px; height: 50px; background: var(--light-gray); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">🕐</div>
                                <div>
                                    <h4 style="font-weight: 700; color: var(--primary-blue); margin-bottom: 0.25rem;">Office Hours</h4>
                                    <p style="color: #666;">Monday – Friday: 8:00 AM – 4:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="background: var(--primary-blue); padding: 2rem; border-radius: 20px; color: white; text-align: center;">
                        <h4 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 1rem;">Visit Our Campus</h4>
                        <p style="margin-bottom: 1.5rem; opacity: 0.9;">Schedule a tour to see our facilities and meet our staff</p>
                        <a href="https://maps.google.com/?q=8+Tennessee+Crescent+Maitama+Abuja" target="_blank" class="btn-secondary">Get Directions</a>
                    </div>
                </div>
                <div style="background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--primary-blue); margin-bottom: 1.5rem;">Send Us a Message</h3>
                    <form style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div>
                            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Full Name</label>
                            <input type="text" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;" placeholder="Enter your name">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Email Address</label>
                            <input type="email" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;" placeholder="Enter your email">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Phone Number</label>
                            <input type="tel" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem;" placeholder="Enter your phone">
                        </div>
                        <div>
                            <label style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Message</label>
                            <textarea rows="5" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; resize: vertical;" placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%; cursor: pointer; border: none;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-about">
                    <h3>ECWA Hills Christian Academy</h3>
                    <p>A Christ-centered educational institution committed to academic excellence, character development, and spiritual growth. We prepare students to be responsible citizens and leaders in society.</p>
                    <p style="margin-top: 1.5rem; font-style: italic; color: var(--secondary-gold);">"Walk in Wisdom" — Colossians 4:5</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#programs">Programs</a></li>
                        <li><a href="#admissions">Admissions</a></li>
                        <li><a href="#news">News & Events</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Academics</h4>
                    <ul>
                        <li><a href="#programs">JSS 1 Program</a></li>
                        <li><a href="#programs">JSS 2 Program</a></li>
                        <li><a href="#programs">JSS 3 Program</a></li>
                        <li><a href="#programs">Curriculum</a></li>
                        <li><a href="#programs">Subjects Offered</a></li>
                        <li><a href="#programs">Academic Calendar</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Staff Portal</a></li>
                        <li><a href="#admissions">Admission Requirements</a></li>
                        <li><a href="#contact">Campus Tour</a></li>
                        <li><a href="#news">School Calendar</a></li>
                        <li><a href="#contact">Parent Resources</a></li>
                        <li><a href="#contact">FAQs</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} ECWA Hills Christian Academy. All rights reserved. | Powered by EHCA-SMS</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
            style="position: fixed; bottom: 2rem; right: 2rem; width: 50px; height: 50px; border-radius: 50%; background: var(--primary-blue); color: white; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.2); display: none; align-items: center; justify-content: center; font-size: 1.5rem; z-index: 1000; transition: all 0.3s;"
            onmouseover="this.style.background='var(--secondary-gold)'; this.style.color='var(--dark-gray)'"
            onmouseout="this.style.background='var(--primary-blue)'; this.style.color='white'"
            id="backToTop">
        ↑
    </button>

    <script>
        // Back to top button visibility
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        });

        // Smooth scroll for anchor links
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

        // Mobile menu toggle
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const navLinks = document.querySelector('.nav-links');
        
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', function() {
                navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '80px';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = 'white';
                navLinks.style.padding = '1rem';
                navLinks.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
            });
        }
    </script>
</body>
</html>
