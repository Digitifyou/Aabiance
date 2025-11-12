<?php
// === START: PAGE-SPECIFIC DATA DEFINITIONS (Used by components/header.php and components/form.php) ===
$pageTitle = "Certified Scrum Master (CSM) Certification Training | Aabiance Technology";
$metaDescription = "Enroll in CSM Certification courses and training in Chennai at Aabiance Technology. Get hands-on experience and certification to become an CSM expert. Boost your career with our comprehensive CSM Certification training programs";
$canonicalUrl = "https://aabiance.com/courses/csm-certification-training-course/";
$courseName = "Certified Scrum Master (CSM) Certification"; // Used in Form/H2
$price = 27000;
$trainerName = "Shiva Kumar"; 
$trainerImage = "https://aabiance.com/wp-content/uploads/SCM-badge-150x150.png"; // Placeholder
$ratingValue = 4.6;
$ratingCount = 654;
$reviewCount = 450;
$enrollment = 12345;
// === END: PAGE-SPECIFIC DATA DEFINITIONS ===

// 1. Include the centralized header component. This replaces the entire <head> and opening <body>/header.
include '../components/header.php'; 
?>

    <section class="Banner-AA-lp" id="Banner">
        <article>
            <aside class="Content-Banner-AA-lp">
                <div>
                    <h2>Advance Your Career with a <span class="brand-color">Certified Scrum Master</span> Certification</h2>
                </div>
                <span>Advance your career with CSM certification, gaining agile expertise and leadership skills to
                    unlock new opportunities in today’s business world.</span>
                <div class="google-lp">
                    <div>
                        <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star-half"></i></span>
                        <p><a href="">4.6 out of 5 based on 654 votes</a></p>
                    </div>

                    <div>
                        <span><img src="../assets/img/google.png" alt="google"> 4.2/5</span>
                        <span><i style="color: blue;" class="fa-brands fa-facebook"></i> 4.9/5</span>
                        <span><img src="../assets/img/jd.png" alt="jd"> 4.8/5</span>
                    </div>
                </div>
                <div class="training-partner-lp">
                    <h6>Accreditations</h6>
                    <div>
                        <img src="../assets/img//course-logo/csm.png" alt="csm">
                    </div>
                </div>
                <button id="btn-click" onclick="showPopup()">Enquire Now</button>

            </aside>
            <img id="do-img" src="../assets/img/edumall-shape-grid-dots-02.png" alt="sample">
            <aside class="img-Banner-AA-lp">
                <img src="../assets/img/banner/csm.png" alt="banner">
            </aside>
        </article>
    </section>

    <section class="about-AA-lp" id="AboutUs">
        <article>
            <aside class="img-about-AA-lp">
                <img src="../assets/img/b2.png" alt="b2">
            </aside>
            <aside class="content-about-AA-lp">
                <h2>Succeed With <span class="brand-color">Aabiance</span></h2>

                <p><b>Master Agile with Confidence:</b> Achieve your Certified Scrum Master (CSM) certification on the
                    first try with our expertly crafted learning path.</p>
                <p><b>Proven Success:</b> Utilize our reliable program, designed to align with the latest Agile Scrum
                    Master (CSM) standards for assured results.</p>
                <p><b>Stay Ahead Professionally:</b> Equip yourself with the knowledge and skills needed to excel in
                    your Certified Scrum Master (CSM) role and advance your career.</p>
            </aside>
        </article>
    </section>

    <section class="main-AA-lp">
        <article>
            <aside class="content-main-AA-lp">

                <main id="KeyBanefits">
                    <h2>Key <span class="brand-color">Benefits:</span></h2>
                    <ul class="ul-content-main-AA-lp">
                        <li>16 Hours of Live, Interactive Training</li>
                        <li>Practice with 4 Premium Mock Exams</li>
                        <li>Accumulate 16 PDUs and 16 SEUs for Ongoing Education</li>
                        <li>Experience Real-World Simulations and Exercises</li>
                        <li>Instruction from Top Scrum Alliance Certified Trainers</li>
                        <li>Unlimited Access to Scrum Support Sessions</li>
                        <li>Thorough Exam Preparation and Assistance</li>
                        <li>Access to the Largest Global Scrum Network</li>
                        <li>2-Year Membership with Scrum Alliance Included</li>
                    </ul>
                </main>

                <main class="why-aabiance-AA-lp" id="WhyAabiance">
                    <h2>Why <span class="brand-color">Aabiance?</span></h2>
                    <div class="img-why-aabiance-AA-lp">
                        <img id="why1" src="../assets/img/whyAA/Why-1.png" alt="aabiance">
                        <img id="why2" src="../assets/img/whyAA/Why-2.png" alt="aabiance">
                        <img id="why3" src="../assets/img/whyAA/Why-3.png" alt="aabiance">
                        <img id="why4" src="../assets/img/whyAA/Why-4.png" alt="aabiance">
                        <img id="why5" src="../assets/img/whyAA/Why-5.png" alt="aabiance">
                        <img id="why6" src="../assets/img/whyAA/Why-6.png" alt="aabiance">
                    </div>

                </main>

                <main class="career-sal-AA-lp" id="WhyAWS">
                    <h2>Why Get <span class="brand-color">CSM Certified</span></h2>
                    <img style="width:100%; margin: 20px 0;" src="../assets/img/job/csm-job.png" alt="Aabiance">
                </main>
                <main class="img-AA-lp" id="RoadMap">
                    <h2>Your Road Map to <span class="brand-color">CSM Certification</span></h2>
                    <img src="../assets/img/sty.png" alt="certification">
                </main>

                <main id="LiveSessions">
                    <h2>Learn In Expert-Led <span class="brand-color">Live Sessions</span></h2>
                    <nav class="clase-Content-main-AA-lp" id="scrolling-container">

                        <div class="next-clase-Content-main-AA-lp">
                            <h4 class="brand-color">CSM Certification</h4>
                            <table>
                                <tr>
                                    <td><i class="fa-regular fa-calendar"></i></td>
                                    <td class="asmdate1"></td>
                                </tr>
                                <tr>
                                    <td><i class="fa-regular fa-clock"></i></td>
                                    <td>10:00 AM - 05:00 PM (IST)</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-laptop"></i></td>
                                    <td>Offline, Weekend Batch</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-language"></i></td>
                                    <td>Language: English</td>
                                </tr>
                            </table>
                            <span></span>
                            <div>
                                <button id="btn-click" onclick="showPopup()">Enquire Now</button>
                            </div>
                        </div>

                        <div class="next-clase-Content-main-AA-lp">
                            <h4 class="brand-color">CSM Certification</h4>
                            <table>
                                <tr>
                                    <td><i class="fa-regular fa-calendar"></i></td>
                                    <td class="asmdate2"></td>
                                </tr>
                                <tr>
                                    <td><i class="fa-regular fa-clock"></i></td>
                                    <td>10:00 AM - 05:00 PM (IST)</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-laptop"></i></td>
                                    <td>Offline, Weekend Batch</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-language"></i></td>
                                    <td>Language: English</td>
                                </tr>
                            </table>
                            <span></span>
                            <div>
                                <button id="btn-click" onclick="showPopup()">Enquire Now</button>
                            </div>
                        </div>
                        <div class="next-clase-Content-main-AA-lp">
                            <h4 class="brand-color">CSM Certification</h4>
                            <table>
                                <tr>
                                    <td><i class="fa-regular fa-calendar"></i></td>
                                    <td class="asmdate3">Dec 28th & 29th 2024</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-regular fa-clock"></i></td>
                                    <td>10:00 AM - 05:00 PM (IST)</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-laptop"></i></td>
                                    <td>Offline, Weekend Batch</td>
                                </tr>
                                <tr>
                                    <td><i class="fa-solid fa-language"></i></td>
                                    <td>Language: English</td>
                                </tr>
                            </table>
                            <span></span>
                            <div>
                                <button id="btn-click" onclick="showPopup()">Enquire Now</button>
                            </div>
                        </div>
                    </nav>
                </main>


                <main class="topics-main-AA-lp" id="Topics">
                    <h2>Topics <span class="brand-color">Covered</span></h2>
                    <ul class="ul-content-main-AA-lp">
                        <li>“Being” Agile (Values & Principles)</li>
                        <li>Scrum Origin: Relay Race vs. Rugby</li>
                        <li>Evolution of the Work Environment</li>
                        <li>Applicability and Purpose of Scrum</li>
                        <li>Scrum and its Foundation principles – Empiricism and Lean Thinking</li>
                        <li>Essential Building Blocks of a Scrum Team (Self-Management, Cross-functionality)</li>
                        <li>Scrum Team Roles & Accountabilities (Scrum Master, Product Owner, Developers)</li>
                        <li>Scrum Artifacts (Product Backlog, Sprint Backlog, Increment)</li>
                        <li>Goal Commitments (Product Goal, Sprint Goal, Definition of Done)</li>
                        <li>Beyond the Framework (“Human Side of Scrum”)</li>
                        <li>Scrum Masters influence Lives, not just the work.</li>
                        <li>Challenges in Scrum Adoption in Organizations</li>
                        <li>Scrum Events (Not Ceremonies nor Rituals)</li>
                        <li>Building High-Performing Agile Teams</li>
                    </ul>
                </main>
                <main>
                    <h2>CSM <span class="brand-color">Exam format:</span></h2><br><br>
                    <main class="exam-format-about-AA-lp" id="ExamFormat">
                        <div class="box-exam-format-about-AA-lp">
                            <h2>MCQs</h2>
                            <h6>Format</h6>
                        </div>
                        <div class="box-exam-format-about-AA-lp">
                            <h2>50</h2>
                            <h6>Number of Questions</h6>
                        </div>
                        <div class="box-exam-format-about-AA-lp">
                            <h2>60</h2>
                            <h6>Exam Duration(mins)</h6>
                        </div>
                        <div class="box-exam-format-about-AA-lp">
                            <h2>72%</h2>
                            <h6>Pass mark</h6>
                        </div>
                    </main>
                </main>



                <main class="client-main-AA-lp" id="Clients">
                    <h2>500+ <span class="brand-color">Clients</span></h2>
                    <div class="clients-slider">
                        <div class="slider-container">
                            <div class="slider">
                                <div class="slide"><img src="../assets/img/comp-logo/1.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/2.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/3.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/4.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/7.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/5.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/10.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/6.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/8.png" alt="Client 1"></div>
                                <div class="slide"><img src="../assets/img/comp-logo/9.png" alt="Client 1"></div>
                            </div>
                        </div>
                        <div class="dots-container">
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                    </div>
                </main>

                <main class="download-syllbuss-AA-lp" id="DownloadSyllbuss">
                    <div>
                        <h2>CSM Certification Course Syllabus</h2>
                    </div>
                    <div><button id="btn-click" onclick="showPopup()">Free Downloads</button></div>
                </main>


            </aside>
            <aside class="form-main-AA-lp">
                <div class="form-design-main-AA-lp" id="Formid">
                    <h3><span class="spanform">20%</span> off!</h3>
                    <h2>Enquire Now</h2>
                    <?php include '../components/form.php'; ?>
                </div>
            </aside>
        </article>
    </section>

    <section class="Testimonials-AA-lp" id="Reviews">
        <article>
            <aside class="head-Testimonials-AA-lp">
                <h2>Our Learner's <span class="brand-color">Testimonials</span></h2>
                <p>Our learners have shared their success stories after completing the Certified Scrum Master (CSM) certification with Aabiance. They’ve acquired essential agile skills and knowledge that have advanced their careers in project management. Discover how our expert-led training helped them earn their certification and opened new opportunities in their professional journey.</p>
            </aside>
            <aside class="aside-Testimonials-AA-lp">
                <div id="card1" class="card-aside-Testimonials-AA-lp">
                    <p>CSM training which I received at Aabiance was more than I expected. The trainers effectively simplified the content such that I could follow through the lectures and tutors were accessible and would clear my misunderstandings. The most beneficial were exercises we did as most of the things applied in real-life situations when implementing Scrum.</p>
                    <span class="dot-line-aside-Testimonials-AA-lp"></span>
                    <div class="profile-aside-Testimonials-AA-lp">
                        <img src="../assets/img/review/t1.png" alt="google">
                        <div>
                            <h3>Rohini M</h3>
                            <span>Associate Manager</span>
                        </div>
                    </div>
                </div>
                <div id="card2" class="card-aside-Testimonials-AA-lp">

                    <p>The trainers here are so kind and pay attention to every query raised from any corner. They go
                        out-of-the-box – beyond subject matter and impart knowledge about overall upskilling required
                        to stay in-line in this competitive world. Thanks to Aabiance.</p>
                    <span class="dot-line-aside-Testimonials-AA-lp"></span>
                    <div class="profile-aside-Testimonials-AA-lp">
                        <img src="../assets/img/review/t2.png" alt="google">
                        <div>
                            <h3>Dhanasekaran</h3>
                            <span>Senior Technical analyst</span>
                        </div>
                    </div>
                </div>
                <div id="card3" class="card-aside-Testimonials-AA-lp">

                    <p>I Have had an amazing experience while learning from Aabiance Technology for the ITIL
                        certification course. The Faculty at Aabiance was very cooperative and patience to answer all my
                        doubts throughout the course duration</p>
                    <span class="dot-line-aside-Testimonials-AA-lp"></span>
                    <div class="profile-aside-Testimonials-AA-lp">
                        <img src="../assets/img/review/t3.png" alt="google">
                        <div>
                            <h3>Monisha</h3>
                            <span>Project Lead</span>
                        </div>
                    </div>
                </div>
                <div id="card4" class="card-aside-Testimonials-AA-lp">

                    <p>Aabiance is a professional solutions provider which provides excellent CSM training from highly experienced trainers and real life trainers. We were taken through each and every part of Scrum with an emphasis on making sure we understood each part before going to another section. I have gained a lot from this course as well as increased my confidence in being as Scrum Master.</p>
                    <span class="dot-line-aside-Testimonials-AA-lp"></span>
                    <div class="profile-aside-Testimonials-AA-lp">
                        <img src="../assets/img/review/t4.png" alt="google">
                        <div>
                            <h3>Saveetha</h3>
                            <span>Team Lead</span>
                        </div>
                    </div>
                </div>

            </aside>
        </article>
        <div class="dot-Testimonials-AA-lp">
            <a href="#card1"><i class="fa-solid fa-circle"></i></a>
            <a href="#card2"><i class="fa-solid fa-circle"></i></a>
            <a href="#card3"><i class="fa-solid fa-circle"></i></a>
            <a href="#card4"><i class="fa-solid fa-circle"></i></a>
            <a href="#card5"><i class="fa-solid fa-circle"></i></a>
        </div>
    </section>

    <section class="recentBatch" id="RecentBatch">
        <article>
            <h2>Our Recent <span class="brand-color">Offline Batch</span></h2>
            <aside>
                <img src="../assets/img/batch/22228266_1683735451699510_5160582665623287135_n.jpg" alt="batch">
                <img src="../assets/img/batch/AUG09779.JPG" alt="batch">
                <img src="../assets/img/batch/C360_2017-10-29-19-06-17-627.jpg" alt="batch">
                <img src="../assets/img/batch/C360_2017-10-31-20-07-36-349.jpg" alt="batch">
                <img src="../assets/img/batch/IMG-20180610-WA0014.jpg" alt="batch">
                <img src="../assets/img/batch/IMG-20180610-WA0034.jpg" alt="batch">
            </aside>
        </article>
    </section>


<?php
include '../components/footer.php';
?>