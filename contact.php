<?php
include "includes/header.php";
?>

<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Contact Us</span>
            <h1>Need help? We're here to support you.</h1>
            <p>Reach out and our team will respond quickly to your questions and requests.</p>
        </div>
    </div>
</div>

<!-- Contact Content -->
<div class="container py-5">
    <div class="row g-5">
        <!-- Contact Info -->
        <div class="col-lg-4">
            <div class="contact-panel">
                <h3 class="section-title">Get in Touch</h3>
                <div class="mb-4 mt-3">
                    <h6 class="text-primary" style="font-weight: 700;">Email</h6>
                    <p>
                        <a href="mailto:info@nirshop.com" class="text-primary">info@nirshop.com</a>
                    </p>
                </div>

                <div class="mb-4">
                    <h6 class="text-primary" style="font-weight: 700;">Support</h6>
                    <p class="text-muted">Available Monday to Friday, 9 AM - 6 PM EST</p>
                </div>

                <div class="mb-4">
                    <h6 class="text-primary" style="font-weight: 700;">Response Time</h6>
                    <p class="text-muted">We typically respond within 24 hours.</p>
                </div>

                <div class="feature-panel" style="background: var(--secondary-color); margin-top: 20px;">
                    <h6 style="font-weight: 700; margin-bottom: 10px;">Need help?</h6>
                    <p class="text-muted" style="font-size: 14px; margin: 0;">
                        Check our FAQ or browse our knowledge base for instant answers.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="contact-panel">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Full Name</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="name"
                                   required
                                   placeholder="Your name">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" 
                                   class="form-control" 
                                   name="email"
                                   required
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Subject</label>
                        <input type="text" 
                               class="form-control" 
                               name="subject"
                               required
                               placeholder="How can we help?">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" 
                                  name="message"
                                  rows="6"
                                  required
                                  placeholder="Tell us more about your inquiry..."></textarea>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agree" required>
                        <label class="form-check-label" for="agree">
                            I agree to the privacy policy and terms of service
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include "includes/footer.php";
?>