<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $item = trim($_POST['item_name'] ?? '');
    $price = floatval($_POST['item_price'] ?? 0);

    if ($item !== '' && $price > 0) {
        $stmt = $con->prepare("INSERT INTO cart (user_id, item_name, item_price) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("isd", $user_id, $item, $price);
            $stmt->execute();
            $stmt->close();
        } else {
            // Log this or alert the user
            error_log("Cart insert prepare failed: " . $con->error);
        }
    }
    
    // Safe redirect back
    $referer = $_SERVER['HTTP_REFERER'] ?? 'fooddeli.php';
    header("Location: $referer");
    exit;
}
?>
