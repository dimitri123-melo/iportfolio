<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../assets/vendor/phpmailer/Exception.php';
require_once __DIR__ . '/../assets/vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../assets/vendor/phpmailer/SMTP.php';

// SMTP credentials
$smtpUser = 'dimitrikuete500@gmail.com';
$smtpPass = 'jqoz pspj onjz vgbq'; // Replace with your Gmail App Password

$receivingEmail = 'dimitrikuete500@gmail.com';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request method.";
    exit;
}

// Sanitize form inputs
$name    = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
$email   = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$subject = isset($_POST['subject']) ? trim(strip_tags($_POST['subject'])) : '';
$message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

if (empty($name) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please fill all fields correctly.";
    exit;
}

$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Set From and Reply-To
    $mail->setFrom($smtpUser, 'Portfolio Contact Form');
    $mail->addAddress($receivingEmail);
    $mail->addReplyTo($email, $name);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Portfolio Contact: ' . $subject;
    $mail->Body    = "
        <h3>New message from your portfolio</h3>
        <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>
        <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    ";

    $mail->AltBody = "New message from your portfolio\n\n"
                     . "Name: {$name}\n"
                     . "Email: {$email}\n"
                     . "Subject: {$subject}\n\n"
                     . "Message:\n{$message}\n";

    $mail->send();

    // BootstrapMade JS expects exactly "OK"
    echo "OK";
} catch (Exception $e) {
    // Return PHPMailer error message (or generic)
    echo "Message could not be sent. Please try again later.";
}
