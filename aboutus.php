<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit · about us</title>
    <!-- Font Awesome 6 (free) for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #fcf9f0;
            color: #1e3b2a;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ----- navigation / header ----- */
        .navbar {
            background-color: #ffffff;
            padding: 1rem 5%;
            box-shadow: 0 6px 18px rgba(90, 70, 20, 0.06);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            border-bottom: 4px solid #f7cf7c;
        }

        .logo {
            font-size: 2.1rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: #2b6e3c;
        }
        .logo i {
            color: #f09c4a;
            margin-right: 8px;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }
        .nav-links a {
            text-decoration: none;
            padding: 0.6rem 1.3rem;
            font-weight: 500;
            border-radius: 40px;
            color: #2d5736;
            transition: all 0.2s ease;
            background-color: #f6f9eb;
            font-size: 1.05rem;
        }
        .nav-links a i {
            margin-right: 7px;
            color: #dc7f2b;
        }
        .nav-links a:hover {
            background-color: #f7c35c;
            color: #1e4129;
            transform: translateY(-2px);
        }

        /* active page (about us) highlight */
        .nav-links a.active {
            background-color: #f7b731;
            color: #1c3f23;
            box-shadow: 0 4px 12px rgba(247, 195, 92, 0.5);
            font-weight: 600;
        }

        /* ----- main content ----- */
        .main-content {
            flex: 1;
            max-width: 1300px;
            margin: 2rem auto;
            padding: 0 5%;
            width: 100%;
        }

        /* page heading */
        .page-heading {
            font-size: 2.8rem;
            color: #1d6e37;
            border-left: 14px solid #f7b731;
            padding-left: 1.5rem;
            margin: 0.5rem 0 2rem 0;
            font-weight: 700;
        }
        .page-heading i {
            color: #e07d2e;
            margin-right: 15px;
        }

        /* story card (main about section) */
        .story-card {
            background: #f9f1df;
            border-radius: 70px;
            padding: 2.8rem 2.8rem;
            margin: 2rem 0 3rem;
            box-shadow: 0 18px 25px -15px #b5965e;
            border: 1px solid #ebd2a4;
        }
        .story-card p {
            font-size: 1.3rem;
            margin-bottom: 1.2rem;
            color: #2b4f2b;
        }
        .story-card .highlight {
            font-size: 1.8rem;
            font-weight: 600;
            color: #bc5f20;
        }
        .story-card i.quote {
            color: #eb9f3e;
            font-size: 2.2rem;
            margin-right: 10px;
        }

        /* values grid (3 items) */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin: 2.5rem 0 3rem;
        }

        .value-card {
            background: white;
            border-radius: 50px;
            padding: 2.5rem 1.5rem;
            box-shadow: 0 20px 22px -15px #96a383;
            text-align: center;
            transition: 0.2s;
            border: 1px solid #e1ceaa;
        }
        .value-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 28px -14px #b48d50;
        }
        .value-card i {
            font-size: 3.7rem;
            color: #f09c4a;
            background: #fff2e0;
            padding: 1.2rem;
            border-radius: 50%;
            margin-bottom: 1.2rem;
        }
        .value-card h3 {
            font-size: 2.1rem;
            color: #24532c;
            margin-bottom: 0.8rem;
        }
        .value-card p {
            font-size: 1.2rem;
            color: #456345;
        }

        /* team section */
        .team-section {
            margin: 3rem 0 2.5rem;
        }
        .team-section h2 {
            font-size: 2.5rem;
            color: #216231;
            margin-bottom: 2rem;
            border-left: 10px solid #f7b731;
            padding-left: 1.2rem;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }
        .team-card {
            background: #f4efe0;
            border-radius: 40px;
            padding: 2rem 1.2rem;
            text-align: center;
            border: 2px solid #fbdea4;
        }
        .team-card i {
            font-size: 3.5rem;
            color: #566b47;
            background: #ffe3c1;
            padding: 1rem;
            border-radius: 50%;
        }
        .team-card h4 {
            font-size: 1.8rem;
            margin: 0.8rem 0 0.3rem;
            color: #254f25;
        }
        .team-card p {
            color: #956d38;
            font-weight: 500;
        }

        /* stats / certifications row */
        .stats-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2.2rem;
            justify-content: center;
            background: #e8f0da;
            border-radius: 80px;
            padding: 2rem 2.5rem;
            margin: 3rem 0 1.5rem;
        }
        .stat-item {
            font-size: 1.5rem;
            font-weight: 600;
        }
        .stat-item i {
            color: #d16f20;
            margin-right: 12px;
        }

        /* footer */
        .footer {
            background-color: #1d3b23;
            color: #f3ead4;
            text-align: center;
            padding: 2rem;
            margin-top: 2.5rem;
            border-top: 6px solid #f7b731;
        }
        .footer i {
            color: #f7b731;
            margin: 0 6px;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .page-heading {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>

    <!-- =====  HEADER / NAVIGATION (about us active) ===== -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-apple-alt"></i> FreshFruit
            </div>
            <div class="nav-links">
                <a href="#home"><i class="fas fa-home"></i> Home</a>
                <a href="#services"><i class="fas fa-hand-holding-heart"></i> Services</a>
                <a href="#fruits"><i class="fas fa-carrot"></i> Fruits</a>
                <a href="#" class="active"><i class="fas fa-leaf"></i> About us</a>
                <a href="#contact"><i class="fas fa-envelope"></i> Contact us</a>
            </div>
        </nav>
    </header>

    <!-- =====  MAIN ABOUT US CONTENT ===== -->
    <main class="main-content">

        <h1 class="page-heading"><i class="fas fa-seedling"></i> about us — fresh roots</h1>

        <!-- main story block -->
        <div class="story-card">
            <p><i class="fas fa-quote-left quote"></i> <strong>FreshFruit</strong> was born in 2018 from a simple idea: bring the orchard's freshness to your door within hours. We partner with local organic farms and use minimal packaging — because great fruit doesn't need plastic.</p>
            <p>🌱 What started as a weekend market stall is now a vibrant online shop delivering to over 2,500 happy families every week. We're still the same fruit geeks, tasting every batch and handpicking the ripest harvest.</p>
            <p class="highlight"><i class="fas fa-heart" style="color: #df6d2e;"></i> more than 50 fruit varieties · zero food waste · family owned</p>
            <p style="font-size: 1.2rem; margin-top: 1.5rem;">— Mia & co-founders, your local fruit enthusiasts 🍑</p>
        </div>

        <!-- core values (3 cards) -->
        <h2 style="font-size: 2.2rem; color: #23632d; margin-top: 2rem;">🍭 our core values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>farmer first</h3>
                <p>We work directly with 15+ organic farms, paying fair prices and visiting regularly.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-leaf"></i>
                <h3>zero waste</h3>
                <p>Imperfect fruits go to smoothies & compost. 100% biodegradable packaging.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-clock"></i>
                <h3>obsessive freshness</h3>
                <p>Harvest to delivery under 24h. We never pick before it's perfectly ripe.</p>
            </div>
        </div>

        <!-- team intro + members -->
        <div class="team-section">
            <h2><i class="fas fa-users"></i> meet the fruit family</h2>
            <div class="team-grid">
                <div class="team-card">
                    <i class="fas fa-female"></i>
                    <h4>Mia Chen</h4>
                    <p>co-founder & fruit sourcer</p>
                    <span style="color:#b95e1b;">🍊 10 yrs farming</span>
                </div>
                <div class="team-card">
                    <i class="fas fa-user-tie"></i>
                    <h4>Leo Park</h4>
                    <p>operations & delivery</p>
                    <span style="color:#b95e1b;">🚲 logistics geek</span>
                </div>
                <div class="team-card">
                    <i class="fas fa-user-nurse"></i>
                    <h4>Samira Weiss</h4>
                    <p>customer happiness</p>
                    <span style="color:#b95e1b;">🍓 solves anything</span>
                </div>
                <div class="team-card">
                    <i class="fas fa-apple-alt"></i>
                    <h4>the orchard team</h4>
                    <p>+25 farmers</p>
                    <span style="color:#b95e1b;">🌳 since 1980s</span>
                </div>
            </div>
        </div>

        <!-- stats / certifications -->
        <div class="stats-row">
            <span class="stat-item"><i class="fas fa-smile"></i> 2,500+ happy customers</span>
            <span class="stat-item"><i class="fas fa-store"></i> 6 cities</span>
            <span class="stat-item"><i class="fas fa-tree"></i> 15 partner farms</span>
            <span class="stat-item"><i class="fas fa-trophy"></i> best organic grocer 2024</span>
        </div>

        <!-- extra story / b-corp -->
        <div style="background: #f9e7cf; border-radius: 70px; padding: 2rem; margin: 2rem 0; display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; justify-content: center;">
            <i class="fas fa-certificate" style="font-size: 3rem; color: #398539;"></i>
            <span style="font-size: 1.6rem; font-weight: 600;">certified B Corporation™ · since 2022</span>
            <span style="background: white; border-radius: 40px; padding: 0.6rem 2rem;">people & planet > profit</span>
        </div>

        <!-- short call to action / visit us -->
        <div style="text-align: center; margin: 2rem 0 0.5rem;">
            <p style="font-size: 1.4rem;"><i class="fas fa-map-pin"></i> come say hi at our flagship: 125 Green Lane, Berkeley — tasting bar open 9–7</p>
        </div>

    </main>

    <!-- =====  FOOTER ===== -->
    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit online shop — from farm to fork, with love <i class="fas fa-seedling"></i></p>
        <p style="margin-top: 0.5rem; font-size: 0.95rem;">🍒 follow us: 
            <i class="fab fa-instagram"></i>  <i class="fab fa-facebook"></i>  <i class="fab fa-x-twitter"></i>
        </p>
    </footer>

    <!-- simple demo script for navigation (standalone) -->
    <script>
        (function() {
            const links = document.querySelectorAll('.nav-links a');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const text = link.innerText.trim();
                    if (text.includes('Home')) alert('🏠 homepage (homepage.html)');
                    else if (text.includes('Services')) alert('✨ services page (servicespage.html)');
                    else if (text.includes('Fruits')) alert('🍍 fruits page (fruits.html)');
                    else if (text.includes('About')) alert('🌿 you are on the about us page');
                    else if (text.includes('Contact')) alert('📬 contact page (contactus.html)');
                });
            });

            // optional: team card clicks just for fun
            const teamCards = document.querySelectorAll('.team-card');
            teamCards.forEach(card => {
                card.addEventListener('click', () => alert('👋 meet the team (demo) — in the real site you could see bio'));
            });
        })();
    </script>
</body>
</html>