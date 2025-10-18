<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    if (empty($name) OR empty($message) OR empty($subject) OR !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Handle error
        header("Location: contact.php?success=-1");
        exit;
    }

    $recipient = "info@kaysgraphics.com";
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Subject: $subject\n\n";
    $email_content .= "Message:\n$message\n";
    $email_headers = "From: $name <$email>";

    /*
    * DEVELOPER NOTE:
    * The mail() function is not recommended for production environments because it's unreliable
    * and can be easily abused. It's better to use a library like PHPMailer, which provides
    * more features and better security.
    *
    * To use PHPMailer, you would first install it with Composer:
    * composer require phpmailer/phpmailer
    *
    * Then, you would use code like this:
    *
    * use PHPMailer\PHPMailer\PHPMailer;
    * use PHPMailer\PHPMailer\Exception;
    *
    * require 'vendor/autoload.php';
    *
    * $mail = new PHPMailer(true);
    * try {
    *     //Server settings
    *     $mail->isSMTP();
    *     $mail->Host       = 'smtp.example.com';
    *     $mail->SMTPAuth   = true;
    *     $mail->Username   = 'user@example.com';
    *     $mail->Password   = 'secret';
    *     $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    *     $mail->Port       = 587;
    *
    *     //Recipients
    *     $mail->setFrom('from@example.com', 'Mailer');
    *     $mail->addAddress('joe@example.net', 'Joe User');
    *
    *     // Content
    *     $mail->isHTML(true);
    *     $mail->Subject = $subject;
    *     $mail->Body    = $email_content;
    *
    *     $mail->send();
    *     header("Location: contact.php?success=1");
    * } catch (Exception $e) {
    *     header("Location: contact.php?success=-1");
    * }
    */
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        // Success
        header("Location: contact.php?success=1");
    } else {
        // Error
        header("Location: contact.php?success=-1");
    }

} else {
    header("Location: contact.php");
}
?>