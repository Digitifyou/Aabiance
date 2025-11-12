<?php
// core/mail.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// PHPMailer path needs to be correct relative to core/
require 'PHPMailer/PHPMailerAutoload.php'; 

// Check if this submission came from the OTP verification step
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verification_step'])) {
    
    // 1. Check for valid session data
    if (!isset($_SESSION['otp_data'])) {
        header('Location: ../thank-you/index.php?course=Verification_Failed&status=expired');
        exit();
    }
    
    $sessionData = $_SESSION['otp_data'];
    $submittedOTP = isset($_POST['otp_input']) ? htmlspecialchars(trim($_POST['otp_input'])) : '';
    
    // Get the slug passed from the form for correct error redirection
    $courseSlug = isset($_POST['course_slug']) ? htmlspecialchars($_POST['course_slug']) : get_course_slug($sessionData['course']);
    $errorRedirect = '../' . $courseSlug . '/index.php';
    
    // 2. Validate OTP and Expiry Time
    if (time() > $sessionData['expiry']) {
        unset($_SESSION['otp_data']);
        header('Location: ' . $errorRedirect . '?status=expired'); 
        exit();
    }
    
    if ($submittedOTP != $sessionData['otp']) {
        header('Location: ' . $errorRedirect . '?status=invalid'); 
        exit();
    }
    
    // --- OTP IS VALIDATED AND VERIFIED. PROCEED WITH LEAD PROCESSING ---
    
    // 3. Extract confirmed data from session
    $name = $sessionData['name'];
    $email = $sessionData['email'];
    $phone = $sessionData['phone'];
    $course = $sessionData['course']; 
    $Profession = $sessionData['Profession'];
    $Experience = $sessionData['Experience'];
    $Qualification = $sessionData['Qualification']; 
    $webPage = $course . ' Page';

    // 4. Send Lead Email (to staff/admin)
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'workatdigitifyu@gmail.com';
    $mail->Password = 'ibpp enjv okvy dwks';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('workatdigitifyu@gmail.com', 'Aabiance');
    $mail->addAddress('digitifyuads@gmail.com', 'Aabiance');
    
    $mail->isHTML(true);
    $mail->Subject = 'FINAL LEAD (Verified): ' . $course;
    $mail->Body    = "
        <h3>NEW VERIFIED COURSE INQUIRY</h3>
        <p><strong>Name:</strong> {$name}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Current Profession:</strong> {$Profession}</p>
        <p><strong>Experience:</strong> {$Experience}</p>
        <p><strong>Qualification:</strong> {$Qualification}</p>
        <p><strong>Course:</strong> {$course}</p>
        <p><strong>Source Page:</strong> {$webPage}</p>
    ";
    $mail->AltBody = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nProfession: {$Profession}\nExperience: {$Experience}\nQualification: {$Qualification}\nCourse: {$course}\nSource: {$webPage}";
    
    $mail->send();

    // 5. Google Sheet Integration
    $googleAppsScriptUrl = 'https://script.google.com/macros/s/AKfycbzQDI1B5omCUJNFURXRhtSxA7gdVPW2x9Ej3QJW7Kjell4YaFTWW9BzkLW-p5FCo61a/exec';
    $leadData = array(
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'course' => $course,
        'Profession' => $Profession,
        'Experience' => $Experience,
        'Qualification' => $Qualification, 
        'WebPage' => $webPage
    );
    $options = array(
        'http' => array(
            'header'  => "Content-type: application/json",
            'method'  => 'POST',
            'content' => json_encode($leadData),
        ),
    );
    $context  = stream_context_create($options);
    @file_get_contents($googleAppsScriptUrl, false, $context);

    // 6. Final Redirect to Thank You Page
    unset($_SESSION['otp_data']); // Final cleanup
    header('Location: ../thank-you.php?course=' . urlencode($course)); 
    exit();

} else {
    // If accessed directly or without correct post data, redirect home
    header('Location: /');
    exit();
}

// Helper to sanitize course name for URL slug
function get_course_slug($courseName) {
    return str_replace(' ', '-', strtolower($courseName));
}
?>