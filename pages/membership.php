<?php
$pageTitle = 'Membership | FITZONE Elite';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-padding mt-5">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h6 class="text-orange ls-2 fw-bold mb-3 tracking-widest">Investment</h6>
                <h2 class="bebas display-3">CHOOSE YOUR TIER</h2>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Tier 1 -->
                <div class="col-md-4 fade-in-up">
                    <div class="elite-card text-center">
                        <h3 class="bebas fs-2 mb-4">Recruit</h3>
                        <div class="mb-4">
                            <span class="display-4 fw-bold text-white">$49</span>
                            <span class="text-gray">/mo</span>
                        </div>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> 24/7 Access</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Digital Training App</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Locker Access</li>
                            <li class="mb-3 text-muted"><i class="fas fa-times me-2"></i> Personal Coach</li>
                        </ul>
                        <a href="<?php echo url('pages/register.php'); ?>" class="btn-outline w-100 text-center">Select Plan</a>
                    </div>
                </div>

                <!-- Tier 2 -->
                <div class="col-md-4 fade-in-up" style="animation-delay: 0.2s">
                    <div class="elite-card text-center border-orange" style="background: #151515;">
                        <div class="badge bg-orange mb-3 px-3 py-2 rounded-0 small tracking-widest">Most Popular</div>
                        <h3 class="bebas fs-2 mb-4">Warrior</h3>
                        <div class="mb-4">
                            <span class="display-4 fw-bold text-white">$99</span>
                            <span class="text-gray">/mo</span>
                        </div>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Everything in Recruit</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> All Group Classes</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> 1 PT Session / mo</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Nutrition Guide</li>
                        </ul>
                        <a href="<?php echo url('pages/register.php'); ?>" class="btn-premium w-100 text-center">Select Plan</a>
                    </div>
                </div>

                <!-- Tier 3 -->
                <div class="col-md-4 fade-in-up" style="animation-delay: 0.4s">
                    <div class="elite-card text-center">
                        <h3 class="bebas fs-2 mb-4">Elite</h3>
                        <div class="mb-4">
                            <span class="display-4 fw-bold text-white">$199</span>
                            <span class="text-gray">/mo</span>
                        </div>
                        <ul class="list-unstyled text-start small text-gray mb-5">
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Everything in Warrior</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Unlimited PT Sessions</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Recovery Lounge Access</li>
                            <li class="mb-3"><i class="fas fa-check text-orange me-2"></i> Private Locker</li>
                        </ul>
                        <a href="<?php echo url('pages/register.php'); ?>" class="btn-outline w-100 text-center">Select Plan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require_once __DIR__ . '/../includes/footer.php';
