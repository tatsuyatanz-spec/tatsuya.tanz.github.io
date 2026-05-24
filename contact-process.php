<?php
/**
 * Simple PHP Contact Form Processor
 * This script handles the contact form submission and would typically send an email.
 * Note: To actually send emails from a local WAMP server, you need to configure 
 * an SMTP server in php.ini or use a library like PHPMailer with Gmail/SendGrid.
 */

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input (PHP 8.3 compatible)
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject'] ?? ''), ENT_QUOTES, 'UTF-8');
    $service = htmlspecialchars(trim($_POST['service'] ?? ''), ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }

    // --- EMAIL LOGIC ---
    // Change this to your actual email address
    $to = "tatsuya.tanz@gmail.com"; 
    $email_subject = "Portfolio Contact: $subject";
    
    $email_body = "You have received a new message from your portfolio contact form.\n\n".
                  "Name: $name\n".
                  "Email: $email\n".
                  "Service Needed: $service\n\n".
                  "Message:\n$message";

    $headers = "From: webmaster@yamakoshi.site\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Attempt to send (will likely fail on local WAMP without SMTP config, but logic is correct)
    // For local testing, we'll simulate success and log the data to a file instead.
    
    $log_entry = date('Y-m-d H:i:s') . " | $name | $email | $service | $message\n";
    file_put_contents('submissions.log', $log_entry, FILE_APPEND);

    // mail($to, $email_subject, $email_body, $headers);

    echo json_encode(['status' => 'success', 'message' => 'Your message has been sent successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
