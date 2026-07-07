<style>
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 280px;
        height: 100vh;
        background: #2d3436;
        overflow-y: auto;
        padding: 30px 0;
        z-index: 999;
        transition: left 0.3s ease;
        margin-top: 70px;
    }

    .sidebar.show {
        left: 0;
    }

    .sidebar.hide {
        left: -280px;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 20px;
        margin-bottom: 40px;
        cursor: pointer;
        text-decoration: none;
        color: white;
    }

    .sidebar-logo:hover {
        color: #4facfe;
    }

    .sidebar-logo-text {
        font-weight: 600;
        font-size: 16px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu-item {
        margin: 0;
        padding: 0;
    }

    .sidebar-menu-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 20px;
        color: #b2bec3;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .sidebar-menu-link:hover {
        color: white;
        background: rgba(79, 172, 254, 0.1);
        border-left-color: #4facfe;
    }

    .sidebar-menu-link.active {
        color: white;
        background: rgba(79, 172, 254, 0.2);
        border-left-color: #4facfe;
    }

    .sidebar-menu-link i {
        width: 20px;
        text-align: center;
    }

    .sidebar-menu-section {
        padding: 20px 0 10px 0;
        margin: 20px 0 0 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-menu-section-title {
        padding: 10px 20px;
        color: #636e72;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .main-content {
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 250px;
            left: -250px;
        }

        .sidebar.show {
            left: 0;
        }

        .main-content {
            margin-left: 0;
        }
    }
</style>

<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$currentPath = trim($currentPath, '/');
$currentSegment = explode('/', $currentPath)[0] ?? '';

$dashboardActive = $currentSegment === 'dashboard' ? 'active' : '';
$categoriesActive = $currentSegment === 'categories' ? 'active' : '';
$coursesActive = $currentSegment === 'courses' ? 'active' : '';
?>

<aside class="sidebar">
    <!-- Logo -->
    <a href="/" class="sidebar-logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="9" y1="9" x2="15" y2="9"></line>
            <line x1="9" y1="15" x2="15" y2="15"></line>
        </svg>
        <span class="sidebar-logo-text">Course Management</span>
    </a>

    <!-- Main Menu -->
    <ul class="sidebar-menu">
        <li class="sidebar-menu-item">
            <a href="/dashboard" class="sidebar-menu-link <?php echo $dashboardActive; ?>">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="/categories" class="sidebar-menu-link <?php echo $categoriesActive; ?>">
                <i class="fas fa-receipt"></i>
                <span>Categories</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="/courses" class="sidebar-menu-link <?php echo $coursesActive; ?>">
                <i class="fas fa-table"></i>
                <span>Courses</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="#" class="sidebar-menu-link">
                <i class="fas fa-cube"></i>
                <span>Virtual Reality</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="#" class="sidebar-menu-link">
                <i class="fas fa-redo"></i>
                <span>RTL</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="#" class="sidebar-menu-link">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
        </li>

        <!-- Account Pages Section -->
        <li class="sidebar-menu-section">
            <div class="sidebar-menu-section-title">Account Pages</div>
        </li>
        <li class="sidebar-menu-item">
            <a href="#" class="sidebar-menu-link">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="/auth/login" class="sidebar-menu-link">
                <i class="fas fa-sign-in-alt"></i>
                <span>Sign In</span>
            </a>
        </li>
        <li class="sidebar-menu-item">
            <a href="/auth/register" class="sidebar-menu-link">
                <i class="fas fa-user-plus"></i>
                <span>Sign Up</span>
            </a>
        </li>
    </ul>
</aside>

<div class="main-content">