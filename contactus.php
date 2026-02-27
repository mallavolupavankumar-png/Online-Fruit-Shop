<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshFruit · contact us</title>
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
            background-color: #fdfaf4;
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

        /* active page (contact) highlight */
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

        /* contact cards grid (4 items) */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin: 2rem 0 2.5rem;
        }

        .contact-card {
            background: white;
            border-radius: 40px;
            padding: 2.2rem 1.2rem 2rem;
            box-shadow: 0 20px 25px -12px #a5b392;
            text-align: center;
            transition: all 0.2s;
            border: 1px solid #ecd6ae;
        }
        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 28px 28px -10px #b78f4f;
        }

        .contact-card i {
            font-size: 3.3rem;
            color: #f18d38;
            background: #fff2df;
            padding: 1.2rem;
            border-radius: 50%;
            margin-bottom: 1.2rem;
        }

        .contact-card h3 {
            font-size: 1.9rem;
            margin-bottom: 0.7rem;
            color: #26532b;
        }

        .contact-card p {
            font-size: 1.2rem;
            color: #3e5d3e;
            line-height: 1.5;
        }
        .contact-card .small-note {
            font-size: 1rem;
            color: #9e6b3a;
            margin-top: 0.7rem;
        }

        /* two-column layout: form + map */
        .contact-row {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            margin: 2.8rem 0 2rem;
        }
        .form-box {
            flex: 2 1 380px;
            background: #faf6e9;
            border-radius: 50px;
            padding: 2.2rem 2rem;
            box-shadow: 0 12px 18px -10px #bfb28c;
            border: 1px solid #f0dba8;
        }
        .map-box {
            flex: 1 1 280px;
            background: #e7f0da;
            border-radius: 50px;
            padding: 1.8rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border: 2px dashed #f7b731;
        }

        .form-box h2, .map-box h2 {
            font-size: 2rem;
            color: #1f6233;
            margin-bottom: 1.2rem;
        }
        .form-box h2 i, .map-box h2 i {
            color: #e07d2e;
        }

        /* form elements */
        input, textarea {
            width: 100%;
            padding: 1rem 1.5rem;
            margin-bottom: 1.2rem;
            border: 2px solid #dac29c;
            border-radius: 60px;
            font-size: 1.1rem;
            background: white;
            transition: 0.15s;
        }
        input:focus, textarea:focus {
            border-color: #f7b731;
            outline: none;
            box-shadow: 0 0 0 4px rgba(247, 183, 49, 0.2);
        }
        textarea {
            border-radius: 30px;
            resize: vertical;
            min-height: 120px;
        }
        .btn-send {
            background: #f7b731;
            border: none;
            padding: 1rem 2.8rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1.4rem;
            color: #1c3d1c;
            cursor: pointer;
            transition: 0.15s;
            border: 1px solid #da9b2c;
            box-shadow: 0 5px 0 #a46f28;
            width: fit-content;
        }
        .btn-send:hover {
            background: #faac26;
            transform: translateY(3px);
            box-shadow: 0 2px 0 #a46f28;
        }

        /* map placeholder */
        .map-placeholder {
            background: #c2d4b3;
            width: 100%;
            border-radius: 40px;
            padding: 2.2rem 0.5rem;
            margin: 1rem 0;
            font-size: 1.4rem;
            border: 3px solid #f7b18b;
        }
        .map-placeholder i {
            font-size: 3.5rem;
            color: #375e37;
        }

        /* extra contact methods row */
        .extra-channels {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: center;
            margin: 3rem 0 1.5rem;
        }
        .channel-item {
            background: #e2ebd3;
            border-radius: 60px;
            padding: 0.9rem 2.2rem;
            font-size: 1.3rem;
            font-weight: 500;
            border: 1px solid #b8a97a;
        }
        .channel-item i {
            color: #bd6516;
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

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .page-heading {
                font-size: 2.3rem;
            }
        }
    </style>
</head>
<body>

    <!-- =====  HEADER / NAVIGATION (contact active) ===== -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-apple-alt"></i> FreshFruit
            </div>
            <div class="nav-links">
                <a href="#home"><i class="fas fa-home"></i> Home</a>
                <a href="#services"><i class="fas fa-hand-holding-heart"></i> Services</a>
                <a href="#fruits"><i class="fas fa-carrot"></i> Fruits</a>
                <a href="#about"><i class="fas fa-leaf"></i> About us</a>
                <a href="#" class="active"><i class="fas fa-envelope"></i> Contact us</a>
            </div>
        </nav>
    </header>

    <!-- =====  MAIN CONTACT PAGE CONTENT ===== -->
    <main class="main-content">

        <h1 class="page-heading"><i class="fas fa-paper-plane"></i> contact us — we'd love to hear</h1>

        <!-- 4 contact info cards (address, phone, email, social) -->
        <div class="contact-grid">
            <div class="contact-card">
                <i class="fas fa-map-pin"></i>
                <h3>visit</h3>
                <p>125 Green Lane<br>Berkeley, CA 94710</p>
                <div class="small-note"><i class="fas fa-store"></i> open daily 9am–7pm</div>
            </div>
            <div class="contact-card">
                <i class="fas fa-phone-alt"></i>
                <h3>call / text</h3>
                <p>+1 (800) 555-FRUIT<br>+1 (510) 234-9876</p>
                <div class="small-note">Mon–Sat, 9am–7pm</div>
            </div>
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h3>email</h3>
                <p>hello@freshfruit.shop<br>support@freshfruit.shop</p>
                <div class="small-note">reply within 2h</div>
            </div>
            <div class="contact-card">
                <i class="fas fa-hashtag"></i>
                <h3>social</h3>
                <p>@freshfruit · fb.com/freshfruit<br>@fruit_tok</p>
                <div class="small-note">DM for quick questions</div>
            </div>
        </div>

        <!-- row: message form + map placeholder -->
        <div class="contact-row">
            <!-- left: form -->
            <div class="form-box">
                <h2><i class="fas fa-pen"></i> send us a message</h2>
                <form id="demoContactForm" onsubmit="event.preventDefault(); alert('📬 demo: your message would be sent. (thanks for reaching out!)');">
                    <input type="text" placeholder="your name *" required>
                    <input type="email" placeholder="email address *" required>
                    <input type="text" placeholder="subject (optional)">
                    <textarea placeholder="your question, fruit request, or just say hi..."></textarea>
                    <button type="submit" class="btn-send"><i class="fas fa-paper-plane"></i> send message</button>
                </form>
                <p style="margin-top: 1.2rem; color: #6f5f3e;"><i class="fas fa-lock"></i> we'll reply within 2 hours, usually sooner.</p>
            </div>

            <!-- right: map / visit information -->
            <div class="map-box">
                <h2><i class="fas fa-map-marked-alt"></i> find us</h2>
                <div class="map-placeholder">
                    <i class="fas fa-map-location-dot"></i>
                    <p style="font-size: 1.3rem; margin: 1rem 0;">📍 interactive map<br><span style="font-size: 1rem;">(real map embedded here)</span></p>
                    <div style="background: #f7e3c0; border-radius: 30px; padding: 0.8rem;">
                        <i class="fas fa-tree"></i> 125 Green Lane, Berkeley
                    </div>
                </div>
                <p><i class="fas fa-bicycle"></i> free parking · bike racks</p>
            </div>
        </div>

        <!-- extra quick contact channels (whatsapp, chat) -->
        <div class="extra-channels">
            <span class="channel-item"><i class="fab fa-whatsapp"></i> WhatsApp +1 510 555 1212</span>
            <span class="channel-item"><i class="fas fa-comment-dots"></i> live chat (9–18 PT)</span>
            <span class="channel-item"><i class="fas fa-question-circle"></i> FAQ</span>
        </div>

        <!-- FAQ snippet / business hours -->
        <div style="background: #faf2e0; border-radius: 70px; padding: 2rem; margin: 2rem 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            <span style="font-size: 1.5rem;"><i class="fas fa-clock"></i> 🕒 customer service: 8am – 8pm (PST) including weekends</span>
            <span style="background: #f7b731; padding: 0.7rem 2.2rem; border-radius: 40px; font-weight: 600;" onclick="alert('📞 call us now: +1 800 555 37848 (demo)')"><i class="fas fa-phone"></i> call now</span>
        </div>

        <!-- small team photo / note (just for warmth) -->
        <div style="text-align: center; margin-bottom: 1rem;">
            <p><i class="fas fa-heart" style="color:#f15a24;"></i> real people, real fruit – we usually reply within 1‑2h</p>
        </div>

    </main>

    <!-- =====  FOOTER ===== -->
    <footer class="footer">
        <p><i class="fas fa-copyright"></i> 2025 FreshFruit online shop — from farm to fork, with love <i class="fas fa-seedling"></i></p>
        <p style="margin-top: 0.5rem; font-size: 0.95rem;">🍒 follow us: 
            <i class="fab fa-instagram"></i>  <i class="fab fa-facebook"></i>  <i class="fab fa-x-twitter"></i>
        </p>
    </footer>

    <!-- simple demo script for navigation & interactions (standalone page) -->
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
                    else if (text.includes('Fruits')) alert('🍍 fruits page (fruits.html)');
                    else if (text.includes('About')) alert('🌿 about us page (aboutus.html)');
                    else if (text.includes('Contact')) alert('📬 you are on the contact page');
                });
            });

            // "call now" span
            const callSpan = document.querySelector('[onclick*="call now"]');
            if (callSpan) {
                callSpan.addEventListener('click', () => alert('📞 demo: +1 800 555 37848'));
            }

            // optional: map placeholder click just for fun
            const mapDiv = document.querySelector('.map-placeholder');
            if (mapDiv) {
                mapDiv.addEventListener('click', () => alert('🗺️ real map integration (Google Maps / Leaflet) would go here'));
            }
        })();
    </script>
</body>
</html>