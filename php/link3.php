<<?php
session_start();
$id=$_SESSION['user_id'] ?? '';

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "ildono";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}




$stmt = $conn->prepare("SELECT nickname,picture FROM user WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['nickname']=$user['email'];
   if( $user['picture']==null){

    $_SESSION['picture']='img/user.jpg';

   }
   else{
    $_SESSION['picture']=$user['picture'];
   }
    header("Location: ../index3.php");


}

$stmt->close();
$conn->close();
?>
