<?php
$pageTitle = 'My Diet Plan | FITZONE Elite';
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) { redirect('pages/login.php'); }
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-padding mt-5">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h6 class="text-orange ls-2 fw-bold mb-3 tracking-widest">Nutrition Science</h6>
                <h2 class="bebas display-3">PERSONAL FUEL PLAN</h2>
            </div>

            <div class="row g-4">
                <!-- Macros Dashboard -->
                <div class="col-lg-4">
                    <div class="elite-card text-center fade-in-up">
                        <h4 class="bebas text-white mb-4">Daily Targets</h4>
                        <div class="mb-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small text-gray">PROTEIN</span>
                                <span class="text-orange fw-bold">180g / 200g</span>
                            </div>
                            <div class="progress bg-dark rounded-0" style="height: 6px;">
                                <div class="progress-bar bg-orange" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="mb-5">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small text-gray">CARBS</span>
                                <span class="text-white fw-bold">250g / 300g</span>
                            </div>
                            <div class="progress bg-dark rounded-0" style="height: 6px;">
                                <div class="progress-bar bg-white" style="width: 83%"></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small text-gray">FATS</span>
                                <span class="text-white fw-bold">60g / 70g</span>
                            </div>
                            <div class="progress bg-dark rounded-0" style="height: 6px;">
                                <div class="progress-bar bg-secondary" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="mt-5 p-4 border border-secondary border-opacity-10">
                            <h6 class="bebas text-orange mb-2">Current Goal</h6>
                            <h4 class="bebas text-white mb-0">Leah Muscle Mass</h4>
                        </div>
                    </div>
                </div>

                <!-- Meal List -->
                <div class="col-lg-8">
                    <div class="elite-card fade-in-up" style="animation-delay: 0.2s">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <h3 class="bebas text-white fs-2 mb-0">Today's Protocol</h3>
                            <span class="text-gray small fw-bold tracking-widest">WEEK 4 â€¢ DAY 3</span>
                        </div>

                        <div class="meal-list">
                            <!-- Meal 1 -->
                            <div class="pb-4 mb-4 border-bottom border-secondary border-opacity-10">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <span class="text-orange fw-bold bebas fs-4">08:00</span>
                                    </div>
                                    <div class="col-md-7">
                                        <h5 class="text-white fw-bold mb-1">Power Breakfast</h5>
                                        <p class="small text-gray mb-0">Oatmeal with whey protein, blueberries, and crushed almonds.</p>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <span class="badge bg-dark border border-secondary text-white px-3 py-2">650 KCAL</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Meal 2 -->
                            <div class="pb-4 mb-4 border-bottom border-secondary border-opacity-10">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <span class="text-orange fw-bold bebas fs-4">13:00</span>
                                    </div>
                                    <div class="col-md-7">
                                        <h5 class="text-white fw-bold mb-1">Elite Lunch</h5>
                                        <p class="small text-gray mb-0">Grilled salmon, sweet potato mash, and steamed asparagus.</p>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <span class="badge bg-dark border border-secondary text-white px-3 py-2">720 KCAL</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Meal 3 -->
                            <div class="pb-4 mb-4 border-bottom border-secondary border-opacity-10">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <span class="text-orange fw-bold bebas fs-4">17:00</span>
                                    </div>
                                    <div class="col-md-7">
                                        <h5 class="text-white fw-bold mb-1">Pre-Workout Fuel</h5>
                                        <p class="small text-gray mb-0">Greek yogurt with honey and 1 medium banana.</p>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <span class="badge bg-dark border border-secondary text-white px-3 py-2">310 KCAL</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Meal 4 -->
                            <div class="">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <span class="text-orange fw-bold bebas fs-4">20:30</span>
                                    </div>
                                    <div class="col-md-7">
                                        <h5 class="text-white fw-bold mb-1">Recovery Dinner</h5>
                                        <p class="small text-gray mb-0">Lean beef steak, quinoa, and roasted Mediterranean vegetables.</p>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <span class="badge bg-dark border border-secondary text-white px-3 py-2">580 KCAL</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require_once __DIR__ . '/../includes/footer.php';
