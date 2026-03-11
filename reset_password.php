<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'send_reset_code') {
        $email = trim($_POST['email']);

        // Validasi email
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }

        try {
            // Cek apakah email terdaftar
            $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user) {
                echo json_encode(['success' => false, 'message' => 'Email not registered']);
                exit;
            }

            // Generate 6-digit verification code
            $code = sprintf("%06d", mt_rand(0, 999999));
            
            // Store code in session (in production, store in database with expiry time)
            $_SESSION['reset_code'] = $code;
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_code_time'] = time();

            // In production, send email here using PHPMailer or similar
            // For demo purposes, we'll return the code
            
            /*
            // Example email sending (requires PHPMailer):
            require 'vendor/autoload.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer();
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'your-email@gmail.com';
            $mail->Password = 'your-password';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            
            $mail->setFrom('noreply@jkt48.com', 'JKT48');
            $mail->addAddress($email, $user['username']);
            $mail->Subject = 'Password Reset Verification Code';
            $mail->Body = "Your verification code is: $code\n\nThis code will expire in 10 minutes.";
            
            if (!$mail->send()) {
                echo json_encode(['success' => false, 'message' => 'Failed to send email']);
                exit;
            }
            */

            echo json_encode([
                'success' => true, 
                'message' => 'Verification code sent to your email',
                'code' => $code  // Remove this in production!
            ]);

        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
    elseif ($action == 'verify_code') {
        $email = trim($_POST['email']);
        $code = trim($_POST['code']);

        // Check if code exists in session
        if (!isset($_SESSION['reset_code']) || !isset($_SESSION['reset_email'])) {
            echo json_encode(['success' => false, 'message' => 'No verification code found. Please request a new one.']);
            exit;
        }

        // Check if email matches
        if ($_SESSION['reset_email'] !== $email) {
            echo json_encode(['success' => false, 'message' => 'Email mismatch']);
            exit;
        }

        // Check if code is expired (10 minutes)
        if (time() - $_SESSION['reset_code_time'] > 600) {
            unset($_SESSION['reset_code']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_code_time']);
            echo json_encode(['success' => false, 'message' => 'Verification code expired. Please request a new one.']);
            exit;
        }

        // Verify code
        if ($_SESSION['reset_code'] !== $code) {
            echo json_encode(['success' => false, 'message' => 'Invalid verification code']);
            exit;
        }

        // Code verified successfully
        $_SESSION['code_verified'] = true;
        echo json_encode(['success' => true, 'message' => 'Code verified successfully']);
    }
    elseif ($action == 'reset_password') {
        $email = trim($_POST['email']);
        $new_password = $_POST['new_password'];

        // Check if code was verified
        if (!isset($_SESSION['code_verified']) || $_SESSION['code_verified'] !== true) {
            echo json_encode(['success' => false, 'message' => 'Please verify your code first']);
            exit;
        }

        // Check if email matches
        if (!isset($_SESSION['reset_email']) || $_SESSION['reset_email'] !== $email) {
            echo json_encode(['success' => false, 'message' => 'Email mismatch']);
            exit;
        }

        // Validate password
        if (strlen($new_password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }

        try {
            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password in database
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt->execute([$hashed_password, $email]);

            if ($stmt->rowCount() > 0) {
                // Clear reset session data
                unset($_SESSION['reset_code']);
                unset($_SESSION['reset_email']);
                unset($_SESSION['reset_code_time']);
                unset($_SESSION['code_verified']);

                echo json_encode(['success' => true, 'message' => 'Password reset successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update password']);
            }

        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
    else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>