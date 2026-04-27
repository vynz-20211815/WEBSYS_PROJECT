<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_type = $_POST['user_type'];
    $id_number = $_POST['id_number'];
    $birthday = $_POST['birthday'];
    $password = $_POST['password'];

    /* =========================
       REGISTRAR LOGIN (HARD CODED FOR NOW) 
       ========================= */
    if ($user_type == "academic" && $id_number == "55555" && $birthday == "5555-05-05" && $password == "12345") {
        $_SESSION['registrar'] = "admin";

        echo "<script>
            alert('Registrar Login Successful!');
            window.location.href='registrar_dashboard.php';
        </script>";
        exit();
    }

    /* =========================
       FACULTY LOGIN
       ========================= */
    if ($user_type == "faculty") {

        $sql = "SELECT * FROM faculty WHERE employee_id='$id_number' AND birthday='$birthday'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                $_SESSION['faculty_id'] = $row['employee_id'];

                echo "<script>
                    alert('Faculty Login Successful!');
                    window.location.href='faculty_dashboard.php';
                </script>";
                exit();

            } else {
                echo "<script>alert('Incorrect password!');</script>";
            }

        } else {
            echo "<script>alert('Invalid Employee ID or Birthday!');</script>";
        }
    }

    /* =========================
       STUDENT LOGIN
       ========================= */
    else {

        $sql = "SELECT * FROM students WHERE student_id='$id_number' AND birthday='$birthday'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if ($row['status'] != 'APPROVED') {
                echo "<script>alert('Your application is still PENDING.');</script>";
            } else {

                if (password_verify($password, $row['password'])) {

                    $_SESSION['student_id'] = $row['student_id'];

                    echo "<script>
                        alert('Login Successful!');
                        window.location.href='student_dashboard.php';
                    </script>";
                    exit();

                } else {
                    echo "<script>alert('Incorrect password!');</script>";
                }
            }

        } else {
            echo "<script>alert('Invalid ID or Birthday!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard Login</title>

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
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: calc(100vh - 80px);
    }

    .form-box {
        background: #fff;
        padding: 2.5rem;
        border-radius: 15px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .form-box h2 {
        text-align: center;
        margin-bottom: 1.5rem;
        color: #333;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        font-weight: 500;
        color: #555;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1rem;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #28a745;
        box-shadow: 0 0 5px rgba(40,167,69,0.3);
    }

    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        border: none;
        border-radius: 25px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        margin-top: 1rem;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40,167,69,0.4);
    }

    .enroll-text {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.95rem;
        color: #555;
    }

    .enroll-text a {
        color: #20c997;
        text-decoration: underline;
        font-weight: 600;
    }
</style>
</head>

<body>

<header class="navbar">
    <div class="logo">Baguio<span> Essential Academy College</span></div>
    <a href="index.php" class="btn">Back</a>
</header>

<div class="container">
    <div class="form-box">

        <h2>Student Dashboard Login</h2>

        <form method="POST">

            <div class="form-group">
                <label>User Type</label>
                <select name="user_type" id="user_type" onchange="changeLabel()" required>
                    <option value="">Select</option>
                    <option value="academic">Academic Person</option>
                    <option value="faculty">Faculty</option>
                    <option value="student">Student</option>
                </select>
            </div>

            <div class="form-group">
                <label id="idLabel">Student ID</label>
                <input type="text" name="id_number" id="id_number" required>
            </div>

            <div class="form-group">
                <label>Birthday</label>
                <input type="date" name="birthday" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit">Access Dashboard</button>

            <p class="enroll-text">
                New Student? <a href="register.php">Enroll Now</a>
            </p>

        </form>

    </div>
</div>

<script>
function changeLabel() {
    let role = document.getElementById("user_type").value;
    let label = document.getElementById("idLabel");

    if (role === "faculty") {
        label.innerText = "Employee ID";
    } else if (role === "academic") {
        label.innerText = "Academic ID";
    } else {
        label.innerText = "Student ID";
    }
}
</script>

</body>
</html>