<?php include 'includes/header.php'; ?>

<!-- About Header -->
<section class="py-5 mt-5">
    <div class="container py-4">
        <h2 class="section-title" data-aos="fade-right">About Me</h2>
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-aos="fade-up">
                <p class="lead">I am a dedicated Full Stack Developer with a strong foundation in modern web technologies.</p>
                <p class="text-muted">My journey in web development started with a curiosity about how the internet works, which evolved into a professional career building complex systems and elegant user interfaces.</p>
                
                <div class="row mt-5 g-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-primary fs-4 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Location</small>
                                <span class="fw-bold">RYK, Pakistan</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope text-primary fs-4 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <span class="fw-bold">saiwak786pur@gmail.com</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-check text-primary fs-4 me-3"></i>
                            <div>
                                <small class="text-muted d-block">Availability</small>
                                <span class="fw-bold text-success">Freelance / Full-time</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Skills Section (Animated bars) -->
            <div class="col-lg-6" data-aos="fade-left">
                <h4 class="mb-4">My Technical Skills</h4>
                <?php 
                $stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
                while($skill = $stmt->fetch()):
                ?>
                <div class="skill-item">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-bold"><?php echo $skill->name; ?></span>
                        <span class="text-primary"><?php echo $skill->percentage; ?>%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: <?php echo $skill->percentage; ?>%"></div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<!-- Resume Timeline -->
<section class="bg-light-alt">
    <div class="container">
        <h2 class="section-title mx-auto text-center d-block mb-5" data-aos="fade-up">Work & Education</h2>
        <div class="row">
            <div class="col-md-6" data-aos="fade-right">
                <h4 class="mb-4 border-start border-primary border-4 ps-3">Education</h4>
                <div class="position-relative border-start border-color ms-3 ps-4 pb-4">
                    <div class="position-absolute top-0 start-0 bg-primary rounded-circle" style="width:12px; height:12px; margin-left:-6px;"></div>
                    <h5 class="fw-bold">BS Computer Science</h5>
                    <p class="text-primary small mb-2">2020 - 2024 | Islamia University Bahawalpur</p>
                    <p class="text-muted small">Specialized in Web Engineering and Database Management Systems.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <h4 class="mb-4 border-start border-primary border-4 ps-3">Experience</h4>
                <div class="position-relative border-start border-color ms-3 ps-4 pb-4">
                    <div class="position-absolute top-0 start-0 bg-primary rounded-circle" style="width:12px; height:12px; margin-left:-6px;"></div>
                    <h5 class="fw-bold">Full Stack Developer Intern</h5>
                    <p class="text-primary small mb-2">2024 - Present | Tech Solutions RYK</p>
                    <p class="text-muted small">Developed responsive frontends and integrated PHP backend systems.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
