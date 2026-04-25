<?php
session_start();
require_once 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Check Job_Seeker Table
    $stmt = $conn->prepare("SELECT * FROM Job_Seeker WHERE Email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['Password'])) {
        $_SESSION['user_id'] = $user['Seeker_ID'];
        $_SESSION['role'] = 'seeker';
        $_SESSION['name'] = $user['Full_Name'];
        // Redirecting to your requested file name
        header("Location: homeforjobseeker.php"); 
        exit();
    }

    // 2. Check Company Table
    $stmt = $conn->prepare("SELECT * FROM Company WHERE Email = :email");
    $stmt->execute([':email' => $email]);
    $companyUser = $stmt->fetch();
    
    if ($companyUser && password_verify($password, $companyUser['Password'])) {
        $_SESSION['user_id'] = $companyUser['Company_ID'];
        $_SESSION['role'] = 'company';
        $_SESSION['name'] = $companyUser['Company_Name'];
        header("Location: homeforemployee.php");
        exit();
    }

    // 3. Check Admin Table 
    $stmt = $conn->prepare("SELECT * FROM Admin WHERE Email = :email");
    $stmt->execute([':email' => $email]);
    $adminUser = $stmt->fetch();
    
    if ($adminUser) {
        if (password_verify($password, $adminUser['Password'])) {
            $_SESSION['user_id'] = $adminUser['Admin_ID'];
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $adminUser['First_Name'] . " " . $adminUser['Last_Name'];
            header("Location: admindashboard.php");
            exit();
        } else {
            $message = "<p style='color:orange; text-align:center;'>Admin found, but password verification failed.</p>";
        }
    } else {
        $message = "<p style='color:red; text-align:center; font-weight:bold;'>Invalid email or password.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Path | Login</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <a href="login.php" class="header-btn">Login</a>
                <a href="signup_choice.html" class="header-btn">Sign Up</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="page-content">
            <div class="login-container">
                <h1>Future Path</h1>
                <p class="tagline">Find Your Dream Career</p>

                <?php echo $message; ?>

                <form class="login-form" action="login.php" method="POST">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your email" required>

                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>

                    <button type="submit">Login</button>

                    <p class="signup">
                        Don't have an account? <a href="signup_choice.html">Sign Up</a>
                    </p>
                </form>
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