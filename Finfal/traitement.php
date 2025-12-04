<?php

$nom = $_POST['nom'];
$email = $_POST['email'];

try {
    // Connexion MySQL
    $conn = new PDO("mysql:host=localhost;dbname=final;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête SQL
    $sql = "INSERT INTO contacts (nom, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nom, $email]);

    echo "OK";

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

?>
