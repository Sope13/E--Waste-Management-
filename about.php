<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .about-container {
            max-width: 1000px;
            margin: 100px auto;
            padding: 2rem;
        }

        .about-section {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .about-section h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #27ae60;
            padding-bottom: 0.5rem;
        }

        .about-section p {
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        .about-section ul {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }

        .about-section li {
            margin-bottom: 0.5rem;
        }

        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }

        .image-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .image-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .image-card .caption {
            padding: 1rem;
            background: #f9f9f9;
            text-align: center;
            font-weight: 500;
        }

        .cta-section {
            text-align: center;
            margin-top: 2rem;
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="login.php" class="btn-login">Login</a></li>
                <li><a href="register.php" class="btn-register">Register</a></li>
            </ul>
        </nav>
    </header>
    

    <div class="about-container">
        <div class="about-section">
            <h2>What is E-Waste?</h2>
            <p>Electronic waste, or e-waste, refers to discarded electronic devices and equipment. This includes computers, laptops, smartphones, tablets, televisions, printers, and other electronic gadgets that are no longer in use or have reached the end of their lifecycle.</p>
            <p>E-waste is one of the fastest-growing waste streams globally, with millions of tons being generated each year. Unlike regular waste, e-waste contains hazardous materials such as lead, mercury, cadmium, and brominated flame retardants that can harm the environment and human health if not properly disposed of.</p>
        </div>

        <div class="about-section">
            <h2>Why Proper E-Waste Management Matters</h2>
            <ul>
                <li><strong>Environmental Protection:</strong> Proper recycling prevents hazardous materials from contaminating soil, water, and air.</li>
                <li><strong>Resource Conservation:</strong> Many components in electronic devices contain valuable materials like gold, silver, copper, and rare earth elements that can be recovered and reused.</li>
                <li><strong>Data Security:</strong> Proper disposal ensures that sensitive data on your devices is securely wiped before recycling.</li>
                <li><strong>Regulatory Compliance:</strong> Many jurisdictions have laws requiring proper e-waste disposal to prevent environmental harm.</li>
                <li><strong>Social Responsibility:</strong> Supporting proper e-waste management helps create jobs in the recycling sector and prevents exploitation of workers in informal recycling operations.</li>
            </ul>
        </div>

        <div class="about-section">
            <h2>Our E-Waste Management Process</h2>
            <p>Our system facilitates the collection and proper disposal of e-waste through the following steps:</p>
            <ol>
                <li><strong>Collection Request:</strong> Users submit details about their e-waste items through our platform.</li>
                <li><strong>Verification:</strong> Our team verifies the request and schedules a pickup.</li>
                <li><strong>Secure Collection:</strong> Trained personnel collect the e-waste from the specified location.</li>
                <li><strong>Data Destruction:</strong> For devices with storage capabilities, we ensure all data is securely wiped.</li>
                <li><strong>Recycling:</strong> Items are sent to certified recycling facilities where components are separated and processed.</li>
                <li><strong>Material Recovery:</strong> Valuable materials are extracted and sent for reuse in manufacturing.</li>
                <li><strong>Environmentally Safe Disposal:</strong> Any remaining waste is disposed of in an environmentally responsible manner.</li>
            </ol>
        </div>

        <div class="about-section">
            <h2>Types of E-Waste We Accept</h2>
            <div class="image-gallery">
                <div class="image-card">
                    <img src="images/laptop.jpg" alt="Laptops and Computers">
                    <div class="caption">Laptops & Computers</div>
                </div>
                <div class="image-card">
                    <img src="images/mobile.jpg" alt="Mobile Phones">
                    <div class="caption">Mobile Phones</div>
                </div>
                <div class="image-card">
                    <img src="images/tablet.jpg" alt="Tablets">
                    <div class="caption">Tablets</div>
                </div>
                <div class="image-card">
                    <img src="images/printer.jpg" alt="Printers">
                    <div class="caption">Printers & Scanners</div>
                </div>
            </div>
            <p>We accept a wide range of electronic devices including but not limited to:</p>
            <ul>
                <li>Desktop computers and laptops</li>
                <li>Mobile phones and tablets</li>
                <li>Televisions and monitors</li>
                <li>Printers, scanners, and copiers</li>
                <li>Network equipment (routers, modems)</li>
                <li>Audio and video equipment</li>
                <li>Gaming consoles</li>
                <li>Small household appliances</li>
            </ul>
        </div>

        <div class="cta-section">
            <h2>Ready to Dispose of Your E-Waste Responsibly?</h2>
            <p>Join us in making a difference for our planet. Register now and start submitting your e-waste collection requests.</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="cta-button">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="cta-button">Submit a Request</a>
            <?php endif; ?>
        </div>
    </div>
    <!-- Footer -->
    <footer id="contact" class="main-footer">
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
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#process">Process</a></li>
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