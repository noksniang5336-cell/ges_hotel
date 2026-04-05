<?php include "config.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['name'];
        header("Location: dashboard.php");
    } else {
        $error = "Identifiants incorrects";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Connexion</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<div class="login-box">

    <div class="login-header">
        ▲▲RED PRODUCT
    </div>

    <div class="login-body">

       <h5>Connectez-vous en tant que Admin</h>

        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

        <form method="POST">

            <input type="email" name="email" placeholder="E-mail" required>

            <input type="password" name="password" placeholder="Mot de passe" required>

            <label class="remember"> <input type="checkbox"> Gardez-moi connecté
            </label>

            <button name="login">Se connecter</button><br><br>

        </form>
        <a href="mot-passe.php" class="forgot">Mot de passe oublié ?</a><br>

        <p class="lien">
            Vous n'avez pas de compte ?
            <a class="forgot" href="inscription.php">S'inscrire</a>
        </p>

      

    </div>

</div>
  
</body>
</html>