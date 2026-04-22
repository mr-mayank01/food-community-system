<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Community System | Share a Meal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #ff5722;
            --dark: #0f172a;
            --light-bg: #f8fafc;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light-bg);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- HEADER (Glassmorphism) --- */
        .header {
            padding: 15px 8%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }

        .header img { height: 50px; }

        .nav-links { display: flex; align-items: center; }
        .nav-links a {
            color: var(--dark);
            margin-left: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
        }

        .nav-links a:hover { color: var(--primary); }

        .nav-links .btn-login {
            background: var(--primary);
            color: white !important;
            padding: 10px 24px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
        }

        /* --- HERO SECTION (Background Image + Side Image Layering) --- */
        .hero {
            min-height: 95vh;
            display: flex;
            align-items: center;
            padding: 100px 8% 150px;
            position: relative;
            color: white;
            gap: 50px;
            /* Layered Background with knkn.jpg */
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92) 30%, rgba(15, 23, 42, 0.7) 100%), 
                        url('assets/images/knkn.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax Effect */
            clip-path: ellipse(160% 100% at 50% 0%);
        }

        .hero-text { flex: 1.2; z-index: 2; animation: fadeInUp 0.8s ease; }
        .hero-img { flex: 0.8; z-index: 2; animation: fadeInRight 1s ease; text-align: right; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .hero-text h1 { font-size: 58px; line-height: 1.1; margin-bottom: 20px; font-weight: 800; }
        .hero-text p { font-size: 19px; margin-bottom: 30px; opacity: 0.9; max-width: 550px; }

        .hero-btns .btn {
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            margin-right: 15px;
        }

        .btn-primary { background: var(--accent); color: white; box-shadow: 0 8px 20px rgba(255, 87, 34, 0.3); }
        .btn-outline { border: 2px solid white; color: white; }
        .btn-primary:hover { transform: scale(1.05); background: #e64a19; }
        .btn-outline:hover { background: white; color: var(--dark); }

        /* Side Image Style (home_banner.jpg) */
        .hero-banner-img {
            max-width: 100%;
            height: auto;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.2);
            transform: perspective(1000px) rotateY(-8deg); /* Modern 3D Tilt */
        }

        .hero-banner-img:hover {
            transform: perspective(1000px) rotateY(0deg) scale(1.03);
        }

        /* --- MISSION SECTION --- */
        .mission {
            padding: 120px 8%;
            text-align: center;
            background: white;
        }

        .mission h2 { font-size: 40px; color: var(--dark); font-weight: 800; }
        .mission h2::after {
            content: ''; width: 70px; height: 5px; background: var(--primary);
            display: block; margin: 20px auto; border-radius: 10px;
        }

        .mission p { max-width: 850px; margin: auto; font-size: 19px; color: #64748b; line-height: 1.8; }

        /* --- FEATURES SECTION --- */
        .features {
            padding: 80px 8%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            background: var(--light-bg);
        }

        .feature-box {
            background: white;
            padding: 50px 40px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
        }

        .feature-box:hover { transform: translateY(-12px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }

        .feature-icon {
            font-size: 45px; color: var(--primary); margin-bottom: 25px;
            background: rgba(67, 97, 238, 0.08); width: 90px; height: 90px;
            line-height: 90px; border-radius: 25px; margin-left: auto; margin-right: auto;
        }

        /* --- CONTACT STRIP --- */
        .contact-strip {
            background: var(--primary);
            color: white;
            padding: 35px;
            display: flex;
            justify-content: center;
            gap: 50px;
            font-weight: 600;
            flex-wrap: wrap;
        }

        .contact-strip span i { margin-right: 12px; color: #cbd5e1; }

        /* --- FOOTER --- */
        .footer { background: var(--dark); color: #94a3b8; padding: 100px 8% 40px; }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding-bottom: 60px;
        }

        .footer-box h3 { color: white; margin-bottom: 30px; font-size: 20px; }
        .footer-box a { color: #94a3b8; text-decoration: none; display: block; margin-bottom: 15px; }
        .footer-box a:hover { color: var(--primary); transform: translateX(5px); }

        .social-links { display: flex; gap: 15px; margin-top: 25px; }
        .social-links a { 
            width: 45px; height: 45px; background: rgba(255,255,255,0.05); 
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .copyright { text-align: center; margin-top: 40px; font-size: 15px; opacity: 0.7; }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero { flex-direction: column; text-align: center; height: auto; padding-top: 150px; }
            .hero-text h1 { font-size: 42px; }
            .hero-img { text-align: center; width: 100%; }
            .hero-banner-img { max-width: 90%; transform: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>

<body>

<header class="header">
    <a href="index.php"><img src="assets/images/logo.png" alt="Logo"></a>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="#about">About Us</a>
        <a href="auth/email_input.php">Register</a>
        <a href="login.php" class="btn-login">Sign In <i class="fas fa-sign-in-alt" style="margin-left:8px;"></i></a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Feed a Soul, <br><span style="color:var(--accent);">Save the Planet</span></h1>
        <p>A smart bridge between surplus food and empty plates. We help hotels, restaurants, and individuals share their surplus with those in need.</p>
        <div class="hero-btns">
            <a href="auth/email_input.php" class="btn btn-primary">Join Us</a>
            <a href="login.php" class="btn btn-outline">Start Journey</a>
        </div>
    </div>
    
    <div class="hero-img">
        <img src="assets/images/home_banner.jpg" alt="Community Food Sharing" class="hero-banner-img">
    </div>
</section>

<section class="mission" id="about">
    <h2>Our Core Mission</h2>
    <p>To eliminate hunger and reduce food waste by creating a seamless bridge between surplus food and those in need. We believe that no meal should go to waste while a person sleeps hungry.</p>
</section>

<section class="features">
    <div class="feature-box">
        <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
        <h3>Verified Users</h3>
        <p>A secure ecosystem where every donor and receiver is manually verified for safety.</p>
    </div>

    <div class="feature-box">
        <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
        <h3>Instant Alerts</h3>
        <p>Nearby receivers get real-time notifications as soon as a new donation is posted.</p>
    </div>

    <div class="feature-box">
        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
        <h3>Track Impact</h3>
        <p>Donors can see live stats of how much food they’ve saved and how many lives they've touched.</p>
    </div>
</section>

<div class="contact-strip">
    <span><i class="fas fa-map-marker-alt"></i> Aurangabad, Bihar</span>
    <span><i class="fas fa-phone-alt"></i> +91 9065486913</span>
    <span><i class="fas fa-envelope"></i> support@foodcommunity.org</span>
</div>

<footer class="footer">
    <div class="footer-grid">
        <div class="footer-box">
            <h3>Food Community</h3>
            <p>We are a technology-driven NGO platform committed to bridging the gap between abundance and scarcity. Join us in making the world hunger-free.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="footer-box">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="#about">Our Mission</a>
            <a href="login.php">Login Portal</a>
            <a href="auth/email_input.php">Join Now</a>
        </div>

        <div class="footer-box">
            <h3>Community</h3>
            <a href="#">NGO Partners</a>
            <a href="#">Volunteer Login</a>
            <a href="#">Success Stories</a>
            <a href="#">Report Waste</a>
        </div>

        <div class="footer-box">
            <h3>Stay Updated</h3>
            <p>Subscribe to our newsletter for impact reports.</p>
            <div style="display:flex; margin-top:15px; background:rgba(255,255,255,0.05); padding:5px; border-radius:10px;">
                <input type="email" placeholder="Email" style="background:none; border:none; color:white; padding:10px; flex:1; outline:none;">
                <button style="background:var(--primary); border:none; color:white; padding:10px 15px; border-radius:8px; cursor:pointer;">Go</button>
            </div>
        </div>
    </div>

    <div class="copyright">
        © 2026 Food Community System | Empowering Humanity through Sharing
    </div>
</footer>

</body>
</html>