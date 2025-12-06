<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
$userName = $_SESSION['user_name'] ?? 'User';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/HOUSE%20RENT/assets/css/style.css">
    <script src="/HOUSE%20RENT/assets/js/main.js" defer></script>
    <style>
        /* Header Styles */
        .site-header {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo-link {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            color: #4A6BFF;
            line-height: 1;
        }

        .logo-text span {
            color: #3a5bef;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #333;
            font-weight: 500;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #4A6BFF;
        }

        .nav-links a.active:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #4A6BFF;
        }

        .auth-buttons {
            display: flex;
            gap: 12px;
            margin-left: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .btn-outline {
            border: 2px solid #4A6BFF;
            color: #4A6BFF;
            background: transparent;
        }

        .btn-outline:hover {
            background: #4A6BFF;
            color: white;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: #4A6BFF;
            color: white;
            border: 2px solid #4A6BFF;
        }

        .btn-primary:hover {
            background: #3a5bef;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(74, 107, 255, 0.2);
        }

        .user-dropdown {
            position: relative;
            margin-left: 15px;
        }

        .user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f5f7ff;
            color: #4A6BFF;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-btn:hover {
            background: #eef1ff;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #4A6BFF;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            padding: 10px 0;
            margin-top: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .user-dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .dropdown-menu a:hover {
            background: #f8f9ff;
            color: #4A6BFF;
            padding-left: 25px;
        }

        .dropdown-menu i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background: #eee;
            margin: 8px 0;
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #333;
            cursor: pointer;
            padding: 5px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .nav-links {
                position: fixed;
                top: 0;
                right: -300px;
                width: 280px;
                height: 100vh;
                background: white;
                flex-direction: column;
                justify-content: flex-start;
                padding: 80px 30px 30px;
                box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
                transition: right 0.3s ease;
                z-index: 1000;
                margin: 0;
            }

            .nav-links.active {
                right: 0;
            }

            .mobile-menu-toggle {
                display: block;
                z-index: 1001;
            }

            .auth-buttons {
                flex-direction: column;
                width: 100%;
                margin: 20px 0 0;
                gap: 10px;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .user-dropdown {
                width: 100%;
                margin: 10px 0 0;
            }

            .dropdown-menu {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                display: none;
                width: 100%;
                margin-top: 10px;
            }

            .user-dropdown:hover .dropdown-menu {
                display: block;
            }
        }

        /* Main content padding to account for fixed header */
        .main-content {
            padding-top: 80px;
        }

        @media (max-width: 768px) {
            .main-content {
                padding-top: 70px;
            }
            
            .logo-text {
                font-size: 1.5rem;
            }
        }
    </style>
    <?php if (isset($additionalStyles)): ?>
        <style><?php echo $additionalStyles; ?></style>
    <?php endif; ?>
</head>
<body>
    <div class="mainContainer">
        <header class="site-header">
            <div class="header-container">
                <div class="logo">
                    <a href="/HOUSE%20RENT/" class="logo-link">
                        <svg class="logo-icon" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="8" fill="#4A6BFF"/>
                            <path d="M20 10L10 18V30H16V24H24V30H30V18L20 10Z" fill="white"/>
                            <path d="M16 24H24V30H16V24Z" fill="#3A5BEF"/>
                        </svg>
                        <span class="logo-text">Swapno<span>Nibash</span></span>
                    </a>
                </div>

                <button class="mobile-menu-toggle" aria-label="Toggle navigation" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>

                <nav class="nav-links">
                    <a href="/HOUSE%20RENT/" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                        Home
                    </a>
                    <a href="/HOUSE%20RENT/properties.php" class="<?php echo $currentPage === 'properties.php' ? 'active' : ''; ?>">
                        Properties
                    </a>
                    <a href="/HOUSE%20RENT/about.php" class="<?php echo $currentPage === 'about.php' ? 'active' : ''; ?>">
                        About Us
                    </a>
                    <a href="/HOUSE%20RENT/contact.php" class="<?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>">
                        Contact
                    </a>
                    
                    <?php if ($isLoggedIn): ?>
                        <a href="/HOUSE%20RENT/logout.php" class="btn btn-outline">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                        <div class="user-dropdown">
                            <button class="user-btn">
                                <div class="user-avatar">
                                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                                </div>
                                <span><?php echo htmlspecialchars($userName); ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a href="/HOUSE%20RENT/profile.php">
                                    <i class="fas fa-user"></i> My Profile
                                </a>
                                <a href="/HOUSE%20RENT/my-properties.php">
                                    <i class="fas fa-home"></i> My Properties
                                </a>
                                <a href="/HOUSE%20RENT/favorites.php">
                                    <i class="fas fa-heart"></i> Favorites
                                </a>
                                <?php if ($isAdmin): ?>
                                    <div class="dropdown-divider"></div>
                                    <a href="/HOUSE%20RENT/admin/dashboard.php">
                                        <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="/HOUSE%20RENT/login.php" class="btn btn-outline">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                            <a href="/HOUSE%20RENT/register.php" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i> Sign Up
                            </a>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>
        </header>
        
        <main class="main-content">