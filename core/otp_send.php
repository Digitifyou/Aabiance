<?php
// core/otp_send.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// PHPMailer path needs to be correct relative to core/
require 'PHPMailer/PHPMailerAutoload.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Safely retrieve and sanitize form data from Step 1
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $course = isset($_POST['course']) ? htmlspecialchars(trim($_POST['course'])) : 'Unknown Course'; 
    $Profession = isset($_POST['Profession']) ? htmlspecialchars(trim($_POST['Profession'])) : '';
    $Experience = isset($_POST['Experience']) ? htmlspecialchars(trim($_POST['Experience'])) : '';
    $Qualification = isset($_POST['Qualification']) ? htmlspecialchars(trim($_POST['Qualification'])) : '';
    
    // Fallback URL in case HTTP_REFERER is missing
    $fallbackUrl = '/courses/' . get_course_slug($course) . '/index.php';
    $referringPage = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : $fallbackUrl;
    
    // 1. Generate OTP and Expiration Time
    $otp = rand(100000, 999999); // 6-digit OTP
    $expiry = time() + (5 * 60); // OTP expires in 5 minutes

    // 2. Store the OTP and ALL original form data in a session
    $_SESSION['otp_data'] = [
        'otp' => $otp,
        'expiry' => $expiry,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'course' => $course,
        'Profession' => $Profession,
        'Experience' => $Experience,
        'Qualification' => $Qualification
    ];
    
    // 3. Send OTP Email using PHPMailer
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'workatdigitifyu@gmail.com';
    $mail->Password = 'ibpp enjv okvy dwks'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('workatdigitifyu@gmail.com', 'Aabiance Verification');
    $mail->addAddress($email, $name); 
    
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code for Aabiance Inquiry';
    $mail->Body    = "
        <h3>Email Verification Required</h3>
        <p>Your one-time verification code for the <strong>{$course}</strong> inquiry is:</p>
        <h1 style='color: #3c3db4; font-size: 30px;'>{$otp}</h1>
        <p>This code is valid for 5 minutes.</p>
        <p>Please return to the website and enter this code to complete your submission.</p>
    ";
    $mail->AltBody = "Your verification code for the {$course} inquiry is: {$otp}. This code is valid for 5 minutes.";
    
    $mail->send(); 

    // 4. Redirect back to the originating page to show the OTP entry form (Step 2)
    // We add the status=sent to trigger the success message on the form.
    header('Location: ' . $referringPage . '?email=' . urlencode($email) . '&status=sent');
    exit();
}

// Helper to sanitize course name for URL slug
function get_course_slug($courseName) {
    return str_replace(' ', '-', strtolower($courseName));
}

// If accessed without POST data, redirect home
header('Location: /');
exit();
?>