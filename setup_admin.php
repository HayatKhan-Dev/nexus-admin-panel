<?php

include "config/db.php";

$success = "";
$error = "";

$setupAllowed = false;
$setupCheckFailed = false;

$countAdmins = "SELECT COUNT(*) AS total_admins FROM admins";
$countResult = mysqli_query($conn, $countAdmins);

if (!$countResult) {
    $setupCheckFailed = true;
    $error = "Unable to check administrator setup: " . mysqli_error($conn);
} else {
    $adminData = mysqli_fetch_assoc($countResult);
    if ($adminData !== null) {
        $totalAdmins = (int) $adminData["total_admins"];
        if ($totalAdmins === 0) {
            $setupAllowed = true;
        }
    } else {
        $setupCheckFailed = true;
        $error = "Unable to retrieve administrator information.";
    }
    mysqli_free_result($countResult);
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && $setupAllowed) {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    
    if ($username === "" || $email === "" || $password === "") {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {
        $hashPass = password_hash($password, PASSWORD_DEFAULT);
        if ($hashPass === false) {
            $error = "Password hashing failed.";
        } else {
            $sql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                $error = "Statement preparation failed: " . mysqli_error($conn);
            } else {
                $bindResult = mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashPass);
                if (!$bindResult) {
                    $error = "Parameter binding failed: " . mysqli_stmt_error($stmt);
                } else {
                    $executeResult = mysqli_stmt_execute($stmt);
                    if ($executeResult) {
                        $success = "Administrator created successfully!";
                        $setupAllowed = false;
                    } else {
                        $error = "Error while creating administrator: " . mysqli_stmt_error($stmt);
                    }
                }
                mysqli_stmt_close($stmt);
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
    <title>Create Admin Account | Nexus Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/admin-setup.css">
</head>

<body>
    <div class="container setup-card">
        <?php if ($success !== "") { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>

        <?php if ($error !== "") { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>

        <?php if ($setupAllowed) { ?>
            <form method="POST" action="setup_admin.php">
                <div class="text-container">
                    <h2>Create Admin Account</h2>
                    <p class="small-text">
                        Initialize your administrator account
                    </p>
                </div>
                <div class="form-group mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Enter Your Username" required>
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email Address" required>
                </div>

                <div class="form-group mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password"
                        placeholder="Create a password" minlength="8" required>
                </div>

                <button class="btn btn-primary w-100" type="submit">Create Administrator</button>
            </form>

        <?php } elseif (!$setupCheckFailed && $success === "") { ?>
            <div class="alert alert-warning mb-0" role="alert">
                <h4 class="alert-heading">Setup Already Completed!</h4>
                <p>An administrator account already exists. Initial administrator registration is disabled.</p>
                <hr>
                <p class="mb-0">Please use the administrator login page.</p>
            </div>
        <?php } ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>