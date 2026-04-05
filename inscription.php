<?php include "config.php";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(name,email,password)
                  VALUES('$name','$email','$password')");

    header("Location: connecte.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Inscription</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="login-box">
    <div class="login-header">
        ▲▲RED PRODUCT
    </div>
<div class="login-body">
<form method="POST">
<h2>Créer un compte</h2>

<label>Nom</label><br>
<input type="text" name="name" placeholder="Nom" required><br>
<label>Email</label><br>
<input type="email" name="email" placeholder="Email" required><br>
<label>Mot de passe</label><br>
<input type="password" name="password" placeholder="Mot de passe" required><br><br>

<button name="register">S'inscrire</button><br><br>

<p class="lien">Déjà un compte ? <a class="forgot" href="connecte.php">Connexion</a></p>
</form>

</div>
</div>
</body>
</html>