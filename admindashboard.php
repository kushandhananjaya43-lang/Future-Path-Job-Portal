<?php
session_start();

// Security Check: If the user is not an admin, redirect them to login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Future Path</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admindashboard.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <span style="margin-right: 15px; font-weight: 600;">Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
                <a href="logout.php" class="header-btn" style="text-decoration: none;">Logout</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="cover.html">Home</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="admin-simple-wrapper">
            <h2 style="color: #6a5acd; text-align: center; margin-bottom: 5rem; font-size: 2.5rem;">System Overview</h2>

            <div class="admin-circle-grid">
                <div class="stat-circle">
                    <h3>Active Jobs</h3>
                    <p class="stat-number">128</p>
                </div>

                <div class="stat-circle">
                    <h3>Job Seekers</h3>
                    <p class="stat-number">1,054</p>
                </div>

                <div class="stat-circle">
                    <h3>Registered Companies</h3>
                    <p class="stat-number">42</p>
                </div>

                <div class="stat-circle">
                    <h3>Total Categories</h3>
                    <p class="stat-number">8</p>
                </div>

                <div class="stat-circle">
                    <h3>Total Applications</h3>
                    <p class="stat-number">3,240</p>
                </div>

                <div class="stat-circle">
                    <h3>CVs in Database</h3>
                    <p class="stat-number">982</p>
                </div>
            </div>
        </div>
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