<?php
// index.php
$page_title       = 'Saksham Bharti | Empowering Youth Through Skill & Education';
$page_description = 'Saksham Bharti empowers underprivileged youth aged 17-23 through free vocational training in IT, beauty culture, and stitching across 5 centers in New Delhi. 50,000+ lives touched in 25 years.';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="hero-title mb-4">Empowering Youth Through Skill & Education</h1>
                <p class="lead mb-5 opacity-75">From Incompetence to Competence — Aksham se Saksham. We provide vocational training and support to underprivileged youth to help them build a dignified future.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="programs.php" class="btn btn-secondary btn-lg rounded-pill px-5 py-3 shadow">Our Programs</a>
                    <a href="https://rzp.io/rzp/FzXzhj4" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3">Donate Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Brief -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/images/group_photo.jpeg" class="rounded-5 shadow-lg" style="width: 115%; max-width: none; margin-left: -15%; height: 550px; object-fit: cover;" alt="Saksham Bharti Group Photo">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="display-5 fw-bold text-primary mb-4">Bridging the Gap Between Skill & Opportunity</h2>
                <p class="lead text-muted mb-4">For over 25 years, Saksham Bharti has been dedicated to transforming lives. We believe that skill development is the key to economic independence.</p>
                <ul class="list-unstyled mb-5">
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-secondary me-3 fa-lg"></i> <span>250+ Dedicated Volunteers</span></li>
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-secondary me-3 fa-lg"></i> <span>Need-cum-Merit Scholarships</span></li>
                    <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle text-secondary me-3 fa-lg"></i> <span>Direct Industry Placement Links</span></li>
                </ul>
                <a href="about.php" class="btn btn-primary rounded-pill px-4">Learn More About Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Our Core Programs -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-primary">Our Core Programs</h2>
            <p class="lead text-muted">Specialized vocational training for youth aged 17 to 23.</p>
        </div>
        <!-- Swiper -->
        <div class="swiper programsSwiper py-4">
            <div class="swiper-wrapper">
                <?php
                try {
                    $programs_stmt = $pdo->query("SELECT * FROM programs ORDER BY created_at ASC");
                    if ($programs_stmt) {
                        $home_programs = $programs_stmt->fetchAll(PDO::FETCH_ASSOC);
                        // Duplicate the items to ensure the continuous loop never breaks or stops
                        $home_programs = array_merge($home_programs, $home_programs, $home_programs);
                        foreach ($home_programs as $program):
                ?>
                <div class="swiper-slide h-auto">
                    <div class="card program-card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <?php if (!empty($program['image'])): ?>
                        <img src="<?= htmlspecialchars(resolve_image_path($program['image'], false)) ?>" class="card-img-top program-img" alt="<?= htmlspecialchars($program['title']) ?>">
                        <?php endif; ?>
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($program['title']) ?></h4>
                            <p class="text-muted flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars(substr($program['description'], 0, 150)) ?>...</p>
                            <a href="programs.php" class="text-secondary text-decoration-none fw-bold mt-auto pt-3">Explore Program <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <?php 
                        endforeach;
                    }
                } catch (PDOException $e) {}
                ?>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination mt-4 position-relative bottom-0"></div>
        </div>

        <!-- Swiper JS & CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
        <style>
            .programsSwiper .swiper-wrapper {
                transition-timing-function: linear !important;
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var swiper = new Swiper(".programsSwiper", {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    speed: 5000,
                    autoplay: {
                        delay: 0,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2,
                        },
                        992: {
                            slidesPerView: 3,
                        }
                    }
                });
            });
        </script>
    </div>
</section>

<!-- Impact Numbers -->
<section class="impact-section text-center">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <h1 class="counter" data-target="25">0</h1>
                <p class="mb-0 text-uppercase fw-bold opacity-75">Years of Legacy</p>
            </div>
            <div class="col-md-3">
                <h1 class="counter" data-target="50000">0</h1>
                <p class="mb-0 text-uppercase fw-bold opacity-75">Lives Touched</p>
            </div>
            <div class="col-md-3">
                <h1 class="counter" data-target="5">0</h1>
                <p class="mb-0 text-uppercase fw-bold opacity-75">Key Training Centers</p>
            </div>
            <div class="col-md-3">
                <h1 class="counter" data-target="250">0</h1>
                <p class="mb-0 text-uppercase fw-bold opacity-75">Active Volunteers</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg rounded-5 bg-primary text-white p-5 text-center position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle at 20% 50%, #f4a020 0%, transparent 50%); z-index: 0;"></div>
                    <div class="position-relative" style="z-index: 1;">
                        <h2 class="display-6 fw-bold mb-4">Be the Change You Wish to See</h2>
                        <p class="lead mb-5 px-lg-5">Your support can help an underprivileged youth break the cycle of poverty. Join us as a volunteer or contribute to our cause.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="get-involved.php" class="btn btn-secondary btn-lg rounded-pill px-5">Get Involved</a>
                            <a href="contact.php" class="btn btn-outline-light btn-lg rounded-pill px-5">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
