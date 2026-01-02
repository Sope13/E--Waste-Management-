<?php
session_start();
require_once 'config.php';

// Fetch user details and requests if logged in
$user_profile = null;
$user_requests = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT username, email, role, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_profile = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt = $pdo->prepare("SELECT * FROM collection_requests WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $user_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Waste Management System</title>
    <link rel="stylesheet" href="stylenew.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <div class="logo-img"><img src='ee-logo.png' height="55px" onclick="window.location.href='index.php'"></div>
                <h1 style="float: right;" onclick="window.location.href='index.php'">Eco Era</h1>
            </div>
            <ul class="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#contact">Contact</a></li>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li><a href="login.php" class="btn-login">Login</a></li>
                    <li><a href="register.php" class="btn-register">Register</a></li>
                <?php else: ?>
                    <?php if (isset($user_profile['role']) && $user_profile['role'] === 'admin'): ?>
                        <li><a href="admin.php" class="btn-login">Admin Dashboard</a></li>
                    <?php else: ?>
                        <?php if (isset($user_profile['role']) && $user_profile['role'] === 'user'): ?>
                        <li><a href="dashboard.php" class="btn-login">Dashboard</a></li>  
                        <?php endif; ?>
                    <?php endif; ?>    
                    <li><a href="profile.php" class="btn-login">Profile</a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-content">
            <h1>Proper E-Waste Management for a Sustainable Future</h1>
            <p>Join us in our mission to responsibly recycle electronic waste and protect our environment</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn-primary">Schedule Pickup</a>
                <a href="#process" class="btn-secondary">Learn More</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-container">
        <div class="about-section">
            <h2>What is E-Waste?</h2>
            <p>Electronic waste, or e-waste, refers to any electrical or electronic equipment (or its parts) that have been discarded by its owner as waste without any intent of re-use. In simpler terms, when any electrical or electronic device is thrown away after its useful life is over, it produces electronic trash, also refered to as "e-waste".</p>
            <p>It includes a wide range of products - almost any household or business item with circuitry or electrical components with power or battery supply. This includes computers, laptops, smartphones, tablets, televisions, printers, and other electronic gadgets that are no longer in use or have reached the end of their lifecycle.</p>

        </div> 

        <div class="about-section">
            <h2>Why E-Waste Management?</h2>
            <p>E-waste is produced in vast quantities as a result of the consumption-driven society and the quick development of technology. E-waste contains valuable materials, but also contains hazardous toxins, which make the efficient material recovery and safe recycling of e-waste extremely important for economic value as well as environmental and human health. E-waste is not biodegradable and accumulates in the environment, in the soil, air, water and living things. Unlike regular waste, e-waste contains hazardous materials such as lead, mercury, cadmium, and brominated flame retardants that can harm the environment and human health if not properly disposed of.</p>
        </div>

        <div class="about-section">
            <h2>Our E-Waste Management Process</h2>
            <p>Our system facilitates the collection and proper disposal of e-waste through the following steps:</p>
            <p><ol>
                <li><strong>Collection Request:</strong> Users submit details about their e-waste items through our platform.</li>
                <li><strong>Verification:</strong> Our team verifies the request and schedules a pickup.</li>
                <li><strong>Secure Collection:</strong> Trained personnel collect the e-waste from the specified location.</li>
                <li><strong>Data Destruction:</strong> For devices with storage capabilities, we ensure all data is securely wiped.</li>
                <li><strong>Recycling:</strong> Items are sent to certified recycling facilities where components are separated and processed.</li>
                <li><strong>Material Recovery:</strong> Valuable materials are extracted and sent for reuse in manufacturing.</li>
                <li><strong>Environmentally Safe Disposal:</strong> Any remaining waste is disposed of in an environmentally responsible manner.</li>
            </ol></p>
        </div>

        <div class="about-section">
            <h2>Types of E-Waste We Accept</h2>
            <div class="image-gallery">
                <div class="image-card">
                    <img src="laptop-pc.jpg" alt="Laptops and Computers">
                    <div class="caption">Laptops & Computers</div>
                </div>
                <div class="image-card">
                    <img src="mob-phones.jpg" alt="Mobile Phones">
                    <div class="caption">Mobile Phones</div>
                </div>
                <div class="image-card">
                    <img src="tablet.jpg" alt="Tablets">
                    <div class="caption">Tablets</div>
                </div>
                <div class="image-card">
                    <img src="print-scanner.jpg" alt="Printers">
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
    </section>

    <!-- Process Section -->
    <section id="process" class="process-section">
        <h2>Our E-Waste Management Process</h2>
        <div class="process-container">
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa fa-archive"></i>
                </div>
                <h3>1. Collection</h3>
                <p>We collect E-Waste from different sources such as Corporate business entities, hoseholds, etc.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa fa-random"></i>
                </div>
                <h3>2. Sorting</h3>
                <p>We segregate various E-Wastes in terms of remarketing and salvaging their resuable components.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </div>
                <h3>3. Dismantling</h3>
                <p>We dismantle E-Waste
                into plastic, glass,
                metals, cables, PCBs
                etc. for the purpose of
                recycling.
                </p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa fa-scissors"></i>
                </div>
                <h3>4. Shredding</h3>
                <p>We shred E-Waste into
                smaller pieces,
                separating metals from
                plastic and recover
                metals like, aluminum,
                copper etc.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa fa-truck"></i>
                </div>
                <h3>5. Warehousing</h3>
                <p>We have enough
                warehouse space to
                keep your stuff safe
                and secure until
                disposal.</p>
            </div>
            <div class="process-step">
                <div class="step-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <h3>6. Reselling</h3>
                <p>We resell the
                dismantled parts to
                other recycling
                companies to recycle
                it further.</p>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <h2>Our Services</h2>
        <div class="services-container">
            <div class="service-card">
                <i class="fas fa-recycle"></i>
                <h3>Recycling and Disposal</h3>
                <p>Extraction of useful components and proper disposal of remaining waste</p>
            </div>
            <div class="service-card">
                <i class="fas fa-building"></i>
                <h3>Offloading Assets</h3>
                <p>Safely and responsibly managing the end-of-life of IT equipment, ensuring data security, environmental safety, and cost recovery</p>
            </div>
            <div class="service-card">
                <i class="fa fa-database"></i>
                <h3>Data Cleaning</h3>
                <p>Securely erasing all sensitive data from electronic devices before they are disposed of, recycled, or repurposed</p>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Ready to Recycle Your E-Waste?</h2>
            <p>Join thousands of environmentally conscious individuals and businesses</p>
            <a href="register.php" class="btn-primary">Get Started Now</a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-phone"></i> +91 02226 104451</p>
                <p><i class="fas fa-envelope"></i> info@ecoera.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Shop 15, D Wing, Shyam Kamal<br>Agarwal Market, near Sahakari Bandar<br>Vile Parle (east) 400057<br>Mumbai, Maharastra<br>India</p>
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
<style>
.user-profile-menu {
    position: relative;
}
.user-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid #3a9172;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e0e0e0;
}
.user-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.profile-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 50px;
    background: #fff;
    min-width: 340px;
    max-width: 95vw;
    box-shadow: 0 4px 24px rgba(0,0,0,0.18);
    border-radius: 12px;
    z-index: 1000;
    padding: 1.2em 1.2em 1em 1.2em;
    animation: fadeIn 0.2s;
}
.profile-dropdown.active {
    display: block;
}
.profile-header {
    display: flex;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 1em;
    margin-bottom: 1em;
}
.profile-icon-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 1.2em;
    background: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.profile-icon-large img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.profile-details h2 {
    margin: 0 0 0.3em 0;
    font-size: 1.2rem;
    color: #2c3e50;
}
.profile-details p {
    margin: 0.15em 0;
    color: #555;
    font-size: 0.98em;
}
.profile-requests {
    margin-bottom: 1em;
}
.profile-requests h3 {
    font-size: 1.05em;
    margin-bottom: 0.5em;
    color: #3a9172;
}
.profile-delete {
    margin-top: 1em;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
<script>
function toggleProfileDropdown() {
    var dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('active');
    // Close dropdown if clicked outside
    document.addEventListener('click', function handler(e) {
        if (!dropdown.contains(e.target) && !e.target.closest('.user-icon')) {
            dropdown.classList.remove('active');
            document.removeEventListener('click', handler);
        }
    });
}
</script> 