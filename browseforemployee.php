<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future Path | Layout</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="browseforemployee.css">
</head>

<body>
    <header>
        <div id="pre-nav">
            <div class="brand">
                <img src="./images/logo_job_seeker.png" alt="logo" id="logo">
                <h1 id="job-seeker-title">Future Path</h1>
            </div>
            <div id="user-profile">
            </div>
        </div>
        <nav>
            <ul id="nav-links">
                <li><a href="homeforemployee.php">Home</a></li>
                <li><a href="jobposting.php">Post Jobs</a></li>
                <li><a href="myjobs.php">My jobs</a></li>
                <li><a href="contact.html">Contact Us</a></li>
                <li><a href="about.html">About Us</a></li>
                <li class="nav-right"><a href="myprofile.php">My Profile</a></li>
            </ul>
        </nav>
    </header>

    <main class="no-padding">

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-text">
                <h1>Find Your Dream Job Today</h1>
                <p>Thousands of jobs from top companies</p>

                <div class="search-box">
                    <input type="text" placeholder="Company Name">
                    <input type="text" placeholder="Location">
                    <button>Search</button>
                </div>
            </div>
        </section>


        <!-- JOB CATEGORIES -->
        <section class="section">
            <h2>Browse Job Categories</h2>
            <div class="category-grid">
                <div class="category-box">IT & Software</div>
                <div class="category-box">Marketing</div>
                <div class="category-box">Engineering</div>
                <div class="category-box">Design</div>
                <div class="category-box">Accounting</div>
                <div class="category-box">Part-Time</div>
                <div class="category-box">Internships</div>
            </div>
        </section>

        <!-- MAIN CONTENT -->
        <div class="main-container">

            <!-- JOB FILTERS -->
            <aside class="filters">
                <h3>Job Filters</h3>

                <div class="filter-box">
                    <h4>Job Type</h4>
                    <label><input type="checkbox"> Full-Time</label>
                    <label><input type="checkbox"> Part-Time</label>
                    <label><input type="checkbox"> Internship</label>
                </div>

                <div class="filter-box">
                    <h4>Category</h4>
                    <label><input type="checkbox"> IT & Software</label>
                    <label><input type="checkbox"> Marketing</label>
                    <label><input type="checkbox"> Design</label>
                    <label><input type="checkbox"> Engineering</label>
                </div>

                <div class="filter-box">
                    <h4>Experience</h4>
                    <label><input type="checkbox"> Fresher</label>
                    <label><input type="checkbox"> 1–3 Years</label>
                    <label><input type="checkbox"> 3+ Years</label>
                </div>
            </aside>

            <!-- JOB LIST -->
            <section class="jobs">

                <div class="job-card">
                    <h3>Software Engineer</h3>
                    <p>Tech Solutions</p>
                    <span>$80K – $100K / year</span>
                    <button>Apply Now</button>
                </div>

                <div class="job-card">
                    <h3>Marketing Specialist</h3>
                    <p>Creative Minds</p>
                    <span>Full-Time</span>
                    <button>Apply Now</button>
                </div>

                <div class="job-card">
                    <h3>UI/UX Designer</h3>
                    <p>Design Studio</p>
                    <span>$60K – $85K / year</span>
                    <button>Apply Now</button>
                </div>

                <div class="job-card">
                    <h3>Data Analyst</h3>
                    <p>Data Corp</p>
                    <span>Full-Time</span>
                    <button>Apply Now</button>
                </div>

            </section>
        </div>


        <!-- TOP COMPANIES -->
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