<?php
// === START: PAGE-SPECIFIC DATA DEFINITIONS (Used by components/header.php and components/form.php) ===
$pageTitle = "Thank You! Inquiry Received | Aabiance Technology";
$metaDescription = "Thank you for your inquiry. A member of the Aabiance team will contact you shortly.";
$canonicalUrl = "https://aabiance.com/courses/thank-you/";
$courseName = "Form Submission Confirmation"; // Generic for the thank you page
$price = 0; 
$trainerName = ""; 
$trainerImage = ""; 
$ratingValue = 0;
$ratingCount = 0;
$enrollment = 0;

// Customize the title based on URL parameter (e.g., from Mail.php redirect)
$submittedCourse = isset($_GET['course']) ? htmlspecialchars($_GET['course']) : 'your inquiry';
// === END: PAGE-SPECIFIC DATA DEFINITIONS ===

// Assuming components are located one directory up (../components/)
include './components/header.php'; 
?>

    <section class="Banner-AA-lp" id="Banner" style="min-height: 500px; padding: 50px 0;">
        <article style="text-align: center; max-width: 800px; margin: 0 auto;">
            <aside class="Content-Banner-AA-lp" style="flex-basis: 100%;">
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 36px;">Thank You! Your Inquiry is Received.</h2>
                </div>
                <p style="font-size: 18px; line-height: 1.6; width: 100%;">
                    We appreciate your interest in <?php echo $submittedCourse; ?> with Aabiance Technology.
                </p>
                <p style="font-size: 18px; line-height: 1.6; width: 100%">
                    A member of our team will review your request and get back to you within 24 hours.
                    In the meantime, feel free to explore our most popular courses below.
                </p>
                <div style="margin-top: 40px;">
                    <a href="https://aabiance.com/" style="text-decoration: none;">
                        <button style="
                            background-color: #393AA0; 
                            color: white; 
                            padding: 12px 25px; 
                            border: none; 
                            border-radius: 5px; 
                            font-size: 16px; 
                            cursor: pointer;
                        ">
                            Back to Home Page
                        </button>
                    </a>
                </div>
                
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                    <p style="font-size: 14px; color: #555;">
                        Have urgent questions? Call us directly: 
                        <a href="tel:+918925599449" style="color: #ff3e67; text-decoration: none;">+91 89255 99449</a>
                    </p>
                </div>

            </aside>
        </article>
    </section>

    
    
<?php
// Assuming components are located one directory up (../components/)
include './components/footer.php';
?>