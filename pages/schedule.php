<?php
$pageTitle = 'Elite Schedule | FITZONE';
$extraHead = <<<'HTML'
<style>
.table-dark { background: transparent; }
.table-dark th { background: #111; color: var(--primary); border: none; padding: 20px; font-family: 'Bebas Neue'; letter-spacing: 1px; }
.table-dark td { background: #0a0a0a; border: 1px solid #1a1a1a; padding: 25px; transition: var(--transition); }
.table-dark td:hover { background: #111; border-color: var(--primary); }
</style>
HTML;
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-padding mt-5">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h6 class="text-orange ls-2 fw-bold mb-3 tracking-widest">Training Times</h6>
                <h2 class="bebas display-3">THE BATTLE PLAN</h2>
            </div>

            <div class="table-responsive fade-in-up">
                <table class="table table-dark text-center">
                    <thead>
                        <tr>
                            <th>TIME</th>
                            <th>MONDAY</th>
                            <th>TUESDAY</th>
                            <th>WEDNESDAY</th>
                            <th>THURSDAY</th>
                            <th>FRIDAY</th>
                            <th>SATURDAY</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-gray fw-bold">07:00 AM</td>
                            <td><span class="d-block fw-bold text-white">YOGA FLOW</span><small class="text-orange">Elena</small></td>
                            <td><span class="d-block fw-bold text-white">STRENGTH</span><small class="text-orange">Viktor</small></td>
                            <td><span class="d-block fw-bold text-white">HIIT</span><small class="text-orange">Marcus</small></td>
                            <td><span class="d-block fw-bold text-white">YOGA FLOW</span><small class="text-orange">Elena</small></td>
                            <td><span class="d-block fw-bold text-white">STRENGTH</span><small class="text-orange">Viktor</small></td>
                            <td><span class="d-block fw-bold text-white">COMMUNITY</span><small class="text-orange">Staff</small></td>
                        </tr>
                        <tr>
                            <td class="text-gray fw-bold">12:00 PM</td>
                            <td><span class="d-block fw-bold text-white">HIIT</span><small class="text-orange">Marcus</small></td>
                            <td><span class="d-block fw-bold text-white">CARDIO</span><small class="text-orange">Alexia</small></td>
                            <td><span class="d-block fw-bold text-white">STRENGTH</span><small class="text-orange">Viktor</small></td>
                            <td><span class="d-block fw-bold text-white">HIIT</span><small class="text-orange">Marcus</small></td>
                            <td><span class="d-block fw-bold text-white">CARDIO</span><small class="text-orange">Alexia</small></td>
                            <td><span class="d-block fw-bold text-white">HIIT</span><small class="text-orange">Marcus</small></td>
                        </tr>
                        <tr>
                            <td class="text-gray fw-bold">06:00 PM</td>
                            <td><span class="d-block fw-bold text-white">STRENGTH</span><small class="text-orange">Viktor</small></td>
                            <td><span class="d-block fw-bold text-white">MMA</span><small class="text-orange">Xander</small></td>
                            <td><span class="d-block fw-bold text-white">YOGA FLOW</span><small class="text-orange">Elena</small></td>
                            <td><span class="d-block fw-bold text-white">MMA</span><small class="text-orange">Xander</small></td>
                            <td><span class="d-block fw-bold text-white">STRENGTH</span><small class="text-orange">Viktor</small></td>
                            <td><span class="d-block fw-bold text-white">OPEN GYM</span><small class="text-orange">Staff</small></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php require_once __DIR__ . '/../includes/footer.php';
