<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit · our services</title>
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
            background-color: #fcf9f2;
            color: #1e3b2a;
            line-height: 1.5;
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

        /* active page (services) highlight */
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

        /* service grid */
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2.2rem;
            margin: 2.5rem 0;
        }

        .service-card {
            background: white;
            border-radius: 45px 45px 35px 35px;
            padding: 2.5rem 1.5rem 2.2rem;
            box-shadow: 0 22px 28px -16px #a6b390;
            text-align: center;
            transition: all 0.25s;
            border: 1px solid #eddbb8;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 30px -10px #b78f4f;
        }

        .service-card i {
            font-size: 4rem;
            color: #f18d38;
            background: #fff1da;
            padding: 1.3rem;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            width: fit-content;
        }

        .service-card h2 {
            font-size: 2rem;
            margin-bottom: 0.8rem;
            color: #25532d;
            font-weight: 600;
        }

        .service-card p {
            font-size: 1.2rem;
            color: #405a40;
            margin: 0.6rem 0 0.8rem;
        }

        .service-highlight {
            background: #f7efe1;
            border-radius: 60px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            color: #a35112;
            margin: 1rem 0 0.4rem;
            font-size: 1.1rem;
            display: inline-block;
            align-self: center;
        }

        /* extra info panels */
        .extra-services {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin: 3rem 0 2rem;
            background: #eaf2dc;
            border-radius: 80px;
            padding: 2.5rem 2rem;
            justify-content: center;
        }
        .extra-item {
            background: white;
            border-radius: 100px;
            padding: 1rem 2.5rem;
            font-size: 1.3rem;
            font-weight: 500;
            box-shadow: 0 4px 0 #b3a676;
        }
        .extra-item i {
            color: #cc6d24;
            margin-right: 10px;
        }

        .testimonial-box {
            background: #fcf3e1;
            border-radius: 70px;
            padding: 2.2rem 2.5rem;
            margin: 3rem 0 1rem;
            border: 2px dashed #f7b731;
        }
        .testimonial-box i {
            color: #ea982a;
            font-size: 2rem;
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

    <!-- =====  HEADER / NAVIGATION (services active) ===== -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-apple-alt"></i> FreshFruit
            </div>
            <div class="nav-links">
                <a href="#home"><i class="fas fa-home"></i> Home</a>
                <a href="#" class="active"><i class="fas fa-hand-holding-heart"></i> Services</a>
                <a href="#fruits"><i class="fas fa-carrot"></i> Fruits</a>
                <a href="#about"><i class="fas fa-leaf"></i> About us</a>
                <a href="#contact"><i class="fas fa-envelope"></i> Contact us</a>
            </div>
        </nav>
    </header>

    <!-- =====  MAIN SERVICES PAGE CONTENT ===== -->
    <main class="main-content">

        <h1 class="page-heading"><i class="fas fa-concierge-bell"></i> our services — beyond fresh fruit</h1>

        <!-- main service cards (4 core services) -->
        <div class="service-grid">
            <!-- service 1: express delivery -->
            <div class="service-card">
                <i class="fas fa-truck"></i>
                <h2>express delivery</h2>
                <p>within 2h • carbon neutral fleet</p>
                <div class="service-highlight"><i class="fas fa-bicycle"></i> free for orders > $30</div>
                <p style="margin-top: 0.8rem; font-size: 1rem;">📦 track in real time</p>
            </div>

            <!-- service 2: secure payment -->
            <div class="service-card">
                <i class="fas fa-credit-card"></i>
                <h2>secure payment</h2>
                <p>card / apple pay / crypto / gift cards</p>
                <div class="service-highlight"><i class="fas fa-lock"></i> 128‑bit SSL</div>
                <p style="margin-top: 0.8rem; font-size: 1rem;">🔒 buyer protection</p>
            </div>

            <!-- service 3: subscription box -->
            <div class="service-card">
                <i class="fas fa-calendar-alt"></i>
                <h2>subscription box</h2>
                <p>weekly fruit basket, skip or pause anytime</p>
                <div class="service-highlight"><i class="fas fa-percent"></i> -10% discount</div>
                <p style="margin-top: 0.8rem; font-size: 1rem;">🍓 curated selections</p>
            </div>

            <!-- service 4: personal shopper -->
            <div class="service-card">
                <i class="fas fa-user-check"></i>
                <h2>personal shopper</h2>
                <p>we hand‑pick the best ripeness & variety</p>
                <div class="service-highlight"><i class="fas fa-seedling"></i> expert pick</div>
                <p style="margin-top: 0.8rem; font-size: 1rem;">📝 send us your preferences</p>
            </div>
        </div>

        <!-- extra service highlights row (corporate / events) -->
        <div class="extra-services">
            <span class="extra-item"><i class="fas fa-briefcase"></i> corporate fruit baskets</span>
            <span class="extra-item"><i class="fas fa-glass-cheers"></i> event catering</span>
            <span class="extra-item"><i class="fas fa-apple-alt"></i> office delivery</span>
            <span class="extra-item"><i class="fas fa-birthday-cake"></i> smoothie stations</span>
        </div>

        <!-- detailed description block (for corporate/services) -->
        <div style="background: #f9f0db; border-radius: 70px; padding: 2rem 2.5rem; margin-top: 2rem;">
            <h2 style="font-size: 2.2rem; color: #295f29;"><i class="fas fa-heart" style="color: #d44d1a;"></i>  also for teams & celebrations</h2>
            <p style="font-size: 1.25rem; margin-top: 1rem; max-width: 900px;">We provide fruit platters for meetings, wellness programs, and private parties. Customize by size, organic preference, and tropical variety. Ask our team for a quote within 2h.</p>
            <button style="background: #f7b731; border: none; padding: 0.9rem 3rem; border-radius: 60px; font-weight: 700; font-size: 1.3rem; color: #17331c; margin-top: 1.8rem; cursor: pointer; box-shadow: 0 5px 0 #b57a2a;" onclick="alert('📧 demo: contact form or call +1 800 555 FRUIT')"><i class="fas fa-envelope"></i> request corporate pricing</button>
        </div>

        <!-- trust / testimonial / guarantees (adds depth) -->
        <div class="testimonial-box">
            <p style="font-size: 1.4rem;"><i class="fas fa-quote-left"></i> The subscription box is incredible — perfect variety and always ripe. Their service makes eating fruit so easy.</p>
            <p style="margin-top: 1rem; font-weight: 600;">— Jamie L., weekly subscriber since 2023</p>
            <div style="display: flex; gap: 1.5rem; justify-content: center; margin-top: 1.8rem; color: #593f1b;">
                <span><i class="fas fa-star" style="color: #f7b731;"></i> 4.95 (2.3k reviews)</span>
                <span><i class="fas fa-clock"></i> 98% on‑time delivery</span>
                <span><i class="fas fa-trophy"></i> best online grocer 2024</span>
            </div>
        </div>

        <!-- small FAQ / contact teaser -->
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; background: #e8dbbc; border-radius: 60px; padding: 1.5rem 2rem; margin: 2rem 0 1rem;">
            <span style="font-size: 1.3rem;"><i class="fas fa-question-circle"></i> any service questions?</span>
            <span style="font-size: 1.3rem; font-weight: 600;" onclick="alert('📬 redirect to contact page')">📞 chat with us <i class="fas fa-arrow-right"></i></span>
        </div>

    </main>

    <!-- =====  FOOTER ===== -->
    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit online shop — from farm to fork, with love <i class="fas fa-seedling"></i></p>
        <p style="margin-top: 0.5rem; font-size: 0.95rem;">🍒 follow us: 
            <i class="fab fa-instagram"></i>  <i class="fab fa-facebook"></i>  <i class="fab fa-x-twitter"></i>
        </p>
    </footer>

    <!-- simple demo script for navigation simulation (standalone page) -->
    <script>
        (function() {
            // make nav links clickable without reload (just demo behaviour)
            const links = document.querySelectorAll('.nav-links a');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();  // avoid any actual hash jump
                    const text = link.innerText.trim();
                    if (text.includes('Home')) {
                        alert('🏠 homepage (homepage.html)');
                    } else if (text.includes('Services')) {
                        // already on services, just hint
                        alert('✨ you are on the services page');
                    } else if (text.includes('Fruits')) {
                        alert('🍍 fruits page — fruits.html with full catalog');
                    } else if (text.includes('About')) {
                        alert('🌿 about us page — story and team');
                    } else if (text.includes('Contact')) {
                        alert('📬 contact page — form and details');
                    }
                });
            });

            // corporate button demo
            const corpBtn = document.querySelector('button[onclick*="corporate"]');
            if(corpBtn) {
                corpBtn.addEventListener('click', () => alert('📧 demo: contact form or call +1 800 555 FRUIT'));
            }

            // chat / contact teaser
            const chatSpan = document.querySelector('.footer + script + div [onclick]');
            // safer: use the last div with onclick
            const lastDiv = document.querySelector('.main-content > div:last-of-type');
            if(lastDiv && lastDiv.hasAttribute('onclick')) {
                // already has inline, but we keep as demo
            }
        })();
    </script>
</body>
</html>