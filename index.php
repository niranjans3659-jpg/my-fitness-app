<?php
$pageTitle = 'FITZONE | Elite Fitness Destination';
require_once __DIR__ . '/includes/header.php';
?>
<!-- Hero Section -->
    <section class="hero">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1920" class="hero-img" alt="Gym">
        <div class="container">
            <div class="hero-content fade-in-up">
                <h6 class="text-orange ls-2 fw-bold mb-3 tracking-widest">Est. 2026</h6>
                <h1 class="bebas">FORGE YOUR<br><span class="text-orange">LEGACY</span></h1>
                <p class="max-w-600">The world's most exclusive fitness community. High-end technology, elite coaching, and an atmosphere designed for greatness.</p>
                <div class="d-flex gap-4">
                    <a href="<?php echo url('pages/membership.php'); ?>" class="btn-premium">Get Started</a>
                    <a href="<?php echo url('pages/services.php'); ?>" class="btn-outline">Programs</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-dark">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <h2 class="bebas text-orange fs-1 mb-0">12K+</h2>
                    <p class="text-gray small tracking-widest text-uppercase mb-0">Members</p>
                </div>
                <div class="col-md-3">
                    <h2 class="bebas text-orange fs-1 mb-0">45+</h2>
                    <p class="text-gray small tracking-widest text-uppercase mb-0">Elite Coaches</p>
                </div>
                <div class="col-md-3">
                    <h2 class="bebas text-orange fs-1 mb-0">150+</h2>
                    <p class="text-gray small tracking-widest text-uppercase mb-0">Classes</p>
                </div>
                <div class="col-md-3">
                    <h2 class="bebas text-orange fs-1 mb-0">100%</h2>
                    <p class="text-gray small tracking-widest text-uppercase mb-0">Results</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=800" class="img-fluid border border-secondary p-2" alt="Training">
                        <div class="bg-orange p-4 position-absolute bottom-0 end-0 translate-middle-y d-none d-md-block" style="margin-right: -30px;">
                            <h4 class="bebas mb-0 text-white">Elite Standard</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-orange ls-2 fw-bold mb-3">About The Zone</h6>
                    <h2 class="bebas display-4 mb-4">MORE THAN A GYM.<br>A CULTURE.</h2>
                    <p class="text-gray mb-5">FITZONE provides the tools for total physical and mental transformation. From our recovery lounge to our powerlifting racks, every detail is engineered for performance.</p>
                    <div class="row g-4 mb-5">
                        <div class="col-6">
                            <h4 class="bebas text-white mb-2">Recovery</h4>
                            <p class="small text-gray">Full sauna and cryotherapy access for members.</p>
                        </div>
                        <div class="col-6">
                            <h4 class="bebas text-white mb-2">Coaching</h4>
                            <p class="small text-gray">World-class trainers with Olympic backgrounds.</p>
                        </div>
                    </div>
                    <a href="<?php echo url('pages/services.php'); ?>" class="btn-premium">Explore Features</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
<?php require_once __DIR__ . '/includes/footer.php';
