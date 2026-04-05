<?php
include "config.php";

if(!isset($_SESSION['user'])){
    header("Location: connecte.php");
    exit;
}

$res = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Utilisateurs</title>
<link rel="stylesheet" href="assets/css/dashs.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>RED PRODUCT</h2>

    <a href="dashboard.php">📊Dashboard</a>
    <a href="hotels.php">🏨Liste des hôtels</a>
    <a class="active">👤Utilisateurs</a>

    <div class="profile">
        <img src="assets/image/pp.jpg">
        <p><?php echo $_SESSION['user']; ?></p>
        <small>en ligne</small>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
    <div class="topbar-row bottom">
        <h1>Utilisateurs</h1>
    </div>
</div><br><br>

<h3>Liste des utilisateurs</h3>

<table class="user-table">
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Email</th>
</tr>

<?php while($u = $res->fetch_assoc()): ?>
<tr>
    <td><?php echo $u['id']; ?></td>
    <td><?php echo $u['name']; ?></td>
    <td><?php echo $u['email']; ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>

</body>
</html>