<?php
session_start();

// Check if user is logged in
if (empty($_SESSION['user_id'])) {
    // not logged in - show warning and redirect to login.php
    echo '<script>
        alert("Access denied! Please login first.");
        window.location.href = "login.php";
    </script>';
    exit;
}
?>