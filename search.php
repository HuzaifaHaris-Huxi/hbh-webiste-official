<?php
/**
 * HBH Properties - Search Page
 */
require_once 'admin-hbh/includes/config.php';

// 1. Build Query for Filters
$where = ["status = 'Active'"];
$params = [];

if (!empty($_GET['category']) && $_GET['category'] !== 'all') {
    $where[] = "category = ?";
    $params[] = $_GET['category'] == 'off-plan' ? 'Buy' : ucfirst($_GET['category']);
    if ($_GET['category'] == 'off-plan') {
        $where[] = "property_status = 'Off-Plan'";
    }
}

if (!empty($_GET['type']) && $_GET['type'] !== 'all' && $_GET['type'] !== 'any') {
    $where[] = "type LIKE ?";
    $params[] = '%"' . $_GET['type'] . '"%';
}

if (!empty($_GET['bedrooms']) && $_GET['bedrooms'] !== 'any') {
    $where[] = "bedrooms = ?";
    $params[] = $_GET['bedrooms'];
}

if (!empty($_GET['bathrooms']) && $_GET['bathrooms'] !== 'any') {
    $where[] = "bathrooms = ?";
    $params[] = $_GET['bathrooms'];
}

if (!empty($_GET['minPrice'])) {
    $where[] = "price >= ?";
    $params[] = $_GET['minPrice'];
}
if (!empty($_GET['maxPrice'])) {
    $where[] = "price <= ?";
    $params[] = $_GET['maxPrice'];
}

if (!empty($_GET['minSize'])) {
    $where[] = "area >= ?";
    $params[] = $_GET['minSize'];
}
if (!empty($_GET['maxSize'])) {
    $where[] = "area <= ?";
    $params[] = $_GET['maxSize'];
}

if (!empty($_GET['status']) && $_GET['status'] !== 'any') {
    $where[] = "property_status = ?";
    $params[] = ucfirst($_GET['status']);
}

if (!empty($_GET['q'])) {
    $qArray = explode(',', $_GET['q']);
    $qConditions = [];
    foreach($qArray as $qItem) {
        $qItem = trim($qItem);
        if($qItem) {
            $qConditions[] = "(name LIKE ? OR building_name LIKE ? OR address LIKE ? OR developer LIKE ? OR ref_no LIKE ?)";
            $params[] = "%$qItem%";
            $params[] = "%$qItem%";
            $params[] = "%$qItem%";
            $params[] = "%$qItem%";
            $params[] = "%$qItem%";
        }
    }
    if(!empty($qConditions)) {
        $where[] = "(" . implode(" OR ", $qConditions) . ")";
    }
}

$whereSql = implode(" AND ", $where);
$orderBy = "created_at DESC";
if (!empty($_GET['sort'])) {
    switch($_GET['sort']) {
        case 'price_low': $orderBy = "price ASC"; break;
        case 'price_high': $orderBy = "price DESC"; break;
        case 'size_small': $orderBy = "area ASC"; break;
        case 'size_large': $orderBy = "area DESC"; break;
    }
}

// --- Pagination Logic ---
$limit = 6;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE $whereSql");
$countStmt->execute($params);
$totalResults = $countStmt->fetchColumn();
$totalPages = ceil($totalResults / $limit);

$stmt = $pdo->prepare("SELECT p.*, 
    (SELECT file_path FROM property_media WHERE property_id = p.id AND media_type = 'image' LIMIT 1) as main_image,
    (SELECT GROUP_CONCAT(file_path) FROM property_media WHERE property_id = p.id AND media_type = 'image') as all_images
FROM properties p WHERE $whereSql ORDER BY $orderBy LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$properties = $stmt->fetchAll();

// 2. Fetch distinct types from database for filter pills
$stmtAll = $pdo->query("SELECT type FROM properties");
$allTypesRaw = $stmtAll->fetchAll(PDO::FETCH_COLUMN);
$uniqueTypes = [];
foreach ($allTypesRaw as $json) {
    $arr = json_decode($json, true);
    if (is_array($arr)) {
        foreach ($arr as $t) $uniqueTypes[strtolower($t)] = $t;
    } else if ($json) {
        $uniqueTypes[strtolower($json)] = $json;
    }
}

$standardTypes = [
    'apartment' => 'Apartments',
    'villa' => 'Villas',
    'townhouse' => 'Townhouses',
    'penthouse' => 'Penthouses',
    'office' => 'Offices',
    'shop' => 'Shops'
];
$finalTypes = array_merge($standardTypes, $uniqueTypes);

// 3. Fetch distinct beds/baths
$finalBeds = ['Studio' => 'Studio','1' => '1 Bed','2' => '2 Beds','3' => '3 Beds','4' => '4 Beds','5' => '5 Beds','6' => '6 Beds','7' => '7 Beds','7+' => '7+ Beds'];
$finalBaths = ['1' => '1 Bath','2' => '2 Baths','3' => '3 Baths','4' => '4 Baths','5' => '5 Baths','6' => '6 Baths','7' => '7 Baths','7+' => '7+ Baths'];

// 4. Fetch distinct locations for autocomplete
$stmtLoc = $pdo->query("SELECT DISTINCT building_name FROM properties WHERE building_name IS NOT NULL AND building_name != '' ORDER BY building_name ASC");
$allLocations = $stmtLoc->fetchAll(PDO::FETCH_COLUMN);
$allLocationsJson = json_encode($allLocations);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="/hbh-website/Website/">
    <title>Search Properties | HBH Real Estate Dubai</title>

    <!-- Meta Tags -->
    <meta name="description"
        content="Search for luxury properties in Dubai. Filter by category, type, price, and more.">

    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="css/main.css?v=3.6">
</head>

<body class="search-page">

    <!-- Top Bar: fixed at very top of viewport -->
    <div class="top-bar" style="position:fixed;top:0;left:0;width:100%;z-index:1100;background:#ffffff;color:#26272a;border-bottom:1px solid #eeeeee;">
        <div class="address-info">
            <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg> Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE
            <span style="margin: 0 15px; opacity: 0.3;">|</span>
            <a href="tel:+971501366070" style="color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg> +971 50 1366 070
            </a>
        </div>
    </div> 

    <!-- Navbar: fixed below the top-bar -->
    <header>
        <nav class="nav-container">
            <a href="./" class="logo">
                <img src="assets/Logos.png" alt="HBH Logo" style="height: 45px;">
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="./">Home</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Buy <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 0.7rem; height: 0.7rem; margin-left: 5px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=buy&type=apartment">Apartment</a>
                        <a href="search?category=buy&type=villas">Villas</a>
                        <a href="search?category=buy&type=townhouse">Town House</a>
                        <a href="search?category=buy&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Rent <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 0.7rem; height: 0.7rem; margin-left: 5px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=rent&type=apartment">Apartment</a>
                        <a href="search?category=rent&type=villas">Villas</a>
                        <a href="search?category=rent&type=townhouse">Town House</a>
                        <a href="search?category=rent&type=all">Properties In Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">Project <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 0.7rem; height: 0.7rem; margin-left: 5px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></a>
                    <div class="dropdown-content">
                        <a href="search?category=off-plan">Off Plan Project in Dubai</a>
                    </div>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);">About Us <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 0.7rem; height: 0.7rem; margin-left: 5px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></a>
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
                <span></span><span></span><span></span>
            </div>
        </nav>
    </header>

    <!-- Header Spacer -->
    <div class="search-header-spacer"></div>

    <!-- Mobile Filter Trigger Bar (Visible only on mobile/tablet) -->
    <div class="mobile-filter-trigger-bar" id="mobileFilterTriggerBar">
        <div class="mobile-search-bar-container">
            <div class="mobile-search-input-wrapper">
                <svg class="icon-svg mobile-search-lens" viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: #888; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" id="mobileSearchInput" placeholder="Search area or building..." class="mobile-search-input" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="mobileLocationSuggestions">
                <button type="button" id="btnMobileClearSearch" class="mobile-clear-btn" style="display: none;" aria-label="Clear text">
                    <svg class="icon-svg" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: currentColor;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                </button>
                <div id="mobileLocationSuggestions" class="suggestions-dropdown" role="listbox"></div>
            </div>
            <button type="button" id="btnMobileSearchSubmit" class="mobile-search-submit-btn" aria-label="Search">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: currentColor;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            </button>
            <button type="button" class="mobile-filter-btn" id="btnMobileFilterToggle" aria-label="Filters">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: currentColor;"><path d="M3 17v2h6v-2H3zm0-12v2h10V5H3zm10 16v-2h8v-2h-8v-2h-2v6h2zM7 9v2H3v2h4v2h2V9H7zm14 4v-2H11v2h10zm-6-4h2V7h4V5h-4V3h-2v6z"/></svg>
                <span>Filter</span>
            </button>
        </div>
        <div id="mobileSelectedLocationsContainer" class="selected-locations-container" style="margin-top: 8px; display: none;"></div>
    </div>

    <!-- Search Filter Bar -->
    <div class="search-filter-bar" id="stickyFilterBar">
        <div class="filter-drawer-header">
            <h3>Filters</h3>
            <button type="button" class="btn-close-filter-drawer" id="btnCloseFilterDrawer" aria-label="Close filters">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: currentColor;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <div class="container-fluid" style="max-width: 1600px; padding: 0 30px;">
            <div class="search-filter-row">
                
                <div class="location-search-wrapper" id="locationSearchWrapper">
                    <div id="selectedLocationsContainer" class="selected-locations-container"></div>
                    <input type="text" id="mainSearchInput" placeholder="Search and select area" class="location-input" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="locationSuggestions">
                    <button type="button" id="btnAddLocation" class="btn-add-location" aria-label="Add another location">
                        <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor;"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    </button>
                    <div id="locationSuggestions" class="suggestions-dropdown" role="listbox"></div>
                </div>

                <div class="filter-controls">
                    <!-- Buy / Rent Toggle -->
                    <div class="buy-rent-toggle">
                        <button class="toggle-btn active" data-value="buy">Buy</button>
                        <button class="toggle-btn" data-value="rent">Rent</button>
                    </div>

                    <!-- Type Dropdown (Pills) -->
                    <div class="custom-select-wrapper" data-filter="type">
                        <div class="select-trigger"><span>Type</span> <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></div>
                        <div class="select-options pill-dropdown-content types-dropdown-content">
                            <div class="pill-group-title">Property type</div>
                            <div class="pill-grid">
                                <button class="pill-btn active" data-value="any">Any</button>
                                <?php foreach($finalTypes as $pkey => $plabel): ?>
                                    <button class="pill-btn" data-value="<?php echo htmlspecialchars($pkey); ?>"><?php echo htmlspecialchars($plabel); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Beds & Baths Dropdown (Pills) -->
                    <div class="custom-select-wrapper" data-filter="beds">
                        <div class="select-trigger"><span>Beds & Baths</span> <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></div>
                        <div class="select-options pill-dropdown-content more-dropdown-content beds-baths-dropdown-content">
                            <!-- Bedrooms -->
                            <div class="pill-group-title">Bedrooms</div>
                            <div class="pill-grid mb-4">
                                <button class="pill-btn active" data-value="any">Any</button>
                                <?php foreach($finalBeds as $bkey => $blabel): ?>
                                    <button class="pill-btn" data-value="<?php echo htmlspecialchars($bkey); ?>"><?php echo htmlspecialchars($blabel); ?></button>
                                <?php endforeach; ?>
                            </div>

                            <div style="margin-top: 25px;"></div>

                            <!-- Bathrooms -->
                            <div class="pill-group-title">Bathrooms</div>
                            <div class="pill-grid">
                                <button class="pill-btn bath-btn active" data-value="any">Any</button>
                                <?php foreach($finalBaths as $bkey => $blabel): ?>
                                    <button class="pill-btn bath-btn" data-value="<?php echo htmlspecialchars($bkey); ?>"><?php echo htmlspecialchars($blabel); ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price Dropdown -->
                    <div class="custom-select-wrapper" data-filter="price">
                        <div class="select-trigger"><span>Price</span> <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></div>
                        <div class="select-options price-options">
                            <div class="price-inputs">
                                <input type="number" placeholder="Min" id="minPrice">
                                <input type="number" placeholder="Max" id="maxPrice">
                            </div>
                            <button class="btn-apply-price">Apply</button>
                        </div>
                    </div>

                    <!-- Status Dropdown (Pills) -->
                    <div class="custom-select-wrapper" data-filter="status" id="statusFilterWrapper">
                        <div class="select-trigger"><span>Status</span> <svg class="icon-svg dropdown-chevron" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg></div>
                        <div class="select-options pill-dropdown-content">
                            <div class="pill-group-title">Status</div>
                            <div class="pill-grid">
                                <button class="pill-btn active" data-value="any">Any</button>
                                <button class="pill-btn" data-value="ready">Ready</button>
                                <button class="pill-btn" data-value="off-plan">Off-plan</button>
                            </div>
                        </div>
                    </div>

                    <!-- More Dropdown (Size) -->
                    <div class="custom-select-wrapper" data-filter="more">
                        <div class="select-trigger"><span><svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 6px; display: inline-block; vertical-align: middle;"><path d="M3 17v2h6v-2H3zm0-12v2h10V5H3zm10 16v-2h8v-2h-8v-2h-2v6h2zM7 9v2H3v2h4v2h2V9H7zm14 4v-2H11v2h10zm-6-4h2V7h4V5h-4V3h-2v6z"/></svg> More</span></div>
                        <div class="select-options pill-dropdown-content more-size-dropdown-content">
                            
                            <!-- Size -->
                            <div class="pill-group-title">Size (sqft)</div>
                            <div class="size-inputs">
                                <div class="size-input-wrapper">
                                    <label>Min</label>
                                    <input type="number" id="minSize" placeholder="Any">
                                </div>
                                <div class="size-input-wrapper">
                                    <label>Max</label>
                                    <input type="number" id="maxSize" placeholder="Any">
                                </div>
                            </div>
                            
                        </div>
                    </div>

                    <!-- Search Button -->
                    <button class="search-submit-btn-rect search-icon-btn">
                        <svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    </button>

                    <!-- Clear Filter Button -->
                    <button type="button" class="btn-clear-all-filters" id="btnClearFilters">
                        <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 6px; display: inline-block; vertical-align: middle;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg> Clear Filters
                    </button>
                </div>
            </div>
        </div>
        <div class="filter-drawer-footer">
            <button type="button" class="btn-drawer-clear" id="btnDrawerClearMobile">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 6px; display: inline-block; vertical-align: middle;"><path d="M12.5 8c-2.65 0-5.05.99-6.9 2.6L2 7v9h9l-3.62-3.62c1.39-1.16 3.16-1.88 5.12-1.88 3.54 0 6.55 2.31 7.6 5.5l2.37-.78C21.08 11.03 17.15 8 12.5 8z"/></svg> Clear All
            </button>
            <button type="button" class="btn-drawer-apply" id="btnDrawerApplyMobile">
                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 6px; display: inline-block; vertical-align: middle;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg> Apply
            </button>
        </div>
    </div>

    <!-- Filter Overlay backdrop -->
    <div class="filter-overlay" id="filterOverlay"></div>

    <!-- Results Section -->
    <section class="results-section">
        <div class="container">
            <!-- Filter Badges Container -->
            <div id="selectedFilters"></div>

            <!-- Results Header / Summary Bar -->
            <div class="results-header-bar">
                <div class="results-breadcrumb">
                    <svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: var(--primary); display: inline-block; vertical-align: middle; margin-right: 4px;"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                    <span class="chevron" style="margin: 0 10px; color: #bbb;">›</span>
                    <span id="resultsSummaryText">Properties for sale in Dubai</span>
                </div>
                <div class="results-sort-container">
                    <span style="color: #666; font-size: 0.9rem;">Sort by</span>
                    <select id="sortResultsSelect" class="sort-select">
                        <option value="newest">Newest</option>
                        <option value="price_low">Price (Low)</option>
                        <option value="price_high">Price (High)</option>
                        <option value="size_small">Size (Small)</option>
                        <option value="size_large">Size (Large)</option>
                        <option value="price_sqft_low">Price Sqft (Low)</option>
                        <option value="price_sqft_high">Price Sqft (High)</option>
                    </select>
                </div>
            </div>

            <!-- Skeleton Loading Grid -->
            <div id="skeletonGrid" class="skeleton-grid">
                <?php for($i=0; $i<4; $i++): ?>
                <div class="skeleton-card">
                    <div class="skeleton-img skeleton-item"></div>
                    <div class="skeleton-content">
                        <div class="skeleton-item skeleton-title"></div>
                        <div class="skeleton-item skeleton-text"></div>
                        <div class="skeleton-specs">
                            <div class="skeleton-item skeleton-spec"></div>
                            <div class="skeleton-item skeleton-spec"></div>
                            <div class="skeleton-item skeleton-spec"></div>
                        </div>
                        <div class="skeleton-item skeleton-text-sm"></div>
                        <div class="skeleton-btns">
                            <div class="skeleton-item skeleton-btn"></div>
                            <div class="skeleton-item skeleton-btn"></div>
                            <div class="skeleton-item skeleton-btn" style="flex: 1;"></div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>

            <div class="property-grid" id="mainPropertyGrid" style="display: none;">
                <?php if (empty($properties)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 50px; background: #f9f9f9; border-radius: 15px;">
                        <svg class="icon-svg" viewBox="0 0 24 24" style="width: 3rem; height: 3rem; fill: #ddd; margin-bottom: 20px; display: inline-block; vertical-align: middle;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                        <h3>No properties found</h3>
                        <p>Try adjusting your filters or searching in a different area.</p>
                        <a href="search.php" class="btn-detail" style="display: inline-block; margin-top: 20px;">Reset All Filters</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($properties as $p): ?>
                        <?php 
                        $p_types = json_decode($p['type'], true);
                        $type_display = is_array($p_types) ? implode(', ', $p_types) : $p['type'];
                        $detail_url = "properties-details/" . $p['slug'];
                        ?>
                        <div class="property-card horizontal">
                            <div class="card-image-container">
                                <div class="image-slider">
                                    <?php 
                                    $images = !empty($p['all_images']) ? explode(',', $p['all_images']) : ($p['main_image'] ? [$p['main_image']] : ['placeholder.png']);
                                    foreach($images as $img): 
                                    ?>
                                    <a href="<?php echo $detail_url; ?>" class="slider-item">
                                        <img src="admin-hbh/uploads/<?php echo $img; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <div class="slider-nav">
                                    <div class="nav-btn prev"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 1rem; height: 1rem; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg></div>
                                    <div class="nav-btn next"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 1rem; height: 1rem; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg></div>
                                </div>
                            </div>
                            <div class="card-details">
                                <div class="listing-time">
                                    <?php 
                                    $created = new DateTime($p['created_at']);
                                    $now = new DateTime();
                                    $diff = $now->diff($created);
                                    if ($diff->d == 0) echo 'Listed Today';
                                    else if ($diff->d == 1) echo 'Listed Yesterday';
                                    else echo 'Listed ' . $diff->d . ' days ago';
                                    ?>
                                </div>
                                <a href="<?php echo $detail_url; ?>" class="card-link-wrapper" style="text-decoration: none; color: inherit; display: block;">
                                    <h2 class="property-price-yearly">
                                        <span class="currency">AED</span> <?php echo number_format($p['price']); ?> 
                                        <?php if($p['category'] == 'Rent'): ?><span class="period">yearly</span><?php endif; ?>
                                    </h2>
                                    <div class="property-tagline"><?php echo htmlspecialchars($p['name']); ?></div>
                                </a>
                                <div class="property-specs">
                                    <div class="spec-item"><svg class="icon-svg icon-bed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M32 32c17.7 0 32 14.3 32 32V288H576V64c0-17.7 14.3-32 32-32s32 14.3 32 32V448c0 17.7-14.3 32-32 32s-32-14.3-32-32V416H64v32c0 17.7-14.3 32-32 32s-32-14.3-32-32V64C0 46.3 14.3 32 32 32zM96 160c0-17.7 14.3-32 32-32H288c17.7 0 32 14.3 32 32v96H96V160zM400 288V192c0-35.3 28.7-64 64-64H576v160H400z"/></svg> <?php echo htmlspecialchars($p['bedrooms']); ?></div>
                                    <div class="spec-item"><svg class="icon-svg icon-bath" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M21 10H7V7.113c0-.997.678-1.923 1.661-2.085A2.003 2.003 0 0 1 11 7h2a4.003 4.003 0 0 0-4.398-3.98C6.523 3.222 5 5.089 5 7.178V10H3a1 1 0 0 0-1 1v2c0 2.606 1.674 4.823 4 5.65V22h2v-3h8v3h2v-3.35c2.326-.827 4-3.044 4-5.65v-2a1 1 0 0 0-1-1z"/></svg> <?php echo htmlspecialchars($p['bathrooms']); ?></div>
                                    <div class="spec-item"><svg class="icon-svg icon-ruler-combined" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14zm9-13h6v6h-2V8h-4V6zm-6 6h2v4h4v2H6v-6z"/></svg> <?php echo htmlspecialchars($p['area']); ?> sqft</div>
                                    <div class="spec-item"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> <?php echo htmlspecialchars($type_display); ?></div>
                                </div>
                                <div class="property-full-address"><?php echo htmlspecialchars($p['building_name'] . ', ' . $p['address']); ?></div>
                                <div class="card-footer">
                                    <div class="footer-actions">
                                        <a href="https://wa.me/971501366070" class="btn-contact btn-theme-wa"><svg class="icon-svg" viewBox="0 0 448 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg> WhatsApp</a>
                                        <button class="btn-contact btn-theme-email open-enquiry-btn" data-name="<?php echo htmlspecialchars($p['name']); ?>"><svg class="icon-svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg> Message</button>
                                        <a href="<?php echo $detail_url; ?>" class="btn-action btn-detail">
                                            Detail View <svg class="icon-svg" viewBox="0 0 448 512" style="width: 14px; height: 14px; fill: currentColor; margin-left: 5px; display: inline-block; vertical-align: middle;"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="pagination">
                <?php 
                $queryData = $_GET;
                for ($i = 1; $i <= $totalPages; $i++): 
                    $queryData['page'] = $i;
                    $link = 'search?' . http_build_query($queryData);
                ?>
                    <a href="<?php echo $link; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): 
                    $queryData['page'] = $page + 1;
                ?>
                    <a href="<?php echo 'search?' . http_build_query($queryData); ?>" class="next-page">
                        Next <svg class="icon-svg" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor; margin-left: 5px; display: inline-block; vertical-align: middle;"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </a>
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
                <p class="cta-subtitle">Explore a curated selection of properties that align with your vision and goals.
                </p>
                <div class="cta-actions">
                    <a href="/contact-us" class="btn-cta-main">
                        <span>Get Started</span>
                        <svg class="icon-svg" viewBox="0 0 448 512" style="width: 14px; height: 14px; fill: currentColor; margin-left: 5px; display: inline-block; vertical-align: middle;"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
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
                    <p class="footer-about">HBH Real Estate is Dubai's premier luxury property agency, specializing in
                        bespoke residential and investment opportunities across the UAE's most prestigious locations.
                    </p>
                    <div class="footer-social">
                        <a href="#"><svg class="icon-svg icon-facebook" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" style="width: 16px; height: 16px; fill: currentColor;"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-instagram" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 16px; height: 16px; fill: currentColor;"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7s74.7 33.5 74.7 74.7s-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8s26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9s-58-34.5-93.9-36.2c-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.5 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2s34.5-58 36.2-93.9c2.1-37 2.1-147.8 0-184.8zM402.4 344c-7.8 19.5-22.6 34.3-42.1 42.1-30.7 12.2-103.7 9.4-138.3 9.4s-107.6 2.8-138.3-9.4c-19.5-7.8-34.3-22.6-42.1-42.1-12.2-30.7-9.4-103.7-9.4-138.3s-2.8-107.6 9.4-138.3c7.8-19.5 22.6-34.3 42.1-42.1 30.7-12.2 103.7-9.4 138.3-9.4s107.6-2.8 138.3 9.4c19.5 7.8 34.3 22.6 42.1 42.1 12.2 30.7 9.4 103.7 9.4 138.3s2.7 107.6-9.4 138.3z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-linkedin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 16px; height: 16px; fill: currentColor;"><path d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.5 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"/></svg></a>
                        <a href="#"><svg class="icon-svg icon-wa" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 16px; height: 16px; fill: currentColor;"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg></a>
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
                            <svg class="icon-svg" viewBox="0 0 384 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 256c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64z"/></svg>
                            <span>Office No. M1-08-24, Crystal Tower, Business Bay, Dubai. UAE</span>
                        </li>
                        <li>
                            <svg class="icon-svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L191.3 160c13.7-11.1 18.5-29.9 11.6-46.3l-40-96z"/></svg>
                            <span>+971 50 136 6070</span>
                        </li>
                        <li>
                            <svg class="icon-svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
                            <span>info@hbhproperties.ae</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 HBH Real Estate. All Rights Reserved. <span class="divider">|</span> Designed for
                    Excellence.</p>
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
                <svg class="icon-svg" viewBox="0 0 448 512" style="width: 26px; height: 26px; fill: #fff; display: inline-block; vertical-align: middle;"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
            </div>
            <span>WhatsApp</span>
        </a>
    </div>

    <!-- Enquiry Modal -->
    <div class="enquiry-modal-overlay" id="enquiryModal">
        <div class="enquiry-modal">
            <div class="enquiry-modal-header">
                <h3>Send an Enquiry</h3>
                <button class="enquiry-modal-close" id="closeEnquiryModal"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 20px; height: 20px; fill: currentColor;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg></button>
            </div>
            <div class="enquiry-modal-body">
                <p class="enquiry-property-name" id="modalPropertyName">Property Name</p>
                <form class="enquiry-form" id="enquiryForm">
                    <input type="hidden" id="modalPropertyInput" name="property_name" value="">
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor;"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg></span>
                        <input type="text" name="name" placeholder="Your Full Name" required>
                    </div>
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor;"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg></span>
                        <input type="tel" name="phone" placeholder="+971 50 123 4567">
                    </div>
                    <div class="enquiry-field">
                        <span class="enquiry-field-icon"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: currentColor;"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></span>
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="enquiry-field enquiry-field-textarea">
                        <textarea name="message" placeholder="Your message or note..." rows="4" required></textarea>
                    </div>
                    <div class="enquiry-form-actions">
                        <button type="button" class="enquiry-btn-close" id="closeEnquiryModal2"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/></svg> Close</button>
                        <button type="submit" class="enquiry-btn-send"><svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg> SEND ENQUIRY</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS Dependencies -->
    <script>
        window.hbhLocations = <?php echo $allLocationsJson; ?>;
    </script>
    <script src="js/app.js?v=<?php echo filemtime('js/app.js'); ?>"></script>
</body>

</html>