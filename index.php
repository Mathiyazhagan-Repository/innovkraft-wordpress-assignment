<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <!-- Header Navigation -->
    <header class="site-header">
        <div class="header-container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <span class="logo-icon"></span>
                <span>INNOVKRAFT</span>
            </a>
            
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#services" class="nav-link">Services</a></li>
                <li><a href="#about" class="nav-link">About Us</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>

            <div class="auth-buttons">
                <?php if ( is_user_logged_in() ) : 
                    $current_user = wp_get_current_user();
                    $initial = strtoupper( substr( $current_user->user_login, 0, 1 ) );
                ?>
                    <div class="user-profile">
                        <span class="avatar-placeholder" title="<?php echo esc_attr($current_user->user_email); ?>"><?php echo esc_html($initial); ?></span>
                        <span>Hi, <strong><?php echo esc_html($current_user->display_name); ?></strong></span>
                        <span class="divider">|</span>
                        <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="btn-logout">Logout</a>
                    </div>
                <?php else : ?>
                    <button class="btn-nav-login" id="trigger-login">Login</button>
                    <button class="btn-nav-register" id="trigger-register">Register</button>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Carousel Banner Section -->
    <section class="carousel-banner" id="home">
        <div class="carousel-container">
            <!-- Slide 1 -->
            <div class="carousel-slide active">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide1.png' ); ?>" alt="Digital Presence" class="slide-img">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tagline">Innovkraft Digital Solutions</span>
                    <h1 class="slide-title">Empower Your <span>Digital Presence</span></h1>
                    <p class="slide-desc">We build premium websites, high-performance web applications, and stunning designs tailored to skyrocket your brand's growth.</p>
                    <div class="slide-actions">
                        <?php if ( ! is_user_logged_in() ) : ?>
                            <button class="btn-primary" onclick="openModal('register')">Get Started</button>
                        <?php else : ?>
                            <a href="#services" class="btn-primary">Explore Services</a>
                        <?php endif; ?>
                        <a href="#services" class="btn-secondary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide2.png' ); ?>" alt="Web Development" class="slide-img">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tagline">Excellence in Design</span>
                    <h1 class="slide-title">Creative Agency & <span>Development</span></h1>
                    <p class="slide-desc">Combining cutting-edge development with user-centric design to create seamless digital products that captivate and convert.</p>
                    <div class="slide-actions">
                        <button class="btn-primary" onclick="window.location.hash='#services'">Our Portfolio</button>
                        <a href="#services" class="btn-secondary">Our Workflow</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide3.png' ); ?>" alt="User Experience" class="slide-img">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <span class="slide-tagline">UX/UI Mastery</span>
                    <h1 class="slide-title">Seamless <span>User Experiences</span></h1>
                    <p class="slide-desc">We structure complex workflows into simple, elegant interfaces that deliver top-tier accessibility, speed, and usability.</p>
                    <div class="slide-actions">
                        <a href="https://wa.me/919876543210?text=Hi%20Innovkraft!%20I%20want%20to%20consult%20about%20a%20project." target="_blank" class="btn-primary">Book Free Consultation</a>
                        <a href="#about" class="btn-secondary">Who We Are</a>
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <button class="carousel-control prev" id="carousel-prev" aria-label="Previous Slide">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button class="carousel-control next" id="carousel-next" aria-label="Next Slide">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>

            <!-- Indicators -->
            <div class="carousel-indicators" id="carousel-indicators">
                <span class="indicator-dot active" data-slide="0"></span>
                <span class="indicator-dot" data-slide="1"></span>
                <span class="indicator-dot" data-slide="2"></span>
            </div>
        </div>
    </section>

    <!-- Services / Features Section -->
    <section class="features-section" id="services">
        <div class="section-header">
            <span class="section-tag">Core Competencies</span>
            <h2 class="section-title">What We Do Best</h2>
            <p class="section-desc">Innovkraft provides end-to-end services designed to elevate your brand's authority, visibility, and user retention in the digital space.</p>
        </div>

        <div class="features-grid">
            <!-- Card 1 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                </div>
                <h3 class="feature-title">Web Development</h3>
                <p class="feature-text">High-performance, secure, responsive websites tailored to your exact business requirements, built with WordPress or modern JS frameworks.</p>
            </div>

            <!-- Card 2 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <h3 class="feature-title">Secure Authentication</h3>
                <p class="feature-text">Robust registration and login forms with custom validation, protection protocols, and secure sessions integrated directly with WordPress APIs.</p>
            </div>

            <!-- Card 3 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                </div>
                <h3 class="feature-title">Instant Integration</h3>
                <p class="feature-text">Enhance your customer outreach with real-time communications such as our WhatsApp live chat, connecting visitors directly to your helpdesk.</p>
            </div>
        </div>
    </section>

    <!-- Floating WhatsApp Widget -->
    <div class="whatsapp-widget">
        <div class="whatsapp-tooltip">Chat with us on WhatsApp!</div>
        <a href="https://wa.me/919876543210?text=Hi%20Innovkraft!%20I%20have%20an%20inquiry%20regarding%20the%20landing%20page%20features." target="_blank" class="whatsapp-btn" aria-label="Chat on WhatsApp">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor" style="color: #fff;">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.458 5.704 1.459h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
    </div>

    <!-- Modals -->
    <?php if ( ! is_user_logged_in() ) : ?>
        <!-- Login Modal -->
        <div class="modal-overlay" id="modal-login">
            <div class="modal-card">
                <button class="btn-close-modal" onclick="closeModal('login')">&times;</button>
                <h2 class="modal-title">Welcome Back</h2>
                <p class="modal-subtitle">Log in to manage your premium account</p>
                
                <div class="form-feedback" id="login-feedback"></div>
                
                <form id="form-login" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="login-username">Username or Email</label>
                        <input type="text" id="login-username" name="username" class="form-input" required placeholder="e.g. johndoe">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" class="form-input" required placeholder="••••••••">
                    </div>
                    
                    <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                        <input type="checkbox" id="login-remember" name="remember" style="cursor: pointer;">
                        <label for="login-remember" style="font-size: 0.85rem; color: var(--text-muted); cursor: pointer;">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <span>Sign In</span>
                        <div class="spinner"></div>
                    </button>
                    
                    <div class="modal-switch">
                        Don't have an account? <a href="#" onclick="switchModal('login', 'register')">Register here</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Registration Modal -->
        <div class="modal-overlay" id="modal-register">
            <div class="modal-card">
                <button class="btn-close-modal" onclick="closeModal('register')">&times;</button>
                <h2 class="modal-title">Create Account</h2>
                <p class="modal-subtitle">Register to unlock exclusive project access</p>
                
                <div class="form-feedback" id="register-feedback"></div>
                
                <form id="form-register" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="register-username">Username</label>
                        <input type="text" id="register-username" name="username" class="form-input" required placeholder="e.g. johndoe" pattern="^[a-zA-Z0-9_]{3,20}$" title="Username must be 3-20 characters long and contain only letters, numbers, or underscores.">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="register-email">Email Address</label>
                        <input type="email" id="register-email" name="email" class="form-input" required placeholder="e.g. john@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="register-password">Password</label>
                        <input type="password" id="register-password" name="password" class="form-input" required placeholder="Minimum 6 characters">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="register-confirm-password">Confirm Password</label>
                        <input type="password" id="register-confirm-password" name="confirm-password" class="form-input" required placeholder="Repeat your password">
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <span>Register Account</span>
                        <div class="spinner"></div>
                    </button>
                    
                    <div class="modal-switch">
                        Already have an account? <a href="#" onclick="switchModal('register', 'login')">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-logo">
            <span class="logo-icon" style="vertical-align: middle;"></span>
            <span style="font-family: var(--font-heading); font-weight: 800; font-size: 1.25rem; margin-left: 0.5rem; letter-spacing: 0.05em;">INNOVKRAFT</span>
        </div>
        <p class="footer-copy">&copy; <?php echo date('Y'); ?> Innovkraft Inc. All rights reserved. Created for WordPress Assignment.</p>
    </footer>

<?php wp_footer(); ?>
</body>
</html>
