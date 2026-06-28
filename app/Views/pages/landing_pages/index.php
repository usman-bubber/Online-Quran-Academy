<?= $this->extend('home_template/layout') ?>
<?= $this->section('main_content') ?>
<!-- ======= Welcome Section ======= -->
<section id="hero" class="d-flex align-items-center">
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-7 order-2 order-lg-1 d-flex flex-column justify-content-center">
                <h1 class="fw-bold">Welcome to Quran Academy</h1>
                <ul class="list-unstyled">
                    <li class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-double text-muted mt-3"></i>
                        <span><strong class="text-success">خيركم من تعلم القرآن وعلّمه.</strong><br>The best of you are those who learn the Quran and teach it. (Sahih al-Bukhari, 5027)</span>
                    </li>
                    <li class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-double text-muted mt-3"></i>
                        <span><strong class="text-success">اقْرَؤُوا الْقُرْآنَ؛ فَإِنَّهُ يَأْتِي يَوْمَ الْقِيَامَةِ شَفِيعًا لِصَاحِبِهِ.</strong><br>Recite the Quran, for it will come on the Day of Judgment as an intercessor for its reciter. (Sahih Muslim, 804)</span>
                    </li>
                    <li class="d-flex align-items-center mb-3">
                        <i class="fas fa-check-double text-muted mt-3"></i>
                        <span><strong class="text-success">من قرأ حرفًا من كتاب الله فله به حسنة، والحسنة بعشر أمثالها</strong><br>Whoever reads a letter from the Book of Allah will have a good deed recorded for him, and a good deed is multiplied tenfold. (Sahih al-Bukhari, 5010)</span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="fas fa-check-double text-muted mt-3"></i>
                        <span><strong class="text-success">إنَّ الذي يَقْرَأُ الْقُرْآنَ وَيَتَعَلَّمُهُ وَيَسْتَمِعُ لَهُ يُحْشَرُ مَعَ السَّبْعِينَ أَلْفًا مِنَ الْمَلَائِكَةِ.</strong><br>The one who recites the Quran and learns it and listens to it will be gathered with seventy thousand angels. (Sunan al-Tirmidhi, 2918)</span>
                    </li>
                </ul>
                <div class="mt-3">
                    <a href="<?= base_url('/') ?>#faq" class="btn-get-quote">Request a Quote</a>
                    <a href="<?= base_url('/login') ?>" class="btn-get-started scrollto">Register Now</a>
                </div>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 hero-img">
                <img src="assets/img/hero.png" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>

<!-- ======= Why Us Section ======= -->
<section id="why-us" class="why-us">
    <div class="container">
        <div class="mx-auto text-center mb-5 wow fadeIn" data-wow-delay="0.1s">
            <h3 class="display-8 fw-bold text-secondary">WHY TO CHOOSE US</h3>
            <p class="fs-5 text-uppercase text-primary fw-bold">Expert guidance from qualified Quran scholars</p>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="box">
                    <span>01</span>
                    <h5 class="fw-bold">Expert Quranic Scholars</h5>
                    <p>Learn from experienced and qualified Quranic scholars who provide authentic and comprehensive guidance in Quran memorization, Tajweed (pronunciation), and Islamic teachings.</p>
                </div>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="box">
                    <span>02</span>
                    <h5 class="fw-bold">Personalized Learning Experience</h5>
                    <p>Enjoy a personalized learning journey tailored to your pace and needs, with one-on-one sessions and small group classes that ensure individual attention and progress.</p>
                </div>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="box">
                    <span>03</span>
                    <h5 class="fw-bold">Interactive and Engaging Classes</h5>
                    <p>Engage in interactive classes that utilize modern teaching methods and technology, fostering a deep understanding and love for the Quran through multimedia resources and engaging discussions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Counts Section ======= -->
<section id="counts" class="counts section-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="count-box">
                    <i class="bi bi-emoji-smile"></i>
                    <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Happy Students</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-5 mt-md-0">
                <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <span data-purecounter-start="0" data-purecounter-end="21" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Courses</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
                <div class="count-box">
                    <i class="bi bi-headset"></i>
                    <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Donation</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
                <div class="count-box">
                    <i class="bi bi-people"></i>
                    <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Teachers</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= WHAT WE OFFER ======= -->
<div id="services" class="container-fluid activities">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5 wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px;">
            <h3 class="display-8 fw-bold text-secondary">WHAT WE OFFER</h3>
            <p class="fs-5 text-uppercase text-primary fw-bold">We Offer Effective Arabic & Quran Services</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.1s">
                    <i class="fa fa-book quran-icon fa-2x mb-3 text-info"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service1">Online Quran Classes</h5>
                        <p class="mb-4">Engage in interactive online Quran classes focusing on memorization and recitation, tailored to your learning pace.</p>
                        <button id="readMoreBtn1" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.3s">
                    <i class="fa fa-donate fa-2x mb-3 text-warning"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service2">Charity & Donation</h5>
                        <p class="mb-4">Support our charitable initiatives and make a difference through various donation programs aimed at helping those in need.</p>
                        <button id="readMoreBtn2" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.5s">
                    <i class="fa fa-book-open fa-2x mb-3 text-danger"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service3">Tafseer Course</h5>
                        <p class="mb-4">Deepen your understanding of the Quran with our Tafseer course, which provides comprehensive explanations and insights into the verses.</p>
                        <button id="readMoreBtn3" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.1s">
                    <i class="fa fa-graduation-cap fa-2x mb-3 text-primary"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service4">We Value Our Students</h5>
                        <p class="mb-4">Our dedicated approach ensures that each student's progress is monitored and supported, emphasizing their personal growth and learning journey.</p>
                        <button id="readMoreBtn4" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.3s">
                    <i class="fa fa-users fa-2x mb-3 text-success"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service5">Parent Education</h5>
                        <p class="mb-4">We offer educational programs for parents to enhance their understanding of Islamic teachings and support their children's learning.</p>
                        <button id="readMoreBtn5" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-4">
                <div class="activities-item p-4 wow fadeIn text-center" data-wow-delay="0.5s">
                    <i class="fa fa-hand-holding-heart fa-2x mb-3 text-dark"></i>
                    <div class="ms-4">
                        <h5 class="fw-bold" id="service6">Community Outreach</h5>
                        <p class="mb-4">Participate in our community outreach programs designed to promote social harmony and support local initiatives.</p>
                        <button id="readMoreBtn6" class="btn btn-primary px-3">Read More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======= courses Section ======= -->
<section id="pricing" class="pricing  section-bg">
    <div class="container">.
        <div class="section-title" style="padding-bottom:0;">
            <h2>Courses</h2>
            <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>
        <div class="row text-center">
            <div id="recipeCarousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner" role="listbox">
                    <?php if (!empty($courses) && is_array($courses)): ?>
                        <?php
                        // Filter active courses
                        $activeCourses = array_filter($courses, function ($course) {
                            return $course['status'] === 'active';
                        });

                        if (!empty($activeCourses)):
                        ?>
                            <?php foreach (array_chunk($activeCourses, 3) as $index => $courseChunk): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <div class="row">
                                        <?php foreach ($courseChunk as $course): ?>
                                            <div class="col-lg-4 mb-4">
                                                <div class="card h-100 shadow-sm border">
                                                    <div class="card-img-top position-relative">
                                                        <img src="<?= base_url('assets/upload/courses/' . $course['cover_image']) ?>" class="img-fluid rounded-top mt-2" alt="image" style="height: 200px; object-fit: cover;">
                                                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50 rounded-top" style="display: none;"></div>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        <h5 class="card-title fw-bold text-primary"><?= esc($course['course_name']) ?></h5>
                                                        <p class="card-text text-muted"><?= esc(substr($course['description'], 0, 120)) ?>...<a href="<?= base_url('course-detail/' . $course['course_id']) ?>" class="text-primary text-decoration-none">Read more</a></p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="fw-bold mb-2">$<?= esc($course['price']) ?> <span class="text-muted">/month</span></h6>
                                                            <h6 class="fw-bold mb-2">Duration: <span class="text-muted"><?= esc($course['course_duration']) ?></span></h6>
                                                        </div>
                                                        <a href="<?= base_url('user/cources/registration') ?>" class="btn btn-outline-primary btn-block mt-3">Apply Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>No active courses available.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>No courses available.</p>
                    <?php endif; ?>
                </div>
                <a class="carousel-control-prev w-auto" href="#recipeCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark border border-dark rounded-circle" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next w-auto" href="#recipeCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon bg-dark border border-dark rounded-circle" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ======= Team Section ======= -->
<section id="team" class="team section-bg">
    <div class="container">
        <div class="section-title">
            <h2>Team</h2>
            <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                <div class="member">
                    <div class="member-img">
                        <img src="assets/img/team/team-1.JFIF" class="img-fluid  w-100" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                        <h5 class="fw-bold">Walter White</h5>
                        <span>Chief Executive Officer</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                <div class="member">
                    <div class="member-img">
                        <img src="assets/img/team/team-2.JFIF" class="img-fluid w-100" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                        <h5 class="fw-bold">Sarah Jhonson</h5>
                        <span>Product Manager</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                <div class="member">
                    <div class="member-img">
                        <img src="assets/img/team/team-3.JFIF" class="img-fluid  w-100" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                        <h5 class="fw-bold">William Anderson</h5>
                        <span>CTO</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
                <div class="member">
                    <div class="member-img">
                        <img src="assets/img/team/team-4.JFIF" class="img-fluid  w-100" alt="">
                        <div class="social">
                            <a href=""><i class="bi bi-twitter"></i></a>
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href=""><i class="bi bi-instagram"></i></a>
                            <a href=""><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                    <div class="member-info">
                        <h5 class="fw-bold">Amanda Jepson</h5>
                        <span>Accountant</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Prices of Cources Section ======= -->
<section id="fee" class="">
    <div class="container mt-5">
        <h2 class="text-center">Online Quran Classes Fees</h2>
        <p class="text-center">Find the most affordable Online Quran Learning Fees at Shaykhi Academy!</p>
        <div class="d-flex justify-content-center mb-4">
            <button class="btn btn-success me-2" onclick="updatePlans(30)">30 Minutes Plans</button>
            <button class="btn btn-outline-success me-2" onclick="updatePlans(45)">45 Minutes Plans</button>
            <button class="btn btn-outline-success" onclick="updatePlans(60)">60 Minutes Plans</button>
        </div>
        <div id="plans" class="row justify-content-center"></div>
    </div>
</section>

<!-- ======= Frequently Asked Questions Section ======= -->
<section id="faq" class="faq">
    <div class="container">
        <div class="section-title">
            <h2>Frequently Asked Questions</h2>
        </div>
        <ul class="faq-list">
            <li>
                <div data-bs-toggle="collapse" class="collapsed question" href="#faq1">Non consectetur a erat nam at lectus urna duis? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq1" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.
                    </p>
                </div>
            </li>
            <li>
                <div data-bs-toggle="collapse" href="#faq2" class="collapsed question">Feugiat scelerisque varius morbi enim nunc faucibus a pellentesque? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq2" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.
                    </p>
                </div>
            </li>
            <li>
                <div data-bs-toggle="collapse" href="#faq3" class="collapsed question">Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq3" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis
                    </p>
                </div>
            </li>
            <li>
                <div data-bs-toggle="collapse" href="#faq4" class="collapsed question">Ac odio tempor orci dapibus. Aliquam eleifend mi in nulla? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq4" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.
                    </p>
                </div>
            </li>
            <li>
                <div data-bs-toggle="collapse" href="#faq5" class="collapsed question">Tempus quam pellentesque nec nam aliquam sem et tortor consequat? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq5" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in
                    </p>
                </div>
            </li>
            <li>
                <div data-bs-toggle="collapse" href="#faq6" class="collapsed question">Tortor vitae purus faucibus ornare. Varius vel pharetra vel turpis nunc eget lorem dolor? <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                <div id="faq6" class="collapse" data-bs-parent=".faq-list">
                    <p>
                        Laoreet sit amet cursus sit amet dictum sit amet justo. Mauris vitae ultricies leo integer malesuada nunc vel. Tincidunt eget nullam non nisi est sit amet. Turpis nunc eget lorem dolor sed. Ut venenatis tellus in metus vulputate eu scelerisque. Pellentesque diam volutpat commodo sed egestas egestas fringilla phasellus faucibus. Nibh tellus molestie nunc non blandit massa enim nec.
                    </p>
                </div>
            </li>
        </ul>
    </div>
</section>

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact section-bg">
    <div class="container">

        <div class="section-title">
            <h2>Contact</h2>
            <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">

            <div class="col-lg-6">

                <div class="row">
                    <div class="col-md-12">
                        <div class="info-box">
                            <i class="bx bx-map"></i>
                            <h3>Our Address</h3>
                            <p>A108 Adam Street, New York, NY 535022</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box mt-4">
                            <i class="bx bx-envelope"></i>
                            <h3>Email Us</h3>
                            <p>info@example.com<br>contact@example.com</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box mt-4">
                            <i class="bx bx-phone-call"></i>
                            <h3>Call Us</h3>
                            <p>+1 5589 55488 55<br>+1 6678 254445 41</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-6 mt-4 mt-lg-0">
                <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                    <div class="mx-auto text-center mb-5">
                        <h5 class="fw-bold text-secondary">Leave a message!</h5>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6 form-group mt-3 mt-md-0">
                            <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                    </div>
                    <div class="my-3">
                        <div class="loading">Loading</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Your message has been sent. Thank you!</div>
                    </div>
                    <div class="text-center"><button type="submit">Send Message</button></div>
                </form>
            </div>

        </div>

    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('extraScript') ?>
<!-- services Read More Button Functionality script -->
<script>
    const baseUrl = '<?php echo base_url(); ?>';
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('button[id^="readMoreBtn"]').forEach(button => {
            button.addEventListener('click', function() {
                // Extract the ID from the associated h5 element
                const serviceId = this.closest('.activities-item').querySelector('h5').id;
                // Redirect to the detail page with the service ID
                window.location.href = `${baseUrl}/detail/${serviceId}`;
            });
        });
    });
</script>

<!-- Fee script -->
<script>
    const plansData = {
        30: [{
                name: "Plan A",
                oldPrice: "$19.99",
                newPrice: "$16.99",
                classes: "1",
                total: "4"
            },
            {
                name: "Plan B",
                oldPrice: "$39.99",
                newPrice: "$33.99",
                classes: "2",
                total: "8"
            },
            {
                name: "Plan C",
                oldPrice: "$59.99",
                newPrice: "$50.99",
                classes: "3",
                total: "12",
                popular: true
            },
            {
                name: "Plan D",
                oldPrice: "$79.99",
                newPrice: "$67.99",
                classes: "4",
                total: "16"
            },
            {
                name: "Plan E",
                oldPrice: "$99.99",
                newPrice: "$84.99",
                classes: "5",
                total: "20",
                gold: true
            }
        ],
        45: [{
                name: "Plan A",
                oldPrice: "$29.99",
                newPrice: "$24.99",
                classes: "1",
                total: "4"
            },
            {
                name: "Plan B",
                oldPrice: "$49.99",
                newPrice: "$42.99",
                classes: "2",
                total: "8"
            },
            {
                name: "Plan C",
                oldPrice: "$69.99",
                newPrice: "$58.99",
                classes: "3",
                total: "12",
                popular: true
            },
            {
                name: "Plan D",
                oldPrice: "$89.99",
                newPrice: "$74.99",
                classes: "4",
                total: "16"
            },
            {
                name: "Plan E",
                oldPrice: "$109.99",
                newPrice: "$94.99",
                classes: "5",
                total: "20",
                gold: true
            }
        ],
        60: [{
                name: "Plan A",
                oldPrice: "$39.99",
                newPrice: "$32.99",
                classes: "1",
                total: "4"
            },
            {
                name: "Plan B",
                oldPrice: "$59.99",
                newPrice: "$49.99",
                classes: "2",
                total: "8"
            },
            {
                name: "Plan C",
                oldPrice: "$79.99",
                newPrice: "$67.99",
                classes: "3",
                total: "12",
                popular: true
            },
            {
                name: "Plan D",
                oldPrice: "$99.99",
                newPrice: "$84.99",
                classes: "4",
                total: "16"
            },
            {
                name: "Plan E",
                oldPrice: "$119.99",
                newPrice: "$104.99",
                classes: "5",
                total: "20",
                gold: true
            }
        ]
    };

    function updatePlans(duration) {
        let plansContainer = document.getElementById("plans");
        plansContainer.innerHTML = "";

        plansData[duration].forEach(plan => {
            let badge = plan.popular ? '<span class="popular">POPULAR</span>' : '';
            badge = plan.gold ? '<span class="gold">GOLD</span>' : badge;

            let planCard = `
                    <div class="col-md-3 m-2 pricing-card position-relative bg-light">
                        ${badge}
                        <h5>${plan.name}</h5>
                        <p><del>${plan.oldPrice}</del> <strong>${plan.newPrice}</strong> Monthly</p>
                        <p>30 Mins/class</p>
                        <p>${plan.classes} Class/week</p>
                        <p>${plan.total} Classes/month</p>
                        <button class="btn btn-primary">Subscribe</button>
                        <button class="btn btn-success mt-2">Pay Now</button>
                    </div>
                `;
            plansContainer.innerHTML += planCard;
        });
    }

    updatePlans(30);
</script>
<?= $this->endSection() ?>