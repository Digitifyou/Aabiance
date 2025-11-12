<footer class="footerSection">
			<article>
				<aside>
					<a href="https://aabiance.com/"><img src="../assets/img/Aabiance-Logo-296x110.png" alt="logo" fetchpriority="high"></a>
					<h4>Aabiance Technology : Your Gateway to Tech Excellence! Unlock your potential with cutting-edge
						training in IT, software development, and more. Experienced instructors, hands-on learning, and
						industry-recognized certifications, all at one place. Elevate your skills and career prospects with
						Aabiance!
					</h4>
					<p>Can't find what you're looking for? Get help from our experts.</p>
					<h3><a href="mailto:mark@aabiance.com">mark@aabiance.com</a></h3>
					<div class="footer-social">
						<a href="https://www.facebook.com/AabianceTechnology"><i class="fa-brands fa-facebook-f"></i></a>
						<a href="https://www.instagram.com/aabiance_technology/"><i class="fa-brands fa-instagram"></i></a>
						<a href="https://in.linkedin.com/company/aabiance-technology"><i
							class="fa-brands fa-linkedin-in"></i></a>
						<a href="https://www.youtube.com/@AabianceTechnology"><i class="fa-brands fa-youtube"></i></a>
						<a href="https://twitter.com/Aabiance"><i class="fa-brands fa-x-twitter"></i></a>
					</div>
				</aside>
				<aside>
					<h3>Student Resources</h3>
					<ul>
						<li><a href="https://aabiance.com/courses/#">Student Login</a></li>
						<li><a href="https://aabiance.com/blog/">Blogs</a></li>
						<li><a href="https://aabiance.com/frequently-asked-questions/">FAQ</a></li>
						<li><a href="https://aabiance.com/reviews/">Reviews</a></li>
						<li><a href="https://aabiance.com/events">Events / Workshops</a></li>
					</ul>
				</aside>
				<aside>
					<h3>Trainers</h3>
					<ul>
						<li><a href="https://aabiance.com/instructors/">All Instructors</a></li>
						<li><a href="https://aabiance.com/courses/#">Trainers Login</a></li>
						<li><a href="https://aabiance.com/become-an-instructor/">Become an Instructor</a></li>
					</ul>
				</aside>
				<aside>
					<h3>Links</h3>
					<ul>
						<li><a href="https://aabiance.com/contact-us/">Contact Us</a></li>
						<li><a href="https://aabiance.com/about-us/">About Us</a></li>
						<li><a href="https://aabiance.com/policies/">Policies</a></li>
					</ul>
				</aside>
			</article>
			<br>
			<article>
				<div class="pune_mumbai_links">
					<h1>Trending courses in popular cities</h1>
					<p>
						<a href="../aws-certification-in-pune/ ">AWS Certification in Pune</a> | <a href="../pmp-certification-in-pune/">PMP Certification in Pune</a> | <a href="../agile-scrum-master-certification-in-pune/">Agile Scrum Master Certification in Pune</a> | <a href="../aws-certification-in-mumbai/ ">AWS Certification in Mumbai</a> | <a href="../pmp-certification-in-mumbai/">PMP Certification in Mumbai</a> | <a href="../agile-scrum-master-certification-in-mumbai/">Agile Scrum Master Certification in Mumbai</a>
					</p>
				</div>
			</article>
			<article>
				<p>PMP, PMI, PMBOK, CAPM, PgMP, PfMP, ACP, PBA, RMP, SP, and OPM3 are registered marks of the Project
					Management Institute, Inc. | ITIL® is a registered trade mark of AXELOS Limited, used under permission
					of AXELOS Limited. All rights reserved. | IT Infrastructure Library is a [registered] trade mark of
					AXELOS Limited used, under permission of AXELOS Limited. All rights reserved. | The Swirl logo™ is a
					trade mark of AXELOS Limited, used under permission of AXELOS Limited. All rights reserved. | PRINCE2®
					is a [registered] trade mark of AXELOS Limited, used under permission of AXELOS Limited. All rights
					reserved.
				</p>
			</article>
		</footer>
		<section class="copyright">
			© 2024 Aabiance. All Rights Reserved | Digital Partner PromozSquare
		</section>
		<div id="popup"
			style="display:none; flex-direction: column; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); border-top-right-radius: 0; z-index: 999; text-align: center;">
			<?php 
			// Include the form component for the popup. 
			include 'form.php'; 
			?>
		</div>
		<a target="_new"
			href="https://api.whatsapp.com/send?phone=918925599449&amp;forceIntent=true&amp;load=loadInIOSExternalSafari"
			class="social-icon telephone d-none d-md-block"><img
			style="width:60px; position:fixed; bottom:20px; left:30px; z-index:10009; opacity:1; display:block;"
			src="../assets/img/whatsapp.png" loading="lazy" rel="preload" class="lazyload" alt="whatsapp" fetchpriority="high"/> </a>
        
        <script>
			function showPopup() {
			    document.getElementById('popup').style.display = 'flex';
			}
			function hidePopup() {
			    document.getElementById('popup').style.display = 'none';
			}
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function () {
			    const slides = document.querySelectorAll('.slide');
			    const dots = document.querySelectorAll('.dot');
			    let currentIndex = 0;
			    function showSlides(index) {
			        if (index >= slides.length - 4) {
			            index = 0;
			        } else if (index < 0) {
			            index = slides.length - 4;
			        }
			        const offset = index * -20;
			        document.querySelector('.slider').style.transform = `translateX(${offset}%)`;
			        dots.forEach((dot, dotIndex) => {
			            if (dotIndex === index / 4) {
			                dot.classList.add('active');
			            } else {
			                dot.classList.remove('active');
			            }
			        });
			        currentIndex = index;
			    }
			    dots.forEach((dot, index) => {
			        dot.addEventListener('click', () => {
			            showSlides(index * 4);
			        });
			    });
			    // Auto slide every 2 seconds
			    setInterval(() => {
			        showSlides(currentIndex + 1);
			    }, 5000);
			    showSlides(0);
			});
			        const scrollTContainer = document.querySelector('.aside-Testimonials-AA-lp');
			        if (scrollTContainer) {
			            const autoScrollSpeed = 1;
			            let scrollDirection = 1;
			            function initiateAutoScroll() {
			                scrollTContainer.scrollLeft += autoScrollSpeed * scrollDirection;
			                // Reverse direction if the end or start of the container is reached
			                if (scrollTContainer.scrollLeft + scrollTContainer.clientWidth >= scrollTContainer.scrollWidth || scrollTContainer.scrollLeft === 0) {
			                    scrollDirection *= -1;
			                }
			                requestAnimationFrame(initiateAutoScroll);
			            }
			            initiateAutoScroll();
			        }
			const scrollWContainer = document.querySelector('.img-why-aabiance-AA-lp');
			if (scrollWContainer) {
			    const autoScrollSpeed = 1;
			    let scrollDirection = 1;
			    function initiateAutoScroll() {
			        scrollWContainer.scrollLeft += autoScrollSpeed * scrollDirection;
			        // Reverse direction if the end or start of the container is reached
			        if (scrollWContainer.scrollLeft + scrollWContainer.clientWidth >= scrollWContainer.scrollWidth || scrollWContainer.scrollLeft === 0) {
			            scrollDirection *= -1;
			        }
			        requestAnimationFrame(initiateAutoScroll);
			    }
			    initiateAutoScroll();
			}
		</script>
		<script>
			window.onload = function () {
			    const scrollContainer = document.querySelector('.clase-Content-main-AA-lp');
			    if (scrollContainer) {
			        const autoScrollSpeed = 1;
			        let scrollDirection = 1;
			        function initiateAutoScroll() {
			            scrollContainer.scrollLeft += autoScrollSpeed * scrollDirection;
			            // Reverse direction if the end or start of the container is reached
			            if (scrollContainer.scrollLeft + scrollContainer.clientWidth >= scrollContainer.scrollWidth || scrollContainer.scrollLeft === 0) {
			                scrollDirection *= -1;
			            }
			            requestAnimationFrame(initiateAutoScroll);
			        }
			        initiateAutoScroll();
			    }
			    // Second functionality: Auto-scroll for .recentBatch article aside images
			    const recentBatchContainer = document.querySelector('.recentBatch article aside');
			    const scrollSpeed = 1;
			    let direction = 1;
			    function autoScroll() {
			        recentBatchContainer.scrollLeft += scrollSpeed * direction;

			        if (recentBatchContainer.scrollLeft + recentBatchContainer.clientWidth >= recentBatchContainer.scrollWidth || recentBatchContainer.scrollLeft === 0) {
			            direction *= -1;
			        }
			        requestAnimationFrame(autoScroll);
			    }
			    autoScroll();
			};
		</script>
        
		<script>
			document.addEventListener("DOMContentLoaded", function () {
			setTimeout(function () {
			    (function(w, d) { w.CollectId = "5ab9fc52aef929a4fb8a00aa"; var h = d.head || d.getElementsByTagName("head")[0]; var s = d.createElement("script"); s.setAttribute("type", "text/javascript"); s.async=true; s.setAttribute("src", "https://collectcdn.com/launcher.js"); h.appendChild(s); })(window, document);
			}, 7000); // Delay loading by 3 seconds
			});
		</script>
	</body>
</html>