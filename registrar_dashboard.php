<?php
include 'db.php';
session_start();

if (!isset($_SESSION['registrar'])) {
    header("Location: dashboard.php");
    exit();
}

/* APPROVE STUDENT */
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE students SET status='APPROVED' WHERE id=$id");
    header("Location: registrar_dashboard.php");
}

/* DELETE STUDENT */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: registrar_dashboard.php");
}

/* FETCH ONLY PENDING + ALL */
$result = $conn->query("SELECT * FROM students ORDER BY status='PENDING' DESC, created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Registrar Dashboard</title>

<style>
body { font-family: Arial; background:#f4f6f8; padding:20px; }

h2 { text-align:center; }

table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
}

th, td {
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th {
    background:#28a745;
    color:white;
}

.pending { color: orange; font-weight:bold; }
.approved { color: green; font-weight:bold; }

a {
    text-decoration:none;
    padding:5px 10px;
    color:white;
    border-radius:5px;
}

.approve { background:#28a745; }
.delete { background:#dc3545; }

.top {
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}
</style>

</head>
<body>

<div class="top">
    <h2>Registrar Dashboard</h2>
    <a href="logout.php" class="delete">Logout</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['fullname'] ?></td>
    <td><?= $row['course'] ?></td>
    <td class="<?= strtolower($row['status']) ?>">
        <?= $row['status'] ?>
    </td>
    <td>
        <?php if ($row['status'] == 'PENDING') { ?>
            <a class="approve" href="?approve=<?= $row['id'] ?>">Approve</a>
        <?php } else { ?>
            <span style="color:gray;">Approved</span>
        <?php } ?>

        <a class="delete" href="?delete=<?= $row['id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>