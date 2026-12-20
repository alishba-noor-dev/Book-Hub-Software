<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Hub | Premium Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #f39c12;
            --light-bg: #f4f7f6;
            --admin-red: #e74c3c;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--light-bg); color: #2c3e50; }
        
        .navbar { 
            background: rgba(255, 255, 255, 0.9) !important; 
            backdrop-filter: blur(10px);
            padding: 18px 0; 
            box-shadow: 0 4px 30px rgba(0,0,0,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }
        .navbar-brand { font-weight: 800; font-size: 1.6rem; letter-spacing: -1px; color: var(--primary-color) !important; }
        .navbar-brand span { color: var(--accent-color); }
        
        .nav-link { 
            color: #555 !important; 
            font-weight: 600; 
            margin: 0 12px; 
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .nav-link:hover { color: var(--accent-color) !important; transform: translateY(-2px); }
        
        .cart-icon-wrapper { position: relative; display: inline-block; }
        .cart-badge { 
            position: absolute; 
            top: -8px; 
            right: -10px; 
            background: var(--accent-color); 
            color: white; 
            font-size: 0.7rem; 
            padding: 2px 6px; 
            border-radius: 50%;
            font-weight: 800;
        }

        /* Common Style for Buttons */
        .btn-dash, .btn-admin-link { 
            color: white !important; 
            border-radius: 12px !important; 
            padding: 10px 24px !important;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-dash { background: var(--primary-color); }
        .btn-dash:hover { background: #000 !important; transform: scale(1.05); }

        /* Admin Panel Button Style (Same size as Dashboard) */
        .btn-admin-link { background: var(--admin-red); margin-right: 10px; }
        .btn-admin-link:hover { background: #c0392b !important; transform: scale(1.05); }

        .nav-search { background: #eee; border-radius: 10px; padding: 5px 15px; display: flex; align-items: center; margin-right: 20px; }
        .nav-search input { border: none; background: transparent; outline: none; padding-left: 10px; font-size: 0.9rem; width: 150px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa fa-book-open-reader me-2 text-warning"></i>BOOK<span>HUB</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="nav-search d-none d-lg-flex ms-4">
                    <i class="fa fa-search text-muted"></i>
                    <form action="index.php" method="GET">
                        <input type="text" name="search" placeholder="Search books...">
                    </form>
                </div>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="forum.php">Community</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    
                    <li class="nav-item me-3">
                        <a class="nav-link cart-icon-wrapper" href="cart.php">
                            <i class="fa-solid fa-cart-shopping fa-lg"></i> 
                            <span class="cart-badge">
                                <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                            </span>
                        </a>
                    </li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-bold" href="#" id="userDrop" data-bs-toggle="dropdown">
                                <i class="fa fa-user-circle me-1"></i> Account
                            </a>
                            <ul class="dropdown-menu border-0 shadow-sm">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="order_history.php">My Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </li>

                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item ms-lg-2">
                                <a class="btn-admin-link" href="admin_dashboard.php">Admin Panel</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item ms-lg-2">
                            <a class="btn-dash" href="dashboard.php">Dashboard</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn-dash" href="login.php">Sign In</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>