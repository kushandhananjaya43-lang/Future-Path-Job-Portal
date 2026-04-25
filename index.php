<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Path | Layout</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="index.css">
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
                <a href="signup.php" class="header-btn">Sign Up</a>
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
            </ul>
        </nav>
    </header>

    <main class="no-padding">
        <!-- CATEGORIES -->
        <section class="categories">
            <h2>Browse Job Categories</h2>

            <div class="category-grid">
                <div class="cat"><img src="images/it.png">
                    <p>IT & Software</p>
                </div>
                <div class="cat"><img src="images/marketing.png">
                    <p>Marketing</p>
                </div>
                <div class="cat"><img src="images/engineering.png">
                    <p>Engineering</p>
                </div>
                <div class="cat"><img src="images/design.png">
                    <p>Design</p>
                </div>
                <div class="cat"><img src="images/accounting.png">
                    <p>Accounting</p>
                </div>
                <div class="cat"><img src="images/internship.png">
                    <p>Internships</p>
                </div>
            </div>
        </section>

        <!-- FEATURED JOBS -->
        <section class="featured-jobs">
            <h2>Featured Jobs</h2>

            <div class="job-grid">
                <div class="job-card">
                    <h3>Software Engineer</h3>
                    <p>Tech Solutions</p>
                    <div class="job-footer">
                        <span>$80k - $100k / year</span>
                        <button class="apply blue">Apply Now</button>
                    </div>
                </div>

                <div class="job-card">
                    <h3>Marketing Specialist</h3>
                    <p>New York, NY</p>
                    <div class="job-footer">
                        <span>Full-Time</span>
                        <button class="apply blue">Apply Now</button>
                    </div>
                </div>

                <div class="job-card">
                    <h3>Graphic Designer</h3>
                    <p>Spring App</p>
                    <div class="job-footer">
                        <span>Remote</span>
                        <button class="apply blue">Apply Now</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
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
                <div class="company-logo">
                    <img src="images/amazon.png" alt="">
                </div>
                <div class="company-logo">
                    <img src="images/google.png" alt="">
                </div>
                <div class="company-logo">
                    <img src="images/facebook.png" alt="">
                </div>
                <div class="company-logo">
                    <img src="images/microsoft.png" alt="">
                </div>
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