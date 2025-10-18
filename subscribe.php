<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Save the email to a file
        $file = 'subscribers.txt';
        // Use LOCK_EX to prevent concurrent writes
        file_put_contents($file, $email . PHP_EOL, FILE_APPEND | LOCK_EX);

        /*
        * DEVELOPER NOTE:
        * The mail() function is not recommended for production environments.
        * For a more robust solution, use a library like PHPMailer.
        * See contact_form.php for a detailed example.
        */

        // For the site owner
        $recipient = "info@kaysgraphics.com";
        $subject = "New Newsletter Subscription";
        $email_content = "New subscription from: $email";
        $email_headers = "From: noreply@kaysgraphics.com";
        mail($recipient, $subject, $email_content, $email_headers);

        // For the subscriber
        $subscriber_subject = "Thank you for subscribing!";
        $subscriber_content = "You have been successfully subscribed to the Kays Graphics newsletter. We will keep you updated with our latest news and offers.";
        $subscriber_headers = "From: Kays Graphics <info@kaysgraphics.com>";
        mail($email, $subscriber_subject, $subscriber_content, $subscriber_headers);

        // Redirect to a success page
        header("Location: index.php?subscribed=1");
    } else {
        // Redirect to an error page
        header("Location: index.php?subscribed=-1");
    }
} else {
    header("Location: index.php");
}
?>