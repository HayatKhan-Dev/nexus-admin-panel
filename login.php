<?php
    session_start();
    include "config/db.php";

    $error = "";
    if ($_SERVER["REQUEST_METHOD"] === 'POST') {
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        if ($email === "" || $password === "") {
            $error = "All fields are required!";
        } else {
            $sql = "SELECT id , username, email, password FROM admins WHERE email = ?";
            $stmt = mysqli_prepare($conn , $sql);
            if (!$stmt) {
                $error = "Statement Preparation Failed!" . mysqli_error($conn);
            } else {
                $bindResult = mysqli_stmt_bind_param($stmt , "s" , $email);
                if (!$bindResult) {
                    $error = "Parameter Binding Failed " . mysqli_stmt_error($stmt);
                } else {
                    $executeResult = mysqli_stmt_execute($stmt);
                    if ($executeResult) {
                        $record = mysqli_stmt_get_result($stmt);
                        $result = mysqli_fetch_assoc($record);
                        if (!$result) {
                            $error = "Invalid email or password!";
                        } else {
                            if (password_verify($password , $result["password"])) {
                                session_regenerate_id(true);
                                $_SESSION['admin_id'] = $result['id'];
                                $_SESSION['admin_username'] = $result['username'];
                                header("Location: index.php");
                                exit();
                            } else {
                                $error = "Invalid email or password!";
                            }
                        }
                    } else {
                        $error = "Error while executing the query " . mysqli_stmt_error($stmt);
                    }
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
    <title>Nexus Admin | Login Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

    <!-- Floating bubbles -->
    <div class="bubbles" aria-hidden="true">
        <span style="--size:60px;  --left:8%;  --dur:14s; --delay:0s"></span>
        <span style="--size:110px; --left:18%; --dur:20s; --delay:2s"></span>
        <span style="--size:40px;  --left:28%; --dur:12s; --delay:5s"></span>
        <span style="--size:90px;  --left:40%; --dur:18s; --delay:1s"></span>
        <span style="--size:140px; --left:52%; --dur:24s; --delay:4s"></span>
        <span style="--size:50px;  --left:63%; --dur:13s; --delay:7s"></span>
        <span style="--size:100px; --left:74%; --dur:19s; --delay:3s"></span>
        <span style="--size:70px;  --left:84%; --dur:16s; --delay:6s"></span>
        <span style="--size:36px;  --left:92%; --dur:11s; --delay:8s"></span>
        <span style="--size:80px;  --left:33%; --dur:22s; --delay:10s"></span>
        <span style="--size:55px;  --left:68%; --dur:15s; --delay:11s"></span>
        <span style="--size:120px; --left:3%;  --dur:26s; --delay:9s"></span>
    </div>

    <main class="card">
        <header class="brand">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <polygon points="12 2 2 7 12 12 22 7 12 2" />
                    <polyline points="2 17 12 22 22 17" />
                    <polyline points="2 12 12 17 22 12" />
                </svg>
            </div>
            <h1>Nexus Admin</h1>
            <p>Sign in to your dashboard</p>
        </header>

        <?php if ($error !== ""): ?>
            <div class="alert" role="alert" aria-live="polite">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div class="group">
                <label class="title" for="email">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="3" />
                        <polyline points="22 6 12 13 2 6" />
                    </svg>
                    Email Address
                </label>
                <div class="field">
                    <input class="text" type="email" id="email" name="email" placeholder="you@example.com"
                        autocomplete="email" required>
                </div>
            </div>

            <!-- Password -->
            <div class="group">
                <label class="title" for="password">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="3" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                    Password
                </label>

                <div class="field">
                    <input class="text" type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>

                    <button type="button" class="eye" id="togglePw" aria-label="Show password" aria-pressed="false"><i class="fa-solid fa-eye" id="toggleIcon" aria-hidden="true"></i></button>
                </div>

            </div>

            <div class="options">
                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="#">Forgot password?</a>
            </div>

            <button class="btn" type="submit">Sign In</button>
        </form>

        <p class="footer">&copy; 2026 Nexus Admin. All rights reserved.</p>
    </main>

    <script src="assets/js/login.js"></script>
</body>

</html>