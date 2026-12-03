
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../users.php');
    exit;
}

if (!isset($_POST['user_id']) || !is_string($_POST['user_id'])) {
    $_SESSION['flash_error'] = "Invalid deletion request!";
    header('Location: ../users.php');
    exit;
}

$id = filter_var(trim($_POST['user_id']), FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    $_SESSION['flash_error'] = "Invalid user ID!";
    header('Location: ../users.php');
    exit;
}

$sql = "DELETE FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    error_log("User DELETE preparation failed: " . mysqli_error($conn));
    $_SESSION['flash_error'] = "Unable to delete user right now!";
    header('Location: ../users.php');
    exit;
}

if (!mysqli_stmt_bind_param($stmt, "i", $id)) {
    error_log("User DELETE binding failed: " . mysqli_stmt_error($stmt));
    $_SESSION['flash_error'] = "Unable to delete user right now!";
    mysqli_stmt_close($stmt);
    header('Location: ../users.php');
    exit;
}

if (!mysqli_stmt_execute($stmt)) {
    $databaseError = mysqli_stmt_errno($stmt);
    error_log("User DELETE execution failed: " . mysqli_stmt_error($stmt));
    if ($databaseError === 1451) {
        $_SESSION['flash_error'] = "Cannot delete this user because related records exist!";
    } else {
        $_SESSION['flash_error'] = "Something went wrong while deleting the user!";
    }

} else {
    $affectedRows = mysqli_stmt_affected_rows($stmt);
    if ($affectedRows > 0) {
        $_SESSION['flash_success'] = "User deleted successfully!";
    } else {
        $_SESSION['flash_error'] = "User not found or already deleted!";
    }
}

mysqli_stmt_close($stmt);

header('Location: ../users.php');
exit;

?>
