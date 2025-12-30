<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['user_role'];

$requested_type = $_GET['type'] ?? 'user';

if ($requested_type == 'admin' && $user_role != 'admin') {
    header("Location: access_denied.php");
    exit();
}

if ($requested_type == 'admin') {
    echo "تقرير المدير";
} else {
    echo "تقرير المستخدم العادي";
}
?>