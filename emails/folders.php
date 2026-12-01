
<?php

// Configuration
$hostname = '{cpl87.hosting24.com:993/imap/ssl}INBOX';
$username = 'ed@cleanital.com';
require_once __DIR__ . '/mail_secret.php';
$password = mail_secret('ed_password');

// Connect to the IMAP server
$inbox = imap_open($hostname, $username, $password) or die('Cannot connect to email server: ' . imap_last_error());

// Search for emails that are over 7 days old and have been read
$search_criteria = 'SINCE "' . date('d-M-Y', strtotime('-1 week')) . '" SEEN';
$emails = imap_search($inbox, $search_criteria);

if ($emails) {
    foreach ($emails as $email_number) {
        $header = imap_headerinfo($inbox, $email_number);
        $from_email = $header->from[0]->mailbox . "@" . $header->from[0]->host;
        
        // Define folder based on from email status using contains check
        $target_folder = '';
        if (strpos($from_email, '@thefacilitiesgroup.com') !== false) {
            $target_folder = '{cpl87.hosting24.com:993/imap/ssl}TFG';
        } elseif (strpos($from_email, 'emcor.net') !== false) {
            $target_folder = '{mail.cleanital.com:993/imap/ssl}USM';
        } elseif (strpos($from_email, '.gov') !== false) {
            $target_folder = '{mail.cleanital.com:993/imap/ssl}GOV';
        } else {
            $target_folder = '{mail.cleanital.com:993/imap/ssl}';
        }
        
        // Move the email
        if (imap_mail_move($inbox, $email_number, $target_folder)) {
            echo "Email $email_number moved to $target_folder successfully.\n";
        } else {
            echo "Failed to move email $email_number.\n";
        }
    }
    
    // Expunge to delete the moved messages from the current folder
    imap_expunge($inbox);
} else {
    echo "No emails found.\n";
}

// Close the IMAP connection
imap_close($inbox);

?>
