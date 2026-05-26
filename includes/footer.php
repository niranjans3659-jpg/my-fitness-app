<?php
$showFooter = $showFooter ?? true;
?>
<?php if ($showFooter): ?>
    <footer class="py-5 bg-dark border-top border-secondary">
        <div class="container text-center">
            <h2 class="bebas text-white mb-4"><span class="text-orange">FIT</span>ZONE</h2>
            <p class="text-gray small mb-4">123 ELITE BOULEVARD, FITNESS CITY, 56789</p>
            <div class="d-flex justify-content-center gap-4">
                <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white"><i class="fab fa-facebook"></i></a>
            </div>
            <p class="text-gray small mb-0 mt-4">&copy; <?php echo date('Y'); ?> FITZONE. All rights reserved.</p>
        </div>
    </footer>
<?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo asset('js/main.js'); ?>"></script>
</body>
</html>

