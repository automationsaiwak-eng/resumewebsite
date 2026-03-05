<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <h5 class="text-primary fw-bold mb-3">Hello, I am</h5>
                <h1 class="display-3 fw-bold mb-4"><?php echo DEVELOPER_NAME; ?></h1>
                <p class="lead text-muted mb-5">
                    A passionate <span class="text-primary fw-bold">Full Stack Developer</span> from <?php echo DEVELOPER_LOCATION; ?>. 
                    I build modern, scalable, and user-friendly web applications.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="projects.php" class="btn btn-primary btn-lg rounded-pill px-4 shadow">View Projects</a>
                    <a href="#" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Download CV</a>
                    <a href="contact.php" class="btn btn-outline-primary btn-lg rounded-pill px-4">Contact Me</a>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-5 mt-lg-0" data-aos="zoom-in">
                <div class="position-relative d-inline-block">
                    <!-- Replace with real image later -->
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=500" alt="Saiwak Ram" class="img-fluid rounded-4 shadow-lg border border-5 border-white">
                    <div class="position-absolute bottom-0 end-0 bg-primary p-3 rounded-circle border border-5 border-white shadow">
                        <i class="fas fa-check text-white fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Skills Overview (Dynamic) -->
<section class="py-5 bg-light-alt border-top border-bottom">
    <div class="container">
        <div class="row text-center g-4">
            <?php 
            $stmt = $pdo->query("SELECT * FROM skills LIMIT 4");
            while($skill = $stmt->fetch()):
            ?>
            <div class="col-6 col-md-3" data-aos="fade-up">
                <div class="p-4 rounded-4 border border-color">
                    <i class="<?php echo $skill->icon_class; ?> fs-1 text-primary mb-3"></i>
                    <h6 class="fw-bold mb-0"><?php echo $skill->name; ?></h6>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
