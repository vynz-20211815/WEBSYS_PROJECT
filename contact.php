<?php
// Optional: you can later connect this to email or database
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>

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

    /* BACK BUTTON */
    .top-bar {
        padding: 1rem 5%;
    }

    .back-btn {
        display: inline-block;
        text-decoration: none;
        color: #28a745;
        font-weight: 600;
        border: 2px solid #28a745;
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #28a745;
        color: white;
    }

    /* CONTAINER */
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 3rem 5%;
    }

    .contact-box {
        width: 100%;
        max-width: 800px;
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #28a745;
        margin-bottom: 1.5rem;
    }

    p {
        text-align: center;
        color: #666;
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 500;
        color: #555;
    }

    input, textarea {
        width: 100%;
        padding: 0.8rem;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #28a745;
    }

    textarea {
        height: 120px;
        resize: none;
    }

    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        border-radius: 25px;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.4);
    }

    /* INFO BOX */
    .info {
        margin-top: 2rem;
        text-align: center;
        color: #666;
        font-size: 0.95rem;
    }

</style>
</head>
<body>

<!-- BACK BUTTON -->
<div class="top-bar">
    <a href="index.php" class="back-btn">← Back</a>
</div>

<!-- CONTACT FORM -->
<div class="container">
    <div class="contact-box">

        <h1>Contact Us</h1>
        <p>If you have questions or concerns, send us a message below.</p>

        <form method="POST">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" required>
            </div>

            <div class="form-group">
                <label>Message</label>
                <textarea name="message" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Send Message</button>

        </form>

        <div class="info">
            <p>📍 Baguio Essential Academy College</p>
            <p>📧 support@beac.edu.ph | 📞 09XX-XXX-XXXX</p>
        </div>

    </div>
</div>

</body>
</html>