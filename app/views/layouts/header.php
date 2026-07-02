<?php
if (!isset($title)) {
    $title = 'Ứng dụng';
}
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title); ?></title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/assets/bootstrap/css/bootstrap.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- Font Awesome cdn + google + mdb -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" />
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="/assets/fonts/themify-icons.css">
    <!--- owl carousel Css-->
    <link rel="stylesheet" href="/assets/owlcarousel/css/owl.carousel.css">
    <link rel="stylesheet" href="/assets/owlcarousel/css/owl.theme.css">
    <!--jquery-simple-mobilemenu Css-->
    <link rel="stylesheet" href="/assets/css/jquery-simple-mobilemenu.css">
    <!-- MAGNIFIC CSS -->
    <link rel="stylesheet" href="/assets/css/magnific-popup.css">
    <!-- animate CSS -->
    <link rel="stylesheet" href="/assets/css/animate.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <!-- START NAVBAR -->
    <div id="navigation" class="navbar-light bg-faded site-navigation navigation2">
        <div class="container-fluid">
            <div class="row">
                <div class="col-20 align-self-center">
                    <div class="site-logo">
                        <a href="/"><img src="/assets/img/admin/LogoWeb.png" style="width: 150px; height: 70px;" alt=""></a>
                    </div>
                </div><!--- END Col -->

                <div class="col-60 d-flex">
                    <nav id="main-menu">
                        <ul>
                            <li class="menu-item-has-children"><a href="/">Home</a>
                            </li>
                            <li><a href="/courses">Courses</a></li>
                            <li class="menu-item-has-children"><a href="#">Pages</a>
                                <ul>
                                    <li><a href="#">About</a></li>
                                </ul>
                            </li>
                            <li class="menu-item-has-children"><a href="#">Blog</a>
                                <ul>
                                </ul>
                            </li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </nav>
                </div><!--- END Col -->

                <div class="col-20 d-none d-xl-block text-end align-self-center">
                    <?php
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    $userName = null;
                    $userRole = null;
                    $userInitial = 'U';
                    if (!empty($_SESSION['user'])) {
                        $userName = $_SESSION['user']['fullname'] ?? $_SESSION['user']['email'] ?? null;
                        $userRole = $_SESSION['user']['role'] ?? null;
                        if ($userName) {
                            $userInitial = strtoupper(substr($userName, 0, 1));
                        }
                    }
                    ?>
                    <?php if ($userName): ?>
                        <div class="dropdown d-inline-block">
                            <button class="dropdown-toggle d-flex align-items-center gap-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background: #ffffffff; border: none; color: black; padding: 8px 16px; border-radius: 6px;">
                                <span><?php echo htmlspecialchars($userName); ?></span>
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 16px; font-weight: 600; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <?php echo $userInitial; ?>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown" style="min-width: 220px; border-radius: 8px; border: none;">
                                <li><a class="dropdown-item py-3 px-4" href="#" style="color: #333; font-size: 15px;"><i class="far fa-user me-3" style="width: 20px; text-align: center; color: #666;"></i>My profile</a></li>
                                <?php if (in_array($userRole, ['admin', 'teacher'])): ?>
                                    <li><a class="dropdown-item py-3 px-4" href="/dashboard" style="color: #333; font-size: 15px;"><i class="fas fa-tachometer-alt me-3" style="width: 20px; text-align: center; color: #666;"></i>Admin</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-3 px-4" href="#" style="color: #333; font-size: 15px;"><i class="fas fa-cog me-3" style="width: 20px; text-align: center; color: #666;"></i>Account settings</a></li>
                                <li>
                                    <hr class="dropdown-divider my-1">
                                </li>
                                <li><a class="dropdown-item py-3 px-4 text-danger" href="/auth/logout" style="font-size: 15px;"><i class="fas fa-power-off me-3" style="width: 20px; text-align: center;"></i>Log Out</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="/auth/login" class="header-btn">Sign In</a>
                        <a href="/auth/register" class="btn_one">Sign Up</a>
                    <?php endif; ?>
                </div><!--- END Col -->

                <ul class="mobile_menu">
                    <li><a href="/">Home</a>
                        <ul class="sub-menu">
                            <li><a href="/">Home 01</a></li>
                        </ul>
                    </li>
                    <li><a href="/courses">Courses</a></li>
                    <li><a href="#">Pages</a>
                        <ul class="sub-menu">
                        </ul>
                    </li>
                    <li><a href="#">Blog</a>
                        <ul class="sub-menu">
                        </ul>
                    </li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div><!--- END ROW -->
        </div><!--- END CONTAINER -->
    </div>
    <!-- END NAVBAR -->