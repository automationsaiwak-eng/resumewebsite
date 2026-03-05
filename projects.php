<?php include 'includes/header.php'; ?>

<section class="py-5 mt-5">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">My Projects</h2>
            <p class="text-muted">Explore my latest work and technical implementations.</p>
        </div>

        <!-- Project Filter -->
        <div class="d-flex justify-content-center gap-2 mb-5 flex-wrap" data-aos="fade-up">
            <button class="btn btn-outline-primary active rounded-pill px-4 filter-btn" data-filter="all">All</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Web">Web Apps</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="Design">Design</button>
            <button class="btn btn-outline-primary rounded-pill px-4 filter-btn" data-filter="App">Apps</button>
        </div>

        <div class="row g-4" id="projectContainer">
            <?php 
            $stmt = $pdo->query("SELECT * FROM projects");
            while($project = $stmt->fetch()):
            ?>
            <div class="col-md-6 col-lg-4 project-item" data-category="<?php echo htmlspecialchars($project->category); ?>" data-aos="zoom-in">
                <div class="project-card h-100">
                    <div class="project-img" style="background-image: url('<?php echo $project->image_url; ?>')"></div>
                    <div class="p-4">
                        <div class="mb-2">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                <?php echo htmlspecialchars($project->category); ?>
                            </span>
                        </div>
                        <h5 class="fw-bold"><?php echo htmlspecialchars($project->title); ?></h5>
                        <p class="text-muted small mb-4"><?php echo htmlspecialchars($project->description); ?></p>
                        <div class="d-flex gap-2">
                            <a href="<?php echo $project->project_link; ?>" class="btn btn-sm btn-primary rounded-pill px-3">Live Demo</a>
                            <a href="<?php echo $project->github_link; ?>" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
