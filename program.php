<?php
include 'db.php';
session_start();

/* PAGINATION SETTINGS */
$limit = 8;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$start = ($page - 1) * $limit;

/* TOTAL RECORDS */
$totalResult = $conn->query("SELECT COUNT(*) as total FROM courses");
$totalRow = $totalResult->fetch_assoc();
$total = $totalRow['total'];

$totalPages = ceil($total / $limit);

/* FETCH DATA */
$sql = "SELECT * FROM courses ORDER BY course_code ASC LIMIT $start, $limit";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Programs</title>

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

    /* CONTENT */
    .container {
        padding: 3rem 5%;
    }

    h1 {
        text-align: center;
        color: #28a745;
        margin-bottom: 2rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    th {
        background: #28a745;
        color: white;
        padding: 12px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: center;
    }

    tr:hover {
        background: #f1fff4;
    }

    /* PAGINATION */
    .pagination {
        margin-top: 20px;
        text-align: center;
    }

    .pagination a {
        display: inline-block;
        padding: 8px 14px;
        margin: 0 4px;
        border-radius: 5px;
        text-decoration: none;
        background: #fff;
        color: #28a745;
        border: 1px solid #28a745;
    }

    .pagination a:hover {
        background: #28a745;
        color: white;
    }

    .active {
        background: #28a745 !important;
        color: white !important;
    }

    /* FOOTER */
    .footer {
        text-align: center;
        padding: 2rem;
        margin-top: 3rem;
        color: #777;
    }

</style>
</head>
<body>

<!-- BACK BUTTON ONLY -->
<div class="top-bar">
    <a href="index.php" class="back-btn">← Back</a>
</div>

<!-- CONTENT -->
<div class="container">

    <h1>Available Programs</h1>

    <table>
        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Major</th>
            <th>Classification</th>
            <th>College Offering</th>
        </tr>

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['course_code'] ?></td>
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['major'] ?></td>
            <td><?= $row['classification'] ?></td>
            <td><?= $row['college_offering'] ?></td>
        </tr>
        <?php } ?>

    </table>

    <!-- PAGINATION -->
    <div class="pagination">

        <?php if ($page > 1) { ?>
            <a href="?page=<?= $page - 1 ?>">Previous</a>
        <?php } ?>

        <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
            <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php } ?>

        <?php if ($page < $totalPages) { ?>
            <a href="?page=<?= $page + 1 ?>">Next</a>
        <?php } ?>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>© <?php echo date("Y"); ?> Baguio Essential Academy College. All rights reserved.</p>
</div>

</body>
</html>