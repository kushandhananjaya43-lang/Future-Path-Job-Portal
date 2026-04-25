<?php
session_start();
require_once 'config.php';

// 1. Security Check: Only allow logged-in companies
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'company') {
    header("Location: login.php");
    exit();
}

// 2. Fetch Company Data from DB
$company_id = $_SESSION['user_id'];
try {
    // Explicitly fetching the attributes you requested
    $stmt = $conn->prepare("SELECT Company_Name, Email, Address FROM Company WHERE Company_ID = :id");
    $stmt->execute([':id' => $company_id]);
    $company = $stmt->fetch();
    
    if (!$company) {
        die("Company profile not found.");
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
    <title>Future Path | My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            max-width: 600px;
            margin: 60px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            font-family: 'Outfit', sans-serif;
        }
        .profile-header {
            text-align: center;
            border-bottom: 2px solid #f4f4f4;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }
        .profile-header h2 { color: #222; margin-bottom: 5px; }
        .profile-header p { color: #888; font-size: 0.95rem; }
        
        .info-group {
            margin-bottom: 25px;
            padding: 15px 20px;
            background: #fdfdfd;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
        }
        .info-group label {
            display: block;
            font-weight: 700;
            color: #999;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 5px;
        }
        .info-group p {
            font-size: 1.15rem;
            color: #007acc;
            margin: 0;
            font-weight: 600;
        }
        .nav-footer {
            text-align: center;
            margin-top: 30px;
        }
        .back-link {
            color: #555;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .back-link:hover { color: #007acc; }
    </style>
</head>
<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
                <a href="logout.php" class="header-btn">Logout</a>
            </div>
        </div>
    </header>

    <main>
        <div class="profile-container">
            <div class="profile-header">
                <h2>Company Profile</h2>
                <p>Verify your organization's details</p>
            </div>

            <div class="info-group">
                <label>Name</label>
                <p><?php echo htmlspecialchars($company['Company_Name']); ?></p>
            </div>

            <div class="info-group">
                <label>Email Address</label>
                <p><?php echo htmlspecialchars($company['Email']); ?></p>
            </div>

            <div class="info-group">
                <label>Office Address</label>
                <p><?php echo htmlspecialchars($company['Address'] ?? 'No address provided'); ?></p>
            </div>

            <div class="nav-footer">
                <a href="homeforemployee.php" class="back-link">← Return to Dashboard</a>
            </div>
        </div>
    </main>

    <footer>
        <p style="text-align: center; margin-top: 40px; color: #bbb; font-size: 0.85rem;">
            2026 - Future Path. All rights reserved
        </p>
    </footer>
</body>
</html>