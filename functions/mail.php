<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $customerEmail = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST["message"]);

    if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
        exit("Invalid email address");
    }

    $emailTo = "rafael@codesbyrafael.com";
    $subject = "New message from $name via contact form";
    $headers = "From: $customerEmail\r\nReply-To: $customerEmail";

    if (mail($emailTo, $subject, $message, $headers)) {
        header('Location: ../index.php');
        exit;
    } else {
        exit("Failed to send email.");
    }
}
?>