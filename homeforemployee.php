<?php
session_start();
// Security check: If not a company or admin, kick them back to login
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'company' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Path | Employer Home</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="homeforemployee.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <span style="margin-right: 15px; font-weight: 600;">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="logout.php" class="header-btn">Logout</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="homeforemployee.php">Home</a></li>
                <li><a href="browseforemployee.php">Browse Jobs</a></li>
                <li><a href="jobposting.php">Post Jobs</a></li>
                <li><a href="myjobs.php">My jobs</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
                <li class="nav-right"><a href="myprofile.php">My Profile</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-text">
                <h1>Find Your Dream Job Today</h1>
                <p>Thousands of jobs from top companies</p>

                <div class="search-box">
                    <button onclick="searchJob()">Search</button>
                </div>
            </div>
        </section>

        <section class="jobs">
            <h2>Featured Jobs</h2>
            <div class="job-grid">
                <div class="job-card">
                    <h3>Software Engineer</h3>
                    <p>Tech Solutions</p>
                    <span>$80k - $100k / year</span>
                    <button class="apply blue">Apply Now</button>
                </div>

                <div class="job-card">
                    <h3>Marketing Specialist</h3>
                    <p>New York, NY</p>
                    <span>Full-Time</span>
                    <button class="apply blue">Apply Now</button>
                </div>

                <div class="job-card">
                    <h3>Graphic Designer</h3>
                    <p>Spring App</p>
                    <span>Remote</span>
                    <button class="apply blue">Apply Now</button>
                </div>
            </div>
        </section>

        <section class="how-it-works">
            <h2>How It Works</h2>
            <div class="steps">
                <div class="step-box">
                    <img src="images/Create Acc.png" alt="Create Account">
                    <h4>Create an Account</h4>
                </div>
                <div class="step-box">
                    <img src="images/Browse_job.png" alt="Browse Jobs">
                    <h4>Browse Jobs</h4>
                </div>
                <div class="step-box">
                    <img src="images/Reqruitment_link.jpg" alt="Apply Through the Recruitment Link">
                    <h4>Apply Through the Recruitment Link</h4>
                </div>
                <div class="step-box">
                    <img src="images/hired.jpg" alt="Get Hired">
                    <h4>Get Hired</h4>
                </div>
            </div>
        </section>

        <section class="top-companies">
            <h2>Top Companies Hiring</h2>
            <div class="company-container">
                <div class="company-logo"><img src="images/amazon.png" alt="Amazon"></div>
                <div class="company-logo"><img src="images/google.png" alt="Google"></div>
                <div class="company-logo"><img src="images/facebook.png" alt="Facebook"></div>
                <div class="company-logo"><img src="images/microsoft.png" alt="Microsoft"></div>
            </div>
        </section>
    </main>

    <footer>
        <div id="footer-links">
            <a href="faq.html" class="footer-link">FAQ</a>
            <a href="terms.html" class="footer-link">Terms and Conditions</a>
        </div>
        <div id="footer-socials">
            <p id="rights">2026 - Future Path. All rights reserved</p>
            <ul id="socials">
                <li><a href="#"><img src="images/logo_facebook.png" alt="facebook"></a></li>
                <li><a href="#"><img src="images/logo_twitter.png" alt="twitter"></a></li>
                <li><a href="#"><img src="images/logo_instagram.png" alt="instagram"></a></li>
            </ul>
        </div>
    </footer>
</body>
</html>