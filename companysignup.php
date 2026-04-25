<?php 
// 1. CONNECT TO DATABASE
require_once 'config.php'; 

$message = ""; 

// 2. BACKEND LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting inputs
    $company_name  = trim($_POST['company_name']);
    $email         = trim($_POST['email']);
    $address       = trim($_POST['address']);
    $url           = trim($_POST['url']); 
    
    // We use trim here just in case your browser is adding a hidden space
    $pass          = trim($_POST['password']);
    $confirm       = trim($_POST['confirm_password']);

    // DEBUGGING TOOL: 
    // If it still says they don't match, remove the "//" from the line below to see the truth:
    // die("P1: [" . $pass . "] | P2: [" . $confirm . "]");

    // Validation: Check if passwords match
    if ($pass !== $confirm) {
        $message = "<p style='color:red; text-align:center; font-weight:bold; background:#fff3f3; padding:10px; border-radius:5px;'>Error: Passwords do not match! Please type them carefully.</p>";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // SQL INSERT
        $sql = "INSERT INTO Company (Company_Name, Email, Address, Website, Password) 
                VALUES (:name, :email, :addr, :web, :pass)";
        
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name'  => $company_name,
                ':email' => $email,
                ':addr'  => $address,
                ':web'   => $url,
                ':pass'  => $hashed_pass
            ]);
            $message = "<p style='color:green; text-align:center; font-weight:bold; background:#f0fff0; padding:10px; border-radius:5px;'>Company Registered Successfully! <a href='login.php'>Login here</a></p>";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "<p style='color:red; text-align:center;'>Error: This Business Email is already registered.</p>";
            } else {
                $message = "<p style='color:red; text-align:center;'>Database Error: " . $e->getMessage() . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="companysignup.css">
    <title>Future Path - Company Registration</title>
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
        <div class="form-container">
            <h2 style="color: #6a5acd; text-align: center; margin-bottom: 2rem;">Company Registration</h2>

            <?php echo $message; ?>

            <form action="companysignup.php" method="POST">
                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" id="company_name" name="company_name" placeholder="Enter official company name" required>
                </div>

                <div class="form-group">
                    <label for="email">Business Email Address</label>
                    <input type="email" id="email" name="email" placeholder="hr@company.com" required>
                </div>

                <div class="form-group">
                    <label for="address">Company Address</label>
                    <input type="text" id="address" name="address" placeholder="Street, City, Zip Code" required>
                </div>

                <div class="form-group">
                    <label for="url">Company Website (URL)</label>
                    <input type="url" id="url" name="url" placeholder="https://www.company.com" required>
                </div>

                <div class="form-row" style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Create password" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat password" required>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="submit-btn" style="background-color: #6a5acd; color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">Register Company</button>
                </div>
            </form>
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