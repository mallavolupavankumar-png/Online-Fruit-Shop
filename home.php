<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit · online fruit shop</title>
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
            background-color: #fefaf2;
            color: #1f3b2c;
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

        /* active (home) highlight */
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

        /* hero banner */
        .hero-banner {
            background: linear-gradient(125deg, #faeac1, #f9d991);
            border-radius: 70px 70px 70px 70px;
            padding: 3rem 2.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 20px 30px -10px #ccb185;
            text-align: center;
        }
        .hero-banner h1 {
            font-size: 3.2rem;
            color: #2f5b2f;
            border-left: none;
            margin-bottom: 0.8rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .hero-banner h1 i {
            color: #e57628;
        }
        .hero-banner p {
            font-size: 1.4rem;
            max-width: 700px;
            margin: 0.8rem auto 1.8rem;
            background: rgba(255, 255, 240, 0.6);
            padding: 0.8rem 2rem;
            border-radius: 60px;
        }
        .btn-large {
            background: #f7b731;
            border: none;
            padding: 0.9rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.3rem;
            color: #1e4527;
            cursor: pointer;
            transition: 0.15s;
            border: 1px solid #e09d34;
            box-shadow: 0 8px 0 #9f7336;
            transform: translateY(0);
        }
        .btn-large:hover {
            background: #faa41b;
            box-shadow: 0 5px 0 #9f7336;
            transform: translateY(3px);
        }
        .btn-large i {
            margin-right: 10px;
        }

        /* section title */
        .section-title {
            font-size: 2.5rem;
            color: #266e3f;
            border-left: 12px solid #f7b731;
            padding-left: 1.5rem;
            margin: 2.5rem 0 1.5rem 0;
            font-weight: 600;
        }

        /* fruit grid */
        .fruit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin: 2rem 0 1rem;
        }

        .fruit-card {
            background: white;
            border-radius: 40px 40px 30px 30px;
            padding: 2rem 1.2rem 1.8rem;
            box-shadow: 0 20px 28px -12px rgba(78, 95, 40, 0.22);
            text-align: center;
            transition: all 0.25s;
            border: 1px solid #f2ddbc;
            display: flex;
            flex-direction: column;
        }
        .fruit-card:hover {
            transform: scale(1.02) translateY(-6px);
            box-shadow: 0 28px 30px -8px #a98648;
        }

        .fruit-card i {
            font-size: 3.8rem;
            color: #ea9234;
            background: #fff5e0;
            padding: 1.2rem;
            border-radius: 50%;
            margin: 0 auto 1.2rem;
            width: fit-content;
        }

        .fruit-card h3 {
            font-size: 1.9rem;
            margin-bottom: 0.4rem;
            color: #2b4d2b;
        }

        .price-tag {
            font-weight: 700;
            font-size: 1.9rem;
            color: #bb5e1c;
            margin: 0.5rem 0 0.2rem;
        }

        .fruit-card button {
            background: #f7b731;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 1.2rem;
            color: #1b3b1b;
            cursor: pointer;
            transition: 0.15s;
            border: 1px solid #d9942c;
            margin-top: 1rem;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }
        .fruit-card button:hover {
            background: #faa926;
            box-shadow: 0 5px 12px #f7af5a;
        }

        /* features row */
        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            margin: 3.5rem 0 2rem;
        }
        .feature-item {
            background: #eef5e3;
            border-radius: 90px;
            padding: 1.2rem 2.5rem;
            font-size: 1.3rem;
            font-weight: 500;
            box-shadow: 0 4px 0 #c7b286;
        }
        .feature-item i {
            color: #d45f1f;
            margin-right: 10px;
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

        /* small adjustments */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .hero-banner h1 {
                font-size: 2.4rem;
            }
        }
    </style>
</head>
<body>

    <!-- =====  HEADER / NAVIGATION (homepage active) ===== -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-apple-alt"></i> FreshFruit
            </div>
            <div class="nav-links">
                <a href="#" class="active"><i class="fas fa-home"></i> Home</a>
                <a href="#services"><i class="fas fa-hand-holding-heart"></i> Services</a>
                <a href="#fruits"><i class="fas fa-carrot"></i> Fruits</a>
                <a href="#about"><i class="fas fa-leaf"></i> About us</a>
                <a href="#contact"><i class="fas fa-envelope"></i> Contact us</a>
            </div>
        </nav>
    </header>

    <!-- =====  MAIN HOMEPAGE CONTENT ===== -->
    <main class="main-content">

        <!-- Hero section (welcome) -->
        <div class="hero-banner">
            <h1><i class="fas fa-basket-shopping"></i>  farm‑fresh, at your pace</h1>
            <p>🍒 handpicked organic fruits · delivered within hours 🚲</p>
            <button class="btn-large" onclick="alert('🍍 start shopping! (fruits page would open)')"><i class="fas fa-cart-arrow-down"></i> shop now</button>
        </div>

        <!-- Today's picks section (fruit grid) -->
        <h2 class="section-title"><i class="fas fa-star" style="color: #f09b43;"></i> today's favourites</h2>
        <div class="fruit-grid">
            <!-- fruit card 1 -->
            <div class="fruit-card">
                <i class="fas fa-apple-whole"></i>
                <h3>Honey apples</h3>
                <div class="price-tag">$4.99 <span style="font-size: 1rem; font-weight: normal;">/kg</span></div>
                <p style="color: #5a6e4b;">sweet & crisp</p>
                <button><i class="fas fa-plus"></i> add</button>
            </div>
            <!-- fruit card 2 -->
            <div class="fruit-card">
                <i class="fas fa-lemon"></i>
                <h3>Sweet lemons</h3>
                <div class="price-tag">$3.49 <span style="font-size: 1rem; font-weight: normal;">/kg</span></div>
                <p style="color: #5a6e4b;">seedless, juicy</p>
                <button><i class="fas fa-plus"></i> add</button>
            </div>
            <!-- fruit card 3 -->
            <div class="fruit-card">
                <i class="fas fa-apple-alt"></i>
                <h3>Pink lady</h3>
                <div class="price-tag">$5.90 <span style="font-size: 1rem; font-weight: normal;">/kg</span></div>
                <p style="color: #5a6e4b;">crunchy, pink</p>
                <button><i class="fas fa-plus"></i> add</button>
            </div>
            <!-- fruit card 4 -->
            <div class="fruit-card">
                <i class="fas fa-pepper-hot"></i>
                <h3>Mango magic</h3>
                <div class="price-tag">$6.25 <span style="font-size: 1rem; font-weight: normal;">/kg</span></div>
                <p style="color: #5a6e4b;">alphonso</p>
                <button><i class="fas fa-plus"></i> add</button>
            </div>
        </div>

        <!-- extra mini grid to show variety (still homepage) -->
        <div style="margin-top: 0.8rem; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: space-evenly; background: #faf3e0; border-radius: 80px; padding: 1.5rem;">
            <span><i class="fas fa-certificate" style="color:#cc7b2b;"></i> 100% organic</span>
            <span><i class="fas fa-clock"></i>  same‑day delivery</span>
            <span><i class="fas fa-rotate-left"></i>  free returns</span>
        </div>

        <!-- why choose us (features) -->
        <div class="features">
            <div class="feature-item"><i class="fas fa-truck"></i> 2h express</div>
            <div class="feature-item"><i class="fas fa-tree"></i> local farmers</div>
            <div class="feature-item"><i class="fas fa-leaf"></i> zero waste</div>
        </div>

        <!-- seasonal message / banner -->
        <div style="background-color: #cde8d5; border-radius: 80px; padding: 2rem; text-align: center; margin: 1.5rem 0;">
            <h3 style="font-size: 2rem; color: #234d2a;"><i class="fas fa-calendar-alt"></i> spring fruits: strawberries & apricots now in season</h3>
            <p style="font-size: 1.2rem;">pre‑order for the sweetest harvest 🌱</p>
        </div>

    </main>

    <!-- =====  FOOTER ===== -->
    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit online shop — from farm to fork, with love <i class="fas fa-seedling"></i></p>
        <p style="margin-top: 0.5rem; font-size: 0.95rem;">🍒 follow us: 
            <i class="fab fa-instagram"></i>  <i class="fab fa-facebook"></i>  <i class="fab fa-x-twitter"></i>
        </p>
    </footer>

    <!-- simple inline "navigation simulation" for demo (since it's standalone homepage) 
         clicking on nav links will just scroll to top or show alert — but keeps real links -->
    <script>
        (function() {
            // make nav links clickable without reload (just for demonstration, they point to #sections)
            const links = document.querySelectorAll('.nav-links a');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();  // avoid actual jumping to ID (none exist)
                    const text = link.innerText.trim();
                    if (text.includes('Home')) {
                        // already home, do nothing
                    } else if (text.includes('Services')) {
                        alert('✨ services page (demo) — in the full site this would open services.html');
                    } else if (text.includes('Fruits')) {
                        alert('🍍 fruits page demo — fruits.html with full catalog');
                    } else if (text.includes('About')) {
                        alert('🌿 about us page — story and team');
                    } else if (text.includes('Contact')) {
                        alert('📬 contact page — form and details');
                    }
                });
            });

            // "shop now" button demo
            const shopBtn = document.querySelector('.btn-large');
            if(shopBtn) {
                shopBtn.addEventListener('click', () => alert('🛒 redirect to fruits page (fruits.html)'));
            }
            // add to cart buttons demo
            const addButtons = document.querySelectorAll('.fruit-card button');
            addButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    alert('🍎 added to cart (demo)');
                });
            });
        })();
    </script>
</body>
</html>