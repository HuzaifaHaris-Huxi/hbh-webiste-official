<?php
/**
 * HBH Properties - Join Us / Careers Page
 */
require_once 'admin-hbh/includes/config.php';

$success_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success_message = "Thank you for your application! Our team will review your profile and get back to you soon.";
}

try {
    $stmt = $pdo->query("SELECT * FROM careers WHERE status = 'Active' ORDER BY created_at DESC");
    $active_jobs = $stmt->fetchAll();
} catch (Exception $e) {
    $active_jobs = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/hbh-website/Website/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us | Careers at HBH Properties Dubai</title>

    <!-- Meta Tags -->
    <meta name="description" content="Build your career in Dubai's luxury real estate market. Join HBH Properties and work with the best in the industry.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="css/property-detail.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .join-hero {
            height: 45vh;
            background: linear-gradient(rgba(38, 39, 42, 0.8), rgba(38, 39, 42, 0.8)), url('assets/hero.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .section-intro {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 50px;
        }

        .section-intro h2 {
            font-size: 3rem;
            font-weight: 700;
            letter-spacing: -1px;
            margin-bottom: 15px;
        }

        .section-tag {
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: block;
        }

        .jobs-section {
            padding: 80px 0;
            background: #fff;
        }

        .jobs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }

        .job-card {
            background: #fcfcfc;
            padding: 30px;
            border-radius: 24px;
            border: 1px solid #f0f0f0;
            transition: 0.4s;
            cursor: pointer;
            position: relative;
        }

        .job-card:hover {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
            transform: translateY(-5px);
        }

        .job-card.selected {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 15px 30px rgba(155, 129, 68, 0.1);
        }

        .job-card.selected::after {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 20px;
            right: 20px;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .job-tag {
            background: rgba(155, 129, 68, 0.08);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: inline-block;
        }

        .job-card h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--dark);
            font-weight: 700;
        }

        .job-details {
            display: flex;
            gap: 15px;
            color: var(--gray-text);
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .job-details span i {
            margin-right: 6px;
            color: var(--primary);
        }

        .job-card p {
            font-size: 0.95rem;
            line-height: 1.5;
            color: var(--gray-text);
        }

        .apply-form-section {
            padding: 100px 0;
            background: var(--gray-light);
            border-radius: 60px 60px 0 0;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 60px;
            border-radius: 40px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.05);
        }

        .apply-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--dark);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #fdfdfd;
            font-family: inherit;
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        .form-group input[type="file"] {
            padding: 12px 15px;
            font-size: 0.9rem;
            color: var(--gray-text);
        }

        .form-group input[type="file"]::file-selector-button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background: var(--dark);
        }

        .form-group textarea {
            height: 150px;
            resize: none;
        }

        .submit-btn {
            grid-column: span 2;
            background: var(--dark);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 20px;
        }

        .submit-btn:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(155, 129, 68, 0.3);
        }

        @media (max-width: 1024px) {
            .jobs-grid { grid-template-columns: 1fr; }
            .apply-form { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
            .submit-btn { grid-column: span 1; }
            .form-container { padding: 40px 25px; }
        }

        /* Modal Styles */
        @keyframes modalFade {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .job-modal {
            display: none !important;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .job-modal.open {
            display: flex !important;
            opacity: 1;
            pointer-events: auto;
        }
        .job-modal-content {
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }
        .job-modal.open .job-modal-content {
            transform: translateY(0);
        }
        
        .modal-job-description ul, .modal-job-description ol {
            margin-left: 20px;
            margin-bottom: 15px;
        }
        
        .modal-job-description p {
            margin-bottom: 15px;
        }
        
        .btn-view-details:hover {
            color: var(--primary-hover) !important;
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
            <a href="index.php" class="logo">
                <img src="assets/logos.png" alt="HBH Logo">
            </a>
            
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=buy&type=apartment">Apartment</a>
                        <a href="search.php?category=buy&type=villas">Villas</a>
                        <a href="search.php?category=buy&type=townhouse">Town House</a>
                        <a href="search.php?category=buy&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=rent&type=apartment">Apartment</a>
                        <a href="search.php?category=rent&type=villas">Villas</a>
                        <a href="search.php?category=rent&type=townhouse">Town House</a>
                        <a href="search.php?category=rent&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="search.php?category=off-plan">Off Plan Project in Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        <a href="about-hbh.php">About HBH</a>
                        <a href="meet-the-team.php">Meet the team</a>
                        <a href="join-us.php">Join Us</a>
                    </div>
                </li>
                <li><a href="blogs">Blogs</a></li>
                <li><a href="contact-us.php" class="contact-btn">Contact Us</a></li>
            </ul>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <!-- Join Hero -->
    <section class="join-hero">
        <div class="container">
            <span class="section-tag" style="color: var(--primary);">CAREERS AT HBH</span>
            <h1 class="about-hero-title">Shape the Future of Luxury</h1>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.7); margin: 0 auto;">Join a team of visionaries redefining the Dubai real estate landscape.</p>
        </div>
    </section>

    <!-- Open Positions -->
    <section class="jobs-section">
        <div class="container">
            <div class="section-intro">
                <span class="section-tag">OPEN POSITIONS</span>
                <h2>Find Your Role</h2>
                <p class="section-subtitle">Select a position below to start your application process.</p>
            </div>

            <div class="jobs-grid">
                <?php if (empty($active_jobs)): ?>
                    <div class="no-jobs" style="grid-column: span 2; text-align: center; padding: 60px 20px; color: var(--gray-text);">
                        <i class="fas fa-briefcase" style="font-size: 3.5rem; color: var(--primary); margin-bottom: 20px; display: block; opacity: 0.5;"></i>
                        <h3 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 10px;">No Current Openings</h3>
                        <p style="font-size: 1rem;">We are always looking for exceptional talent. Feel free to submit a general application below.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($active_jobs as $job): ?>
                        <?php 
                        // Strip tags and create a clean excerpt from TinyMCE description
                        $excerpt = strip_tags($job['description']);
                        if (mb_strlen($excerpt) > 150) {
                            $excerpt = mb_substr($excerpt, 0, 147) . '...';
                        }
                        ?>
                        <div class="job-card" onclick="selectJob(<?php echo htmlspecialchars(json_encode($job['title'])); ?>, this)" data-id="<?php echo $job['id']; ?>">
                            <span class="job-tag">Career</span>
                            <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                            <div class="job-details">
                                <span><i class="fas fa-map-marker-alt"></i> Business Bay, Dubai</span>
                                <span><i class="fas fa-briefcase"></i> Full-time</span>
                            </div>
                            <p><?php echo htmlspecialchars($excerpt); ?></p>
                            <div style="margin-top: 20px; display: flex; align-items: center;">
                                <button type="button" class="btn-view-details" onclick="event.stopPropagation(); showJobDetails(<?php echo $job['id']; ?>)" style="background: none; border: none; color: var(--primary); font-weight: 700; cursor: pointer; padding: 0; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; transition: 0.3s;">
                                    <span>Read Details</span> <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Application Form -->
    <section class="apply-form-section" id="applyFormSection">
        <div class="container">
            <div class="form-container">
                <div class="section-intro" style="margin-bottom: 40px;">
                    <span class="section-tag">APPLICATION FORM</span>
                    <h2>Apply Now</h2>
                    <p>Tell us about yourself and why you'd be a great fit for HBH.</p>
                </div>

                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.2); padding: 15px 20px; border-radius: 12px; margin-bottom: 30px; text-align: center; font-weight: 600;">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <form class="apply-form" action="join-us#applyFormSection" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" placeholder="e.g. John Doe" required name="full_name">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" placeholder="e.g. john@example.com" required name="email">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" placeholder="+971 -- --- ----" required name="phone">
                    </div>
                    <div class="form-group">
                        <label>Selected Position</label>
                        <select id="positionSelect" required name="position">
                            <option value="">Select a position</option>
                            <?php foreach ($active_jobs as $job): ?>
                                <option value="<?php echo htmlspecialchars($job['title']); ?>"><?php echo htmlspecialchars($job['title']); ?></option>
                            <?php endforeach; ?>
                            <option value="General Application">General Application</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Upload CV (PDF/DOC)</label>
                        <input type="file" name="cv_file" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="form-group">
                        <label>Portfolio / Website Link</label>
                        <input type="url" name="portfolio_link" placeholder="https://linkedin.com/in/yourprofile">
                    </div>
                    <div class="form-group full-width">
                        <label>Cover Letter / Message</label>
                        <textarea name="message" placeholder="Tell us about your experience..."></textarea>
                    </div>
                    <button type="submit" class="submit-btn">
                        <span>Submit Application</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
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
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about-hbh.php">About Us</a></li>
                        <li><a href="index.php#featured">Featured Properties</a></li>
                        <li><a href="index.php#faq">FAQs</a></li>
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
            </div>
        </div>
    </footer>

    <!-- Job Details Modal -->
    <div id="jobModal" class="job-modal" style="display: none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(5px); justify-content: center; align-items: center;">
        <div class="job-modal-content" style="background-color: #fff; padding: 40px; border-radius: 30px; max-width: 700px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.15); animation: modalFade 0.3s ease; display: flex; flex-direction: column;">
            <button onclick="closeJobModal()" style="position: absolute; top: 20px; right: 20px; background: #f5f5f5; border: none; font-size: 1.2rem; cursor: pointer; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s; color: var(--dark);"><i class="fas fa-times"></i></button>
            
            <div style="margin-bottom: 15px;">
                <span class="job-tag" style="background: rgba(155, 129, 68, 0.08); color: var(--primary); padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: inline-block;">Career</span>
            </div>
            
            <h2 id="modalJobTitle" style="font-size: 2rem; color: var(--dark); margin-bottom: 15px; font-weight: 700; line-height: 1.2;">Job Title</h2>
            
            <div class="job-details" style="display: flex; gap: 15px; color: var(--gray-text); font-size: 0.9rem; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
                <span><i class="fas fa-map-marker-alt"></i> Business Bay, Dubai</span>
                <span><i class="fas fa-briefcase"></i> Full-time</span>
            </div>
            
            <div id="modalJobDescription" class="modal-job-description" style="font-size: 0.95rem; line-height: 1.8; color: var(--gray-text); margin-bottom: 30px; max-height: 45vh; overflow-y: auto; padding-right: 10px;">
                <!-- Description HTML from DB goes here -->
            </div>
            
            <div style="display: flex; gap: 15px; border-top: 1px solid #eee; padding-top: 20px; justify-content: flex-end;">
                <button id="modalApplyBtn" class="btn-elegant" style="border: none; cursor: pointer;">
                    <span>Apply for this Position</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        const activeJobs = <?php echo json_encode($active_jobs); ?>;
    </script>

    <!-- JS Logic -->
    <script src="js/app.js"></script>
    <script>
        function selectJob(position, element) {
            // Remove selection from all cards
            document.querySelectorAll('.job-card').forEach(card => card.classList.remove('selected'));
            
            // Add selection to clicked card
            if (element) {
                element.classList.add('selected');
            } else {
                // Find the card by matching position title
                const cards = document.querySelectorAll('.job-card');
                for (let card of cards) {
                    if (card.querySelector('h3').innerText.trim() === position.trim()) {
                        card.classList.add('selected');
                        break;
                    }
                }
            }
            
            // Update select dropdown
            const select = document.getElementById('positionSelect');
            select.value = position;
            
            // Smooth scroll to form
            document.getElementById('applyFormSection').scrollIntoView({ behavior: 'smooth' });
        }

        function showJobDetails(id) {
            const job = activeJobs.find(j => j.id == id);
            if (!job) return;
            
            document.getElementById('modalJobTitle').innerText = job.title;
            document.getElementById('modalJobDescription').innerHTML = job.description || '<p>No description provided.</p>';
            
            const applyBtn = document.getElementById('modalApplyBtn');
            applyBtn.onclick = function() {
                closeJobModal();
                selectJob(job.title, document.querySelector(`.job-card[data-id="${id}"]`));
            };
            
            const modal = document.getElementById('jobModal');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden'; // Disable scroll
        }

        function closeJobModal() {
            const modal = document.getElementById('jobModal');
            modal.classList.remove('open');
            document.body.style.overflow = ''; // Enable scroll
        }

        // Close modal on outside click
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('jobModal');
            if (event.target == modal) {
                closeJobModal();
            }
        });
    </script>
</body>

</html>
