<?php

require_once 'send_email.php';

$to = MAIL_USERNAME;

$subject = "Travarsa Technology - Email Test";

$message = "
<h2>Email Configuration Successful!</h2>
<p>Your Travarsa Cubicle Management System can now send email notifications.</p>
<p>This is a test email.</p>
";

if (sendEmail($to, $subject, $message)) {
    echo "Email sent successfully!";
} else {
    echo "Email sending failed. Check your configuration.";
}

?>