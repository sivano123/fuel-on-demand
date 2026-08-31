<?php
// Session check removed to allow public access
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Fuel On</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Shared Premium Styles -->
    <link rel="stylesheet" href="style.css">

    <style>
        /* Shared styles loaded from style.css */

        /* ---------------- BACKGROUND BUBBLES ---------------- */
        .bubbles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        .bubbles li {
            position: absolute;
            display: block;
            list-style: none;
            width: 20px;
            height: 20px;
            background: rgba(27, 141, 80, 0.08);
            bottom: -150px;
            border-radius: 50%;
            animation: floatUp 25s linear infinite;
        }

        .bubbles li:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
        .bubbles li:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
        .bubbles li:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
        .bubbles li:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
        .bubbles li:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
        .bubbles li:nth-child(6) { left: 75%; width: 110px; height: 110px; animation-delay: 3s; }

        @keyframes floatUp {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 0; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 50%; }
        }

        /* Home Button Removed - Replaced by Navbar */


        /* ---------------- HERO WITH CURVES ---------------- */
        .hero {
            position: relative;
            background: var(--gradient);
            color: var(--white);
            padding: 120px 20px 160px;
            text-align: center;
        }

        .custom-shape-divider-bottom-1 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
        }

        .custom-shape-divider-bottom-1 svg {
            position: relative;
            display: block;
            width: calc(150% + 1.3px);
            height: 100px; /* Reduced for sleeker look */
        }

        .custom-shape-divider-bottom-1 .shape-fill { fill: var(--light-bg); }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .logo-box {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            animation: bounceIn 1s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards;
        }

        .logo-box i { color: #fff; font-size: 36px; }
        
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            80% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.8rem;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
            animation: fadeUp 1s ease 0.3s forwards;
            opacity: 0;
            text-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            font-weight: 300;
            max-width: 600px;
            margin: 0 auto;
            animation: fadeUp 1s ease 0.5s forwards;
            opacity: 0;
        }

        /* ---------------- STATS COUNTER ---------------- */
        .stats-section {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: -80px auto 80px;
            position: relative;
            z-index: 10;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px 45px;
            border-radius: 20px;
            box-shadow: var(--shadow-soft);
            text-align: center;
            min-width: 200px;
            animation: fadeUp 1s ease 0.7s forwards;
            opacity: 0;
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.02);
        }
        
        .stat-card:hover { 
            transform: translateY(-8px); 
            box-shadow: var(--shadow-hover);
            border-color: rgba(27, 141, 80, 0.1);
        }

        .stat-card h3 {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 5px;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
        }
        
        .stat-card p {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
            font-weight: 600;
        }

        /* ---------------- SECTIONS ---------------- */
        .section-container {
            max-width: 1100px;
            margin: 0 auto 100px;
            padding: 0 25px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .section-bg-text {
            color: var(--text-light);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Premium Cards */
        .mv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        .mv-card {
            background: var(--glass-bg);
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.8);
        }

        /* Subtle asymmetry */
        .mv-card:nth-child(1) { border-radius: 24px 24px 24px 24px; }
        .mv-card:nth-child(2) { border-radius: 24px; background: #fff; transform: scale(1.02); z-index: 1; border: 1px solid rgba(27, 141, 80, 0.05); } 
        .mv-card:nth-child(3) { border-radius: 24px 24px 24px 24px; }

        .mv-card:hover { 
            transform: translateY(-8px) scale(1.02); 
            box-shadow: var(--shadow-hover); 
        }

        .mv-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            color: var(--primary-dark);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 30px;
            transition: var(--transition);
        }
        
        .mv-card:hover .mv-icon {
            background: var(--primary);
            color: var(--white);
            transform: rotate(5deg);
        }

        .mv-card h3 { 
            font-size: 1.5rem; 
            margin-bottom: 15px; 
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .mv-card p {
            color: var(--text-light);
            line-height: 1.8;
            font-size: 0.95rem;
        }

        /* ---------------- VALUES SECTION ---------------- */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .value-card {
            text-align: center;
            padding: 40px 20px;
            background: var(--white);
            border-radius: 20px;
            transition: var(--transition);
            box-shadow: var(--shadow-soft);
            border: 1px solid rgba(0,0,0,0.01);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .value-card i {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 20px;
            display: inline-block;
        }

        .value-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* ---------------- FAQ ---------------- */
        .faq-item {
            background: var(--white);
            margin-bottom: 15px;
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.02);
            transition: var(--transition);
        }
        
        .faq-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
        }

        .faq-question {
            padding: 22px 30px;
            width: 100%;
            text-align: left;
            border: none;
            background: transparent;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.05rem;
            font-weight: 500;
            cursor: pointer;
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
        }
        
        .faq-question i { color: var(--primary); font-size: 0.9rem; transition: 0.3s; }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            padding: 0 30px;
            transition: all 0.4s ease;
            color: var(--text-light);
            line-height: 1.8;
            font-size: 0.95rem;
            background: rgba(27, 141, 80, 0.01);
        }

        .faq-answer.show { padding-bottom: 25px; max-height: 300px; }

        /* ---------------- COMPACT FOOTER ---------------- */
        .cta-section {
            background: var(--primary-dark);
            color: var(--white);
            text-align: center;
            padding: 60px 20px 40px; /* Reduced Padding */
            position: relative;
            margin-top: 80px;
        }

        .custom-shape-divider-top-1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .custom-shape-divider-top-1 svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 50px; /* Smaller Wave */
        }

        .custom-shape-divider-top-1 .shape-fill { fill: var(--light-bg); }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-section h2 { 
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem; 
            margin-bottom: 10px; 
        }
        
        .cta-section p { 
            opacity: 0.8; 
            font-size: 1rem; 
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-cta {
            padding: 14px 40px;
            background: var(--white);
            color: var(--primary-dark);
            font-weight: 600;
            border-radius: 50px;
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            display: inline-block;
        }
        
        .btn-cta:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            background: var(--accent);
            color: #000;
        }

        footer {
            background: #062915;
            color: #7a8c82;
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* ---------------- ANIMATION UTILS ---------------- */
        .reveal { opacity: 0; transform: translateY(50px); transition: 1s ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    </style>
</head>
<body>

    <!-- BUBBLES ANIMATION -->
    <ul class="bubbles">
        <li></li><li></li><li></li><li></li><li></li>
        <li></li>
    </ul>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">
            <i class="fa-solid fa-gas-pump logo-icon"></i> Fuel On
        </div>

        <nav class="nav-links">
            <div class="nav-indicator"></div>
            <a href="index.html">Home</a>
            <a href="order.html">Order</a>
            <a href="about.php" class="active">About</a>
            
            <!-- LOGIN DROPDOWN -->
            <div class="login-dropdown">
                <span class="login-btn">Login <i class="fa-solid fa-caret-down"></i></span>
                <div class="login-menu">
                    <a href="login.php"><i class="fa-solid fa-user"></i> User Login</a>
                    <a href="adminlogin.php"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
                    <a href="driverlogin.php"><i class="fa-solid fa-truck"></i> Driver Login</a>
                </div>
            </div>
        </nav>
    </header>


    <!-- HERO SECTION -->
    <header class="hero">
        <div class="hero-content">
            <div class="logo-box">
                <i class="fa-solid fa-gas-pump"></i>
            </div>
            <h1>Fuel On</h1>
            <p>Smart, safe, and reliable fuel delivery at your doorstep.</p>
        </div>
        
        <!-- Curved Bottom -->
        <div class="custom-shape-divider-bottom-1">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </header>

    <!-- STATS COUNTER -->
    <div class="stats-section">
        <div class="stat-card">
            <h3><span class="counter" data-target="15000">0</span>+</h3>
            <p>Happy Users</p>
        </div>
        <div class="stat-card tilt-card">

            <h3><span class="counter" data-target="50">0</span>+</h3>
            <p>Cities</p>
        </div>
        <div class="stat-card">
            <h3><span class="counter" data-target="24">0</span>/7</h3>
            <p>Support</p>
        </div>
    </div>

    <!-- MISSION & VISION -->
    <div class="section-container reveal">
        <div class="section-title">
            <h2>Who We Are</h2>
            <p class="section-bg-text">Building the future of energy logistics with passion and precision.</p>
        </div>
        
        <div class="mv-grid">
            <!-- Details -->
            <div class="mv-card tilt-card">

                <div class="mv-icon"><i class="fa-solid fa-rocket"></i></div>
                <h3>Our Story</h3>
                <p>Founded in 2024, we set out to solve a common problem: the inconvenience of refueling. We combine tech and logistics to bring the fuel station to you.</p>
            </div>

            <!-- Mission -->
            <div class="mv-card">
                <div class="mv-icon"><i class="fa-solid fa-bullseye"></i></div>
                <h3>Our Mission</h3>
                <p>To eliminate queues and provide safe, high-quality fuel delivery to every doorstep, making mobility hassle-free for everyone.</p>
            </div>

            <!-- Vision -->
            <div class="mv-card">
                <div class="mv-icon"><i class="fa-solid fa-eye"></i></div>
                <h3>Our Vision</h3>
                <p>To become the world's most trusted energy delivery network, powering not just vehicles but the future of smart cities.</p>
            </div>
        </div>
    </div>

    <!-- VALUES (Simple Grid) -->
    <div class="section-container reveal" style="max-width: 1000px;">
        <div class="section-title">
            <h2>Why Choose Us</h2>
        </div>
        <div class="values-grid">
            <div class="value-card tilt-card">

                <i class="fa-solid fa-shield-halved"></i>
                <h4>Safety First</h4>
            </div>
            <div class="value-card">
                <i class="fa-solid fa-bolt"></i>
                <h4>Super Fast</h4>
            </div>
            <div class="value-card">
                <i class="fa-solid fa-flask"></i>
                <h4>Pure Quality</h4>
            </div>
            <div class="value-card">
                <i class="fa-solid fa-hand-holding-dollar"></i>
                <h4>Fair Price</h4>
            </div>
        </div>
    </div>

    <!-- FAQ SECTION -->
    <div class="section-container reveal" style="max-width: 800px;">
        <div class="section-title">
            <h2>Questions?</h2>
        </div>

        <div class="faq-item">
            <button class="faq-question">Is it legal to deliver fuel? <i class="fa-solid fa-chevron-down"></i></button>
            <div class="faq-answer">Yes, we are a government-approved entity compliant with the Petroleum Act and PESO regulations for safe fuel delivery.</div>
        </div>
        <div class="faq-item">
            <button class="faq-question">What are the delivery charges? <i class="fa-solid fa-chevron-down"></i></button>
            <div class="faq-answer">Current plan is delivery charge is <strong>FREE</strong> for all orders! Please note that the maximum ordering quantity per transaction is limited to 10 Litres to ensure safety and availability.</div>
        </div>
        <div class="faq-item">
            <button class="faq-question">How do I pay? <i class="fa-solid fa-chevron-down"></i></button>
            <div class="faq-answer">We accept all major payment modes including UPI, Credit/Debit Cards, Net Banking, and Wallet payments.</div>
        </div>
    </div>

    <!-- COMPACT CTA FOOTER -->
    <div class="cta-section">
        <div class="custom-shape-divider-top-1">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>

        <div class="cta-content">
            <h2>Ready to Fuel Up?</h2>
            <p>Experience the new way to refuel.</p>
            <a href="index.html" class="btn-cta">Get Started</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Fuel On. All Rights Reserved.</p>
    </footer>

    <!-- SCRIPTS -->
    <script>
        // 1. Scroll Reveal Animation
        const reveals = document.querySelectorAll('.reveal');
        function revealOnScroll() {
            const windowHeight = window.innerHeight;
            const elementVisible = 100;
            reveals.forEach((reveal) => {
                const elementTop = reveal.getBoundingClientRect().top;
                if (elementTop < windowHeight - elementVisible) {
                    reveal.classList.add('active');
                }
            });
        }
        window.addEventListener('scroll', revealOnScroll);
        revealOnScroll(); 

        // 2. Number Counter Animation
        const counters = document.querySelectorAll('.counter');
        let hasCounted = false;
        const animateCounters = () => {
            if (hasCounted) return;
            const context = document.querySelector('.stats-section');
            if(!context) return;
            
            const triggerPoint = context.getBoundingClientRect().top;
            if (triggerPoint < window.innerHeight - 50) {
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-target');
                    const speed = 100; 
                    const updateCount = () => {
                        const count = +counter.innerText;
                        const inc = target / speed;
                        if (count < target) {
                            counter.innerText = Math.ceil(count + inc);
                            setTimeout(updateCount, 15);
                        } else {
                            counter.innerText = target;
                        }
                    };
                    updateCount();
                });
                hasCounted = true;
            }
        };
        window.addEventListener('scroll', animateCounters);

        // 3. FAQ Accordion
        const questions = document.querySelectorAll('.faq-question');
        questions.forEach(q => {
            q.addEventListener('click', () => {
                const answer = q.nextElementSibling;
                const icon = q.querySelector('i');
                q.classList.toggle('active');
                
                if (answer.classList.contains('show')) {
                    answer.classList.remove('show');
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    answer.classList.add('show');
                    icon.style.transform = 'rotate(180deg)';
                }
            });
        });
    </script>

    <script>
        document.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth - e.pageX * 2) / 100;
            const y = (window.innerHeight - e.pageY * 2) / 100;
             // Apply parallax to bubbles if desired, or leaving for now
        });

        // TILT EFFECT FOR CARDS
        const tiltCards = document.querySelectorAll('.tilt-card');
        tiltCards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const rotateX = ((y - centerY) / centerY) * -10;
                const rotateY = ((x - centerX) / centerX) * 10;
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = `perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)`;
            });
        });

        // MAGNETIC BUTTON EFFECT
        const btns = document.querySelectorAll('.btn-cta, .login-btn, .nav-links a');
        btns.forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const position = btn.getBoundingClientRect();
                const x = e.pageX - position.left - position.width / 2;
                const y = e.pageY - position.top - position.height / 2;
                const intensity = btn.tagName === 'A' ? 0.2 : 0.3;
                btn.style.transform = `translate(${x * intensity}px, ${y * intensity}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0px, 0px)';
            });
        });

        /* PREMIUM NAVBAR SCRIPTS */
        // Spotlight
        const navbar = document.querySelector('.navbar');
        if(navbar) {
            navbar.addEventListener('mousemove', (e) => {
                const rect = navbar.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                navbar.style.setProperty('--x', `${x}px`);
                navbar.style.setProperty('--y', `${y}px`);
            });
        }
        // Sliding Indicator
        const navLinksContainer = document.querySelector('.nav-links');
        const navLinks = document.querySelectorAll('.nav-links a');
        const indicator = document.querySelector('.nav-indicator');
        const activeLink = document.querySelector('.nav-links a.active');
        function moveIndicator(el) {
            if(!el) return;
            const width = el.offsetWidth;
            const left = el.offsetLeft;
            indicator.style.width = `${width}px`;
            indicator.style.transform = `translateX(${left}px)`;
            indicator.style.opacity = '1';
        }
        if(activeLink) setTimeout(() => moveIndicator(activeLink), 100);
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', (e) => moveIndicator(e.target));
        });
        navLinksContainer.addEventListener('mouseleave', () => {
            if(activeLink) moveIndicator(activeLink);
            else indicator.style.opacity = '0';
        });
    </script>
</body>

</html>
