<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISTA | Premium Car Rental</title>
    <link rel="shortcut icon" href="assets/logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <div class="cursor-glow"></div>
    <div class="noise-overlay"></div>

    <header class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#home" class="logo"><i class="fa-solid fa-car-side"></i> VISTA</a>
            <nav class="nav-menu" id="navMenu">
                <a href="#home" class="nav-link active">Home</a>
              <!--  <a href="auth/login" class="nav-link">Why Us</a> -->
                <a href="auth/login" class="nav-link">Our Fleet</a>
                <a href="auth/login" class="nav-link">Reviews</a>
            </nav>
            <div class="nav-actions">
                <a href="auth/login" class="btn btn-secondary">Sign In</a>
                <a href="auth/login" class="btn btn-primary">Book Now</a>
            </div>
            <button class="menu-toggle" id="menuToggle" aria-label="Toggle Navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="hero-container">
            <div class="hero-content">
                <span class="badge">Premium Rental Experience</span>
                <h1>Drive the Exception.<br><span class="gradient-text">Rent the Ultimate.</span></h1>
                <p>Uncompromising performance. Chilled luxury. Experience our exclusive fleet of precision-engineered vehicles tailored for your journey.</p>
                <div class="hero-buttons">
                    <a href="#cars" class="btn btn-primary btn-lg">Explore Fleet</a>
                    <a href="#features" class="btn btn-outline btn-lg">Learn More</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number" data-target="1000">0</span>+
                        <span class="stat-label">Facebook Follwers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" data-target="1">0</span>+
                        <span class="stat-label">In Service</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" data-target="99">0</span>%
                        <span class="stat-label">Satisfaction</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="car-glow-effect"></div>
                <div class="image-crop-container">
                    <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80" alt="Luxury Sports Car">
                </div>
                <div class="floating-card card-1">
                    <i class="fa-solid fa-shield"></i>
                    <div>
                        <strong>Insured</strong>
                        <span>Full Coverage</span>
                    </div>
                </div>
                <div class="floating-card card-2">
                    <i class="fa-solid fa-bolt"></i>
                    <div>
                        <strong>Instant</strong>
                        <span>Verification</span>
                    </div>
                </div>
            </div>
        </div>
    </section> 

   <!-- <section id="features" class="features-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Advantages</span>
                <h2>Why Choose <span class="gradient-text">Vista</span></h2>
                <p>We redefine premium car rentals with seamless service and first-class security.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card" data-tilt>
                    <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>Fully Insured Fleet</h3>
                    <p>Drive with absolute peace of mind. Every vehicle features comprehensive coverage and real-time security configurations.</p>
                    <div class="feature-glow"></div>
                </div>
                <div class="feature-card" data-tilt>
                    <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                    <h3>Instant Verification</h3>
                    <p>No tedious queues. Upload your details, get cleared via our streamlined portal, and unlock your vehicle instantly.</p>
                    <div class="feature-glow"></div>
                </div>
                <div class="feature-card" data-tilt>
                    <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
                    <h3>24/7 Roadside Support</h3>
                    <p>Wherever you are, our specialized remote tech and logistics assistance teams are standing by to keep you moving.</p>
                    <div class="feature-glow"></div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- UPDATED CARS SECTION -->
  <!--  <section id="cars" class="fleet-section">
        <div class="container-fluid">
            <div class="section-header">
                <span class="section-badge">Collection</span>
                <h2>Our Local <span class="gradient-text">Fleet</span></h2>
                <p>Explore our reliable range of local sedans, family MPVs, and rugged SUVs. Hover over any car to view details.</p>
            </div>

            <div class="carousel-wrapper">
                <div class="carousel-track" id="carouselTrack">
                    <!-- Original Set -->
                  <!--  <div class="car-card" data-category="sedan">
                        <div class="car-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=600&q=80" alt="Toyota Vios City Sedan">
                            <span class="car-category-badge">Sedan</span>
                        </div>
                        <div class="car-details">
                            <span class="car-category">Sedan / City</span>
                            <h3>Toyota Vios XLE</h3>
                            <div class="car-specs">
                                <span><i class="fa-solid fa-gauge"></i> 170 km/h</span>
                                <span><i class="fa-solid fa-gears"></i> Automatic</span>
                                <span><i class="fa-solid fa-user"></i> 5 Seats</span>
                            </div>
                            <hr class="divider">
                            <div class="car-footer">
                                <div class="price"><strong>₱2,200</strong> <span>/ day</span></div>
                                <a href="auth/login" class="btn btn-primary btn-sm">Rent Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="car-card" data-category="mpv">
                        <div class="car-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=600&q=80" alt="Toyota Innova MPV">
                            <span class="car-category-badge">MPV / Family</span>
                        </div>
                        <div class="car-details">
                            <span class="car-category">MPV / Family</span>
                            <h3>Toyota Innova 2.8 E</h3>
                            <div class="car-specs">
                                <span><i class="fa-solid fa-gauge"></i> 180 km/h</span>
                                <span><i class="fa-solid fa-gears"></i> Automatic</span>
                                <span><i class="fa-solid fa-user"></i> 8 Seats</span>
                            </div>
                            <hr class="divider">
                            <div class="car-footer">
                                <div class="price"><strong>₱3,500</strong> <span>/ day</span></div>
                                <a href="auth/login" class="btn btn-primary btn-sm">Rent Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="car-card" data-category="suv">
                        <div class="car-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80" alt="Toyota Fortuner SUV">
                            <span class="car-category-badge">SUV / 4x4</span>
                        </div>
                        <div class="car-details">
                            <span class="car-category">SUV / Midsize</span>
                            <h3>Toyota Fortuner LTD</h3>
                            <div class="car-specs">
                                <span><i class="fa-solid fa-gauge"></i> 190 km/h</span>
                                <span><i class="fa-solid fa-gears"></i> 4x4 Auto</span>
                                <span><i class="fa-solid fa-user"></i> 7 Seats</span>
                            </div>
                            <hr class="divider">
                            <div class="car-footer">
                                <div class="price"><strong>₱4,800</strong> <span>/ day</span></div>
                                <a href="auth/login" class="btn btn-primary btn-sm">Rent Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="car-card" data-category="sedan">
                        <div class="car-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1590362891991-f776e747a588?auto=format&fit=crop&w=600&q=80" alt="Honda City Sedan">
                            <span class="car-category-badge">Sedan</span>
                        </div>
                        <div class="car-details">
                            <span class="car-category">Sedan / City</span>
                            <h3>Honda City RS</h3>
                            <div class="car-specs">
                                <span><i class="fa-solid fa-gauge"></i> 180 km/h</span>
                                <span><i class="fa-solid fa-gears"></i> CVT Auto</span>
                                <span><i class="fa-solid fa-user"></i> 5 Seats</span>
                            </div>
                            <hr class="divider">
                            <div class="car-footer">
                                <div class="price"><strong>₱2,500</strong> <span>/ day</span></div>
                                <a href="auth/login" class="btn btn-primary btn-sm">Rent Now</a>
                            </div>
                        </div>
                    </div>

                    <div class="car-card" data-category="mpv">
                        <div class="car-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=600&q=80" alt="Mitsubishi Xpander">
                            <span class="car-category-badge">MPV</span>
                        </div>
                        <div class="car-details">
                            <span class="car-category">MPV / Crossover</span>
                            <h3>Mitsubishi Xpander Cross</h3>
                            <div class="car-specs">
                                <span><i class="fa-solid fa-gauge"></i> 175 km/h</span>
                                <span><i class="fa-solid fa-gears"></i> Automatic</span>
                                <span><i class="fa-solid fa-user"></i> 7 Seats</span>
                            </div>
                            <hr class="divider">
                            <div class="car-footer">
                                <div class="price"><strong>₱3,200</strong> <span>/ day</span></div>
                                <a href="auth/login" class="btn btn-primary btn-sm">Rent Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

   <!-- <section id="testimonials" class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Testimonials</span>
                <h2>What Our <span class="gradient-text">Drivers Say</span></h2>
                <p>Real experiences from our community of premium clients.</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card" data-tilt>
                    <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"The online booking was completely seamless, and the car was immaculate. Exceptional experience from checkout to drop-off."</p>
                    <div class="client-info">
                        <div class="client-avatar">JD</div>
                        <div class="client-meta">
                            <strong>John D.</strong>
                            <span>Manila</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card" data-tilt>
                    <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                    <p>"Flawless fleet curation. Renting the Fortuner for our provincial trip was worth every single peso. Highly secure booking portal."</p>
                    <div class="client-info">
                        <div class="client-avatar">JS</div>
                        <div class="client-meta">
                            <strong>Jane S.</strong>
                            <span>Pampanga</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card" data-tilt>
                    <div class="quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                    <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i></div>
                    <p>"Professional service from start to finish. The vehicle was in pristine condition and the pickup process was lightning fast."</p>
                    <div class="client-info">
                        <div class="client-avatar">SR</div>
                        <div class="client-meta">
                            <strong>Sarah R.</strong>
                            <span>Cebu</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

   <!-- <section class="cta-section">
        <div class="cta-container">
            <div class="cta-content">
                <h2>Ready to <span class="gradient-text">Hit the Road?</span></h2>
                <p>Join thousands of satisfied drivers who trust Vista for their rental needs. Book now and experience the difference.</p>
                <div class="cta-buttons">
                    <a href="#cars" class="btn btn-primary btn-lg">Browse Fleet</a>
                    <a href="tel:+63123456789" class="btn btn-outline btn-lg">
                        <div class="phone">
                            <i class="fa-solid fa-phone"></i>
                            <span>Call Us</span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="cta-visual">
                <div class="cta-circle"></div>
                <div class="cta-circle cta-circle-2"></div>
                <i class="fa-solid fa-car-side cta-icon"></i>
            </div>
        </div>
    </section> -->

    <footer>
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" class="logo footer-logo"><i class="fa-solid fa-car-side"></i> VISTA</a>
                    <p>Premium car rentals engineered for excellence. Drive the future today.</p>
                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <a href="#home">Home</a>
                    <a href="auth/login">Why Us</a>
                    <a href="auth/login">Fleet</a>
                    <a href="auth/login">Reviews</a>
                </div>
               <!-- <div class="footer-links">
                    <h4>Services</h4>
                    <a href="#">Daily Rentals</a>
                    <a href="#">Long Term</a>
                    <a href="#">Corporate</a>
                    <a href="#">Chauffeur</a>
                </div> -->
                <div class="footer-links">
                    <h4>Contact</h4>
                    <a href="tel:+63123456789"><i class="fa-solid fa-phone"></i> +63 123 456 789</a>
                    <a href="mailto:@gmail.com"><i class="fa-solid fa-envelope"></i> gmail.com</a>
                    <a href="#"><i class="fa-solid fa-location-dot"></i> Olongapo City, PH</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 VISTA Rent A Car.</p>
                <div class="footer-legal">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/index.js"></script>
</body>
</html>