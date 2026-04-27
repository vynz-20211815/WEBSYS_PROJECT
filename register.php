<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $birthday = $_POST['birthday'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // AUTO-GENERATED STUDENT   ID
    $year = date("Y");
    $random = rand(1000, 9999);
    $student_id = "ZS-" . $year . "-" . $random;

    // INSERT AS PENDING
    $sql = "INSERT INTO students 
    (fullname, student_id, birthday, gender, email, contact, address, course, password, status)
    VALUES 
    ('$fullname','$student_id','$birthday','$gender','$email','$contact','$address','$course','$password','PENDING')";

    if ($conn->query($sql)) {
        echo "<script>
            alert('Enrollment Successful! Your Student ID is: $student_id');
            window.location.href='dashboard.php';
        </script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Enrollment</title>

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

    /* BACK BUTTON ONLY */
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
        padding: 2rem 5%;
    }

    .form-box {
        background: #fff;
        width: 100%;
        max-width: 1000px;
        display: flex;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .form-left {
        flex: 1;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-left h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .form-left p {
        line-height: 1.6;
        opacity: 0.9;
    }

    .form-right {
        flex: 2;
        padding: 2.5rem;
    }

    .form-right h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #333;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group.full {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        color: #555;
        font-weight: 500;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #28a745;
    }

    textarea {
        resize: none;
        height: 90px;
    }

    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        border: none;
        border-radius: 25px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        margin-top: 1rem;
        transition: 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.4);
    }

    @media (max-width:768px){
        .form-box {
            flex-direction: column;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: span 1;
        }
    }
</style>
</head>
<body>

<!-- BACK BUTTON ONLY -->
<div class="top-bar">
    <a href="dashboard.php" class="back-btn">← Back</a>
</div>

<!-- FORM -->
<div class="container">
    <div class="form-box">

        <div class="form-left">
            <h2>Student Enrollment</h2>
            <p>
                Fill out the form carefully. Your application will be reviewed and marked as PENDING by the registrar.
            </p>
        </div>

        <div class="form-right">
            <h2>Enrollment Form</h2>

            <form method="POST">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" required>
                    </div>

                    <div class="form-group">
                        <label>Birthday</label>
                        <input type="date" name="birthday" required>
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Contact</label>
                        <input type="text" name="contact" required>
                    </div>

                    <div class="form-group full">
                        <label>Address</label>
                        <textarea name="address" required></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Course / Program</label>
                        <input type="text" name="course" required>
                    </div>

                    <div class="form-group full">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                </div>

                <button type="submit" class="btn-submit">Submit Enrollment</button>

            </form>
        </div>

    </div>
</div>

</body>
</html>