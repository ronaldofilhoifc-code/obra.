
<?php 

session_start();

$_SESSION["erroImagem"] = "teste";

$pfp = $_FILES["inputPFP"];

echo $_FILES["inputPFP"]["name"];

$pasta = "../assets/uploads/";

header("Location: ../view/homePerfil.php");


?>
