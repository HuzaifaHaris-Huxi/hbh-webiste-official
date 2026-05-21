<?php
/**
 * Shared Admin Sidebar and Header
 */
require_once 'includes/auth.php';
check_login();

$current_page = basename($_SERVER['PHP_SELF']);

// Fetch unread contact enquiries count
$unread_contacts = 0;
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0");
        $unread_contacts = (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        // Fail silently
    }
}
?>
<script>
    // Run immediately before paint to prevent layout flash (FOUC)
    (function() {
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    })();
</script>
<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2 class="logo-text">HBH<span>.</span></h2>
        <button id="sidebar-toggle" class="sidebar-toggle-btn" aria-label="Toggle Sidebar">
            <i class="fas fa-chevron-left" id="toggle-icon"></i>
        </button>
    </div>
    <ul class="nav-links">
        <li><a href="index" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
        <li><a href="manage-property" class="<?php echo $current_page == 'manage-property.php' ? 'active' : ''; ?>"><i class="fas fa-plus-circle"></i> <span>Add New</span></a></li>
        <li><a href="properties" class="<?php echo $current_page == 'properties.php' ? 'active' : ''; ?>"><i class="fas fa-building"></i> <span>Properties</span></a></li>
        <li><a href="blogs" class="<?php echo $current_page == 'blogs.php' || $current_page == 'manage-blog.php' ? 'active' : ''; ?>"><i class="fas fa-newspaper"></i> <span>Blogs</span></a></li>
        <li><a href="careers" class="<?php echo $current_page == 'careers.php' || $current_page == 'manage-career.php' ? 'active' : ''; ?>"><i class="fas fa-briefcase"></i> <span>Careers</span></a></li>
        <li><a href="staff" class="<?php echo $current_page == 'staff.php' || $current_page == 'manage-staff.php' ? 'active' : ''; ?>"><i class="fas fa-user-tie"></i> <span>Staff</span></a></li>
        <li><a href="faqs" class="<?php echo $current_page == 'faqs.php' || $current_page == 'manage-faq.php' ? 'active' : ''; ?>"><i class="fas fa-question-circle"></i> <span>FAQs</span></a></li>
        <li>
            <a href="contacts" class="<?php echo $current_page == 'contacts.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> 
                <span>Enquiries</span>
                <?php if ($unread_contacts > 0): ?>
                    <span class="sidebar-badge" style="background: #e74c3c; color: #fff; padding: 2px 7px; border-radius: 10px; font-size: 0.7rem; font-weight: 700; margin-left: auto; line-height: 1; display: inline-block;"><?php echo $unread_contacts; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li><a href="users" class="<?php echo $current_page == 'users.php' || $current_page == 'manage-user.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> <span>Users</span></a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>
</div>

<!-- Main Content Wrapper -->
<div class="main-content">
    <div class="header">
        <div class="welcome-msg">
            <h1><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
            <p><?php echo isset($page_subtitle) ? $page_subtitle : "Welcome back, " . htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>
        <div class="user-profile">
            <span>Admin</span>
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('sidebar-toggle');
    const toggleIcon = document.getElementById('toggle-icon');
    
    if (toggleBtn && toggleIcon) {
        // Function to update the icon & tooltips based on collapsed state
        function updateSidebarState() {
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            
            // Update toggle icon
            if (isCollapsed) {
                toggleIcon.className = 'fas fa-chevron-right';
            } else {
                toggleIcon.className = 'fas fa-chevron-left';
            }
            
            // Update tooltips for links
            const links = document.querySelectorAll('.nav-links li a, .logout-btn');
            links.forEach(link => {
                const textSpan = link.querySelector('span');
                if (textSpan) {
                    if (isCollapsed) {
                        link.setAttribute('title', textSpan.textContent.trim());
                    } else {
                        link.removeAttribute('title');
                    }
                }
            });
        }
        
        // Initial setup on page load
        updateSidebarState();
        
        // Click listener
        toggleBtn.addEventListener('click', function() {
            document.body.classList.toggle('sidebar-collapsed');
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebar-collapsed', isCollapsed);
            updateSidebarState();
        });
    }
});
</script>
