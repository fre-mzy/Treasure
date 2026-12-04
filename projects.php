<?php
$pageTitle = 'Projects';
require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="container" data-reveal>
            <p class="section-label">MY WORK / PROJECT PORTFOLIO</p>

            <h1>
                Ideas, experiments & 
                <span class="gradient-text">real solutions.</span>
            </h1>

            <p class="page-intro">
                A collection of systems, applications and technical
                initiatives I've worked on, from operational tools
                to prototypes and projects still in development.
            </p>
        </div>
    </section>


    <!-- PROJECTS -->
    <section class="section">
        <div class="container">

            <div class="section-heading" data-reveal>
                <div>
                    <p class="section-label">01 — MARKET INTELLIGENCE</p>
                    <h2>Trading Intelligence Bot</h2>
                </div>
                <span class="project-status">
                    <span class="status-dot"></span>
                    OPERATIONAL
                </span>
            </div>

            <article class="project-detail-card" data-reveal>

                <div class="project-detail-visual trading-detail">
                    <div class="project-visual-label">
                        MARKET ANALYSIS SYSTEM
                    </div>

                    <div class="project-visual-main">
                        <span class="visual-small-label">MARKET WATCH</span>
                        <strong>XAUUSD</strong>
                        <div class="detail-chart">
                            <span style="height:30%"></span>
                            <span style="height:48%"></span>
                            <span style="height:40%"></span>
                            <span style="height:65%"></span>
                            <span style="height:52%"></span>
                            <span style="height:75%"></span>
                            <span style="height:62%"></span>
                            <span style="height:90%"></span>
                            <span style="height:78%"></span>
                            <span style="height:100%"></span>
                        </div>
                        <span class="visual-small-label">
                            TECHNICAL & STATISTICAL ANALYSIS
                        </span>
                    </div>

                    <div class="project-visual-footer">
                        PYTHON / TELEGRAM / MARKET DATA
                    </div>
                </div>

                <div class="project-detail-content">

                    <p class="section-label">FLAGSHIP PROJECT</p>

                    <h3>Market scanning and signal delivery through Telegram.</h3>

                    <p>
                        The Trading Intelligence Bot is a market
                        analysis project built around scanning
                        XAUUSD and cryptocurrency markets and
                        delivering trading signals through Telegram.
                    </p>

                    <p>
                        It combines technical indicators and
                        statistical modelling with a machine-learning
                        component intended to learn from historical
                        trade information.
                    </p>

                    <h4>Core capabilities</h4>

                    <ul class="project-feature-list">
                        <li>Market scanning and technical analysis.</li>
                        <li>Statistical analysis for market evaluation.</li>
                        <li>Telegram-based signal delivery.</li>
                        <li>Machine-learning component for learning from past trades.</li>
                    </ul>

                    <h4>Technology stack</h4>

                    <div class="card-tags">
                        <span>Python</span>
                        <span>Machine Learning</span>
                        <span>Statistics</span>
                        <span>Technical Indicators</span>
                        <span>Telegram API</span>
                    </div>

                    <p class="project-disclaimer">
                        The system provides analysis and signals.
                        It does not automatically execute trades.
                        No verified profitability or win-rate claim
                        is being made.
                    </p>

                </div>
            </article>


            <div class="project-divider"></div>


            <div class="section-heading" data-reveal>
                <div>
                    <p class="section-label">02 — COMPUTER VISION</p>
                    <h2>Facial Recognition Attendance System</h2>
                </div>
                <span class="project-status">
                    WORKING PROTOTYPE
                </span>
            </div>

            <article class="project-detail-card reverse" data-reveal>

                <div class="project-detail-visual attendance-detail">

                    <div class="attendance-detail-frame">
                        <div class="attendance-detail-face">
                            <span class="attendance-detail-eye eye-left"></span>
                            <span class="attendance-detail-eye eye-right"></span>
                            <span class="attendance-detail-mouth"></span>
                        </div>
                        <span class="attendance-detail-scan"></span>
                    </div>

                    <p>FACIAL RECOGNITION SYSTEM</p>
                    <span class="visual-small-label">
                        ATTENDANCE IDENTIFICATION
                    </span>

                </div>

                <div class="project-detail-content">

                    <p class="section-label">COMPUTER VISION PROJECT</p>

                    <h3>Making classroom attendance more intelligent.</h3>

                    <p>
                        This project was developed to address the
                        challenge of tracking student attendance
                        in classroom environments.
                    </p>

                    <p>
                        The prototype captures a student's face,
                        compares it with records in a stored face
                        database and identifies a matching student.
                        Attendance is then recorded and can be
                        exported to Excel for administrative use.
                    </p>

                    <h4>Core capabilities</h4>

                    <ul class="project-feature-list">
                        <li>Facial image capture and recognition.</li>
                        <li>Matching against a stored face database.</li>
                        <li>Automated attendance recording.</li>
                        <li>Attendance export for administrative use.</li>
                    </ul>

                    <h4>Technology focus</h4>

                    <div class="card-tags">
                        <span>Python</span>
                        <span>Computer Vision</span>
                        <span>Face Recognition</span>
                        <span>Excel</span>
                    </div>

                    <p class="project-disclaimer">
                        This is a working/tested prototype. It has
                        not been presented as an officially approved
                        or deployed university system.
                    </p>

                </div>
            </article>


            <div class="project-divider"></div>


            <div class="section-heading" data-reveal>
                <div>
                    <p class="section-label">03 — BUSINESS INTELLIGENCE</p>
                    <h2>Hotel Growth Intelligence</h2>
                </div>
                <span class="project-status">
                    IN DEVELOPMENT
                </span>
            </div>

            <article class="project-detail-card" data-reveal>

                <div class="project-detail-visual hgi-detail">

                    <div class="hgi-detail-window">
                        <div class="hgi-detail-header">
                            <span>HGI / HOTEL INTELLIGENCE</span>
                            <span class="hgi-mini-indicator"></span>
                        </div>

                        <div class="hgi-detail-content">
                            <div class="hgi-detail-sidebar"></div>

                            <div class="hgi-detail-main">
                                <div class="hgi-detail-heading"></div>

                                <div class="hgi-detail-metrics">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                                <div class="hgi-detail-bars">
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p>HOTEL GROWTH INTELLIGENCE</p>

                </div>

                <div class="project-detail-content">

                    <p class="section-label">BUSINESS AUTOMATION INITIATIVE</p>

                    <h3>Finding digital growth opportunities for hotels.</h3>

                    <p>
                        Hotel Growth Intelligence is an initiative
                        focused on discovering and evaluating hotels
                        across Lagos, Nigeria.
                    </p>

                    <p>
                        The goal is to identify gaps in hotel digital
                        presence and help prioritise opportunities
                        around websites, booking systems and
                        Google Business Profile optimisation.
                    </p>

                    <h4>Planned capabilities</h4>

                    <ul class="project-feature-list">
                        <li>Hotel discovery and information collection.</li>
                        <li>Identification of hotels with missing websites.</li>
                        <li>Review of incomplete digital business profiles.</li>
                        <li>Organised prospect records and audit results.</li>
                        <li>Outreach message preparation for manual approval.</li>
                    </ul>

                    <h4>Technology focus</h4>

                    <div class="card-tags">
                        <span>Python</span>
                        <span>Automation</span>
                        <span>APIs</span>
                        <span>Data Processing</span>
                        <span>Business Intelligence</span>
                    </div>

                    <p class="project-disclaimer">
                        This project is under development.
                        The capabilities above describe its intended
                        workflow, not a completed production system.
                    </p>

                </div>
            </article>


            <div class="project-divider"></div>


            <!-- RACO WEBSITE -->
            <div class="section-heading" data-reveal>
                <div>
                    <p class="section-label">04 — WEB DEVELOPMENT</p>
                    <h2>RACO Website Development</h2>
                </div>
                <span class="project-status">
                    DEVELOPMENT / IMPROVEMENT
                </span>
            </div>

            <article class="project-detail-card reverse" data-reveal>

                <div class="project-detail-visual raco-detail">

                    <div class="raco-browser">
                        <div class="raco-browser-top">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>

                        <div class="raco-browser-body">
                            <div class="raco-browser-brand">RACO</div>
                            <div class="raco-browser-hero">
                                <span>CARE · EDUCATION · EMPOWERMENT</span>
                                <strong>Building hope.<br>Changing lives.</strong>
                            </div>
                            <div class="raco-browser-blocks">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <p>RACO DIGITAL PRESENCE</p>

                </div>

                <div class="project-detail-content">

                    <p class="section-label">WEBSITE DEVELOPMENT</p>

                    <h3>Improving a digital platform for community impact.</h3>

                    <p>
                        I have worked on the redevelopment and
                        improvement of the RACO Child and Rural Care
                        Initiative website, focusing on usability,
                        accessibility and a more consistent
                        digital experience.
                    </p>

                    <h4>Work undertaken</h4>

                    <ul class="project-feature-list">
                        <li>Responsive navigation and mobile improvements.</li>
                        <li>Accessibility and keyboard navigation enhancements.</li>
                        <li>Improved content presentation and page layouts.</li>
                        <li>Interactive hero slider and gallery improvements.</li>
                        <li>WhatsApp-enabled contact form interaction.</li>
                    </ul>

                    <h4>Technology stack</h4>

                    <div class="card-tags">
                        <span>PHP</span>
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                        <span>GitHub</span>
                    </div>

                    <a
                        href="https://github.com/fre-mzy/Racophp1"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-link">
                        View source on GitHub
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>
            </article>

        </div>
    </section>


    <!-- MORE IN THE WORKS -->
    <section class="section section-muted">
        <div class="container">

            <div class="section-heading" data-reveal>
                <div>
                    <p class="section-label">EXPLORATION & DEVELOPMENT</p>
                    <h2>More ideas in <span class="gradient-text">motion.</span></h2>
                </div>
            </div>

            <div class="exploration-grid">

                <article class="exploration-card" data-reveal>
                    <span class="exploration-number">05</span>
                    <h3>Football Analytics System</h3>
                    <p>
                        Exploring data-driven football analysis
                        using performance metrics, statistical
                        modelling and simulation.
                    </p>
                    <span class="exploration-stage">EXPLORATION</span>
                </article>

                <article class="exploration-card" data-reveal>
                    <span class="exploration-number">06</span>
                    <h3>TradeHub</h3>
                    <p>
                        A marketplace concept focused on buying,
                        selling, user dashboards, payments and
                        customer support.
                    </p>
                    <span class="exploration-stage">CONCEPT / DEVELOPMENT</span>
                </article>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="section closing-cta">
        <div class="container">

            <div class="cta-panel" data-reveal>

                <p class="section-label">HAVE A PROJECT IN MIND?</p>

                <h2>
                    Let's turn your idea into
                    <span class="gradient-text">something real.</span>
                </h2>

                <p>
                    Have a project, technical challenge or
                    collaboration in mind? Let's discuss it.
                </p>

                <div class="hero-actions">
                    <a href="contact.php" class="button button-primary">
                        Start a conversation
                        <span aria-hidden="true">↗</span>
                    </a>

                    <a href="about.php" class="button button-secondary">
                        About me
                    </a>
                </div>

            </div>

        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

