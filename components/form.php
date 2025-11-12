<?php
// === components/form.php ===

// We rely on the parent file (index.php) or its included header to start the session.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Variables inherited from the main course page
if (!isset($courseName)) $courseName = "Unknown Course";

// --- Form State Logic ---
$otp_sent = isset($_SESSION['otp_data']) && (time() < $_SESSION['otp_data']['expiry']);
$pendingEmail = $otp_sent ? htmlspecialchars($_SESSION['otp_data']['email']) : '';

// Handle error/status messages from OTP scripts via URL query string
$status = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : '';
$errorMessage = '';

if ($status == 'invalid') {
    $errorMessage = '❌ Invalid OTP. Please try again.';
} elseif ($status == 'expired') {
    $errorMessage = '⏳ OTP Expired. Please fill out the form to get a new code.';
    unset($_SESSION['otp_data']); // Clear data to show Step 1
    $otp_sent = false;
    $pendingEmail = '';
} elseif ($status == 'sent') {
    $errorMessage = '✅ A verification code has been sent to ' . $pendingEmail;
}
// --- End Form State Logic ---

// Function to construct the URL slug for redirecting back to the course page
function get_course_slug($courseName) {
    return str_replace(' ', '-', strtolower($courseName));
}
$currentCourseSlug = get_course_slug($courseName);
?>

<article class="form-design-main-AA-lp" style="min-width: 400px;">
    <h3><span class="spanform">20%</span> off!</h3>
    <h2>Enquire Now</h2>

    <?php if ($errorMessage): ?>
        <p style="color: <?php echo ($status == 'invalid' || $status == 'expired') ? '#ff3e67' : '#3c3db4'; ?>; 
                  font-weight: bold; margin-bottom: 15px;"><?php echo $errorMessage; ?></p>
    <?php endif; ?>

    <?php if ($otp_sent): ?>
        <p style="margin-bottom: 20px;">
            Please enter the 6-digit code sent to **<?php echo $pendingEmail; ?>** to complete your inquiry.
        </p>
        
        <form id="otpForm" action="../core/mail.php" method="POST">
            <input type="number" name="otp_input" placeholder="Enter 6-Digit OTP" required 
                   maxlength="6" pattern="\d{6}" inputmode="numeric" style="text-align: center;">

            <input type="hidden" name="verification_step" value="1"> 
            <input type="hidden" name="course_slug" value="<?php echo $currentCourseSlug; ?>">
            
            <button type="submit" id="verifyBtn" class="form-submit-btn">Verify Code</button>
            <p style="font-size: 12px; margin-top: 10px;">
                <a href="../<?php echo $currentCourseSlug; ?>/index.php?status=expired" 
                   style="color: #3c3db4; text-decoration: none;">Didn't receive it? Click here to restart</a>
            </p>
        </form>

    <?php else: ?>
        <form id="myForm" action="../core/otp_send.php" method="POST">
            <input required type="text" placeholder="Name *" id="name" name="name">
            <input required type="email" placeholder="Email *" id="email" name="email">
            <input required type="tel" placeholder="Phone Number *" id="phone" name="phone">
            
            <input name="Profession" placeholder="Current Profession" id="Profession">
            <select name="Experience" id="Experience" required>
                <option value="">Select Experience *</option>
                <option value="3 - 5 Year Experience">3 - 5 Year Experience</option>
                <option value="5 - 10 Year Experience">5 - 10 Year Experience</option>
                <option value="10 - 20 Year Experience">10 - 20 Year Experience</option>
                <option value="20+ Year Experience">20+ Year Experience</option>
            </select>
            <input name="Qualification" placeholder="Qualification (Optional)" id="Qualification">

            <input type="hidden" name="course" value="<?php echo $courseName; ?>">
            
            <div required class="g-recaptcha" data-sitekey="6Lc6fwwqAAAAAJtkISIr6RVsaaxdCoi3nrqFbF1d"></div>
            
            <button type="submit" id="submitBtn" class="form-submit-btn">Get Verification Code</button>
        </form>
    <?php endif; ?>
</article>

<script>
    // Handles the loading state for Step 1
    document.addEventListener('DOMContentLoaded', function() {
        const formElement = document.getElementById('myForm');
        if (formElement) {
            formElement.addEventListener('submit', function (event) {
                if (!formElement.checkValidity()) {
                    return; 
                }
                var submitBtn = document.getElementById('submitBtn');
                submitBtn.innerHTML = 'Sending Code...';
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
            });
        }
    });

    // Handles the loading state for Step 2
    document.addEventListener('DOMContentLoaded', function() {
        const otpForm = document.getElementById('otpForm');
        if (otpForm) {
            otpForm.addEventListener('submit', function (event) {
                var verifyBtn = document.getElementById('verifyBtn');
                verifyBtn.innerHTML = 'Verifying...';
                verifyBtn.disabled = true;
                verifyBtn.classList.add('loading');
            });
        }
    });
</script>