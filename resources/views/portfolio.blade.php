<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syed Faizan Haider | Full Stack Web Developer</title>
    <meta name="description" content="Portfolio of Syed Faizan Haider, a Full Stack Web Developer specializing in building scalable web applications with modern technologies.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>
<body>

    <!-- Mobile Toggle -->
    <div class="mobile-toggle">
        <i class="ri-menu-2-line"></i>
    </div>

    <div class="layout-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="{{ asset('assets/img/1-black.png') }}" alt="Profile" class="sidebar-profile-img" onerror="this.src='{{ asset('assets/img/1.png') }}'">
                <h3 class="sidebar-name">Syed Faizan Haider</h3>
                <p class="sidebar-role">Full Stack Developer</p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#home" class="nav-link active"><i class="ri-home-5-line"></i> <span>Home</span></a></li>
                    <li><a href="#services" class="nav-link"><i class="ri-code-s-slash-line"></i> <span>Services</span></a></li>
                    <li><a href="#projects" class="nav-link"><i class="ri-stack-line"></i> <span>Projects</span></a></li>
                    <li><a href="#about" class="nav-link"><i class="ri-user-smile-line"></i> <span>About</span></a></li>
                    <li><a href="#testimonials" class="nav-link"><i class="ri-message-2-line"></i> <span>Clients</span></a></li>
                    <li><a href="#contact" class="nav-link"><i class="ri-mail-send-line"></i> <span>Contact</span></a></li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-socials">
                    <a href="#"><i class="ri-linkedin-fill"></i></a>
                    <a href="#"><i class="ri-github-fill"></i></a>
                    <a href="#"><i class="ri-twitter-x-line"></i></a>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            
            <!-- Hero Section -->
            <section id="home" class="hero">
                <div class="container">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                        <div class="hero-content">
                            <p class="hero-subtitle">Full Stack Web Developer</p>
                            <h1 class="hero-title">Building Scalable <br> <span>Web Solutions</span> That Perform</h1>
                            <p class="hero-desc">I architect and build robust, high-performance web applications using modern frontend and backend technologies.</p>
                            <div class="hero-btns">
                                <a href="#contact" class="cta-btn" style="color: white; text-decoration: none;">Discuss Project</a>
                                <a href="#projects" class="btn-outline" style="text-decoration: none;">View Portfolio</a>
                            </div>
                        </div>
                        <!-- Image placeholder handled by CSS backgroud/container if generation failed -->
                        <div class="hero-image">
                            <div class="img-container">
                                <!-- Try to load an image, fallback to CSS gradient -->
                                <img src="{{ asset('assets/img/1-black.png') }}" alt="Designer Portrait" onerror="this.style.display='none'">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Services Section -->
            <section id="services" class="section">
                <div class="container">
                    <h2 class="section-title">My Services</h2>
                    <div class="services-grid">
                        <div class="service-card">
                            <i class="ri-code-box-line service-icon"></i>
                            <h3>Frontend Development</h3>
                            <p>Building responsive, interactive, and user-friendly interfaces using React, Vue, or Blade.</p>
                        </div>
                        <div class="service-card">
                            <i class="ri-server-line service-icon"></i>
                            <h3>Backend Development</h3>
                            <p>Developing secure and scalable server-side logic and APIs with Laravel, Node.js, and PHP.</p>
                        </div>
                        <div class="service-card">
                            <i class="ri-database-2-line service-icon"></i>
                            <h3>Database Design</h3>
                            <p>Optimizing data storage and retrieval systems using MySQL, PostgreSQL, and MongoDB.</p>
                        </div>
                        <div class="service-card">
                            <i class="ri-cloud-line service-icon"></i>
                            <h3>Cloud & Deployment</h3>
                            <p>Managing server infrastructure, CI/CD pipelines, and cloud deployments (AWS, DigitalOcean).</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Section -->
            <section id="about" class="section">
                <div class="container">
                    <div class="about-container" style="display: block; text-align: center;">
                        <div class="about-text" style="max-width: 800px; margin: 0 auto;">
                            <h2 class="section-title">About Me</h2>
                            <p>Hello! I'm Syed Faizan Haider, a passionate Full Stack Developer. With deep expertise in both frontend and backend technologies, I specialize in building complete web solutions from scratch.</p>
                            <p>My focus is on writing clean, maintainable code and building architectures that scale. Whether it's a complex dashboard or a high-traffic e-commerce site, I handle the entire development lifecycle.</p>
                            <a href="#" class="btn-outline" style="margin-top: 20px; display: inline-block;">Download Resume</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Skills Section -->
            <section id="skills" class="section">
                <div class="container">
                    <h2 class="section-title">Technical Skills</h2>
                    <div class="skills-grid">
                        <span class="skill-tag"><i class="ri-html5-fill"></i> HTML</span>
                        <span class="skill-tag"><i class="ri-css3-fill"></i> CSS</span>
                        <span class="skill-tag"><i class="ri-javascript-fill"></i> JavaScript</span>
                        <span class="skill-tag"><i class="ri-code-s-slash-line"></i> jQuery</span>
                        <span class="skill-tag"><i class="ri-php-fill"></i> PHP</span>
                        <span class="skill-tag"><i class="ri-layout-2-fill"></i> Laravel</span>
                        <span class="skill-tag"><i class="ri-database-2-fill"></i> MySQL</span>
                        <span class="skill-tag"><i class="ri-server-fill"></i> phpMyAdmin</span>
                    </div>
                </div>
            </section>

            <!-- Projects Section -->
            <section id="projects" class="section">
                <div class="container">
                    <h2 class="section-title">Featured Projects</h2>
                    <div class="projects-grid">
                        <!-- Project 1 -->
                        <div class="project-card">
                            <div class="project-info">
                                <h3>PureCare</h3>
                                <p>A comprehensive healthcare platform designed to streamline patient care and management.</p>
                                <div class="project-tags">
                                    <span>Laravel</span><span>PHP</span><span>MySQL</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/PureCare" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                         <!-- Project 2 -->
                         <div class="project-card">
                            <div class="project-info">
                                <h3>University Portal</h3>
                                <p>An academic management system for handling student records, courses, and faculty operations.</p>
                                <div class="project-tags">
                                    <span>PHP</span><span>MySQL</span><span>HTML/CSS</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/University-Management-Portal" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                         <!-- Project 3 -->
                         <div class="project-card">
                            <div class="project-info">
                                <h3>ResuMate AI</h3>
                                <p>AI-powered resume analyzer that helps users optimize their CVs for better job opportunities.</p>
                                <div class="project-tags">
                                    <span>AI</span><span>Python/PHP</span><span>Web</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/ResuMate-AI-Powered-Resume-Analyzer" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                         <!-- Project 4 -->
                         <div class="project-card">
                            <div class="project-info">
                                <h3>ResellZone</h3>
                                <p>A robust e-commerce platform facilitating seamless buying and selling of products.</p>
                                <div class="project-tags">
                                    <span>Laravel</span><span>E-commerce</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/ResellZone-Ecommerce-Platform" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                         <!-- Project 5 -->
                         <div class="project-card">
                            <div class="project-info">
                                <h3>Travels & Tours</h3>
                                <p>A dynamic booking system for travel agencies to manage tours and customer reservations.</p>
                                <div class="project-tags">
                                    <span>PHP</span><span>MySQL</span><span>Booking</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/Travels-and-Tours-PHP-Project" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                         <!-- Project 6 -->
                         <div class="project-card">
                            <div class="project-info">
                                <h3>E-Mart Laravel</h3>
                                <p>A full-featured shopping cart and online store built with the Laravel framework.</p>
                                <div class="project-tags">
                                    <span>Laravel</span><span>Stripe</span><span>MySQL</span>
                                </div>
                                <a href="https://github.com/faizanWebDev666/E-Mart-Laravel" target="_blank" class="project-link">View Code <i class="ri-github-fill"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials -->
            <section id="testimonials" class="section">
                <div class="container">
                    <h2 class="section-title">What Clients Say</h2>
                    <div class="testimonial-slider">
                        <div class="testimonial-track">
                            <div class="testimonial-card">
                                <img src="https://ui-avatars.com/api/?name=John+Doe&background=a855f7&color=fff" alt="Client" class="client-img">
                                <p class="client-feedback">"Alex delivered an outstanding website that perfectly captures our brand. The attention to detail and creative flair are unmatched!"</p>
                                <h4 class="client-name">John Doe</h4>
                                <span style="color: #888; font-size: 0.9rem;">CEO, TechStart</span>
                            </div>
                            <div class="testimonial-card">
                                <img src="https://ui-avatars.com/api/?name=Jane+Smith&background=3b82f6&color=fff" alt="Client" class="client-img">
                                <p class="client-feedback">"Professional, timely, and incredibly talented. Working with Alex was a refined process from start to finish."</p>
                                <h4 class="client-name">Jane Smith</h4>
                                <span style="color: #888; font-size: 0.9rem;">Marketing Director, StudioX</span>
                            </div>
                        </div>
                        <div class="slider-controls">
                            <button class="slider-btn prev-btn"><i class="ri-arrow-left-s-line"></i></button>
                            <button class="slider-btn next-btn"><i class="ri-arrow-right-s-line"></i></button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact" class="section contact-section">
                <div class="container">
                    <h2 class="section-title">Get In Touch</h2>
                    <div class="contact-container">
                        <!-- Contact Info -->
                        <div class="contact-info">
                            <h3>Let's Talk About Your Project</h3>
                            <p>I'm always interested in hearing about new projects and opportunities. Whether you have a question or just want to say hi, feel free to drop a message!</p>
                            
                            <div class="info-item">
                                <i class="ri-mail-send-line"></i>
                                <div>
                                    <h4>Email Me</h4>
                                    <a href="mailto:contact@syedfaizanhaider.com">contact@syedfaizanhaider.com</a>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="ri-phone-line"></i>
                                <div>
                                    <h4>Call Me</h4>
                                    <a href="tel:+15551234567">+1 (555) 123-4567</a>
                                </div>
                            </div>

                            <div class="info-item">
                                <i class="ri-map-pin-line"></i>
                                <div>
                                    <h4>Location</h4>
                                    <p>New York, NY (Remote Available)</p>
                                </div>
                            </div>

                            <div class="contact-socials">
                                <a href="#"><i class="ri-linkedin-fill"></i></a>
                                <a href="#"><i class="ri-github-fill"></i></a>
                                <a href="#"><i class="ri-twitter-x-line"></i></a>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="contact-form-wrapper">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    <i class="ri-checkbox-circle-fill"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    <ul style="margin-left: 20px;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" id="name" name="name" placeholder="John Doe" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Your Email</label>
                                    <input type="email" id="email" name="email" placeholder="john@example.com" required>
                                </div>
                                <div class="form-group">
                                    <label for="subject">Subject</label>
                                    <input type="text" id="subject" name="subject" placeholder="Project Inquiry" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea id="message" name="message" rows="5" placeholder="Tell me about your project..." required></textarea>
                                </div>
                                <button type="submit" class="cta-btn" style="width: 100%;">Send Message <i class="ri-send-plane-fill"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer>
                <div class="container">
                    <div class="footer-content">
                        <div class="footer-col footer-about">
                            <a href="#" class="logo" style="margin-bottom: 20px; display: block;">Syed<span>Faizan</span></a>
                            <p style="color: #888; max-width: 400px;">Creating digital experiences that inspire and engage. Focused on UI/UX design and modern web development.</p>
                        </div>
                        <div class="footer-col">
                            <h4>Quick Links</h4>
                            <ul>
                                <li><a href="#home">Home</a></li>
                                <li><a href="#services">Services</a></li>
                                <li><a href="#about">About</a></li>
                                <li><a href="#testimonials">Testimonials</a></li>
                            </ul>
                        </div>
                        <div class="footer-col">
                            <h4>Contact</h4>
                            <ul>
                                <li><a href="mailto:hello@syedfaizanhaider.com">hello@syedfaizanhaider.com</a></li>
                                <li><a href="#">+1 (555) 123-4567</a></li>
                                <li><a href="#">New York, NY</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="copyright">
                        <p>&copy; 2024 Syed Faizan Haider. All Rights Reserved.</p>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
