<?php
// Configuration for IMAP connection
$hostname = '{cpl87.hosting24.com:993/imap/ssl}INBOX'; // Adjust the IMAP path as needed
$username = 'info@cleanital.com';
require_once __DIR__ . '/mail_secret.php';
$password = mail_secret('info_password');

// Establish an IMAP connection
$connection = imap_open($hostname, $username, $password) or die('Cannot connect to Mailserver: ' . imap_last_error());

// Search for all emails older than 30 days
$emails = imap_search($connection, 'BEFORE "' . date('d-M-Y', strtotime("-30 days")) . '"');

if ($emails) {
    // Emails found, loop through each email
    foreach ($emails as $email_number) {
        // Mark the email for deletion
        imap_delete($connection, $email_number);
    }

    // Expunge the deleted emails from the server
    imap_expunge($connection);
    echo "Deleted all emails older than 30 days.\n";
} else {
    // No emails to delete, send an email notification
    $to = 'info@cleanital.com';
    $subject = 'Email Deletion Report';
    $message = 'No emails older than 30 days to delete.';
    $headers = 'From: info@cleanital.com' . "\r\n" .
               'Reply-To: info@cleanital.com' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();

    mail($to, $subject, $message, $headers);
    echo "Notification sent: No emails to delete.\n";
}

// Close the IMAP connection
imap_close($connection);
?>