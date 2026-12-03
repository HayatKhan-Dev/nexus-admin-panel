
<?php

    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }

    include "config/db.php";


    // TOTAL USERS
    $totalUsersResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");

    if (!$totalUsersResult) {
        error_log("Total users query failed: " . mysqli_error($conn));
    }

    $totalUsersData = $totalUsersResult ? mysqli_fetch_assoc($totalUsersResult) : null;
    $totalUsers = (int) ($totalUsersData['total'] ?? 0);


    // TOTAL PRODUCTS
    $totalProductsResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");

    if (!$totalProductsResult) {
        error_log("Total products query failed: " . mysqli_error($conn));
    }

    $totalProductsData = $totalProductsResult ? mysqli_fetch_assoc($totalProductsResult) : null;
    $totalProducts = (int) ($totalProductsData['total'] ?? 0);


    // ACTIVE PRODUCTS
    $activeProductsResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE status = 'active'");

    if (!$activeProductsResult) {
        error_log("Active products query failed: " . mysqli_error($conn));
    }

    $activeProductsData = $activeProductsResult ? mysqli_fetch_assoc($activeProductsResult) : null;
    $activeProducts = (int) ($activeProductsData['total'] ?? 0);


    // LOW STOCK PRODUCTS
    $lowStockResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE stock <= 5");

    if (!$lowStockResult) {
        error_log("Low stock query failed: " . mysqli_error($conn));
    }

    $lowStockData = $lowStockResult ? mysqli_fetch_assoc($lowStockResult) : null;
    $lowStockProducts = (int) ($lowStockData['total'] ?? 0);


    // RECENT PRODUCTS
    $productsQuery = "SELECT id, name, price, stock, status, image
                      FROM products
                      ORDER BY created_at DESC
                      LIMIT 5";

    $productsResult = mysqli_query($conn, $productsQuery);

    if (!$productsResult) {
        error_log("Recent products query failed: " . mysqli_error($conn));
    }

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Admin | Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

    <div class="app-shell">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <a href="index.php" class="brand">
                <div class="brand-logo">
                    <i class="fa-solid fa-cubes"></i>
                </div>

                <div class="brand-text">
                    <h2>NEXUS<span>.</span></h2>
                    <p>ADMIN CONTROL</p>
                </div>
            </a>

            <div class="sidebar-section">
                <p class="sidebar-label">WORKSPACE</p>

                <nav class="sidebar-nav">

                    <a href="index.php" class="nav-link active">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                        <i class="fa-solid fa-chevron-right arrow"></i>
                    </a>

                    <a href="users.php" class="nav-link">
                        <i class="fa-solid fa-users"></i>
                        <span>Users</span>
                    </a>

                    <a href="products/" class="nav-link">
                        <i class="fa-solid fa-box"></i>
                        <span>Products</span>
                    </a>

                </nav>
            </div>

            <div class="sidebar-bottom">

                <div class="system-card">
                    <div class="system-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <strong>System Status</strong>
                        <p><span class="status-dot"></span> All systems operational</p>
                    </div>
                </div>

                <a href="logout.php" class="logout-link">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>

            </div>

        </aside>


        <!-- MAIN AREA -->
        <div class="main-area">

            <!-- TOPBAR -->
            <header class="topbar">

                <div class="breadcrumb">
                    <span>Workspace</span>
                    <i class="fa-solid fa-chevron-right"></i>
                    <strong>Dashboard</strong>
                </div>

                <div class="topbar-right">

                    <div class="live-indicator">
                        <span></span>
                        LIVE OVERVIEW
                    </div>

                    <div class="profile">
                        <div class="profile-avatar">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>

                        <div class="profile-info">
                            <strong>
                                <?php echo htmlspecialchars($_SESSION['admin_username']) ?>
                            </strong>
                            <span>Administrator</span>
                        </div>

                    </div>

                </div>

            </header>


            <!-- DASHBOARD CONTENT -->
            <main class="dashboard">

                <!-- PAGE HEADING -->
                <section class="page-heading">

                    <div>
                        <p class="eyebrow">OVERVIEW / DASHBOARD</p>
                        <h1>Command <span>Center.</span></h1>
                        <p class="page-description">
                            Monitor your users, products and platform activity.
                        </p>
                    </div>

                    <a href="products/" class="primary-button">
                        <i class="fa-solid fa-arrow-right"></i>
                        Manage Products
                    </a>

                </section>


                <!-- WELCOME BANNER -->
                <section class="welcome-banner">

                    <div class="welcome-content">

                        <span class="welcome-tag">
                            <i class="fa-solid fa-sparkles"></i>
                            ADMIN WORKSPACE
                        </span>

                        <h2>
                            Welcome back,
                            <?php echo htmlspecialchars($_SESSION['admin_username']) ?>
                        </h2>

                        <p>
                            Here's what's happening across your platform.
                            Your control center is ready.
                        </p>

                    </div>

                    <div class="welcome-visual">
                        <div class="visual-circle circle-one"></div>
                        <div class="visual-circle circle-two"></div>

                        <i class="fa-solid fa-cubes-stacked"></i>

                        <span class="visual-caption">NEXUS SYSTEM</span>
                    </div>

                </section>


                <!-- STATISTICS -->
                <section class="stats-section">

                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">YOUR PLATFORM</p>
                            <h2>Quick Statistics</h2>
                        </div>

                        <span class="section-note">
                            <i class="fa-solid fa-chart-line"></i>
                            Platform overview
                        </span>
                    </div>


                    <div class="stats-grid">

                        <!-- TOTAL USERS -->
                        <article class="stat-card lime-card">

                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>

                                <span class="stat-label">USERS</span>
                            </div>

                            <h3>
                                <?php echo $totalUsers ?>
                            </h3>

                            <p>Total Registered Users</p>

                            <div class="stat-decoration"></div>

                        </article>


                        <!-- TOTAL PRODUCTS -->
                        <article class="stat-card blue-card">

                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>

                                <span class="stat-label">PRODUCTS</span>
                            </div>

                            <h3>
                                <?php echo $totalProducts ?>
                            </h3>

                            <p>Total Products Listed</p>

                            <div class="stat-decoration"></div>

                        </article>


                        <!-- ACTIVE PRODUCTS -->
                        <article class="stat-card purple-card">

                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>

                                <span class="stat-label">ACTIVE</span>
                            </div>

                            <h3>
                                <?php echo $activeProducts ?>
                            </h3>

                            <p>Currently Active Products</p>

                            <div class="stat-decoration"></div>

                        </article>


                        <!-- LOW STOCK -->
                        <article class="stat-card orange-card">

                            <div class="stat-top">
                                <div class="stat-icon">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>

                                <span class="stat-label">INVENTORY</span>
                            </div>

                            <h3>
                                <?php echo $lowStockProducts ?>
                            </h3>

                            <p>Products With Low Stock</p>

                            <div class="stat-decoration"></div>

                        </article>

                    </div>

                </section>


                <!-- PRODUCTS TABLE -->
                <section class="products-section">

                    <div class="section-heading">

                        <div>
                            <p class="eyebrow">INVENTORY MANAGEMENT</p>
                            <h2>Recent Products</h2>
                        </div>

                        <a href="products/" class="view-all">
                            View all products
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>

                    </div>


                    <div class="table-container">

                        <table class="products-table">

                            <thead>
                                <tr>
                                    <th>PRODUCT</th>
                                    <th>PRICE</th>
                                    <th>STOCK</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>


                            <tbody>

                                <?php if ($productsResult && mysqli_num_rows($productsResult) > 0): ?>

                                    <?php while ($product = mysqli_fetch_assoc($productsResult)): ?>

                                        <?php
                                        $productName = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');

                                        $productImage = trim($product['image'] ?? '');

                                        $productStatus = strtolower($product['status'] ?? 'inactive');

                                        $statusClass = ($productStatus === 'active')
                                            ? 'active-status'
                                            : 'low-status';
                                        ?>

                                        <tr>

                                            <!-- PRODUCT -->
                                            <td>
                                                <div class="product-cell">

                                                    <?php if ($productImage !== ''): ?>

                                                        <img src="<?= htmlspecialchars($productImage, ENT_QUOTES, 'UTF-8') ?>"
                                                            alt="<?= $productName ?>" class="product-thumb">

                                                    <?php else: ?>

                                                        <div class="product-image">
                                                            <i class="fa-solid fa-box"></i>
                                                        </div>

                                                    <?php endif; ?>

                                                    <div>
                                                        <strong><?= $productName ?></strong>
                                                        <span>Product #<?= (int) $product['id'] ?></span>
                                                    </div>

                                                </div>
                                            </td>


                                            <!-- PRICE -->
                                            <td class="price">
                                                Rs. <?= number_format((float) $product['price'], 2) ?>
                                            </td>


                                            <!-- STOCK -->
                                            <td>
                                                <?= (int) $product['stock'] ?> units
                                            </td>


                                            <!-- STATUS -->
                                            <td>
                                                <span class="status <?= $statusClass ?>">
                                                    <?= htmlspecialchars(ucfirst($productStatus), ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </td>


                                            <!-- ACTION -->
                                            <td>
                                                <a href="products/" class="table-action">
                                                    Manage
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </a>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php elseif ($productsResult): ?>

                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 30px;">
                                            No products found yet.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 30px;">
                                            Unable to load products right now.
                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>


                        </table>

                    </div>

                </section>


                <footer class="dashboard-footer">
                    <p>© 2026 Nexus Admin. Built for better management.</p>

                    <span>
                        <i class="fa-solid fa-circle"></i>
                        SYSTEM ONLINE
                    </span>
                </footer>

            </main>

        </div>

    </div>

</body>

</html>