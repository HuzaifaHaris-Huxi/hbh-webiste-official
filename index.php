<?php
/**
 * EverGreen Premium Real Estate
 * Hero Section Remake
 */
require_once 'admin-hbh/includes/config.php';

// Fetch properties for homepage
$stmt = $pdo->prepare("SELECT p.*, (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as main_image FROM properties p WHERE p.is_homepage = 1 AND p.status = 'Active' ORDER BY p.homepage_position ASC");
$stmt->execute();
$featured_properties = $stmt->fetchAll();

// Fetch distinct locations for autocomplete
$stmtLoc = $pdo->query("SELECT DISTINCT building_name FROM properties WHERE building_name IS NOT NULL AND building_name != '' ORDER BY building_name ASC");
$allLocations = $stmtLoc->fetchAll(PDO::FETCH_COLUMN);
$allLocationsJson = json_encode($allLocations);

// Fetch active FAQs for homepage
try {
    $faqStmt = $pdo->query("SELECT * FROM faqs WHERE status = 'Active' ORDER BY position ASC, id ASC");
    $faqs = $faqStmt->fetchAll();
} catch (Exception $e) {
    $faqs = [];
}

if (!function_exists('renderPropertyCard')) {
    function renderPropertyCard($prop) {
        ?>
        <div class="property-card">
            <div class="card-image" style="background-image: url('admin-hbh/uploads/<?php echo $prop['main_image'] ?: 'placeholder.png'; ?>');">
                <div class="card-badges">
                    <span class="badge badge-<?php echo strtolower($prop['property_status'] == 'Off-Plan' ? 'offplan' : 'sale'); ?>">
                        <?php 
                            if ($prop['property_status'] == 'Ready') {
                                echo strtoupper($prop['category']);
                            } else {
                                echo strtoupper($prop['property_status']);
                            }
                        ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="card-info">
                    <div class="property-category">
                        <svg class="icon-svg icon-building" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="14" height="14" fill="currentColor" style="margin-right: 5px;"><path d="M48 0C21.5 0 0 21.5 0 48V464c0 26.5 21.5 48 48 48H336c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48H48zM64 240c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V240zm112-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H180c-8.8 0-16-7.2-16-16V240c0-8.8 7.2-16 16-16zm112 16c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H280c-8.8 0-16-7.2-16-16V240zM80 352h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V368c0-8.8 7.2-16 16-16zm100 16c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H180c-8.8 0-16-7.2-16-16V368zm112-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H280c-8.8 0-16-7.2-16-16V368c0-8.8 7.2-16 16-16zM80 112h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16V128c0-8.8 7.2-16 16-16zM164 128c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H180c-8.8 0-16-7.2-16-16V128zm116-16h32c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H280c-8.8 0-16-7.2-16-16V128c0-8.8 7.2-16 16-16z"/></svg>
                        <?php 
                        $p_types = json_decode($prop['type'], true);
                        echo htmlspecialchars(is_array($p_types) ? implode(', ', $p_types) : $prop['type']);
                        ?>
                    </div>
                    <h3 class="property-name"><?php echo htmlspecialchars($prop['name']); ?></h3>
                    <p class="property-location"><svg class="icon-svg icon-map-marker" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="12" height="12" fill="currentColor" style="margin-right: 5px;"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 256c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64z"/></svg> <?php echo htmlspecialchars($prop['building_name']); ?></p>
                    <div class="property-specs-new">
                        <div class="specs-row icons-row">
                            <div class="spec-col"><svg class="icon-svg icon-bed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" width="14" height="14" fill="currentColor"><path d="M32 32c17.7 0 32 14.3 32 32V288H576V64c0-17.7 14.3-32 32-32s32 14.3 32 32V448c0 17.7-14.3 32-32 32s-32-14.3-32-32V416H64v32c0 17.7-14.3 32-32 32s-32-14.3-32-32V64C0 46.3 14.3 32 32 32zM96 160c0-17.7 14.3-32 32-32H288c17.7 0 32 14.3 32 32v96H96V160zM400 288V192c0-35.3 28.7-64 64-64H576v160H400z"/></svg></div>
                            <?php if ($prop['bathrooms']): ?>
                                <div class="spec-col"><svg class="icon-svg icon-bath" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M21 10H7V7.113c0-.997.678-1.923 1.661-2.085A2.003 2.003 0 0 1 11 7h2a4.003 4.003 0 0 0-4.398-3.98C6.523 3.222 5 5.089 5 7.178V10H3a1 1 0 0 0-1 1v2c0 2.606 1.674 4.823 4 5.65V22h2v-3h8v3h2v-3.35c2.326-.827 4-3.044 4-5.65v-2a1 1 0 0 0-1-1z"/></svg></div>
                            <?php endif; ?>
                            <?php if ($prop['area']): ?>
                                <div class="spec-col"><svg class="icon-svg icon-ruler-combined" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14zm9-13h6v6h-2V8h-4V6zm-6 6h2v4h4v2H6v-6z"/></svg></div>
                            <?php endif; ?>
                            <div class="spec-col currency-col">AED</div>
                        </div>
                        <div class="specs-row values-row">
                            <div class="spec-col"><?php echo $prop['bedrooms']; ?> Beds</div>
                            <?php if ($prop['bathrooms']): ?>
                                <div class="spec-col"><?php echo $prop['bathrooms']; ?> Bath</div>
                            <?php endif; ?>
                            <?php if ($prop['area']): ?>
                                <div class="spec-col">
                                    <?php 
                                        if (is_numeric($prop['area'])) {
                                            echo number_format($prop['area']) . ' Sqft';
                                        } else {
                                            echo htmlspecialchars($prop['area']);
                                        }
                                    ?>
                                </div>
                            <?php endif; ?>
                            <div class="spec-col price-col"><?php echo number_format($prop['price']); ?></div>
                        </div>
                    </div>
                </div>
                <div class="card-actions">
                    <a href="https://wa.me/971501366070" class="btn-action btn-wa">
                        <svg class="icon-svg icon-wa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="14" height="14" fill="currentColor"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg> <span>WhatsApp</span>
                    </a>
                    <a href="properties-details/<?php echo $prop['slug']; ?>" class="btn-action btn-detail">
                        <span>Detail View</span> <svg class="icon-svg icon-arrow-right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="12" height="12" fill="currentColor"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/hbh-website/Website/">
    <title>EverGreen | Premium Real Estate Dubai</title>
    
    <!-- Meta Tags -->
    <meta name="description" content="Build Your Future, One Property at a Time. Discover luxury villas, apartments, and off-plan projects in Dubai.">
    
    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=2.3">


</head>
<body>


    <!-- Top Bar (Transparent Glass) -->
    <div class="top-bar">
        <div class="address-info">
            <svg class="icon-svg icon-map-marker" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="14" height="14" fill="currentColor"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 256c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64z"/></svg> Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE
            <span style="margin: 0 15px; opacity: 0.3;">|</span>
            <svg class="icon-svg icon-phone" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor"><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L191.3 160c13.7-11.1 18.5-29.9 11.6-46.3l-40-96z"/></svg> +971 50 1366 070
        </div>
    </div>

    <!-- Navbar -->
    <header>
        <nav class="nav-container">
            <a href="./" class="logo">
                <img src="assets/Logos.png" alt="EverGreen Logo" style="height: 45px;">
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="/">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <svg class="icon-svg icon-chevron-down" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="10" height="10" fill="currentColor" style="margin-left: 5px;"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=buy&type=apartment">Apartment</a>
                        <a href="search?category=buy&type=villas">Villas</a>
                        <a href="search?category=buy&type=townhouse">Town House</a>
                        <a href="search?category=buy&type=all">Properties In Dubai</a>
                    </div>
                </li>
                
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <svg class="icon-svg icon-chevron-down" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="10" height="10" fill="currentColor" style="margin-left: 5px;"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=rent&type=apartment">Apartment</a>
                        <a href="search?category=rent&type=villas">Villas</a>
                        <a href="search?category=rent&type=townhouse">Town House</a>
                        <a href="search?category=rent&type=all">Properties In Dubai</a>
                    </div>
                </li>
                
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <svg class="icon-svg icon-chevron-down" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="10" height="10" fill="currentColor" style="margin-left: 5px;"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=off-plan">Off Plan Project in Dubai</a>
                    </div>
                </li>
                
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <svg class="icon-svg icon-chevron-down" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="10" height="10" fill="currentColor" style="margin-left: 5px;"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></a>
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

    <section class="hero-section">

        <!-- Background Slider -->
        <div class="hero-bg">
            <div class="hero-slide active" style="background-image: url('assets/building-pictures/01.jpg');"></div>
            <div class="hero-slide" style="background-image: url('assets/building-pictures/2.png');"></div>
            <div class="hero-slide" style="background-image: url('assets/building-pictures/03.webp');"></div>
        </div>

        <div class="hero-gradient"></div>

        <div class="hero-content" style="align-items: center; text-align: center;">
            <h1 class="hero-title">Build Your Future, One Property at a Time.</h1>
            
            <!-- Functional Search Form -->
            <form action="search" method="GET" class="search-card-simple">
                <input type="hidden" name="category" id="search-category" value="rent">
                <div class="filter-tabs">
                    <div class="filter-tab active" data-value="rent">Rent</div>
                    <div class="filter-tab" data-value="buy">Buy</div>
                    <div class="filter-tab" data-value="off-plan">Off-Plan Project</div>
                </div>
                <div class="search-bar-container">
                    <div class="search-input-wrapper">
                        <svg class="icon-svg icon-search search-icon-left" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="16" height="16" fill="currentColor"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                        <input type="text" name="q" id="heroSearchInput" placeholder="Search for properties, locations, or projects..." class="main-search-input" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="heroLocationSuggestions">
                        <button type="submit" class="search-submit-btn">
                            <svg class="icon-svg icon-search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor" style="margin-right: 2px;"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>
                            <span>Search</span>
                        </button>
                    </div>
                    <div id="heroLocationSuggestions" class="suggestions-dropdown" role="listbox" style="display: none;"></div>
                </div>
            </form>
        </div>
    </section>

    <!-- Featured Categories Section -->

    <section class="featured-section" id="featured">

        <div class="container">
            <div class="section-header">
                <div class="header-content">
                    <h2 class="section-title">Featured Properties</h2>
                    <p class="section-subtitle">Discover the most exclusive real estate opportunities across Dubai's iconic landmarks.</p>
                </div>
                <a href="search.php" class="view-all-desktop">View All Properties <svg class="icon-svg icon-arrow-right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="12" height="12" fill="currentColor" style="margin-left: 5px;"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg></a>
            </div>

            <?php if (empty($featured_properties)): ?>
                <div class="featured-grid">
                    <p style="grid-column: span 3; text-align: center; padding: 2rem; color: #636e72;">More luxury listings coming soon.</p>
                </div>
            <?php else: 
                $total_featured = count($featured_properties);
                if ($total_featured <= 3) {
                    $row1_properties = $featured_properties;
                    $row2_properties = [];
                } else {
                    $half = ceil($total_featured / 2);
                    $row1_properties = array_slice($featured_properties, 0, $half);
                    $row2_properties = array_slice($featured_properties, $half);
                }
            ?>
                <!-- Desktop Grid Layout (All cards in one natural grid wrapper) -->
                <div class="featured-grid desktop-only">
                    <?php foreach ($featured_properties as $prop): ?>
                        <?php renderPropertyCard($prop); ?>
                    <?php endforeach; ?>
                </div>

                <!-- Mobile Slider Layout (Split into two independent slider tracks) -->
                <div class="featured-sliders-container mobile-only">
                    <div class="featured-slider-row">
                        <div class="featured-slider-track featured-grid">
                            <?php foreach ($row1_properties as $prop): ?>
                                <?php renderPropertyCard($prop); ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if (!empty($row2_properties)): ?>
                        <div class="featured-slider-row">
                            <div class="featured-slider-track featured-grid">
                                <?php foreach ($row2_properties as $prop): ?>
                                    <?php renderPropertyCard($prop); ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>


            <div class="section-footer">
                <a href="search.php" class="btn-view-more">View More Properties <svg class="icon-svg icon-th" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="14" height="14" fill="currentColor" style="margin-left: 5px;"><path d="M0 96C0 60.7 28.7 32 64 32H384c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zm64 0v96h96V96H64zm160 0v96h96V96H224zm160 0v96h36V96H384zm36 160H384v96h36V256zm-96 0H224v96h96V256zm-160 0H64v96h96V256zm-96 160v36h96V416H64zm160 0v36h96V416H224zm160 0v36h36V416H384z"/></svg></a>
            </div>

        </div> <!-- End container -->
    </section>

    <!-- About Us Section -->
    <section class="about-section" id="about-us">
        <div class="container">
            <div class="about-wrapper">
                
                <!-- Left: Brand Identity -->
                <div class="about-brand" data-aos="fade-right">
                    <img src="assets/logos.png" alt="HBH Properties" class="about-logo">
                    <blockquote class="about-quote">
                        "We help people find the best places to live so that they can have everything they want."
                    </blockquote>
                    <a href="about-hbh.php" class="btn-about-more">VIEW MORE <svg class="icon-svg icon-arrow-right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="12" height="12" fill="currentColor" style="margin-left: 5px;"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg></a>
                </div>

                <!-- Right: Values & Expertise -->
                <div class="about-content" data-aos="fade-left">
                    
                    <div class="about-item">
                        <div class="about-icon-marker"></div>
                        <div class="about-text">
                            <h3>We have the expertise to help you find your perfect home</h3>
                            <p>We know the ins and outs of the real estate market, and we can help you find a home that fits your needs and budget. We'll work with you to find the perfect home for you and your family.</p>
                        </div>
                    </div>

                    <div class="about-item">
                        <div class="about-icon-marker"></div>
                        <div class="about-text">
                            <h3>We offer expert advice and information on the market.</h3>
                            <p>We have a wide range of knowledge and experience, and we're always happy to share it with you. We're dedicated to providing you with honest and expert advice about the market.</p>
                        </div>
                    </div>

                    <div class="about-item">
                        <div class="about-icon-marker"></div>
                        <div class="about-text">
                            <h3>We'll find a property to suit your needs.</h3>
                            <p>If you're looking for a property, we'll do our best to find one that suits your needs. We'll show you any property that interests you, even if it's not on our website or in your price range.</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header-centered" data-aos="fade-up">
                <span class="section-tag">REVIEWS</span>
                <h2 class="section-title white-text">What Our Clients Say</h2>
                <p class="section-subtitle light-text">Experience excellence through the eyes of our distinguished clientele.</p>
            </div>

            <div class="testimonial-slider-container">
                <div class="testimonial-slider-track testimonial-grid">
                    
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="quote-icon"><svg class="icon-svg icon-quote" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M448 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H320c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296zM192 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H64c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296z"/></svg></div>
                        <div class="stars">
                            <svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                        </div>
                        <p class="testimonial-text">"The HBH team redefined my expectation of luxury real estate. Their attention to detail and market knowledge in Business Bay is absolutely unmatched."</p>
                        <div class="testimonial-author">
                            <img src="https://i.pravatar.cc/150?u=sarah" alt="Client" class="author-img">
                            <div class="author-info">
                                <h4>Sarah Johnston</h4>
                                <span>Vila Owner, Palm Jumeirah</span>
                            </div>
                        </div>
                    </div>
    
                    <!-- Testimonial 2 -->
                    <div class="testimonial-card highlighted" data-aos="fade-up" data-aos-delay="200">
                        <div class="quote-icon"><svg class="icon-svg icon-quote" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M448 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H320c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296zM192 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H64c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296z"/></svg></div>
                        <div class="stars">
                            <svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                        </div>
                        <p class="testimonial-text">"Professionalism at its peak. They found us the perfect off-plan investment before it even hit the public market. Truly a bespoke service."</p>
                        <div class="testimonial-author">
                            <img src="https://i.pravatar.cc/150?u=marcus" alt="Client" class="author-img">
                            <div class="author-info">
                                <h4>Marcus Chen</h4>
                                <span>Investor, Singapore</span>
                            </div>
                        </div>
                    </div>
    
                    <!-- Testimonial 3 -->
                    <div class="testimonial-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="quote-icon"><svg class="icon-svg icon-quote" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M448 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H320c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296zM192 296c0 66.3-53.7 120-120 120h-8c-17.7 0-32-14.3-32-32s14.3-32 32-32h8c30.9 0 56-25.1 56-56v-8H64c-35.3 0-64-28.7-64-64V160c0-35.3 28.7-64 64-64h96c35.3 0 64 28.7 64 64V296z"/></svg></div>
                        <div class="stars">
                            <svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg><svg class="icon-svg icon-star" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="14" height="14" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 8 32.7L137.8 329 113 471.6c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
                        </div>
                        <p class="testimonial-text">"From the first WhatsApp message to the final handshake, the experience was seamless. HBH is simply the best agency in Dubai."</p>
                        <div class="testimonial-author">
                            <img src="https://i.pravatar.cc/150?u=elena" alt="Client" class="author-img">
                            <div class="author-info">
                                <h4>Elena Rossi</h4>
                                <span>Penthouse Resident</span>
                            </div>
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section" id="faq">
        <div class="container">
            <div class="section-header-centered" data-aos="fade-up">
                <span class="section-tag">ANSWERS</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Everything you need to know about the Dubai real estate market.</p>
            </div>

            <div class="faq-accordion-container" data-aos="fade-up">
                <?php if (!empty($faqs)): ?>
                    <?php foreach ($faqs as $faq): ?>
                        <div class="faq-item">
                            <div class="faq-header">
                                <h3><?php echo htmlspecialchars($faq['question']); ?></h3>
                                <div class="faq-icon"><svg class="icon-svg icon-plus" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="14" height="14" fill="currentColor"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg></div>
                            </div>
                            <div class="faq-answer">
                                <?php echo $faq['answer']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; color: var(--gray); padding: 2rem 0;">No FAQs available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->

    <section class="cta-section">
        <div class="cta-bg-overlay"></div>
        <div class="container">
            <div class="cta-content" data-aos="zoom-in">
                <h2 class="cta-title">Ready to Make Your <span class="gold-text">Dream Property</span> a Reality?</h2>
                <p class="cta-subtitle">Explore a curated selection of properties that align with your vision and goals.</p>
                <div class="cta-actions">
                    <a href="contact-us.php" class="btn-cta-main">
                        <span>Get Started</span>
                        <svg class="icon-svg icon-arrow-right" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="14" height="14" fill="currentColor" style="margin-left: 8px;"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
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
                        <a href="#"><svg class="icon-svg icon-facebook" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="16" fill="currentColor"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-instagram" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7s74.7 33.5 74.7 74.7s-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8s26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9s-58-34.5-93.9-36.2c-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.5 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2s34.5-58 36.2-93.9c2.1-37 2.1-147.8 0-184.8zM402.4 344c-7.8 19.5-22.6 34.3-42.1 42.1-30.7 12.2-103.7 9.4-138.3 9.4s-107.6 2.8-138.3-9.4c-19.5-7.8-34.3-22.6-42.1-42.1-12.2-30.7-9.4-103.7-9.4-138.3s-2.8-107.6 9.4-138.3c7.8-19.5 22.6-34.3 42.1-42.1 30.7-12.2 103.7-9.4 138.3-9.4s107.6-2.8 138.3 9.4c19.5 7.8 34.3 22.6 42.1 42.1 12.2 30.7 9.4 103.7 9.4 138.3s2.7 107.6-9.4 138.3z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-linkedin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-wa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="currentColor"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg></a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="./">Home</a></li>
                        <li><a href="about-hbh">About Us</a></li>
                        <li><a href="/#featured">Featured Properties</a></li>
                        <li><a href="/#faq">FAQs</a></li>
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
                            <svg class="icon-svg icon-map-marker" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="14" height="14" fill="currentColor" style="margin-right: 8px;"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 256c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64z"/></svg>
                            <span>Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE</span>
                        </li>
                        <li>
                            <svg class="icon-svg icon-phone" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor" style="margin-right: 8px;"><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L191.3 160c13.7-11.1 18.5-29.9 11.6-46.3l-40-96z"/></svg>
                            <span>+971 50 136 6070</span>
                        </li>
                        <li>
                            <svg class="icon-svg icon-envelope" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor" style="margin-right: 8px;"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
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


    <!-- Floating WhatsApp Widget -->
    <div class="whatsapp-float">
        <a href="https://wa.me/971501366070" target="_blank" class="wa-pill">
            <div class="wa-icon-circle">
                <svg class="icon-svg icon-wa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="24" height="24" fill="currentColor" style="margin: auto;"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
            </div>
            <span>WhatsApp</span>
        </a>
        <div class="wa-helper-text">
            Not Sure !? 👋 <span class="highlight">I can help</span>
        </div>
    </div>

    <!-- JS Dependencies -->
    <script>
        window.hbhLocations = <?php echo $allLocationsJson; ?>;
    </script>
    <script src="js/app.js"></script>
    <script>
        // Homepage Search Tab Handling
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                document.getElementById('search-category').value = tab.dataset.value;
            });
        });
    </script>

</body>
</html>
