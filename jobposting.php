<?php
session_start();
require_once 'config.php';

// Security: Only allow logged-in Companies or Admins
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'company' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collecting data from the form
    $title       = $_POST['job_title'];
    $description = $_POST['description'];
    $salary      = $_POST['salary_range'];
    $type        = $_POST['job_type'];
    $apply_link  = $_POST['apply_link'];
    $category_id = $_POST['category']; // This will now receive the ID (1, 2, 3...)
    
    // Assigning Company_ID
    $company_id = ($_SESSION['role'] == 'company') ? $_SESSION['user_id'] : 1;

    try {
        // Updated to match your DB columns: Category_ID and Recruitment_Link
        // Check if your table is named 'Job' or 'Jobs' - I used 'Jobs' here based on standard practice
        $sql = "INSERT INTO Job (Company_ID, Job_Title, Description, Salary_Range, Job_Type, Category_ID, Recruitment_Link, Status) 
                VALUES (:cid, :title, :descr, :sal, :type, :catid, :reclink, 'Open')";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':cid'     => $company_id,
            ':title'   => $title,
            ':descr'   => $description,
            ':sal'     => $salary,
            ':type'    => $type,
            ':catid'   => $category_id,
            ':reclink' => $apply_link
        ]);

        $message = "<p style='color: #28a745; font-weight: bold; text-align: center; background: #eaffea; padding: 10px; border-radius: 5px;'>Job posted successfully!</p>";
    } catch (PDOException $e) {
        $message = "<p style='color: #dc3545; font-weight: bold; text-align: center; background: #ffeaea; padding: 10px; border-radius: 5px;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Path | Post Job</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="jobposting.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <span style="margin-right: 10px; font-weight: 600;">Hi, <?php echo $_SESSION['name']; ?></span>
                <a href="logout.php" class="header-btn">Logout</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="homeforemployee.php">Home</a></li>
                <li><a href="browseforemployee.php">Browse Jobs</a></li>
                <li><a href="myjobs.php">My jobs</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
                <li class="nav-right"><a href="myprofile.php">My Profile</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <div class="container">
                <h2>Post a Job</h2>

                <?php echo $message; ?>

                <form action="jobposting.php" method="POST">
                    <label>Job Title</label>
                    <input type="text" name="job_title" placeholder="Enter job title" required>

                    <label>Description</label>
                    <textarea name="description" placeholder="Enter job description" required></textarea>

                    <label>Salary Range</label>
                    <input type="text" name="salary_range" placeholder="e.g. $40,000 - $60,000">

                    <label>Job Type</label>
                    <select name="job_type">
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Internship">Internship</option>
                        <option value="Contract">Contract</option>
                    </select>

                    <label>Recruitment Link</label>
                    <input type="url" name="apply_link" placeholder="https://example.com/apply">

                    <label>Category</label>
                    <select name="category">
                        <option value="1">IT</option>
                        <option value="2">Design</option>
                        <option value="3">Marketing</option>
                        <option value="4">Finance</option>
                        <option value="5">Construction</option>
                        <option value="6">Communication</option>
                        <option value="7">Medical</option>
                        <option value="8">Management</option>
                    </select>

                    <button type="submit">Post Job</button>
                </form>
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