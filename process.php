<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .process-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 2rem;
        }
        
        .process-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .process-header h1 {
            color: var(--dark-color);
            margin-bottom: 1rem;
        }
        
        .process-header p {
            color: #666;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .process-timeline {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 0;
        }
        
        .process-timeline::before {
            content: '';
            position: absolute;
            width: 4px;
            background: var(--primary-color);
            top: 0;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .timeline-item {
            padding: 2rem 0;
            position: relative;
        }
        
        .timeline-content {
            width: calc(50% - 30px);
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }
        
        .timeline-content::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .timeline-item:nth-child(odd) .timeline-content::before {
            left: -40px;
        }
        
        .timeline-item:nth-child(even) .timeline-content::before {
            right: -40px;
        }
        
        .timeline-content h3 {
            color: var(--dark-color);
            margin-bottom: 1rem;
        }
        
        .timeline-content p {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .timeline-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .process-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
        }
        
        .process-cta {
            text-align: center;
            margin-top: 4rem;
            padding: 3rem;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('images/process-bg.jpg');
            background-size: cover;
            background-position: center;
            color: var(--white);
            border-radius: 10px;
        }
        
        .process-cta h2 {
            margin-bottom: 1rem;
        }
        
        .process-cta p {
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (max-width: 768px) {
            .process-timeline::before {
                left: 30px;
            }
            
            .timeline-content {
                width: calc(100% - 60px);
                margin-left: 60px !important;
            }
            
            .timeline-item:nth-child(odd) .timeline-content::before,
            .timeline-item:nth-child(even) .timeline-content::before {
                left: -40px;
                right: auto;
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
                <li><a href="services.php">Services</a></li>
                <li><a href="process.php" class="active">Process</a></li>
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

    <div class="process-container">
        <div class="process-header">
            <h1>Our E-Waste Recycling Process</h1>
            <p>We follow a comprehensive and environmentally responsible process to recycle your electronic waste. Our state-of-the-art facilities ensure maximum material recovery while minimizing environmental impact.</p>
        </div>
        
        <div class="process-timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Collection & Assessment</h3>
                    <p>We collect your e-waste through our convenient pickup service or drop-off locations. Each device is assessed for its condition and potential for reuse or recycling.</p>
                    <ul>
                        <li>Initial inspection</li>
                        <li>Data security assessment</li>
                        <li>Recycling potential evaluation</li>
                    </ul>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Data Destruction</h3>
                    <p>For devices containing sensitive data, we perform secure data destruction following industry standards and compliance requirements.</p>
                    <ul>
                        <li>Secure data wiping</li>
                        <li>Physical destruction if needed</li>
                        <li>Certification of destruction</li>
                    </ul>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Dismantling</h3>
                    <p>Devices are carefully dismantled to separate different components and materials for proper recycling.</p>
                    <ul>
                        <li>Manual disassembly</li>
                        <li>Component separation</li>
                        <li>Material categorization</li>
                    </ul>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Material Recovery</h3>
                    <p>Recovered materials are processed using advanced technologies to extract valuable resources.</p>
                    <ul>
                        <li>Metal extraction</li>
                        <li>Plastic recycling</li>
                        <li>Glass recovery</li>
                    </ul>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Quality Control</h3>
                    <p>All recovered materials undergo rigorous quality testing to ensure they meet industry standards.</p>
                    <ul>
                        <li>Material purity testing</li>
                        <li>Environmental compliance</li>
                        <li>Documentation and reporting</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="process-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="stat-number">1000+</div>
                <div class="stat-label">Collections Completed</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-weight-hanging"></i>
                </div>
                <div class="stat-number">500+</div>
                <div class="stat-label">Tons Recycled</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="stat-number">95%</div>
                <div class="stat-label">Recovery Rate</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">5000+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
        </div>
        
        <div class="process-cta">
            <h2>Ready to Start Recycling?</h2>
            <p>Join us in our mission to create a sustainable future through responsible e-waste management.</p>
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