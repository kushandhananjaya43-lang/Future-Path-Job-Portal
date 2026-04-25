<?php
session_start();
require_once 'config.php';

// 1. Security Check: Only allow logged-in Job Seekers
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seeker') {
    header("Location: login.php");
    exit();
}

// 2. Fetch Job Seeker Data from DB
$seeker_id = $_SESSION['user_id'];
try {
    // We select Full_Name, Location, Email, DOB, and CV_File from your table
    $stmt = $conn->prepare("SELECT Full_Name, Location, Email, DOB, CV_File FROM Job_Seeker WHERE Seeker_ID = :id");
    $stmt->execute([':id' => $seeker_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        die("User profile not found.");
    }
} catch (PDOException $e) {
    die("Error fetching profile: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Future Path</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="jobseeker_profile.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <span style="margin-right: 15px; font-weight: 600;">Hi, <?php echo htmlspecialchars($user['Full_Name']); ?></span>
                <a href="logout.php" class="header-btn" style="text-decoration: none;">Logout</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="homeforjobseeker.php">Home</a></li>
                <li><a href="browse.php">Browse Jobs</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
                <li class="nav-right"><a href="jobseeker_profile.php">My Profile</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="profile-container">
            <h2 style="color: #007acc; text-align: center; margin-bottom: 2rem;">User Profile</h2>

            <div class="profile-card">
                <h3 style="border-bottom: 2px solid #007acc; padding-bottom: 0.5rem; margin-bottom: 1.5rem;">Personal Information</h3>

                <div class="detail-item" style="margin-bottom: 1rem;">
                    <strong>Full Name:</strong> <span id="p-name"><?php echo htmlspecialchars($user['Full_Name']); ?></span>
                </div>

                <div class="detail-item" style="margin-bottom: 1rem;">
                    <strong>Location:</strong> <span id="p-location"><?php echo htmlspecialchars($user['Location']); ?></span>
                </div>

                <div class="detail-item" style="margin-bottom: 1rem;">
                    <strong>Email Address:</strong> <span id="p-email"><?php echo htmlspecialchars($user['Email']); ?></span>
                </div>

                <div class="detail-item" style="margin-bottom: 1rem;">
                    <strong>Date of Birth:</strong> <span id="p-dob"><?php echo htmlspecialchars($user['DOB']); ?></span>
                </div>

                <div style="margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem;">
                    <strong>Curriculum Vitae (CV):</strong>
                    <br><br>
                    <?php if (!empty($user['CV_File'])): ?>
                        <a href="<?php echo htmlspecialchars($user['CV_File']); ?>" target="_blank" class="view-cv-link" style="color: #007acc; font-weight: bold;">
                            Download / View My CV
                        </a>
                    <?php else: ?>
                        <span style="color: #888;">No CV uploaded yet.</span>
                    <?php endif; ?>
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