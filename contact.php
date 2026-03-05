<?php include 'includes/header.php'; ?>

<section class="py-5 mt-5">
    <div class="container py-4">
        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <h2 class="section-title">Get In Touch</h2>
                <p class="text-muted mb-5">Have a project in mind or just want to say hello? My inbox is always open.</p>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary-subtle p-3 rounded-circle me-3">
                        <i class="fas fa-phone text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Call Me</h6>
                        <span class="text-muted">+92-XXX-XXXXXXX</span>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary-subtle p-3 rounded-circle me-3">
                        <i class="fas fa-envelope text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Email Me</h6>
                        <span class="text-muted">saiwak786pur@gmail.com</span>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle p-3 rounded-circle me-3">
                        <i class="fas fa-map-marker-alt text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Visit Me</h6>
                        <span class="text-muted">Rahim Yar Khan, Pakistan</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="bg-light-alt p-5 rounded-4 shadow-sm border border-color">
                    <form id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Name</label>
                                <input type="text" name="name" class="form-control rounded-3" placeholder="Enter name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control rounded-3" placeholder="Enter email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Subject</label>
                                <input type="text" name="subject" class="form-control rounded-3" placeholder="Enter subject" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Message</label>
                                <textarea name="message" class="form-control rounded-3" rows="5" placeholder="Tell me about your project" required></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 mt-3 shadow">
                                    Send Message <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="contactStatus" class="mt-4 text-center"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom AJAX Handler for this form -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    const statusDiv = document.getElementById('contactStatus');

    if(contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            statusDiv.innerHTML = '<div class="text-primary"><i class="fas fa-spinner fa-spin"></i> Sending...</div>';
            
            const formData = new FormData(this);
            fetch('includes/handle_contact.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    statusDiv.innerHTML = `<div class="alert alert-success rounded-pill">${data.message}</div>`;
                    contactForm.reset();
                } else {
                    statusDiv.innerHTML = `<div class="alert alert-danger rounded-pill">${data.message}</div>`;
                }
            })
            .catch(() => {
                statusDiv.innerHTML = '<div class="alert alert-danger rounded-pill">Network error. Try again.</div>';
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
