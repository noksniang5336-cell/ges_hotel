<?php include "config.php"; 
  

if(!isset($_SESSION['user'])){
    header("Location: connecte.php");
    exit;
}
$resUsers = $conn->query("SELECT COUNT(*) as total FROM users");
$dataUsers = $resUsers->fetch_assoc();
$totalUsers = $dataUsers['total'];

$resHotels = $conn->query("SELECT COUNT(*) as total FROM hotels");
$dataHotels = $resHotels->fetch_assoc();
$totalHotels = $dataHotels['total'];




?>


<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="assets/css/dashs.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>RED PRODUCT</h2>
<p>Principal</p>

    <a class="active">📊Dashboard</a>
    <a href="hotels.php">🏨Liste des hôtels</a>

    <div class="profile">
        <img src="assets/image/téléchargement (2).jpeg">
        <p><?php echo $_SESSION['user']; ?></p>
        <small>en ligne</small>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">

    

    <div class="topbar-row bottom">

        <h1>Dashboard</h1>

          <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Recherche..."
                value="<?php echo $_GET['search'] ?? ''; ?>">
                <i class="fa fa-search"></i>
            </form>
        </div>
   <div class="user">
    <div class="avatar">
        <img src="assets/image/téléchargement (2).jpeg">
        <span class="online"></span>
    </div>
   <div class="topbar-row">

      

        <div class="user-actions">
            <i class="fa fa-bell"></i>

         

            <a href="deconnexion.php" class="logout">
                <i class="fa fa-sign-out-alt"></i>
            </a>
        </div>

    </div>
</div>

    </div>
 <h2>Bienvenue sur RED Product</h2>

</div>


   
    
<div class="cards">

<div class="card">
    <div class="icon purple"><i class="fa-solid fa-envelope"></i></div>
    <div>
        <h3>125</h3>
        <p>Formulaires</p>
    </div>
</div>

<div class="card">
    <div class="icon green"><i class="fa-solid fa-message"></i></div>
    <div>
   <h3>23</h3>
   <P>Message</P>

    </div>
</div>

<a href="users.php" class="card-link">
<div class="card">
    <div class="icon yellow"><i class="fa-solid fa-users"></i></div>
    <div>
        <h3><?php echo $totalUsers; ?></h3>
        <p>Utilisateurs</p>
    </div>
</div>
</a>


<div class="card">
    <div class="icon red"><i class="fa-solid fa-envelope-open"></i></div>
    <div>
        <h3>25</h3>
        <p>E-mails</p>
    </div>
</div>

<a href="hotels.php" class="card-link">
<div class="card">
    <div class="icon violet"><i class="fa-solid fa-hotel"></i></div>
    <div>
        <h3><?php echo $totalHotels; ?></h3>
        <p>Hôtels</p>
    </div>
</div>
</a>

<div class="card">
    <div class="icon blue"><i class="fa-solid fa-building"></i></div>
    <div>
        <h3>02</h3>
        <p>Entités</p>
    </div>
</div>

</div>

</body>
</html>