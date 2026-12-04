<?php

session_start();

include "config/db.php";

$flashError = $_SESSION['flash_error'] ?? "";
unset($_SESSION['flash_error']);
$success = $_SESSION['flash_success'] ?? "";
unset($_SESSION['flash_success']);

$error = "";

$sql = "SELECT id, name, email, phone, status, created_at
        FROM users
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    error_log("Users query failed: " . mysqli_error($conn));
    $error = "Unable to load users right now. Please try again later.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Admin | Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/users.css">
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

                    <a href="index.php" class="nav-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="users.php" class="nav-link active">
                        <i class="fa-solid fa-users"></i>
                        <span>Users</span>
                        <i class="fa-solid fa-chevron-right arrow"></i>
                    </a>

                    <a href="products.php" class="nav-link">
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
                    <strong>Users</strong>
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


            <!-- USERS CONTENT -->
            <main class="dashboard">

                <!-- PAGE HEADING -->
                <section class="page-heading">

                    <div>
                        <p class="eyebrow">OVERVIEW / USERS</p>
                        <h1>People <span>Hub.</span></h1>
                        <p class="page-description">
                            Manage accounts, status and contact details across your platform.
                        </p>
                    </div>

                    <div class="heading-actions">
                        <button type="button" class="ghost-button">
                            <i class="fa-solid fa-file-export"></i>
                            Export
                        </button>

                        <!-- Add User lives on its own page: users/add.php (path is relative to this file in the project root) -->
                        <a href="users/add.php" class="primary-button">
                            <i class="fa-solid fa-user-plus"></i>
                            Add User
                        </a>
                    </div>

                </section>


                <!-- HERO STRIP -->
                <section class="users-hero">

                    <div class="users-hero-content">

                        <span class="welcome-tag">
                            <i class="fa-solid fa-sparkles"></i>
                            COMMUNITY
                        </span>

                        <h2>Your community is <em>growing.</em></h2>

                        <p>
                            Keep an eye on new sign-ups, review account status and
                            keep every account in good standing.
                        </p>

                        <!--
                            TEMPORARY SAMPLE CONTENT: avatar stack and "+24" count are static.
                            Later: use the latest users (profile_image / initials from name)
                            and a real count of users created this month (created_at).
                        -->
                        <div class="avatar-stack">
                            <span class="stack-avatar a1">AK</span>
                            <span class="stack-avatar a2">SR</span>
                            <span class="stack-avatar a3">MH</span>
                            <span class="stack-avatar a4">ZF</span>
                            <span class="stack-avatar more">+24</span>
                            <small>joined this month</small>
                        </div>

                    </div>

                    <div class="hero-orbit">
                        <div class="visual-circle circle-one"></div>
                        <div class="visual-circle circle-two"></div>
                        <i class="fa-solid fa-users-viewfinder"></i>
                    </div>

                </section>


                <!--
                    MINI STATS - TEMPORARY PLACEHOLDER VALUES
                    The numbers in data-count are hardcoded samples only (they are not real statistics).
                    Later, replace them with database counts, for example:
                      Total Users = all rows in `users`
                      Active / Pending / Suspended = rows grouped by `status`
                -->
                <section class="mini-stats">

                    <!-- PLACEHOLDER: total users -->
                    <article class="mini-card lime-card">
                        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                        <div>
                            <h3 data-count="128">0</h3>
                            <p>Total Users</p>
                        </div>
                    </article>

                    <!-- PLACEHOLDER: users with status = active -->
                    <article class="mini-card blue-card">
                        <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
                        <div>
                            <h3 data-count="104">0</h3>
                            <p>Active</p>
                        </div>
                    </article>

                    <!-- PLACEHOLDER: users with status = pending -->
                    <article class="mini-card purple-card">
                        <div class="stat-icon"><i class="fa-solid fa-user-clock"></i></div>
                        <div>
                            <h3 data-count="17">0</h3>
                            <p>Pending</p>
                        </div>
                    </article>

                    <!-- PLACEHOLDER: users with status = suspended -->
                    <article class="mini-card orange-card">
                        <div class="stat-icon"><i class="fa-solid fa-user-slash"></i></div>
                        <div>
                            <h3 data-count="7">0</h3>
                            <p>Suspended</p>
                        </div>
                    </article>

                </section>


                <!-- TABLE + SIDE PANEL -->
                <section class="users-layout">

                    <!-- USERS TABLE CARD -->
                    <div class="users-panel">

                        <div class="section-heading">
                            <div>
                                <p class="eyebrow">ACCOUNT DIRECTORY</p>
                                <h2>All Users</h2>
                            </div>

                            <!-- PLACEHOLDER: record count (later = total rows in `users`) -->
                            <span class="section-note">
                                <i class="fa-solid fa-database"></i>
                                128 records
                            </span>
                        </div>

                        <!-- TOOLBAR -->
                        <div class="toolbar">

                            <label class="search-box">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" id="userSearch" placeholder="Search by name, email or phone...">
                            </label>

                            <div class="filter-chips" id="filterChips">
                                <button type="button" class="chip active">All</button>
                                <button type="button" class="chip">Active</button>
                                <button type="button" class="chip">Pending</button>
                                <button type="button" class="chip">Suspended</button>
                            </div>

                        </div>

                        <?php if ($success !== ""): ?>

                            <div class="form-alert success" role="status">

                                <i class="fa-solid fa-circle-check"></i>

                                <strong><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></strong>

                            </div>

                        <?php endif; ?>

                        <?php if ($flashError !== ""): ?>
                            <div class="form-alert error">
                                <?php echo htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>

                        <!-- TABLE -->
                        <div class="table-container">

                            <table class="products-table users-table">

                                <thead>
                                    <tr>
                                        <th>USER</th>
                                        <th>PHONE</th>
                                        <th>STATUS</th>
                                        <th>JOINED</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>


                                <tbody>

                                    <?php if ($error !== ""): ?>

                                        <!-- DATABASE QUERY FAILED -->
                                        <tr>
                                            <td colspan="5" class="muted-cell" style="text-align: center; padding: 30px;">
                                                <i class="fa-solid fa-triangle-exclamation"></i>
                                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                        </tr>

                                    <?php elseif (mysqli_num_rows($result) > 0): ?>

                                        <!-- USERS FOUND -->
                                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                            <?php
                                            $status = strtolower(trim($row['status'] ?? ''));

                                            $statusClass = "";

                                            if ($status === "active") {
                                                $statusClass = "active-status";
                                            } elseif ($status === "pending") {
                                                $statusClass = "pending-status";
                                            } elseif ($status === "suspended") {
                                                $statusClass = "suspended-status";
                                            }

                                            $statusLabel = $status !== "" ? ucfirst($status) : "Unknown";

                                            $joinedDate = date("d M Y", strtotime($row['created_at']));
                                            ?>

                                            <tr class="user-row">

                                                <!-- USER DETAILS -->
                                                <td>
                                                    <div class="user-cell">

                                                        <div class="user-avatar av-lime">
                                                            <?= (int) $row['id'] ?>
                                                        </div>

                                                        <div>
                                                            <strong>
                                                                <?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?>
                                                            </strong>

                                                            <span>
                                                                <?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </td>


                                                <!-- PHONE -->
                                                <td class="phone-cell">
                                                    <?= htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') ?>
                                                </td>


                                                <!-- STATUS -->
                                                <td>
                                                    <span class="status <?= $statusClass ?>">
                                                        <i class="fa-solid fa-circle"></i>
                                                        <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                                                    </span>
                                                </td>


                                                <!-- JOINED DATE -->
                                                <td class="muted-cell">
                                                    <?= htmlspecialchars($joinedDate, ENT_QUOTES, 'UTF-8') ?>
                                                </td>


                                                <!-- ACTIONS -->
                                                <td>
                                                    <div class="row-actions">

                                                        <a href="#" class="icon-btn" title="View">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>

                                                        <a href="users/edit.php?id=<?php echo (int) $row['id'] ?>" class="icon-btn" title="Edit">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </a>

                                                    <form action="users/delete.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                        <input type="hidden" name="user_id"
                                                            value="<?php echo (int) $row['id']; ?>">

                                                        <button type="submit" class="icon-btn danger" title="Delete">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>

                                                    </div>
                                                </td>

                                            </tr>

                                        <?php endwhile; ?>


                                    <?php else: ?>

                                        <!-- NO USERS FOUND -->
                                        <tr>
                                            <td colspan="5" class="muted-cell" style="text-align: center; padding: 35px;">

                                                <i class="fa-solid fa-users"
                                                    style="font-size: 24px; display: block; margin-bottom: 12px;"></i>

                                                <strong>No users found yet!</strong>

                                                <p style="margin-top: 8px;">
                                                    Add your first user to get started.
                                                </p>

                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                        <!-- PAGINATION (PLACEHOLDER: "Showing 1–5 of 128" and page buttons are static; later driven by the real record count) -->
                        <div class="pagination">
                            <span class="page-info">Showing 1–5 of 128</span>

                            <div class="page-buttons">
                                <button type="button" class="page-btn" disabled><i
                                        class="fa-solid fa-chevron-left"></i></button>
                                <button type="button" class="page-btn active">1</button>
                                <button type="button" class="page-btn">2</button>
                                <button type="button" class="page-btn">3</button>
                                <button type="button" class="page-btn"><i
                                        class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>

                    </div>


                    <!-- SIDE PANEL -->
                    <aside class="users-side">

                        <!--
                            ACCOUNT STATUS BREAKDOWN - TEMPORARY SAMPLE DATA
                            The numbers and bar widths (data-width) are hardcoded samples.
                            Later: counts come from `users.status`, and each width =
                            (status count / total users) * 100.
                        -->
                        <div class="side-card">

                            <div class="side-heading">
                                <h3>Account Status Breakdown</h3>
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>

                            <div class="role-row">
                                <div class="role-label"><span>Active</span><strong>104</strong></div>
                                <div class="bar"><span class="bar-fill lime" data-width="81%"></span></div>
                            </div>

                            <div class="role-row">
                                <div class="role-label"><span>Pending</span><strong>17</strong></div>
                                <div class="bar"><span class="bar-fill purple" data-width="13%"></span></div>
                            </div>

                            <div class="role-row">
                                <div class="role-label"><span>Suspended</span><strong>7</strong></div>
                                <div class="bar"><span class="bar-fill orange" data-width="6%"></span></div>
                            </div>

                        </div>

                        <!--
                            NEWEST MEMBERS - TEMPORARY SAMPLE CONTENT
                            Later: the latest 3 rows from `users` ordered by `created_at` DESC,
                            with `name`, `profile_image` and a relative time from `created_at`.
                        -->
                        <div class="side-card">

                            <div class="side-heading">
                                <h3>Newest Members</h3>
                                <i class="fa-solid fa-bolt"></i>
                            </div>

                            <ul class="member-list">

                                <li>
                                    <div class="user-avatar sm av-lime">NA</div>
                                    <div>
                                        <strong>Noor Ahmed</strong>
                                        <span>Joined today</span>
                                    </div>
                                </li>

                                <li>
                                    <div class="user-avatar sm av-blue">BK</div>
                                    <div>
                                        <strong>Bilal Karim</strong>
                                        <span>Joined yesterday</span>
                                    </div>
                                </li>

                                <li>
                                    <div class="user-avatar sm av-purple">LS</div>
                                    <div>
                                        <strong>Laiba Shah</strong>
                                        <span>2 days ago</span>
                                    </div>
                                </li>

                            </ul>

                            <a href="#" class="side-link">
                                View all new members
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>

                    </aside>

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

    <script>
        // 1. Count-up animation for the mini stats
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.dataset.count, 10);
            var duration = 1100;
            var start = null;

            function step(ts) {
                if (!start) start = ts;
                var progress = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(step);
            }

            requestAnimationFrame(step);
        });

        // 2. Staggered fade-in for table rows
        document.querySelectorAll('.user-row').forEach(function (row, i) {
            row.style.animationDelay = (0.25 + i * 0.08) + 's';
        });

        // 3. Animate status breakdown bars
        window.addEventListener('load', function () {
            document.querySelectorAll('.bar-fill').forEach(function (bar) {
                bar.style.width = bar.dataset.width;
            });
        });

        // 4. Filter chip highlight
        document.querySelectorAll('#filterChips .chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                document.querySelectorAll('#filterChips .chip').forEach(function (c) {
                    c.classList.remove('active');
                });
                chip.classList.add('active');
            });
        });
    </script>

</body>

</html>