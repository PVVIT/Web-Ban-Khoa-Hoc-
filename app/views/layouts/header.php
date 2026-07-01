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
                        <a href="/"><img src="/assets/img/logo.png" alt=""></a>
                    </div>
                </div><!--- END Col -->

                <div class="col-60 d-flex">
                    <nav id="main-menu">
                        <ul>
                            <li class="menu-item-has-children"><a href="/">Home</a>
                                <ul>
                                    <li><a href="/">Home 01</a></li>
                                </ul>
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
                    if (!empty($_SESSION['user'])) {
                        $userName = $_SESSION['user']['fullname'] ?? $_SESSION['user']['email'] ?? null;
                        $userRole = $_SESSION['user']['role'] ?? null;
                    }
                    ?>
                    <?php if ($userName): ?>
                        <span class="me-3 text-black">Xin chào, <?php echo htmlspecialchars($userName); ?></span>
                        <?php if (in_array($userRole, ['admin', 'teacher'])): ?>
                            <span style="margin-left: 100px;"><a href="/dashboard" class="badge bg-danger me-3" style="padding: 13px 23px;">Admin </a></span>
                        <?php endif; ?>
                        <a href="/auth/logout" class="btn btn-primary">Đăng xuất</a>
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