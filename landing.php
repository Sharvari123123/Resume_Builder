<?php
$title="Welcome | ResuWave";
require './assets/includes/header.php';
$fn->nonAuthPage();
?>

<style>
    /* General Page Setup */
    body {
        background-image: url('./assets/images/back.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    html {
        scroll-behavior: smooth; /* Enable smooth scrolling */
    }

    .header {
        display: flex;
        align-items: center;
        gap: 10px;
        background-color: transparent;
    }

    .header img {
        width: 50px;
        height: auto;
    }

    .button-container {
        display: flex;
        gap: 15px;
        margin-left: auto;
        margin-right: 20px;
    }

    .nav-btn, .auth-btn {
        text-decoration: none;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: 500;
        border: 2px solid #000;
        background-color: transparent;
        color: #000;
        border-radius: 4px;
    }

    .nav-btn.home-btn, .nav-btn.about-btn {
        border: none;
    }

    .nav-btn:hover, .auth-btn:hover {
        background-color: #f0f0f0;
    }

    .nav-btn.home-btn:hover, .nav-btn.about-btn:hover, .auth-btn:hover {
        background-color: #333;
        color: white;
    }

    /* Landing Section */
    .landing-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 40px;
        padding: 20px;
        opacity: 0;
        animation: fadeIn 1s forwards;
    }

    .text-container {
        width: 40%;
        text-align: left;
        padding-right: 20px;
    }

    .text-container h2 {
        font-weight: bold;
        font-size: 30px;
        margin-top: 50px;
        animation: slideIn 1s ease-out;
    }

    .text-container p {
        font-size: 18px;
        margin-top: 15px;
        color: #555;
        animation: fadeIn 1.5s ease-out;
    }

    .get-started-btn {
        background-color: #000;
        color: #fff;
        padding: 12px 30px;
        border-radius: 25px;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        margin-top: 20px;
        animation: fadeIn 2s ease-out;
    }

    .get-started-btn:hover {
        background-color: #444;
    }

    /* Updated Image Sizes */
    .image-container img {
        width: 700px; /* Updated Home Section Image */
        height: auto;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        animation: slideIn 2s ease-out;
    }

    /* About Us Section */
    #about-us {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 40px;
        padding: 20px;
        opacity: 0;
        animation: fadeIn 2s forwards;
    }

    /* About Us Image Size */
    #about-us .image-container img {
        width: 500px; /* Updated About Us Section Image */
    }

    /* Footer */
    .footer {
        background-color: black;
        color: white;
        padding: 20px;
        text-align: center;
    }

    /* Keyframe Animations */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        0% {
            transform: translateX(-100%);
        }
        100% {
            transform: translateX(0);
        }
    }
</style>

<div class="d-flex align-items-center" style="height: 20vh; padding-left: 20px;">
    <div class="header">
        <h1 class="h3 fw-normal my-2"><b>ResuWave</b></h1>
        <img src="./assets/images/logo.png" alt="ResuWave Logo">
    </div>

    <div class="button-container">
        <a href="#home" class="nav-btn home-btn">Home</a>
        <a href="#about-us" class="nav-btn about-btn">About Us</a>
        <a href="login.php" class="auth-btn">Login</a>
        <a href="register.php" class="auth-btn">Signup</a>
    </div>
</div>

<div id="home" class="landing-container">
    <div class="text-container">
        <h3>Home</h3>
        <br>
        <h2 style="font-size: 25px;">YOUR FIRST STEP TO SUCCESS ! BUILD A JOB-WINNING RESUME</h2>
        <p>Create a Professional resume in minutes and take the first step towards your dream career. ResuWave helps freshers create professional resumes with ease, showcasing their skills and potential to stand out to employers!</p>
        <br><br> <a href="login.php" class="get-started-btn">Get Started</a>
    </div>
    <div class="image-container">
        <img src="./assets/images/page.png" alt="Image Description">
    </div>
</div>

<br><br>

<section id="about-us" class="landing-container">
    <div class="text-container">
        <h2>About Us</h2>
        <p>At ResuWave, we believe that a great resume is the first step towards unlocking your dream career. Our mission is to help individuals showcase their skills, experiences, and talents in a way that grabs the attention of employers and sets them apart from the competition. Whether you're just starting your career journey or looking to update your professional profile, we're here to simplify the resume-building process.</p><br>
        <p>With ResuWave, you're not just building a resume – you're taking a confident step toward your future. Let us be part of your success story, and together, we'll make sure you're ready for any opportunity that comes your way.</p>
       <br> <p>"ResuWave: Crafting resumes that open doors to your dream career!"</p>
    </div>
    <div class="image-container">
        <img src="./assets/images/about.png" alt="About Us Image">
    </div>
</section>

<footer class="footer">
    <p>&copy; 2025 ResuWave. All rights reserved.</p>
</footer>

<?php
require './assets/includes/footer.php';
?>
