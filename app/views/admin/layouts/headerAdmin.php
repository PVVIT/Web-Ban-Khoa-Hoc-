<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/fonts/themify-icons.css">
    <style>
        .admin-header {
            background: #2d3436;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }

        .header-logo-icon {
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-logo-text {
            font-size: 18px;
            font-weight: 700;
            font-family: "Jost", sans-serif;
        }

        .hamburger-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
        }

        .header-search {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            padding: 8px 15px;
            gap: 10px;
        }

        .header-search i {
            color: rgba(255, 255, 255, 0.7);
        }

        .header-search input {
            background: transparent;
            border: none;
            color: white;
            outline: none;
            width: 200px;
        }

        .header-search input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            background: transparent;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            position: relative;
        }

        .header-icon:hover {
            color: #4facfe;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-user-name {
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        .header-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .header-dropdown-toggle {
            background: transparent;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .header-dropdown-toggle::after {
            display: none;
        }

        .header-user-role {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.75);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-dropdown-item {
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #444;
            font-size: 14px;
            text-decoration: none;
        }

        .header-dropdown-item:hover {
            text-decoration: none;
            background: #f8f9fa;
            color: #667eea;
        }

        .header-dropdown-item i {
            width: 18px;
            text-align: center;
        }

        .header-dropdown-item.logout {
            color: #ff4757;
            border-top: 1px solid #eee;
            margin-top: 5px;
        }

        .header-dropdown {
            position: relative;
        }

        .header-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            z-index: 1000;
            margin-top: 10px;
            padding: 8px 0;
            list-style: none;
        }

        .header-dropdown-menu.show {
            display: block;
        }
    </style>
</head>

<body>

    <header class="admin-header">
        <div class="header-left">
            <a href="/" class="header-logo">
                <img src="/assets/img/admin/LogoWeb.png" style="width: 150px; height: 70px;" alt="">
            </a>
            <button class="hamburger-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="header-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search...">
            </div>
        </div>
        <div class="header-right">
            <button class="header-icon">
                <i class="fas fa-bell"></i>
            </button>
            <button class="header-icon">
                <i class="fas fa-envelope"></i>
            </button>
            <div class="header-dropdown">
                <button class="header-dropdown-toggle" type="button" id="userDropdown">
                    <span style="display: flex; flex-direction: column; align-items: flex-end;">
                        <span class="header-user-name"><?php echo htmlspecialchars($_SESSION['user']['fullname'] ?? 'Admin'); ?></span>
                        <span class="header-user-role"><?php echo htmlspecialchars(($_SESSION['user']['role'] ?? 'admin') === 'admin' ? 'Quản trị viên' : ($_SESSION['user']['role'] ?? 'admin')); ?></span>
                    </span>
                    <div class="header-user-avatar"><?php echo strtoupper(substr($_SESSION['user']['fullname'] ?? 'A', 0, 1)); ?></div>
                    <i class="fas fa-chevron-down" style="font-size: 12px; opacity: 0.8;"></i>
                </button>
                <div class="header-dropdown-menu" id="userDropdownMenu">
                    <a class="header-dropdown-item" href="#"><i class="far fa-user"></i> My profile</a>
                    <a class="header-dropdown-item" href="#"><i class="far fa-envelope"></i> Messages</a>
                    <a class="header-dropdown-item" href="#"><i class="fas fa-cog"></i> Account settings</a>
                    <a class="header-dropdown-item logout" href="/auth/logout"><i class="fas fa-power-off"></i> Log Out</a>
                </div>
            </div>
        </div>
    </header>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }

        // Dropdown toggle
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownBtn = document.getElementById('userDropdown');
            const dropdownMenu = document.getElementById('userDropdownMenu');

            if (dropdownBtn && dropdownMenu) {
                dropdownBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('show');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        dropdownMenu.classList.remove('show');
                    }
                });
            }
        });
    </script>