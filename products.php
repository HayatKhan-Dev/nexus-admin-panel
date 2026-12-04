
<?php

session_start();

// ==========================================
// 1. ADMIN AUTHENTICATION
// ==========================================

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include "config/db.php";

$error = "";
$products = [];
$rows = 0;

$activeProducts = 0;
$lowStockProducts = 0;
$outOfStockProducts = 0;


// ==========================================
// 2. RETRIEVE PRODUCTS
// ==========================================

$sql = "SELECT id, name, description, price, stock, image, status, created_at
        FROM products
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {

    error_log("Products SELECT failed: " . mysqli_error($conn));
    $error = "Unable to retrieve products right now!";

} else {

    $rows = mysqli_num_rows($result);

    while ($row = mysqli_fetch_assoc($result)) {

        $products[] = $row;

        $status = strtolower(trim((string) ($row['status'] ?? '')));
        $stock = (int) ($row['stock'] ?? 0);

        if ($status === "active") {
            $activeProducts++;
        }

        if ($stock > 0 && $stock <= 5) {
            $lowStockProducts++;
        } elseif ($stock <= 0) {
            $outOfStockProducts++;
        }
    }

    mysqli_free_result($result);
}


// ==========================================
// 3. ADMIN INFORMATION
// ==========================================

$adminName = trim((string) ($_SESSION['admin_username'] ?? 'Admin'));

if ($adminName === "") {
    $adminName = "Admin";
}

$adminInitial = strtoupper(substr($adminName, 0, 1));

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Nexus Admin</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/products.css?v=1">

</head>

<body>

    <div class="dashboard-wrapper">

        <!-- ==================================
             SIDEBAR
        =================================== -->

        <aside class="sidebar">

            <a href="index.php" class="brand">

                <div class="brand-icon">
                    <i class="fa-solid fa-cubes-stacked"></i>
                </div>

                <div class="brand-text">
                    <h2>NEXUS<span>.</span></h2>
                    <p>ADMIN CONTROL</p>
                </div>

            </a>


            <div class="sidebar-section">
                <span class="section-label">MAIN MENU</span>

                <nav class="sidebar-nav">

                    <a href="index.php" class="nav-link">
                        <i class="fa-solid fa-grip"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="users.php" class="nav-link">
                        <i class="fa-solid fa-users"></i>
                        <span>Users</span>
                    </a>

                    <a href="products.php" class="nav-link active">
                        <i class="fa-solid fa-box"></i>
                        <span>Products</span>
                        <span class="active-indicator"></span>
                    </a>

                </nav>

            </div>


            <div class="sidebar-bottom">

                <div class="admin-profile">

                    <div class="profile-avatar">
                        <?php echo htmlspecialchars($adminInitial, ENT_QUOTES, 'UTF-8'); ?>
                    </div>

                    <div class="profile-info">
                        <h4>
                            <?php echo htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8'); ?>
                        </h4>
                        <span>Administrator</span>
                    </div>

                    <a href="logout.php" class="logout-icon" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </a>

                </div>

            </div>

        </aside>


        <!-- ==================================
             MAIN CONTENT
        =================================== -->

        <main class="main-content">


            <!-- TOPBAR -->

            <header class="topbar">

                <div class="breadcrumb">
                    <span>Pages</span>
                    <i class="fa-solid fa-chevron-right"></i>
                    <strong>Products</strong>
                </div>

                <div class="topbar-right">

                    <div class="system-status">
                        <span class="status-dot"></span>
                        System Operational
                    </div>

                    <div class="topbar-avatar">
                        <?php echo htmlspecialchars($adminInitial, ENT_QUOTES, 'UTF-8'); ?>
                    </div>

                </div>

            </header>


            <!-- PAGE CONTENT -->

            <section class="page-content">


                <!-- PAGE HEADING -->

                <div class="page-heading">

                    <div>
                        <span class="eyebrow">INVENTORY MANAGEMENT</span>

                        <h1>Products<span>.</span></h1>

                        <p>
                            Monitor your inventory, track stock levels,
                            and manage your product catalog.
                        </p>
                    </div>

                    <div class="page-date">
                        <i class="fa-regular fa-calendar"></i>
                        <span>
                            <?php echo date("F d, Y"); ?>
                        </span>
                    </div>

                </div>


                <!-- ERROR MESSAGE -->

                <?php if ($error !== ""): ?>

                    <div class="alert-box error-alert">
                        <i class="fa-solid fa-circle-exclamation"></i>

                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>

                <?php endif; ?>


                <!-- STATISTICS -->

                <div class="stats-grid">

                    <div class="stat-card">

                        <div class="stat-top">
                            <span>Total Products</span>

                            <div class="stat-icon purple">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>
                        </div>

                        <h2><?php echo number_format($rows); ?></h2>

                        <p>Registered products</p>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">
                            <span>Active Products</span>

                            <div class="stat-icon green">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>

                        <h2><?php echo number_format($activeProducts); ?></h2>

                        <p>Currently active</p>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">
                            <span>Low Stock</span>

                            <div class="stat-icon orange">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                        </div>

                        <h2><?php echo number_format($lowStockProducts); ?></h2>

                        <p>Five or fewer units</p>

                    </div>


                    <div class="stat-card">

                        <div class="stat-top">
                            <span>Out of Stock</span>

                            <div class="stat-icon red">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                        </div>

                        <h2><?php echo number_format($outOfStockProducts); ?></h2>

                        <p>No available inventory</p>

                    </div>

                </div>


                <!-- PRODUCTS TABLE PANEL -->

                <section class="products-panel">

                    <div class="panel-heading">

                        <div>
                            <h2>Product Inventory</h2>
                            <p>Browse and monitor your registered products.</p>
                        </div>

                        <span class="total-badge">
                            <?php echo number_format($rows); ?> Products
                        </span>

                    </div>


                    <!-- SEARCH AND FILTER -->

                    <?php if ($error === "" && $rows > 0): ?>

                        <div class="toolbar">

                            <div class="search-box">

                                <i class="fa-solid fa-magnifying-glass"></i>

                                <input
                                    type="search"
                                    id="productSearch"
                                    placeholder="Search products by name or ID..."
                                    autocomplete="off"
                                >

                            </div>


                            <div class="filter-box">

                                <i class="fa-solid fa-filter"></i>

                                <select id="statusFilter">

                                    <option value="all">All Statuses</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>

                                </select>

                            </div>

                        </div>

                    <?php endif; ?>


                    <!-- TABLE -->

                    <?php if ($error === ""): ?>

                        <?php if ($rows > 0): ?>

                            <div class="table-wrapper">

                                <table class="products-table">

                                    <thead>

                                        <tr>
                                            <th>PRODUCT</th>
                                            <th>PRICE</th>
                                            <th>STOCK</th>
                                            <th>STATUS</th>
                                            <th>DATE ADDED</th>
                                        </tr>

                                    </thead>


                                    <tbody id="productsTableBody">

                                        <?php foreach ($products as $product): ?>

                                            <?php

                                            $productId = (int) $product['id'];

                                            $productName = (string) $product['name'];

                                            $description = trim(
                                                (string) ($product['description'] ?? '')
                                            );

                                            $price = number_format(
                                                (float) ($product['price'] ?? 0),
                                                2
                                            );

                                            $stock = (int) ($product['stock'] ?? 0);

                                            $status = strtolower(
                                                trim((string) ($product['status'] ?? ''))
                                            );

                                            $statusLabel = $status !== ""
                                                ? ucfirst($status)
                                                : "Unknown";

                                            $statusClass = "neutral";

                                            if ($status === "active") {
                                                $statusClass = "active";
                                            } elseif ($status === "inactive") {
                                                $statusClass = "inactive";
                                            }

                                            if ($stock <= 0) {
                                                $stockClass = "out";
                                                $stockLabel = "Out of stock";
                                            } elseif ($stock <= 5) {
                                                $stockClass = "low";
                                                $stockLabel = "Low stock";
                                            } else {
                                                $stockClass = "available";
                                                $stockLabel = "In stock";
                                            }

                                            $imagePath = trim(
                                                (string) ($product['image'] ?? '')
                                            );

                                            $timestamp = !empty($product['created_at'])
                                                ? strtotime($product['created_at'])
                                                : false;

                                            $createdDate = $timestamp !== false
                                                ? date("M d, Y", $timestamp)
                                                : "—";

                                            $searchValue = $productName . " " . $productId;

                                            ?>


                                            <tr
                                                data-product-row
                                                data-search="<?php echo htmlspecialchars($searchValue, ENT_QUOTES, 'UTF-8'); ?>"
                                                data-status="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"
                                            >

                                                <!-- PRODUCT -->

                                                <td>

                                                    <div class="product-info">

                                                        <div class="product-image">

                                                            <?php if ($imagePath !== ""): ?>

                                                                <img
                                                                    src="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>"
                                                                    alt="<?php echo htmlspecialchars($productName, ENT_QUOTES, 'UTF-8'); ?>"
                                                                    loading="lazy"
                                                                    onerror="this.hidden=true; this.nextElementSibling.hidden=false;"
                                                                >

                                                                <div class="image-placeholder" hidden>
                                                                    <i class="fa-solid fa-box"></i>
                                                                </div>

                                                            <?php else: ?>

                                                                <div class="image-placeholder">
                                                                    <i class="fa-solid fa-box"></i>
                                                                </div>

                                                            <?php endif; ?>

                                                        </div>


                                                        <div class="product-details">

                                                            <h4>
                                                                <?php echo htmlspecialchars($productName, ENT_QUOTES, 'UTF-8'); ?>
                                                            </h4>

                                                            <span>
                                                                ID: #<?php echo $productId; ?>
                                                            </span>

                                                        </div>

                                                    </div>

                                                </td>


                                                <!-- PRICE -->

                                                <td>

                                                    <span class="product-price">
                                                        Rs. <?php echo $price; ?>
                                                    </span>

                                                </td>


                                                <!-- STOCK -->

                                                <td>

                                                    <div class="stock-info">

                                                        <strong>
                                                            <?php echo number_format($stock); ?>
                                                        </strong>

                                                        <span class="stock-badge <?php echo $stockClass; ?>">
                                                            <?php echo $stockLabel; ?>
                                                        </span>

                                                    </div>

                                                </td>


                                                <!-- STATUS -->

                                                <td>

                                                    <span class="status-badge <?php echo $statusClass; ?>">

                                                        <span class="status-dot"></span>

                                                        <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>

                                                    </span>

                                                </td>


                                                <!-- DATE -->

                                                <td>

                                                    <span class="date-text">
                                                        <?php echo $createdDate; ?>
                                                    </span>

                                                </td>

                                            </tr>


                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                            <div class="table-footer">
                                <span>
                                    Showing
                                    <strong id="visibleCount"><?php echo $rows; ?></strong>
                                    of
                                    <strong><?php echo $rows; ?></strong>
                                    products
                                </span>

                                <span class="footer-note">
                                    <i class="fa-solid fa-shield-halved"></i>
                                    Inventory overview
                                </span>
                            </div>
                            <div class="filter-empty" id="filterEmpty" hidden>
                                <div class="empty-icon">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </div>
                                <h3>No matching products</h3>
                                <p>Try changing your search or status filter.</p>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                                <h3>No products found</h3>
                                <p>
                                    Your product inventory is currently empty.
                                    Products will appear here once they are added to the database.
                                </p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>

                <footer class="page-footer">
                    <span>
                        © <?php echo date("Y"); ?> Nexus Admin.
                        All rights reserved.
                    </span>
                    <span>
                        Built with <i class="fa-solid fa-heart"></i> and PHP
                    </span>
                </footer>
            </section>
        </main>
    </div>

    <script>
        const productSearch = document.getElementById("productSearch");
        const statusFilter = document.getElementById("statusFilter");
        const productRows = document.querySelectorAll("[data-product-row]");
        const filterEmpty = document.getElementById("filterEmpty");
        const visibleCount = document.getElementById("visibleCount");

        function filterProducts() {
            const searchValue = productSearch.value.trim().toLowerCase();
            const selectedStatus = statusFilter.value;
            let visibleProducts = 0;

            productRows.forEach(row => {
                const productName = row.dataset.search.toLowerCase();
                const productStatus = row.dataset.status.toLowerCase();
                const matchesSearch = productName.includes(searchValue);
                const matchesStatus =
                    selectedStatus === "all" ||
                    productStatus === selectedStatus;
                const isVisible = matchesSearch && matchesStatus;
                row.hidden = !isVisible;
                if (isVisible) {
                    visibleProducts++;
                }
            });
            visibleCount.textContent = visibleProducts;
            filterEmpty.hidden = visibleProducts !== 0;
        }
        if (productSearch && statusFilter) {
            productSearch.addEventListener("input", filterProducts);
            statusFilter.addEventListener("change", filterProducts);
        }
    </script>
</body>
</html>
