<?php
include "config.php";

if(isset($_POST['ajouter'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $lieu = $_POST['lieu'];

    
    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmpName, "assets/image/".$imageName);

    
    $sql = "INSERT INTO hotels (name, image, price, lieu)
            VALUES ('$name', '$imageName', '$price', '$lieu')";

    mysqli_query($conn, $sql);

    header("Location: hotels.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ajouter hôtel</title>
<link rel="stylesheet" href="assets/css/ajou.css">
</head>
<body>



<form method="POST" enctype="multipart/form-data">
    <h2>Ajouter un hôtel</h2>



<input type="text" name="name" placeholder="Nom hôtel" required><br><br>

<input type="text" name="price" placeholder="Prix" required><br><br>

<input type="file" name="image" required><br><br>

<input type="text" name="lieu" placeholder="lieu" required><br><br>

<button type="submit" name="ajouter">Ajouter</button>

</form>

</body>
</html>
