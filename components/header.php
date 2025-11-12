<?php

// 📢 START SESSION HERE ONCE, before any HTML or output.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define default values for variables to be overridden in each course's index.php
if (!isset($pageTitle)) $pageTitle = "Aabiance Course Certification Training";
if (!isset($metaDescription)) $metaDescription = "Unlock new career opportunities in agile project management with certified courses from Aabiance.";
if (!isset($canonicalUrl)) $canonicalUrl = "https://aabiance.com./";
if (!isset($courseName)) $courseName = "Default Course";
if (!isset($price)) $price = 0;
if (!isset($trainerName)) $trainerName = "Aabiance Trainer";
if (!isset($trainerImage)) $trainerImage = "https://aabiance.com/wp-content/uploads/SCM-badge-150x150.png";
if (!isset($ratingValue)) $ratingValue = 4.5;
if (!isset($ratingCount)) $ratingCount = 100;
if (!isset($reviewCount)) $reviewCount = 50;
if (!isset($enrollment)) $enrollment = 1000;
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title><?php echo $pageTitle; ?></title>
		<meta name="description" content="<?php echo $metaDescription; ?>">
		<script src="https://kit.fontawesome.com/f70334b4f8.js" crossorigin="anonymous" defer></script>
		
		<link rel="stylesheet" href="../assets/css/style.css?ver=1.0">
		<link rel="shortcut icon" href="../assets/img/fav.png" type="image/x-icon">
		<link href="../assets/font/stylesheet.css" rel="stylesheet" type="text/css" />
		<link rel="preload" as="image" href="../assets/img/asm.webp">
		<link rel="preload" href="../assets/font/Gordita-Black.woff2" as="font" type="font/woff2" crossorigin="anonymous">
		<script type="application/ld+json">
			{
			  "@context": "https://schema.org/",
			  "@id": "<?php echo $canonicalUrl; ?>",
			  "@type": "Course",
			  "name": "<?php echo $courseName; ?>",
			  "description": "<?php echo $metaDescription; ?>",
			  "publisher": {
			    "@type": "Organization",
			    "name": "Aabiance",
			    "url": "https://aabiance.com/"
			  },
			  "provider": {
			    "@type": "Organization",
			    "name": "Aabiance Technology",
			    "url": "https://aabiance.com/"
			  },
			  "image": [
			    "https://aabiance.com./ASM.png"
			  ],
			  "aggregateRating": {
			    "@type": "AggregateRating",
			    "ratingValue": <?php echo $ratingValue; ?>,
			    "ratingCount": <?php echo $ratingCount; ?>,
			    "reviewCount": <?php echo $reviewCount; ?>
			  },
			  "offers": [{
			    "@type": "Offer",
			    "category": "Paid",
			    "priceCurrency": "INR",
			    "price": <?php echo $price; ?>
			  }],
			  "totalHistoricalEnrollment": <?php echo $enrollment; ?>,
			  "datePublished": "2024-03-21",
			  "educationalLevel": "Advanced",
			  "inLanguage": "en",
			  "availableLanguage": ["Tamil", "en"],
			  "hasCourseInstance": [
			  {
			    // Blended, instructor-led course meeting 3 hours per day in July.
			    "@type": "CourseInstance",
			    "courseMode": "Online",
			    "location": "Aabiance Technology",
			    "courseSchedule": {
			      "@type": "Schedule",
			      "duration": "PT3H",
			      "repeatFrequency": "Weekend",
			      "repeatCount": 21,
			      "startDate": "2024-10-12",
			      "endDate": "2024-10-13"
			    },
			    "instructor": [{
			      "@type": "Person",
			      "name": "<?php echo $trainerName; ?>",
			      "description": "Trainer at Aabiance Technology",
			      "image": "<?php echo $trainerImage; ?>"
			    }]
			  },
			  {
			    // Online self-paced course that takes 2 days to complete.
			    "@type": "CourseInstance",
			    "courseMode": "Online",
			    "courseWorkload": "P2D"
			  }]
			}
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function () {
			  setTimeout(function () {
			    window.dataLayer = window.dataLayer || [];
			    function gtag() { dataLayer.push(arguments); }
			    gtag('js', new Date());

			    gtag('config', 'G-PFZWDW7K17');

			    (function (c, l, a, r, i, t, y) {
			        c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments) };
			        t = l.createElement(r); t.async = 1; t.src = "https://www.clarity.ms/tag/" + i;
			        y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
			    })(window, document, "clarity", "script", "mze7oex7kh");


			    (function (w, d, s, l, i) {
			        w[l] = w[l] || []; w[l].push({
			            'gtm.start':
			                new Date().getTime(), event: 'gtm.js'
			        }); var f = d.getElementsByTagName(s)[0],
			            j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
			                'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
			    })(window, document, 'script', 'dataLayer', 'GTM-KC36J73');

			    loadScript('https://www.google.com/recaptcha/api.js', true, true);
			    loadScript('https://www.googletagmanager.com/gtag/js?id=G-PFZWDW7K17', true, true);

			  }, 7000); // Delay loading by 3 seconds
			});
		</script>
	</head>
	<body>
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KC36J73" height="0" width="0"
			style="display:none;visibility:hidden"></iframe></noscript>
		<header class="headerSection">
			<div>
				<article class="topHead-headerSection">
					<aside class="mail-topHead-headerSection">
						<a href="tel:+91 8925599449"><i class="fa-solid fa-phone"></i> +91 89255 99449</a>
						<span></span>
						<a href="mailto: mark@aabiance.com"><i class="fa-solid fa-envelope"></i> mark@aabiance.com</a>
					</aside>
					<aside class="socialmedia-topHead-headerSection">
						<a href="https://www.facebook.com/AabianceTechnology"><i class="fa-brands fa-facebook-f"></i></a>
						<a href="https://www.instagram.com/aabiance_technology/"><i class="fa-brands fa-instagram"></i></a>
						<a href="https://in.linkedin.com/company/aabiance-technology"><i
							class="fa-brands fa-linkedin-in"></i></a>
						<a href="https://www.youtube.com/@AabianceTechnology"><i class="fa-brands fa-youtube"></i></a>
						<a href="https://twitter.com/Aabiance"><i class="fa-brands fa-x-twitter"></i></a>
					</aside>
				</article>
			</div>
			<article class="mainhead-headerSection">
				<aside class="logo-mainhead-headerSection">
					<a href="https://aabiance.com/"><img src="../assets/img/Aabiance-Logo-296x110.png" alt="logo" fetchpriority="high"></a>
				</aside>
				<aside class="menu-mainhead-headerSection">
					<button class="mobile-menu-toggle">
					☰
					</button>
					<ul class="menu-items">
						<li><a href="https://aabiance.com/">Home</a></li>
						<li>
							<a href="#">All Course <i class="fa-solid fa-angle-down"></i></a>
							<ul class="course-drap-down">
								<li>
									<a href="#">Agile & Scrum <i class="fa-solid fa-angle-down"></i></a>
									<ul class="agile-course-drap-down">
										<li><a href="../agile-scrum-master-certification-and-training-course/">Agile Scrum Master Certification</a></li>
										<li><a href="../csm-certification-training-course/">Certified Scrum Master Certification</a></li>
										<li><a href="../psm-certification-training-course/">Professional Scrum Master I Certification</a></li>
										<li><a href="../psm-advance-certification-training-course/">Professional Scrum Master II Certification</a></li>
									</ul>
								</li>
								<li>
									<a href="#">Cloud Computing <i class="fa-solid fa-angle-down"></i></a>
									<ul class="agile-course-drap-down">
										<li><a href="../aws-certification-training-course-for-solutions-architect/">AWS Solutions Architect Certification</a></li>
										<li><a href="../microsoft-azure-with-AZ-104/">Microsoft Certified Azure Administrator Associate AZ-104</a></li>
										<li><a href="../microsoft-azure-with-AZ-204/">Microsoft Azure Developer Associate AZ-204 Certification</a></li>
										<li><a href="../microsoft-azure-with-AZ-305/">Microsoft Certified Azure Administrator Associate AZ-305</a></li>
										<li><a href="../microsoft-azure-with-AZ-400/">Microsoft Certified Azure Administrator Associate AZ-400</a></li>
									</ul>
								</li>
								<li>
									<a href="../pmp-certification-training-course/">PMP
									Certification</a>
								</li>
								<li>
									<a href="#">Quality Management <i class="fa-solid fa-angle-down"></i></a>
									<ul class="agile-course-drap-down">
										<li><a href="../EXIN-LSSA-lean-six-sigma-yellow-belt-certification/">Lean six sigma Yellow belt certification</a></li>
										<li><a href="../EXIN-LSSA-lean-six-sigma-green-belt-certification/">Lean six sigma Green belt certification</a></li>
										<li><a href="../EXIN-LSSA-lean-six-sigma-black-belt-certification/">Lean six sigma Black belt certification</a></li>
									</ul>
								</li>
								<li>
									<a href="#">IT Service Management <i class="fa-solid fa-angle-down"></i></a>
									<ul class="agile-course-drap-down">
										<li><a href="../EXIN-bussiness&service-management-verism™/">VeriSM™ Foundation Certification</a></li>
										<li><a href="../exin-siam-foundation-certification/">EXIN SIAM™ Foundation Certification</a></li>
									</ul>
								</li>
							</ul>
						</li>
						<li>
							<a href="https://aabiance.com/blogs/">Resources <i class="fa-solid fa-angle-down"></i></a>
							<ul class="course-drap-down">
								<li><a href="https://aabiance.com/blogs/">Blogs</a></li>
								<li>
									<a href="#">Free Resources <i class="fa-solid fa-angle-down"></i></a>
									<ul class="agile-course-drap-down">
										<li><a href="https://aabiance.com/resources/">E-Book</a></li>
										<li><a href="https://aabiance.com/case-study/">Case Study</a></li>
									</ul>
								</li>
							</ul>
						</li>
						<li><a href="https://aabiance.com/become-an-instructor/">Become an Instructor</a></li>
						<li><a href="https://aabiance.com/live-class-training-calendar/">Live Class Training Calendar</a>
						</li>
					</ul>
				</aside>
			</article>
		</header>