<footer class="app-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="brand mb-3"><i class="fa fa-graduation-cap"></i> E-Learn</div>
                <p style="color:#94a3b8;max-width:340px;">A modern, framework-free e-learning platform built with strict PHP MVC. Learn at your own pace, track your progress, ask the AI assistant.</p>
                <div class="socials mt-3">
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#"><i class="fa-brands fa-github"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6>Explore</h6>
                <a href="<?= BASE_URL ?>/index.php?route=home">Home</a>
                <a href="<?= BASE_URL ?>/index.php?route=listing">All Formations</a>
                <a href="<?= BASE_URL ?>/index.php?route=listing&sort=popularity">Popular</a>
                <a href="<?= BASE_URL ?>/index.php?route=listing&difficulty=1">Beginner</a>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6>Resources</h6>
                <a href="#">Help Center</a>
                <a href="#">Tutor Guide</a>
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6>Contact</h6>
                <a href="mailto:hello@e-learn.test">hello@e-learn.test</a>
                <a href="#">+216 00 000 000</a>
            </div>
        </div>
        <div class="copyright text-center">
            &copy; <?= date('Y') ?> E-Learn Platform. Built with PHP MVC. All rights reserved.
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
