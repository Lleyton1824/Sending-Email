<?php

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

require "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail ->isSMTP();
    $mail ->SMTPAuth = true;

    $mail ->Host = "smtp.gmail.com";
    $mail ->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail ->Port = 587;

    $mail ->Username = "you@example.com";
    $mail ->Password = "password";

    $mail ->setFrom("you@example.com", $name);
    $mail ->addReplyTo($email, $name);
    $mail ->addAddress("you@example.com", "Lleyton");

    $mail ->Subject = $subject;
    $mail ->Body = $message;

    $mail ->send();

    header("Location: sent.html");
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

?>
