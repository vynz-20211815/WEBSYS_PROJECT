<?php
include 'db.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../../dashboard.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE student_id='$student_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Student not found.");
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6f8;
}

/* TOP BAR */
.topbar {
    background: #28a745;
    color: white;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.topbar a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

/* LAYOUT */
.container {
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 70px;
    background: white;
    height: 100vh;
    border-right: 1px solid #ddd;
    transition: 0.4s ease;
    overflow: hidden;
    position: relative;
}

.sidebar:hover {
    width: 250px;
}

/* PROFILE */
.profile {
    text-align: center;
    padding: 1rem 0;
}

.profile img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: 2px solid #28a745;
    transition: 0.3s;
}

.sidebar:hover .profile img {
    width: 90px;
    height: 90px;
}

.profile h3,
.profile p,
.status {
    opacity: 0;
    transition: 0.3s;
    white-space: nowrap;
}

.sidebar:hover .profile h3,
.sidebar:hover .profile p,
.sidebar:hover .status {
    opacity: 1;
}

/* STATUS */
.status {
    margin-top: 5px;
    padding: 4px 10px;
    display: inline-block;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    color: white;
}

.PENDING { background: orange; }
.APPROVED { background: green; }

/* MENU */
.menu {
    margin-top: 20px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    text-decoration: none;
    color: #333;
    transition: 0.3s;
    white-space: nowrap;
}

.menu a:hover {
    background: #28a745;
    color: white;
}

/* ICON BOX */
.icon {
    width: 30px;
    text-align: center;
}

/* TEXT */
.text {
    opacity: 0;
    transition: 0.3s;
}

.sidebar:hover .text {
    opacity: 1;
}

/* MAIN */
.main {
    flex: 1;
    padding: 2rem;
}

.card {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.title {
    font-size: 20px;
    font-weight: bold;
    color: #28a745;
    margin-bottom: 10px;
}

.info {
    font-size: 14px;
    color: #444;
    line-height: 1.6;
}

.notice {
    background: #fff3cd;
    border-left: 5px solid #ffc107;
    padding: 1rem;
    margin-top: 10px;
    border-radius: 6px;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="topbar">
    <h3>Academic Management System</h3>
    <a href="dashboard.php">Logout</a>
</div>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="profile">
        <img src="../../images/male.png">

        <h3><?= $student['fullname'] ?></h3>
        <p><?= $student['student_id'] ?></p>

        <div class="status <?= $student['status'] ?>">
            <?= $student['status'] ?>
        </div>
    </div>

    <div class="menu">

        <a href="#">
            <div class="icon">🏠</div>
            <div class="text">Dashboard</div>
        </a>

        <a href="#">
            <div class="icon">👤</div>
            <div class="text">Profile</div>
        </a>

        <a href="#">
            <div class="icon">📅</div>
            <div class="text">Schedule</div>
        </a>

        <a href="#">
            <div class="icon">📊</div>
            <div class="text">Grades Records</div>
        </a>

        <a href="#">
            <div class="icon">📝</div>
            <div class="text">Enrollment</div>
        </a>

        <a href="#">
            <div class="icon">💰</div>
            <div class="text">Online Payment</div>
        </a>

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <div class="card">
        <div class="title">Academic Management System</div>
        <div class="info">
            Course: <?= $student['course'] ?><br>
            Email: <?= $student['email'] ?><br>
            Contact: <?= $student['contact'] ?><br>
            Status: <?= $student['status'] ?>
        </div>
    </div>

    <div class="card">
        <div class="title">Announcements</div>

        <div class="notice">
            To update your profile, proceed to Admissions and Records Center (ARC).
        </div>

        <div class="notice">
            To view schedule, go to Profile section.
        </div>

        <div class="notice">
            Keep your password private at all times.
        </div>

    </div>

</div>

</div>

</body>
</html>