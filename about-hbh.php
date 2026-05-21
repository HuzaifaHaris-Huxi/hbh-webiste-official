<?php
/**
 * HBH Properties - About HBH Page
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/hbh-website/Website/">
    <title>About HBH | Redefining Luxury Real Estate Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Learn about HBH Properties, our mission, and our commitment to providing bespoke real estate solutions in Dubai.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .about-hero {
            height: 60vh;
            background: url('assets/about_hbh_hero.png') center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
        }

        .about-hero-content {
            position: relative;
            z-index: 2;
        }

        .about-hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .about-intro-section {
            padding: 100px 0;
            background: white;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .intro-image img {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        }

        .intro-text h2 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--dark);
        }

        .intro-text p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray-text);
            margin-bottom: 20px;
        }

        .values-section {
            padding: 100px 0;
            background: var(--gray-light);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-top: 50px;
        }

        .value-card {
            background: white;
            padding: 50px 40px;
            border-radius: 24px;
            transition: 0.4s;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .value-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 25px;
        }

        .value-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .value-card p {
            color: var(--gray-text);
            line-height: 1.6;
        }

        @media (max-width: 1024px) {
            .intro-grid { grid-template-columns: 1fr; gap: 40px; }
            .values-grid { grid-template-columns: 1fr; }
            .about-hero-title { font-size: 2.5rem; }
        }
    </style>
</head>

<body class="detail-page">

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="address-info">
            <i class="fas fa-map-marker-alt"></i> Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE
            <span style="margin: 0 15px; opacity: 0.3;">|</span>
            <i class="fas fa-phone-alt"></i> +971 50 1366 070
        </div>
    </div>

    <header>
        <nav class="nav-container">
            <a href="./" class="logo">
                <img src="assets/logos.png" alt="HBH Logo">
            </a>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="./">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=buy&type=apartment">Apartment</a>
                        <a href="search?category=buy&type=villas">Villas</a>
                        <a href="search?category=buy&type=townhouse">Townhouse</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=rent&type=apartment">Apartment</a>
                        <a href="search?category=rent&type=villas">Villas</a>
                        <a href="search?category=rent&type=townhouse">Townhouse</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search?category=off-plan">Off-Plan Project in Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="about-hbh">About HBH</a>
                        <a href="meet-the-team">Meet the team</a>
                        <a href="join-us">Join Us</a>
                    </div>
                </li>
                <li><a href="blogs">Blogs</a></li>
                <li><a href="contact-us" class="contact-btn">Contact Us</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- About Hero -->
    <section class="about-hero">
        <div class="about-hero-content">
            <h1 class="about-hero-title">Beyond Real Estate</h1>
            <p class="section-subtitle light-text" style="color: white; margin: 0 auto;">Building a legacy of excellence in Dubai's premium property market.</p>
        </div>
    </section>

    <!-- Intro Section -->
    <section class="about-intro-section">
        <div class="container">
            <div class="intro-grid">
                <div class="intro-text">
                    <h2>Our Story</h2>
                    <p>HBH Properties was founded on a simple yet profound principle: real estate is more than just transactions; it's about life-defining choices. Based in the heart of Dubai, we have grown into a leading luxury agency known for our bespoke approach and deep market insight.</p>
                    <p>We specialize in identifying exclusive opportunities that align with our clients' long-term visions, whether they are looking for a serene family villa on the Palm or a high-yield investment in Business Bay.</p>
                </div>
                <div class="intro-image">
                    <img src="assets/luxury_living_detail.png" alt="Luxury Living">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Values -->
    <section class="values-section">
        <div class="container">
            <div class="section-header-centered">
                <span class="section-tag">OUR FOUNDATION</span>
                <h2 class="section-title">What Drives Us</h2>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-gem"></i></div>
                    <h3>Integrity</h3>
                    <p>We believe in absolute transparency. Our clients trust us because we provide honest advice, even when it means advising against a sale.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-crown"></i></div>
                    <h3>Excellence</h3>
                    <p>From the first consultation to the final handover, we settle for nothing less than perfection in every detail of our service.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Partnership</h3>
                    <p>We don't just find houses; we build relationships. We are your partners in navigating the dynamic Dubai real estate landscape.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="about-intro-section" style="background: white;">
        <div class="container">
            <div class="intro-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="intro-image" style="order: 2;">
                    <img src="assets/property1.png" alt="Expertise" style="border-radius: 24px;">
                </div>
                <div class="intro-text" style="order: 1;">
                    <h2>Our Expertise</h2>
                    <p>With years of experience in the UAE market, we have developed a specialized focus on high-growth areas. Our portfolio includes some of the most prestigious properties in Dubai Marina, Downtown, and the Palm Jumeirah.</p>
                    <p>Whether you are a first-time buyer or a seasoned investor, our team provides data-driven insights to ensure your real estate decisions are sound and profitable.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section (Consistent with Index) -->
    <section class="cta-section">
        <div class="cta-bg-overlay"></div>
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2 class="cta-title">Ready to Make Your <span class="gold-text">Dream Property</span> a Reality?</h2>
                <p class="cta-subtitle">Explore a curated selection of properties that align with your vision and goals.</p>
                <div class="cta-actions">
                    <a href="contact-us.php" class="btn-cta-main">
                        <span>Get Started</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Column 1: Brand -->
                <div class="footer-col footer-brand">
                    <img src="assets/logos.png" alt="HBH Logo" class="footer-logo">
                    <p class="footer-about">HBH Real Estate is Dubai's premier luxury property agency, specializing in bespoke residential and investment opportunities across the UAE's most prestigious locations.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="./">Home</a></li>
                        <li><a href="about-hbh">About Us</a></li>
                        <li><a href="./#featured">Featured Properties</a></li>
                        <li><a href="./#faq">FAQs</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Column 3: Services -->
                <div class="footer-col">
                    <h4 class="footer-title">Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#">Property Management</a></li>
                        <li><a href="#">Investment Advisory</a></li>
                        <li><a href="#">Off-plan Projects</a></li>
                        <li><a href="#">Golden Visa Assistance</a></li>
                        <li><a href="#">Market Analysis</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact -->
                <div class="footer-col">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span>+971 50 136 6070</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@hbhproperties.ae</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 HBH Real Estate. All Rights Reserved. <span class="divider">|</span> Designed for Excellence.</p>
                <div class="footer-bottom-links">
                    <a href="#">Terms of Use</a>
                    <a href="#">Legal Info</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JS Dependencies -->
    <script src="js/app.js"></script>
</body>

</html>
