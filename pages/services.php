<?php
$pageTitle = 'Elite Programs | FITZONE';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-padding mt-5">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h6 class="text-orange ls-2 fw-bold mb-3 tracking-widest">Our Expertise</h6>
                <h2 class="bebas display-3">TRANSFORMATION SERVICES</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4 fade-in-up">
                    <div class="elite-card">
                        <i class="fas fa-dumbbell text-orange fs-1 mb-4"></i>
                        <h3 class="bebas fs-2 mb-3">STRENGTH LAB</h3>
                        <p class="text-gray small mb-4">High-end powerlifting and hypertrophy protocols designed for elite results.</p>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Olympic Standard Bars</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Personalized Rep Schemes</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Weekly Strength Audit</li>
                        </ul>
                        <a href="<?php echo url('pages/membership.php'); ?>" class="btn-premium w-100 text-center">Enroll Now</a>
                    </div>
                </div>

                <div class="col-md-4 fade-in-up" style="animation-delay: 0.2s">
                    <div class="elite-card">
                        <i class="fas fa-bolt text-orange fs-1 mb-4"></i>
                        <h3 class="bebas fs-2 mb-3">HIIT PERFORMANCE</h3>
                        <p class="text-gray small mb-4">Metabolic conditioning that pushes your heart rate and endurance to the edge.</p>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Heart Rate Monitoring</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Explosive Movements</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Rapid Recovery Focus</li>
                        </ul>
                        <a href="<?php echo url('pages/membership.php'); ?>" class="btn-premium w-100 text-center">Enroll Now</a>
                    </div>
                </div>

                <div class="col-md-4 fade-in-up" style="animation-delay: 0.4s">
                    <div class="elite-card">
                        <i class="fas fa-spa text-orange fs-1 mb-4"></i>
                        <h3 class="bebas fs-2 mb-3">MOBILITY & FLOW</h3>
                        <p class="text-gray small mb-4">Advanced joint health and flexibility for athletes and longevity enthusiasts.</p>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Neurological Flow</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Deep Tissue Recovery</li>
                            <li class="mb-2"><i class="fas fa-check text-orange me-2"></i> Mindset Alignment</li>
                        </ul>
                        <a href="<?php echo url('pages/membership.php'); ?>" class="btn-premium w-100 text-center">Enroll Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require_once __DIR__ . '/../includes/footer.php';
