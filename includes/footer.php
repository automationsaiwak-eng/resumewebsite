    <!-- Footer -->
    <footer class="py-5 bg-light-alt border-top">
        <div class="container text-center">
            <div class="mb-4">
                <a href="#" class="text-secondary mx-2 fs-4"><i class="fab fa-github"></i></a>
                <a href="#" class="text-secondary mx-2 fs-4"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-secondary mx-2 fs-4"><i class="fab fa-twitter"></i></a>
            </div>
            <ul class="list-inline mb-4">
                <li class="list-inline-item"><a href="index.php" class="text-secondary text-decoration-none px-2">Home</a></li>
                <li class="list-inline-item"><a href="about.php" class="text-secondary text-decoration-none px-2">About</a></li>
                <li class="list-inline-item"><a href="projects.php" class="text-secondary text-decoration-none px-2">Projects</a></li>
                <li class="list-inline-item"><a href="contact.php" class="text-secondary text-decoration-none px-2">Contact</a></li>
            </ul>
            <p class="text-muted small">&copy; <?php echo date('Y'); ?> <?php echo DEVELOPER_NAME; ?>. Built with <i class="fas fa-heart text-danger"></i> in RYK.</p>
        </div>
    </footer>

    <!-- Scroll to Top -->
    <button id="scrollTop" class="btn btn-primary rounded-circle shadow-lg p-3">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/script.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>
