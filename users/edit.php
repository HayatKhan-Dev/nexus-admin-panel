
<?php

session_start();

// ADMIN AUTHENTICATION
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

include "../config/db.php";

$error = "";
$user = null;


// ==========================================
// 1. VALIDATE USER ID
// ==========================================

if (!isset($_GET['id']) || !is_string($_GET['id'])) {
    header("Location: ../users.php");
    exit;
}

$id = filter_var(trim($_GET['id']), FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    header("Location: ../users.php");
    exit;
}


// ==========================================
// 2. RETRIEVE SELECTED USER
// ==========================================

$sql = "SELECT id, name, email, phone, status
        FROM users
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log("User SELECT preparation failed: " . mysqli_error($conn));
    $_SESSION['flash_error'] = "Unable to load user information.";
    header("Location: ../users.php");
    exit;
}

if (!mysqli_stmt_bind_param($stmt, "i", $id)) {
    error_log("User SELECT binding failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);

    $_SESSION['flash_error'] = "Unable to load user information.";
    header("Location: ../users.php");
    exit;
}

if (!mysqli_stmt_execute($stmt)) {
    error_log("User SELECT execution failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);

    $_SESSION['flash_error'] = "Unable to load user information.";
    header("Location: ../users.php");
    exit;
}

$userResult = mysqli_stmt_get_result($stmt);

if ($userResult === false) {
    error_log("User result retrieval failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);

    $_SESSION['flash_error'] = "Unable to load user information.";
    header("Location: ../users.php");
    exit;
}

$user = mysqli_fetch_assoc($userResult);

mysqli_free_result($userResult);
mysqli_stmt_close($stmt);


// REDIRECT IF USER DOES NOT EXIST

if ($user === null) {
    header("Location: ../users.php");
    exit;
}


// ==========================================
// 3. PREPARE USER DISPLAY INFORMATION
// ==========================================

$currentStatus = strtolower(trim($user['status'] ?? ''));

$statusClass = "";

if ($currentStatus === "active") {
    $statusClass = "active-status";
} elseif ($currentStatus === "pending") {
    $statusClass = "pending-status";
} elseif ($currentStatus === "suspended") {
    $statusClass = "suspended-status";
}

$statusLabel = $currentStatus !== ""
    ? ucfirst($currentStatus)
    : "Unknown";

$nameParts = preg_split('/\s+/', trim($user['name']));

$initials = strtoupper(
    substr($nameParts[0] ?? '', 0, 1) .
    (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
);


// ==========================================
// 4. PREPARE FORM VALUES
// ==========================================

// Initially populate the form with existing database information.

$formName = $user['name'];
$formEmail = $user['email'];
$formPhone = $user['phone'];
$formStatus = $user['status'];


// ==========================================
// 5. HANDLE POST REQUEST
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // COLLECT FORM INPUTS

    $postName = $_POST['name'] ?? '';
    $postEmail = $_POST['email'] ?? '';
    $postPhone = $_POST['phone'] ?? '';
    $postStatus = $_POST['status'] ?? '';

    $formName = is_string($postName) ? trim($postName) : '';
    $formEmail = is_string($postEmail) ? trim($postEmail) : '';
    $formPhone = is_string($postPhone) ? trim($postPhone) : '';
    $formStatus = is_string($postStatus) ? trim($postStatus) : '';


    // ======================================
    // 6. VALIDATE INPUTS
    // ======================================

    if (
        $formName === "" ||
        $formEmail === "" ||
        $formPhone === "" ||
        $formStatus === ""
    ) {
        $error = "All fields are required!";

    } elseif (strlen($formName) > 100) {
        $error = "Name cannot be longer than 100 characters!";

    } elseif (strlen($formEmail) > 150) {
        $error = "Email cannot be longer than 150 characters!";

    } elseif (!filter_var($formEmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";

    } elseif (!preg_match('/^[0-9]{11}$/', $formPhone)) {
        $error = "Phone number must contain exactly 11 digits!";

    } elseif (!in_array(
        $formStatus,
        ["active", "pending", "suspended"],
        true
    )) {
        $error = "Invalid status!";
    }


    // ======================================
    // 7. CHECK FOR DUPLICATE EMAIL
    // ======================================

    if ($error === "") {

        $sql = "SELECT id
                FROM users
                WHERE email = ? AND id != ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            error_log(
                "Duplicate email preparation failed: " .
                mysqli_error($conn)
            );

            $error = "Unable to validate email right now!";

        } else {

            if (!mysqli_stmt_bind_param(
                $stmt,
                "si",
                $formEmail,
                $id
            )) {

                error_log(
                    "Duplicate email binding failed: " .
                    mysqli_stmt_error($stmt)
                );

                $error = "Unable to validate email right now!";

            } elseif (!mysqli_stmt_execute($stmt)) {

                error_log(
                    "Duplicate email execution failed: " .
                    mysqli_stmt_error($stmt)
                );

                $error = "Unable to validate email right now!";

            } else {

                $result = mysqli_stmt_get_result($stmt);

                if ($result === false) {

                    error_log(
                        "Duplicate email result retrieval failed: " .
                        mysqli_stmt_error($stmt)
                    );

                    $error = "Unable to validate email right now!";

                } else {

                    $row = mysqli_fetch_assoc($result);

                    if ($row !== null) {
                        $error = "This email is already registered to another user!";
                    }

                    mysqli_free_result($result);
                }
            }

            mysqli_stmt_close($stmt);
        }
    }


    // ======================================
    // 8. UPDATE USER INFORMATION
    // ======================================

    // UPDATE ONLY IF ALL VALIDATIONS SUCCEED

    if ($error === "") {

        $sql = "UPDATE users
                SET name = ?, email = ?, phone = ?, status = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            error_log(
                "User UPDATE preparation failed: " .
                mysqli_error($conn)
            );

            $error = "Unable to update user information right now!";

        } else {

            if (!mysqli_stmt_bind_param(
                $stmt,
                "ssssi",
                $formName,
                $formEmail,
                $formPhone,
                $formStatus,
                $id
            )) {

                error_log(
                    "User UPDATE binding failed: " .
                    mysqli_stmt_error($stmt)
                );

                $error = "Unable to update user information right now!";

            } elseif (!mysqli_stmt_execute($stmt)) {

                // Handle a duplicate email even if another request
                // inserts it after our earlier duplicate check.

                if (mysqli_stmt_errno($stmt) === 1062) {

                    $error = "This email is already registered to another user!";

                } else {

                    error_log(
                        "User UPDATE execution failed: " .
                        mysqli_stmt_error($stmt)
                    );

                    $error = "Unable to update user information right now!";
                }
            }

            mysqli_stmt_close($stmt);

            // ==================================
            // 9. SUCCESSFUL UPDATE
            // ==================================

            if ($error === "") {

                $_SESSION['flash_success'] = "User updated successfully!";

                header("Location: ../users.php");
                exit;
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nexus Admin | Edit User</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">

    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/users.css">
    <link rel="stylesheet" href="../assets/css/edit-user.css">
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
                    <strong>Edit User</strong>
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
                                <?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                            <span>Administrator</span>
                        </div>
                    </div>

                </div>

            </header>


            <!-- EDIT USER CONTENT -->
            <main class="dashboard">

                <section class="page-heading">

                    <div>
                        <p class="eyebrow">USER MANAGEMENT / EDIT USER</p>

                        <h1>Edit <span>User.</span></h1>

                        <p class="page-description">
                            Update this account's details and keep the directory accurate.
                        </p>
                    </div>

                    <a href="../users.php" class="ghost-button">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Users
                    </a>

                </section>


                <!-- DATABASE ERROR -->
                <?php if ($error !== ""): ?>

                    <div class="edit-alert error" role="alert">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <div>
                            <strong>
                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </div>

                    </div>

                <?php endif; ?>


                <?php if ($user !== null): ?>


                    <!-- USER IDENTITY STRIP -->
                    <section class="edit-hero">

                        <div class="edit-hero-main">

                            <div class="edit-avatar">
                                <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <div class="edit-identity">

                                <span class="edit-tag">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    EDITING ACCOUNT
                                </span>

                                <h2>
                                    <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h2>

                                <p>
                                    <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                            </div>

                        </div>


                        <div class="edit-meta">

                            <div class="meta-item">

                                <small>USER ID</small>

                                <strong>
                                    #<?= (int) $user['id'] ?>
                                </strong>

                            </div>


                            <div class="meta-item">

                                <small>CURRENT STATUS</small>

                                <span class="status <?= $statusClass ?>">

                                    <i class="fa-solid fa-circle"></i>

                                    <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>

                                </span>

                            </div>

                        </div>

                    </section>


                    <!-- FORM + SIDE PANEL -->
                    <section class="users-layout">


                        <!-- FORM CARD -->
                        <div class="users-panel edit-panel">

                            <div class="section-heading">

                                <div>
                                    <p class="eyebrow">ACCOUNT DETAILS</p>
                                    <h2>Update Information</h2>
                                </div>

                                <span class="section-note">
                                    <i class="fa-solid fa-asterisk"></i>
                                    All fields are required
                                </span>

                            </div>


                            <form method="post" action="" class="edit-form">


                                <!-- BASIC INFORMATION -->
                                <div class="form-block">

                                    <div class="block-title">

                                        <span class="block-num">1</span>

                                        <div>
                                            <strong>Basic Info</strong>
                                            <small>The name shown across the dashboard</small>
                                        </div>

                                    </div>


                                    <div class="form-group">

                                        <label for="name">Full Name <b>*</b></label>

                                        <div class="input-box">

                                            <i class="fa-solid fa-user"></i>

                                            <input type="text" id="name" name="name"
                                                value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                placeholder="Enter full name" maxlength="100" autocomplete="off" required>

                                        </div>

                                    </div>

                                </div>


                                <!-- CONTACT DETAILS -->
                                <div class="form-block">

                                    <div class="block-title">

                                        <span class="block-num">2</span>

                                        <div>
                                            <strong>Contact Details</strong>
                                            <small>How this user can be reached</small>
                                        </div>

                                    </div>


                                    <div class="form-grid">


                                        <div class="form-group">

                                            <label for="email">Email Address <b>*</b></label>

                                            <div class="input-box">

                                                <i class="fa-solid fa-envelope"></i>

                                                <input type="email" id="email" name="email"
                                                    value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
                                                    placeholder="Enter email address" maxlength="150" autocomplete="off"
                                                    required>

                                            </div>

                                        </div>


                                        <div class="form-group">

                                            <label for="phone">Phone Number <b>*</b></label>

                                            <div class="input-box">

                                                <i class="fa-solid fa-phone"></i>

                                                <input type="tel" id="phone" name="phone"
                                                    value="<?= htmlspecialchars($user['phone'], ENT_QUOTES, 'UTF-8') ?>"
                                                    placeholder="Enter phone number" maxlength="20" autocomplete="off"
                                                    required>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- ACCOUNT STATUS -->
                                <div class="form-block">

                                    <div class="block-title">

                                        <span class="block-num">3</span>

                                        <div>
                                            <strong>Account Status</strong>
                                            <small>Controls whether this user has access</small>
                                        </div>

                                    </div>


                                    <div class="form-group">

                                        <label for="status">Status <b>*</b></label>

                                        <div class="input-box select-box">

                                            <i class="fa-solid fa-circle-check"></i>

                                            <select id="status" name="status" required>

                                                <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>
                                                    Active
                                                </option>

                                                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>
                                                    Pending
                                                </option>

                                                <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>
                                                    Suspended
                                                </option>

                                            </select>

                                            <i class="fa-solid fa-chevron-down caret"></i>

                                        </div>

                                    </div>

                                </div>


                                <!-- FORM ACTIONS -->
                                <div class="form-actions">

                                    <a href="../users.php" class="ghost-button">
                                        <i class="fa-solid fa-xmark"></i>
                                        Cancel
                                    </a>

                                    <button type="submit" class="primary-button">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        Save Changes
                                    </button>

                                </div>

                            </form>

                        </div>


                        <!-- SIDE PANEL -->
                        <aside class="users-side">

                            <div class="side-card">

                                <div class="side-heading">
                                    <h3>Before You Save</h3>
                                    <i class="fa-solid fa-circle-info"></i>
                                </div>


                                <ul class="edit-notes">

                                    <li>

                                        <div class="note-icon lime">
                                            <i class="fa-solid fa-bolt"></i>
                                        </div>

                                        <div>
                                            <strong>Updates are instant</strong>
                                            <span>
                                                Changes appear in the Users directory right after saving.
                                            </span>
                                        </div>

                                    </li>


                                    <li>

                                        <div class="note-icon blue">
                                            <i class="fa-solid fa-envelope-circle-check"></i>
                                        </div>

                                        <div>
                                            <strong>Unique email</strong>
                                            <span>
                                                Each email address can only belong to one user.
                                            </span>
                                        </div>

                                    </li>


                                    <li>

                                        <div class="note-icon purple">
                                            <i class="fa-solid fa-user-lock"></i>
                                        </div>

                                        <div>
                                            <strong>Status matters</strong>
                                            <span>
                                                Suspended accounts lose access until reactivated.
                                            </span>
                                        </div>

                                    </li>

                                </ul>

                            </div>

                        </aside>

                    </section>

                <?php endif; ?>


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