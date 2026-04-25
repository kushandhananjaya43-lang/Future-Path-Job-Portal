<?php 
// 1. CONNECT TO DATABASE
require_once 'config.php'; 

$message = ""; 

// 2. BACKEND LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $dob       = $_POST['dob'];
    $location  = trim($_POST['location']);
    $email     = trim($_POST['email']);
    $pass      = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    // Validation: Passwords must match
    if ($pass !== $confirm) {
        $message = "<p style='color:red; text-align:center; font-weight:bold;'>Error: Passwords do not match!</p>";
    } else {
        // Handle File Upload
        if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
            $cv_name = $_FILES['cv_file']['name'];
            $cv_tmp  = $_FILES['cv_file']['tmp_name'];
            $upload_dir = "uploads/";
            
            // Create folder if it doesn't exist
            if (!is_dir($upload_dir)) { 
                mkdir($upload_dir, 0777, true); 
            }
            
            // Clean filename and create unique path
            $file_ext = pathinfo($cv_name, PATHINFO_EXTENSION);
            $new_file_name = "CV_" . time() . "_" . uniqid() . "." . $file_ext;
            $cv_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($cv_tmp, $cv_path)) {
                $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

                // SQL INSERT using your exact table attributes
                // IMPORTANT: Ensure your DB column name is exactly 'CV_File'
                $sql = "INSERT INTO Job_Seeker (Full_Name, Email, Password, Location, DOB, CV_File) 
                        VALUES (:name, :email, :pass, :loc, :dob, :cv)";
                
                try {
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':name'  => $full_name,
                        ':email' => $email,
                        ':pass'  => $hashed_pass,
                        ':loc'   => $location,
                        ':dob'   => $dob,
                        ':cv'    => $cv_path
                    ]);
                    $message = "<p style='color:green; text-align:center; font-weight:bold; background:#f0fff0; padding:10px; border-radius:5px;'>Success! Account created. <a href='login.php'>Login here</a></p>";
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = "<p style='color:red; text-align:center;'>Error: This email is already registered.</p>";
                    } else {
                        $message = "<p style='color:red; text-align:center;'>Database Error: " . $e->getMessage() . "</p>";
                    }
                }
            } else {
                $message = "<p style='color:red; text-align:center;'>Error: Failed to move uploaded file. Check folder permissions.</p>";
            }
        } else {
            $message = "<p style='color:red; text-align:center;'>Error: Please select a valid CV file.</p>";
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
    <link rel="stylesheet" href="jobseekersignup.css">
    <title>Future Path - Job Seeker Registration</title>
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
            <h2 style="color: #6a5acd; text-align: center; margin-bottom: 2rem;">Job Seeker Registration</h2>

            <?php echo $message; ?>

            <form action="jobseekersignup.php" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-row" style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" placeholder="City, Country" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="example@mail.com" required>
                </div>

                <div class="form-group">
                    <label for="cv_file">Upload CV (PDF format)</label>
                    <input type="file" id="cv_file" name="cv_file" accept=".pdf" required>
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
                    <button type="submit" class="submit-btn" style="background-color: #6a5acd; color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">Create Account</button>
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