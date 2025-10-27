<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/autoload.php';

header('Content-Type: application/json');

// Validate POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['mobile'] ?? ''); 
    $message = trim($_POST['message'] ?? '');

    // Basic validation
    if ($name === '' || $email === '' || $phone === '' || $message === '') {
        echo json_encode(["status" => "failed", "message" => "All fields are required."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "failed", "message" => "Invalid email format."]);
        exit;
    }

    if (!preg_match('/^\d{10,15}$/', $phone)) {
        echo json_encode(["status" => "failed", "message" => "Invalid phone number."]);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'newdedi.clouddreams.in';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tester@clouddreams.in';
        $mail->Password   = 'OUHbP$W2$';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('tester@clouddreams.in', 'Siri Polymers Website');
        $mail->addAddress('gokulnath@clouddreams.in', 'Recipient Name'); // Change recipient as needed

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission from {$name}";
        $mail->Body    = "
        <html>
        <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
            <div style='background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                <h2 style='color: #ED2224;'>New Contact Message</h2>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Phone:</strong> {$phone}</p>
                <p><strong>Message:</strong><br>{$message}</p>
            </div>
        </body>
        </html>";

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->send();
        echo json_encode(["status" => "success", "message" => "Your message has been sent successfully!"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "failed", "message" => "Mailer Error: {$mail->ErrorInfo}"]);
    }
} else {
    echo json_encode(["status" => "failed", "message" => "Invalid request method."]);
}
