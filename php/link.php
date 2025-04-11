<?php
session_start(); 
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "ildono";
// $_SESSION['error'] = (array)($_SESSION['error'] ?? []);
// $_SESSION['code'] = (array)($_SESSION['code'] ?? []);
$_SESSION['error']= array();
$_SESSION['code']= array();

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}


$nome = $_POST['name'];
$cognome = $_POST['surname'];
$data_nascita = $_POST['date'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check_email = $conn->prepare("SELECT email FROM user WHERE email = ?");
$check_email->bind_param("s", $email);
$check_email->execute();
$check_email->store_result();


$anno = date('Y', strtotime($data_nascita));




if (preg_match('/[A-Z]/', $_POST['password']) && preg_match('/[0-9]/', $_POST['password']) && str_word_count($_POST['password'])>=7) {
  

} else {
    $_SESSION['error'][] ="La password deve contenere almeno: 7 lettere, lettera maiuscola,un numero";
    $_SESSION['code'][]='3';
}


  

    
    if($anno<1910 || $anno>2010){
    
        $_SESSION['error'][] ="Data di nascita non valida";
        $_SESSION['code'][]='2';

        
    }
    
    
    
    
    if (str_contains($email,'.com' )) {
        
    }
    else if (str_contains($email,'.it' )) {
        
    }
    else
    if (str_contains($email,'@' )){}
    
    
    else{
    
        $_SESSION['error'][] ="Email non valida";
        $_SESSION['code'][]='1';
        
    }
    
    if ($check_email->num_rows > 0) {
        $_SESSION['error'][]= "Email già registrata";
        $_SESSION['code'][]='1';
       
    }
    
    if (!empty($_SESSION['error'])) {
       

      header("Location: ../registrazione.php"); 
       exit();
    }
   





$stmt = $conn->prepare("INSERT INTO user (name, surname, date, email, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $cognome, $data_nascita, $email, $password);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registrazione completata!";
    header("Location: ../registrazione.php");
} else {
    echo "Errore: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>