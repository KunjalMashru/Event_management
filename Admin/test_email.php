<?php
// Test email configuration
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

echo "<h2>Email Configuration Test</h2>";
echo "<hr>";

$mail = new PHPMailer(true);

try {
    // Enable debug output
    $mail->SMTPDebug = 2; // Show detailed debug info
    $mail->Debugoutput = 'html';
    
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'paradiseplanners123@gmail.com';
    $mail->Password = 'lidg zdbd orrv lthw';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->Timeout = 30;
    
    $mail->setFrom('paradiseplanners123@gmail.com', 'Test');
    
    // TEST: Change this to your test email
    $test_email = 'YOUR_EMAIL_HERE@gmail.com'; // <-- CHANGE THIS
    $mail->addAddress($test_email);
    
    $mail->Subject = 'Test Email from Paradise Planners';
    $mail->Body = '<h1>Test Successful!</h1><p>If you see this, email is working.</p>';
    $mail->AltBody = 'Test email';
    
    echo "<h3>Attempting to send test email to: $test_email</h3>";
    echo "<pre>";
    $mail->send();
    echo "</pre>";
    
    echo "<h3 style='color: green;'>✓ SUCCESS! Email sent successfully!</h3>";
    echo "<p>Check your inbox (and spam folder) for the test email.</p>";
    
} catch (Exception $e) {
    echo "<h3 style='color: red;'>✗ FAILED!</h3>";
    echo "<p><strong>Error:</strong> {$mail->ErrorInfo}</p>";
    echo "<p><strong>Exception:</strong> " . $e->getMessage() . "</p>";
    
    echo "<hr>";
    echo "<h3>Common Issues:</h3>";
    echo "<ul>";
    echo "<li><strong>Authentication Failed:</strong> Wrong password or app password needed</li>";
    echo "<li><strong>Connection Timeout:</strong> Firewall or network blocking port 587</li>";
    echo "<li><strong>SMTP Error:</strong> Gmail security settings blocking access</li>";
    echo "</ul>";
    
    echo "<h3>Solutions:</h3>";
    echo "<ol>";
    echo "<li>Enable 2-Step Verification on Gmail</li>";
    echo "<li>Generate App Password: https://myaccount.google.com/apppasswords</li>";
    echo "<li>Replace the password in forget_password.php with App Password</li>";
    echo "</ol>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    padding: 40px;
    background: #f5f5f5;
}
pre {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #ddd;
    overflow-x: auto;
}
</style>
