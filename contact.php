<?php
$pageTitle = 'Contact | Fremzy Tech';
require_once __DIR__ . '/includes/header.php';

$contactStatus = $_GET['status'] ?? '';
?>

<main id="main-content">

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">LET'S CONNECT</span>
            <h1>Have something in mind? <span class="text-gradient">Let's talk.</span></h1>
            <p class="page-hero-description">
                Whether it's a project, collaboration, opportunity or an interesting
                problem to solve, I'd like to hear from you.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-layout">

            <div class="contact-information reveal">
                <span class="eyebrow">GET IN TOUCH</span>
                <h2>Let's build something useful.</h2>
                <p>
                    I'm open to freelance projects, technical collaborations,
                    internships, employment opportunities and conversations
                    around technology.
                </p>

                <div class="contact-methods">

                    <a href="mailto:<?php echo htmlspecialchars(SITE_EMAIL); ?>"
                       class="contact-method">
                        <span class="contact-method-icon">@</span>
                        <span>
                            <small>Email</small>
                            <strong><?php echo htmlspecialchars(SITE_EMAIL); ?></strong>
                        </span>
                    </a>

                    <a href="<?php echo htmlspecialchars(SITE_WHATSAPP); ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="contact-method">
                        <span class="contact-method-icon">W</span>
                        <span>
                            <small>WhatsApp</small>
                            <strong>Start a conversation</strong>
                        </span>
                    </a>

                    <a href="<?php echo htmlspecialchars(SITE_LINKEDIN); ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="contact-method">
                        <span class="contact-method-icon">in</span>
                        <span>
                            <small>LinkedIn</small>
                            <strong>Connect professionally</strong>
                        </span>
                    </a>

                    <a href="<?php echo htmlspecialchars(SITE_GITHUB); ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="contact-method">
                        <span class="contact-method-icon">GH</span>
                        <span>
                            <small>GitHub</small>
                            <strong>Explore my code</strong>
                        </span>
                    </a>

                </div>

                <div class="contact-availability">
                    <span class="availability-dot"></span>
                    Based in Lagos, Nigeria · Open to remote opportunities
                </div>
            </div>

            <div class="contact-form-panel reveal">
                <div class="contact-form-heading">
                    <span class="eyebrow">SEND AN ENQUIRY</span>
                    <h2>Tell me about it.</h2>
                    <p>Fields marked with * are required.</p>
                </div>

                <?php if ($contactStatus === 'success'): ?>
                    <div class="form-alert form-success" role="status">
                        Your message has been submitted successfully.
                    </div>
                <?php elseif ($contactStatus === 'error'): ?>
                    <div class="form-alert form-error" role="alert">
                        Something went wrong. Please try again or contact me directly.
                    </div>
                <?php endif; ?>

                <form action="forms/contact-handler.php" method="POST"
                      class="contact-form">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your name *</label>
                            <input type="text" id="name" name="name"
                                   placeholder="Enter your name"
                                   maxlength="100" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email address *</label>
                            <input type="email" id="email" name="email"
                                   placeholder="you@example.com"
                                   maxlength="150" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">What is this about? *</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select an enquiry type</option>
                            <option value="Website Development">Website Development</option>
                            <option value="Data Analysis">Data Analysis</option>
                            <option value="AI and Automation">AI and Automation</option>
                            <option value="Software Development">Software Development</option>
                            <option value="Collaboration">Collaboration</option>
                            <option value="Employment Opportunity">Employment Opportunity</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Your message *</label>
                        <textarea id="message" name="message" rows="6"
                                  placeholder="Tell me about your project, idea or opportunity..."
                                  maxlength="5000" required></textarea>
                    </div>

                    <!-- Honeypot anti-spam field -->
                    <div class="form-honeypot" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website"
                               tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit" class="btn btn-primary form-submit">
                        Send message <span>↗</span>
                    </button>

                    <p class="form-privacy-note">
                        Your details will only be used to respond to your enquiry.
                    </p>

                </form>
            </div>

        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
