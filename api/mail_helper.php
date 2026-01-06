<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../exception.php';
require_once __DIR__ . '/../PHPmailer.php';
require_once __DIR__ . '/../SMTP.php';

function sendOtpEmail($toEmail, $otp, $subject = "Verify Your Rentmate Account") {
    $mail = new PHPMailer(true);
    try {
        // Server settings (From forgot_password.php)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nmohith789@gmail.com';
        $mail->Password   = 'jssi rcnj srxv fazo'; // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('nmohith789@gmail.com', 'Rentmate Support');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; padding: 20px; color: #333;'>
                <h2 style='color: #0D9488;'>Rentmate Verification</h2>
                <p>Thank you for choosing Rentmate! Use the code below to complete your verification:</p>
                <div style='font-size: 24px; font-weight: bold; background: #F3F4F6; padding: 15px; display: inline-block; border-radius: 8px; color: #0D9488; letter-spacing: 4px;'>
                    $otp
                </div>
                <p style='margin-top: 20px; font-size: 14px; color: #64748B;'>If you didn't request this code, please ignore this email.</p>
            </div>
        ";
        $mail->AltBody = "Your Rentmate verification code is: $otp";

        return $mail->send();
    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>
