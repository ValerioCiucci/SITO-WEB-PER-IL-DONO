<?php
session_start();
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "ildono";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$email = $_POST['email'];
$input_password = $_POST['password']; 


$stmt = $conn->prepare("SELECT id, password FROM user WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();
    
   
    if (password_verify($input_password, $user['password'])) {
       
        $_SESSION['user_id'] = $user['id'];
        header("Location: ../index3.php");
        exit();
    } else {
        
        $_SESSION['error'] = "Email o password non validi";
        header("Location: ../login.php");
        exit();
    }
} else {
    
    $_SESSION['error'] = "Email o password non validi";
    header("Location: ../login.php");
    exit();
}

$stmt->close();
$conn->close();
?>