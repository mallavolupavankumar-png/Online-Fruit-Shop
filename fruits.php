<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit · all fruits</title>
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
            background-color: #fdfaf2;
            color: #1f3b2a;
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

        /* active page (fruits) highlight */
        .nav-links a.active {
            background-color: #f7b731;
            color: #1c3f23;
            box-shadow: 0 4px 12px rgba(247, 195, 92, 0.5);
            font-weight: 600;
        }

        /* ----- main content ----- */
        .main-content {
            flex: 1;
            max-width: 1400px;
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
            margin: 0.5rem 0 1.5rem 0;
            font-weight: 700;
        }
        .page-heading i {
            color: #e07d2e;
            margin-right: 15px;
        }

        /* banner / filter bar */
        .fruit-banner {
            background: linear-gradient(120deg, #fbe5b9, #f9d58b);
            border-radius: 70px;
            padding: 1.8rem 2.5rem;
            margin: 1.5rem 0 2.5rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }
        .fruit-emoji-string {
            font-size: 2.4rem;
            letter-spacing: 10px;
        }
        .season-badge {
            background: white;
            padding: 0.6rem 2rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 1.3rem;
            color: #2f572f;
            box-shadow: 0 4px 0 #c8a35c;
        }

        /* fruit grid */
        .fruit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin: 2rem 0 3rem;
        }

        .fruit-card {
            background: white;
            border-radius: 45px 45px 30px 30px;
            padding: 2rem 1.2rem 1.8rem;
            box-shadow: 0 22px 28px -16px #9eaf85;
            text-align: center;
            transition: all 0.25s;
            border: 1px solid #ecd9b5;
            display: flex;
            flex-direction: column;
        }
        .fruit-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 30px 30px -10px #b78f4f;
        }

        .fruit-card i {
            font-size: 4rem;
            color: #f18d38;
            background: #ffefda;
            padding: 1.3rem;
            border-radius: 50%;
            margin: 0 auto 1.2rem;
            width: fit-content;
        }

        .fruit-card h3 {
            font-size: 2rem;
            margin-bottom: 0.2rem;
            color: #25532d;
            font-weight: 600;
        }

        .price-tag {
            font-weight: 700;
            font-size: 2rem;
            color: #bb5e1c;
            margin: 0.4rem 0 0.2rem;
        }
        .price-tag small {
            font-size: 1.1rem;
            font-weight: 500;
            color: #5b6e4b;
        }

        .fruit-card button {
            background: #f7b731;
            border: none;
            padding: 0.8rem 2rem;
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
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .fruit-card button:hover {
            background: #faa926;
            box-shadow: 0 5px 12px #f7af5a;
        }

        /* categories / quick filter */
        .category-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin: 2rem 0 1rem;
            justify-content: center;
        }
        .cat-pill {
            background: #e9f0dc;
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            font-size: 1.15rem;
            font-weight: 500;
            cursor: default;
            border: 1px solid #c0bc8d;
        }
        .cat-pill i {
            color: #cc6d24;
            margin-right: 6px;
        }
        .cat-pill.active-cat {
            background: #f7b731;
            color: #1e4121;
            border-color: #a46922;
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
            .fruit-emoji-string {
                font-size: 1.8rem;
                letter-spacing: 5px;
            }
        }
    </style>
</head>
<body>

    <!-- =====  HEADER / NAVIGATION (fruits active) ===== -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-apple-alt"></i> FreshFruit
            </div>
            <div class="nav-links">
                <a href="#home"><i class="fas fa-home"></i> Home</a>
                <a href="#services"><i class="fas fa-hand-holding-heart"></i> Services</a>
                <a href="#" class="active"><i class="fas fa-carrot"></i> Fruits</a>
                <a href="#about"><i class="fas fa-leaf"></i> About us</a>
                <a href="#contact"><i class="fas fa-envelope"></i> Contact us</a>
            </div>
        </nav>
    </header>

    <!-- =====  MAIN FRUITS PAGE CONTENT ===== -->
    <main class="main-content">

        <h1 class="page-heading"><i class="fas fa-apple-whole"></i> all fruits A–Z</h1>

        <!-- colorful banner with icons and season message -->
        <div class="fruit-banner">
            <span class="fruit-emoji-string">🍎 🍊 🍋 🍌 🍉 🍇 🍓 🥭 🍍 🥝</span>
            <span class="season-badge"><i class="fas fa-calendar-alt"></i> in season: 14 varieties</span>
        </div>

        <!-- quick category pills (visual only) -->
        <div class="category-strip">
            <span class="cat-pill active-cat"><i class="fas fa-star"></i> all fruits</span>
            <span class="cat-pill"><i class="fas fa-leaf"></i> organic</span>
            <span class="cat-pill"><i class="fas fa-fire"></i> exotic</span>
            <span class="cat-pill"><i class="fas fa-snowflake"></i> chilled</span>
            <span class="cat-pill"><i class="fas fa-crown"></i> premium</span>
        </div>

        <!-- fruit grid (12 items, abundant selection) -->
        <div class="fruit-grid">
            <!-- 1. apple red -->
            <div class="fruit-card">
                <i class="fas fa-apple-whole"></i>
                <h3>red apple</h3>
                <div class="price-tag">$4.99 <small>/kg</small></div>
                <p style="color: #5f734b;">royal gala</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 2. green apple -->
            <div class="fruit-card">
                <i class="fas fa-apple-alt"></i>
                <h3>green apple</h3>
                <div class="price-tag">$5.49 <small>/kg</small></div>
                <p style="color: #5f734b;">granny smith</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 3. lemon -->
            <div class="fruit-card">
                <i class="fas fa-lemon"></i>
                <h3>lemon</h3>
                <div class="price-tag">$3.99 <small>/kg</small></div>
                <p style="color: #5f734b;">seedless</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 4. orange -->
            <div class="fruit-card">
                <i class="fas fa-lemon" style="color: #f39c12;"></i>  <!-- using lemon as orange proxy -->
                <h3>orange</h3>
                <div class="price-tag">$4.49 <small>/kg</small></div>
                <p style="color: #5f734b;">navel</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 5. banana -->
            <div class="fruit-card">
                <i class="fas fa-pepper-hot" style="transform: rotate(270deg); color: #f4d03f;"></i>  <!-- playful banana icon -->
                <h3>banana</h3>
                <div class="price-tag">$2.99 <small>/kg</small></div>
                <p style="color: #5f734b;">cavendish</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 6. mango -->
            <div class="fruit-card">
                <i class="fas fa-pepper-hot"></i>
                <h3>mango</h3>
                <div class="price-tag">$6.90 <small>/kg</small></div>
                <p style="color: #5f734b;">alphonso</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 7. kiwi -->
            <div class="fruit-card">
                <i class="fas fa-leaf" style="color: #7d9e4d;"></i>
                <h3>kiwi</h3>
                <div class="price-tag">$5.99 <small>/kg</small></div>
                <p style="color: #5f734b;">green</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 8. strawberry -->
            <div class="fruit-card">
                <i class="fas fa-apple-whole" style="color: #e67e22;"></i> <!-- strawberry proxy -->
                <h3>strawberry</h3>
                <div class="price-tag">$7.50 <small>/box</small></div>
                <p style="color: #5f734b;">250g</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 9. peach -->
            <div class="fruit-card">
                <i class="fas fa-apple-alt" style="color: #f5b041;"></i>
                <h3>peach</h3>
                <div class="price-tag">$6.99 <small>/kg</small></div>
                <p style="color: #5f734b;">yellow</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 10. watermelon -->
            <div class="fruit-card">
                <i class="fas fa-apple-whole" style="color: #229954;"></i>
                <h3>watermelon</h3>
                <div class="price-tag">$1.99 <small>/pc</small></div>
                <p style="color: #5f734b;">seedless mini</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 11. pineapple -->
            <div class="fruit-card">
                <i class="fas fa-pepper-hot" style="color: #d4ac0d;"></i>
                <h3>pineapple</h3>
                <div class="price-tag">$3.49 <small>/pc</small></div>
                <p style="color: #5f734b;">sweet gold</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
            <!-- 12. grapes -->
            <div class="fruit-card">
                <i class="fas fa-apple-whole" style="color: #6d4c7d;"></i>
                <h3>grapes</h3>
                <div class="price-tag">$5.49 <small>/kg</small></div>
                <p style="color: #5f734b;">black/red</p>
                <button><i class="fas fa-cart-plus"></i> add</button>
            </div>
        </div>

        <!-- additional info / promo -->
        <div style="background: #f0ead5; border-radius: 70px; padding: 2rem 2.2rem; margin: 2rem 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <span style="font-size: 1.6rem; font-weight: 600;"><i class="fas fa-tags"></i> mix & match: any 3 kg, 10% off</span>
            <span style="background: white; padding: 0.6rem 2rem; border-radius: 40px;" onclick="alert('🎉 code: FRUITY10 (demo)')"><i class="fas fa-gift"></i> get coupon</span>
        </div>

        <!-- organic guarantee message -->
        <div style="display: flex; gap: 2rem; justify-content: center; margin: 2.5rem 0 1rem;">
            <span><i class="fas fa-certificate" style="color: #249624;"></i> 100% organic options</span>
            <span><i class="fas fa-tractor"></i> local farms</span>
            <span><i class="fas fa-clock"></i> harvest today</span>
        </div>

    </main>

    <!-- =====  FOOTER ===== -->
    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit online shop — from farm to fork, with love <i class="fas fa-seedling"></i></p>
        <p style="margin-top: 0.5rem; font-size: 0.95rem;">🍒 follow us: 
            <i class="fab fa-instagram"></i>  <i class="fab fa-facebook"></i>  <i class="fab fa-x-twitter"></i>
        </p>
    </footer>

    <!-- demo script for navigation & button simulation (standalone page) -->
    <script>
        (function() {
            // nav links demo (prevent actual hash jumps)
            const links = document.querySelectorAll('.nav-links a');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const text = link.innerText.trim();
                    if (text.includes('Home')) alert('🏠 homepage (homepage.html)');
                    else if (text.includes('Services')) alert('✨ services page (servicespage.html)');
                    else if (text.includes('Fruits')) alert('🍍 you are on fruits page');
                    else if (text.includes('About')) alert('🌿 about us page');
                    else if (text.includes('Contact')) alert('📬 contact page');
                });
            });

            // "add" buttons demo
            const addButtons = document.querySelectorAll('.fruit-card button');
            addButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const fruitName = btn.closest('.fruit-card')?.querySelector('h3')?.innerText || 'item';
                    alert(`🍎 added ${fruitName} to cart (demo)`);
                });
            });

            // coupon span demo
            const couponSpan = document.querySelector('[onclick*="FRUITY10"]');
            if(couponSpan) {
                couponSpan.addEventListener('click', () => alert('🎉 demo coupon: FRUITY10 (10% off mix&match)'));
            }
        })();
    </script>
</body>
</html>