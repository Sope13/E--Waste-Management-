<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .services-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 2rem;
        }
        
        .services-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .services-header h1 {
            color: var(--dark-color);
            margin-bottom: 1rem;
        }
        
        .services-header p {
            color: #666;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .service-category {
            margin-bottom: 4rem;
        }
        
        .service-category h2 {
            color: var(--dark-color);
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 0.5rem;
        }
        
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .service-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .service-image {
            height: 200px;
            overflow: hidden;
        }
        
        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .service-card:hover .service-image img {
            transform: scale(1.05);
        }
        
        .service-content {
            padding: 1.5rem;
        }
        
        .service-content h3 {
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .service-content p {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .service-features {
            margin-top: 1rem;
        }
        
        .service-features h4 {
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .feature-list li i {
            color: var(--primary-color);
            margin-right: 0.5rem;
        }
        
        .cta-section {
            text-align: center;
            margin-top: 3rem;
            padding: 3rem;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('images/cta-bg.jpg');
            background-size: cover;
            background-position: center;
            color: var(--white);
            border-radius: 10px;
        }
        
        .cta-section h2 {
            margin-bottom: 1rem;
        }
        
        .cta-section p {
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (max-width: 768px) {
            .service-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <h1>E-Waste Management</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php" class="active">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-login">Login</a></li>
                    <li><a href="register.php" class="btn-register">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <div class="services-container">
        <div class="services-header">
            <h1>Our E-Waste Recycling Services</h1>
            <p>We offer comprehensive e-waste recycling solutions for individuals and businesses. Our services ensure that your electronic waste is handled responsibly, with maximum material recovery and minimal environmental impact.</p>
        </div>
        
        <div class="service-category">
            <h2>Individual Device Recycling</h2>
            <div class="service-grid">
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/laptop.jpg" alt="Laptop Recycling">
                    </div>
                    <div class="service-content">
                        <h3>Laptop & Computer Recycling</h3>
                        <p>Proper disposal of laptops, desktops, and computer peripherals with data security and material recovery.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Secure data destruction</li>
                                <li><i class="fas fa-check-circle"></i> Component recovery</li>
                                <li><i class="fas fa-check-circle"></i> Environmentally safe disposal</li>
                                <li><i class="fas fa-check-circle"></i> Recycling certification</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/mobile.jpg" alt="Mobile Phone Recycling">
                    </div>
                    <div class="service-content">
                        <h3>Mobile Phone Recycling</h3>
                        <p>Safe recycling of smartphones and mobile devices with focus on data privacy and precious metal recovery.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Complete data wiping</li>
                                <li><i class="fas fa-check-circle"></i> Battery recycling</li>
                                <li><i class="fas fa-check-circle"></i> Precious metal extraction</li>
                                <li><i class="fas fa-check-circle"></i> SIM card destruction</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/tv.jpg" alt="TV Recycling">
                    </div>
                    <div class="service-content">
                        <h3>TV & Monitor Recycling</h3>
                        <p>Environment-friendly disposal of televisions, monitors, and display devices with hazardous material handling.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Mercury recovery</li>
                                <li><i class="fas fa-check-circle"></i> Glass recycling</li>
                                <li><i class="fas fa-check-circle"></i> Plastic component recovery</li>
                                <li><i class="fas fa-check-circle"></i> Lead handling</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="service-category">
            <h2>Business & Corporate Solutions</h2>
            <div class="service-grid">
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/office.jpg" alt="Office Equipment Recycling">
                    </div>
                    <div class="service-content">
                        <h3>Office Equipment Recycling</h3>
                        <p>Comprehensive recycling solutions for office equipment including printers, copiers, and networking devices.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Bulk collection services</li>
                                <li><i class="fas fa-check-circle"></i> Asset tracking and reporting</li>
                                <li><i class="fas fa-check-circle"></i> Compliance documentation</li>
                                <li><i class="fas fa-check-circle"></i> Scheduled pickups</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/server.jpg" alt="Server Recycling">
                    </div>
                    <div class="service-content">
                        <h3>Server & Data Center Recycling</h3>
                        <p>Specialized recycling services for servers, storage devices, and data center equipment with security compliance.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> NIST-compliant data destruction</li>
                                <li><i class="fas fa-check-circle"></i> Chain of custody documentation</li>
                                <li><i class="fas fa-check-circle"></i> On-site destruction options</li>
                                <li><i class="fas fa-check-circle"></i> Detailed recycling reports</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/network.jpg" alt="Network Equipment Recycling">
                    </div>
                    <div class="service-content">
                        <h3>Network Equipment Recycling</h3>
                        <p>Secure recycling of networking equipment including routers, switches, and telecommunications devices.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Configuration data wiping</li>
                                <li><i class="fas fa-check-circle"></i> Component recovery</li>
                                <li><i class="fas fa-check-circle"></i> Manufacturer compliance</li>
                                <li><i class="fas fa-check-circle"></i> Recycling certification</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="service-category">
            <h2>Specialized Services</h2>
            <div class="service-grid">
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/data.jpg" alt="Data Destruction">
                    </div>
                    <div class="service-content">
                        <h3>Secure Data Destruction</h3>
                        <p>Professional data destruction services to ensure your sensitive information is completely and securely erased.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Software-based wiping</li>
                                <li><i class="fas fa-check-circle"></i> Physical destruction</li>
                                <li><i class="fas fa-check-circle"></i> Certification of destruction</li>
                                <li><i class="fas fa-check-circle"></i> Compliance with regulations</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/refurbish.jpg" alt="Device Refurbishment">
                    </div>
                    <div class="service-content">
                        <h3>Device Refurbishment</h3>
                        <p>Refurbishment of functional devices for reuse, extending product lifecycles and reducing environmental impact.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Quality testing</li>
                                <li><i class="fas fa-check-circle"></i> Component replacement</li>
                                <li><i class="fas fa-check-circle"></i> Software updates</li>
                                <li><i class="fas fa-check-circle"></i> Warranty options</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-image">
                        <img src="images/education.jpg" alt="Educational Programs">
                    </div>
                    <div class="service-content">
                        <h3>Educational Programs</h3>
                        <p>Workshops and training programs to raise awareness about e-waste and promote responsible recycling practices.</p>
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Corporate training</li>
                                <li><i class="fas fa-check-circle"></i> School programs</li>
                                <li><i class="fas fa-check-circle"></i> Community workshops</li>
                                <li><i class="fas fa-check-circle"></i> Online resources</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="cta-section">
            <h2>Ready to Recycle Your E-Waste?</h2>
            <p>Join thousands of environmentally conscious individuals and businesses who trust us with their e-waste recycling needs.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn-primary">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn-primary">Submit a Request</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                <p><i class="fas fa-envelope"></i> info@ewastemanagement.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Green Street, Eco City</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 E-Waste Management System. All rights reserved.</p>
        </div>
    </footer>
</body>
</html> 