<?php
session_start();

// Check if there is pending data in the session
if (!isset($_SESSION['otp_data'])) {
    header('Location: /'); // Redirect if no pending submission data
    exit();
}

$pendingEmail = htmlspecialchars($_GET['email'] ?? 'your email'); 
$courseName = htmlspecialchars($_SESSION['otp_data']['course'] ?? 'Course');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - <?php echo $courseName; ?></title>
    <link rel="stylesheet" href="../index.css"> 
    <link rel="shortcut icon" href="/assets/img/fav.png" type="image/x-icon">
    <script src="https://kit.fontawesome.com/f70334b4f8.js" crossorigin="anonymous" defer></script>
    <style>
        .Content-Banner-AA-lp { 
            /* Simple centering for the verification form */
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
        }
        .verification-form-container {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .verification-form-container input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
            font-size: 18px;
        }
        .verification-form-container button {
            width: 100%;
            padding: 12px;
            background-color: #ff3e67;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .verification-form-container button:hover {
            background-color: #e0365b;
        }
    </style>
</head>
<body>
    <header class="headerSection">
        </header>
    
    <section class="Banner-AA-lp" id="Banner" style="min-height: 500px; padding: 50px 0;">
        <article style="text-align: center; max-width: 800px; margin: 0 auto;">
            <aside class="Content-Banner-AA-lp">
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 36px;"><span class="brand-color">Email Verification</span></h2>
                </div>
                <p style="font-size: 18px; margin-bottom: 20px;">
                    We've sent a 6-digit verification code to: <strong><?php echo $pendingEmail; ?></strong>
                </p>
                
                <div class="verification-form-container">
                    <form id="otpForm" action="../core/mail.php" method="POST">
                        <input type="number" name="otp_input" placeholder="Enter OTP Code" required maxlength="6" pattern="\d{6}">
                        
                        <input type="hidden" name="verification_step" value="1"> 
                        
                        <input type="hidden" name="email" value="<?php echo $pendingEmail; ?>"> 

                        <button type="submit">Verify Code and Complete Inquiry</button>
                    </form>
                </div>

                <p style="font-size: 14px; color: #555; margin-top: 20px;">
                    Code valid for 5 minutes. Didn't receive the email? Check your spam folder or contact support.
                </p>
            </aside>
        </article>
    </section>

    <?php // include '../components/footer.php'; ?> 
    
    <footer class="footerSection">...</footer>
    <section class="copyright">... </section>

</body>
</html>