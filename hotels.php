<?php include "config.php";


if(!isset($_SESSION['user'])){
    header("Location: connecte.php");
    exit;
}
$search = $_GET['search'] ?? '';

if($search != ""){
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE name LIKE ?");
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query("SELECT * FROM hotels");
}

$count = $res->num_rows;

?>


<!DOCTYPE html>
<html>
<head>
    
<title>Liste des hôtels</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/dashs.css">

</head>

<body>

<div class="layout">


<div class="sidebar">
    <h2>RED PRODUCT</h2>
<p>Principal</p>

    <a href="dashboard.php">📊Dashboard</a>
    <a class="active">🏨Liste des hôtels</a>

    <div class="profile">
        <img src="assets/image/pp.jpg">
        <p><?php echo $_SESSION['user']; ?></p>
        <span class="online"></span>
        <small>en ligne</small>
       

    </div>
</div>


<div class="main">

   <div class="topbar">

    
    <div class="topbar-row">

        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Recherche..."
                value="<?php echo $_GET['search'] ?? ''; ?>">
                <i class="fa fa-search"></i>
            </form>
        </div>

        <div class="user-actions">
            <i class="fa fa-bell"></i>

            <div class="user">
    <div class="avatar">
        <img src="assets/image/pp.jpg">
        <span class="online"></span>
    </div>
    
</div>

            <a href="deconnexion.php" class="logout">
                <i class="fa fa-sign-out-alt"></i>
            </a>
        </div>

    </div>

   
    <div class="topbar-row bottom">

        <h1>Liste des hôtels</h1>

        <a href="ajouter-hotel.php" class="btn-add">
            <i class="fa fa-plus"></i> Créer un nouveau hôtel
        </a>

    </div>

</div>

    
<h3>Hôtels <?php echo $count; ?></h3>

    <div class="hotel-grid">

<?php while($h = $res->fetch_assoc()): ?>
        <div class="hotel-card">
            <img src="assets/image/<?php echo $h['image']; ?>">
            <div class="hotel-info">
                <h4><?php echo $h['name']; ?></h4>
                <p><?php echo $h['price']; ?></p>
                <p><strong><?php echo $h['lieu']; ?></strong></p>
            </div>
        </div>
<?php endwhile; ?>

    </div>

</div>

</div>

</body>
</html>