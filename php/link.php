<?php

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "ildono";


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

if ($check_email->num_rows > 0) {
    
    $check_email->close();
    $conn->close();
    exit(); 
}


$stmt = $conn->prepare("INSERT INTO user (name, surname, date, email, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $cognome, $data_nascita, $email, $password);

if ($stmt->execute()) {
    echo "Registrazione completata con successo!";
} else {
    echo "Errore: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>