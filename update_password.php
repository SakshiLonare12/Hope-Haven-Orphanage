<?php
session_start();
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $query = "SELECT * FROM users WHERE reset_token = ? AND token_expiry > NOW()";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $update = "UPDATE users SET password=?, reset_token=NULL, token_expiry=NULL WHERE reset_token=?";
        $stmt2 = $conn->prepare($update);
        $stmt2->bind_param("ss", $new_password, $token);
        $stmt2->execute();
        echo "<p style='color:green;text-align:center;margin-top:40px;'>Password updated successfully! <a href='login.php'>Login now</a></p>";
    } else {
        echo "<p style='color:red;text-align:center;margin-top:40px;'>Invalid or expired token.</p>";
    }
}
?>
