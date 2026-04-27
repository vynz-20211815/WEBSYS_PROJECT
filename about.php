<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Baguio Essential Academy College</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #f8fff9, #e6f4ea);
        min-height: 100vh;
    }

    /* NAVBAR */
    .navbar {
        position: sticky;
        top: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 5%;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 800;
        color: #333;
    }

    .logo span {
        color: #28a745;
    }

    nav a {
        margin: 0 1.2rem;
        text-decoration: none;
        color: #555;
        font-weight: 500;
        transition: 0.3s;
    }

    nav a:hover {
        color: #28a745;
    }

    .btn {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 0.7rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    /* ABOUT SECTION */
    .container {
        padding: 4rem 5%;
        display: flex;
        justify-content: center;
    }

    .about-box {
        max-width: 1000px;
        background: #fff;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .about-box h1 {
        text-align: center;
        font-size: 2.5rem;
        color: #28a745;
        margin-bottom: 1rem;
    }

    .about-box h2 {
        margin-top: 2rem;
        color: #333;
    }

    .about-box p {
        margin-top: 1rem;
        color: #666;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .highlight {
        color: #28a745;
        font-weight: 600;
    }

    /* FOOTER */
    .footer {
        text-align: center;
        padding: 2rem;
        margin-top: 3rem;
        color: #777;
    }

    @media(max-width:768px){
        .about-box {
            padding: 2rem;
        }

        nav {
            display: none;
        }
    }
</style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">Baguio<span> Essential Academy College</span></div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="program.php">Programs</a>
        <a href="contact.php">Contact</a>
    </nav>

    <a href="dashboard.php" class="btn">Enroll Now</a>
</header>

<!-- ABOUT CONTENT -->
<div class="container">
    <div class="about-box">

        <h1>About Us</h1>

        <p>
            Welcome to <span class="highlight">Baguio Essential Academy College</span>, a learning institution dedicated to providing quality education, skill development, and academic excellence for students of all backgrounds.
        </p>

        <h2>Our Mission</h2>
        <p>
            To empower students with knowledge, discipline, and practical skills that prepare them for real-world success and lifelong learning.
        </p>

        <h2>Our Vision</h2>
        <p>
            To become a leading educational institution recognized for producing competent, responsible, and globally competitive graduates.
        </p>

        <h2>What We Offer</h2>
        <p>
            ✔ Quality education programs<br>
            ✔ Experienced and dedicated teachers<br>
            ✔ Modern learning facilities<br>
            ✔ Student-centered approach<br>
            ✔ Career-ready training
        </p>

        <h2>Why Choose Us?</h2>
        <p>
            We focus on both academic excellence and personal growth. Our goal is to help students succeed not just in school, but in life.
        </p>

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© <?php echo date("Y"); ?> Baguio Essential Academy College. All rights reserved.</p>
</div>

</body>
</html>