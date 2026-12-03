<?php

    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../login.php");
        exit;
    }

    include "../config/db.php";

    $error = "";

    // Preserve submitted values if validation fails
    $name = "";
    $email = "";
    $phone = "";
    $status = "active";


    // HANDLE POST REQUEST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Collect form values safely
        $nameInput = $_POST['name'] ?? "";
        $emailInput = $_POST['email'] ?? "";
        $phoneInput = $_POST['phone'] ?? "";
        $statusInput = $_POST['status'] ?? "";

        $name = is_string($nameInput) ? trim($nameInput) : "";
        $email = is_string($emailInput) ? trim($emailInput) : "";
        $phone = is_string($phoneInput) ? trim($phoneInput) : "";
        $status = is_string($statusInput) ? trim($statusInput) : "";


        // VALIDATION

        if ($name === "" || $email === "" || $phone === "" || $status === "") {

            $error = "All fields are required!";

        } elseif (strlen($name) > 100) {

            $error = "Name cannot exceed 100 characters!";

        } elseif (strlen($email) > 150) {

            $error = "Email cannot exceed 150 characters!";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Invalid email address!";

        } elseif (!preg_match('/^[0-9]{11}$/', $phone)) {

            $error = "Phone number must contain exactly 11 digits!";

        } elseif (!in_array($status, ['active', 'pending', 'suspended'], true)) {

            $error = "Invalid account status!";

        } else {

            // PREPARED INSERT STATEMENT

            $sql = "INSERT INTO users (name, email, phone, status)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {

                error_log("User INSERT preparation failed: " . mysqli_error($conn));

                $error = "Unable to process your request right now.";

            } else {

                // BIND PARAMETERS

                $bindResult = mysqli_stmt_bind_param(
                    $stmt,
                    "ssss",
                    $name,
                    $email,
                    $phone,
                    $status
                );

                if (!$bindResult) {

                    error_log("User INSERT binding failed: " . mysqli_stmt_error($stmt));

                    $error = "Unable to process your request right now.";

                } else {

                    // EXECUTE STATEMENT

                    $result = mysqli_stmt_execute($stmt);

                    if ($result) {

                        mysqli_stmt_close($stmt);

                        // SUCCESSFUL INSERTION
                        $_SESSION['flash_success'] = "User added successfully!";

                        header("Location: ../users.php");
                        exit;

                    } else {

                        // CHECK FOR DUPLICATE EMAIL
                        if (mysqli_stmt_errno($stmt) === 1062) {

                            $error = "A user with this email address already exists!";

                        } else {

                            error_log("User INSERT execution failed: " . mysqli_stmt_error($stmt));

                            $error = "Unable to create the user right now.";
                        }

                    }

                }

                mysqli_stmt_close($stmt);

            }

        }

    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Admin | Add User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/users.css">
    <link rel="stylesheet" href="../assets/css/add-user.css">
</head>

<body>

    <div class="app-shell">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <a href="../index.php" class="brand">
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

                    <a href="../index.php" class="nav-link">
                        <i class="fa-solid fa-house"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="../users.php" class="nav-link active">
                        <i class="fa-solid fa-users"></i>
                        <span>Users</span>
                        <i class="fa-solid fa-chevron-right arrow"></i>
                    </a>

                    <a href="../products/" class="nav-link">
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

                <a href="../logout.php" class="logout-link">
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
                    <a href="../users.php">Users</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <strong>Add User</strong>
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


            <!-- ADD USER CONTENT -->
            <main class="dashboard">

                <!-- PAGE HEADING -->
                <section class="page-heading">

                    <div>
                        <p class="eyebrow">USER MANAGEMENT / ADD USER</p>
                        <h1>Add New <span>User.</span></h1>
                        <p class="page-description">
                            Create a new user account by filling in the details below.
                        </p>
                    </div>

                    <a href="../users.php" class="ghost-button">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Users
                    </a>

                </section>

                    <?php if ($error !== "") { ?>
                     <div class="form-alert error">
                         <i class="fa-solid fa-circle-exclamation"></i>
                         <div>
                             <strong><?php echo htmlspecialchars($error , ENT_QUOTES, 'UTF-8') ?></strong>
                             <!-- <ul><li>Error message here</li></ul> -->
                         </div>
                     </div>
                    <?php } ?>


                <!-- FORM + INFO PANEL -->
                <section class="users-layout">

                    <!-- FORM CARD -->
                    <div class="users-panel form-panel">

                        <div class="section-heading">
                            <div>
                                <p class="eyebrow">ACCOUNT DETAILS</p>
                                <h2>User Information</h2>
                            </div>

                            <span class="section-note">
                                <i class="fa-solid fa-asterisk"></i>
                                All fields are required
                            </span>
                        </div>

                        <form method="post" action="add.php" class="user-form">

                            <div class="form-grid">

                                <!-- FULL NAME -->
                                <div class="form-group full">
                                    <label for="name">Full Name <b>*</b></label>
                                    <div class="input-box">
                                        <i class="fa-solid fa-user"></i>
                                        <input type="text" id="name" name="name" placeholder="Enter full name"
                                            maxlength="100" autocomplete="off" required>
                                    </div>
                                </div>

                                <!-- EMAIL -->
                                <div class="form-group">
                                    <label for="email">Email Address <b>*</b></label>
                                    <div class="input-box">
                                        <i class="fa-solid fa-envelope"></i>
                                        <input type="email" id="email" name="email" placeholder="Enter email address"
                                            maxlength="150" autocomplete="off" required>
                                    </div>
                                </div>

                                <!-- PHONE -->
                                <div class="form-group">
                                    <label for="phone">Phone Number <b>*</b></label>
                                    <div class="input-box">
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="tel" id="phone" name="phone" placeholder="Enter phone number"
                                            maxlength="20" autocomplete="off">
                                    </div>
                                </div>

                                <!-- ACCOUNT STATUS -->
                                <div class="form-group full">
                                    <label for="status">Account Status <b>*</b></label>
                                    <div class="input-box select-box">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <select id="status" name="status" required>
                                            <option value="active" selected>Active</option>
                                            <option value="pending">Pending</option>
                                            <option value="suspended">Suspended</option>
                                        </select>
                                        <i class="fa-solid fa-chevron-down caret"></i>
                                    </div>
                                </div>

                            </div>

                            <div class="form-actions">
                                <a href="../users.php" class="ghost-button">
                                    <i class="fa-solid fa-xmark"></i>
                                    Cancel
                                </a>

                                <button type="submit" class="primary-button">
                                    <i class="fa-solid fa-user-plus"></i>
                                    Create User
                                </button>
                            </div>

                        </form>

                    </div>


                    <!-- INFO PANEL -->
                    <aside class="users-side">

                        <div class="side-card">

                            <div class="side-heading">
                                <h3>Before You Continue</h3>
                                <i class="fa-solid fa-circle-info"></i>
                            </div>

                            <p class="info-text">
                                The new account will be added to the Users directory as soon as it is created.
                                Each email address can only be used once.
                            </p>

                            <ul class="status-guide">

                                <li>
                                    <span class="status active-status">Active</span>
                                    <p>Account is ready to use.</p>
                                </li>

                                <li>
                                    <span class="status pending-status">Pending</span>
                                    <p>Waiting to be approved.</p>
                                </li>

                                <li>
                                    <span class="status suspended-status">Suspended</span>
                                    <p>Access is temporarily blocked.</p>
                                </li>

                            </ul>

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

</body>

</html>