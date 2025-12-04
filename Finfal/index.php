<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maquette BTS SIO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
// Récupération du dernier nom dans la base
try {
    $conn = new PDO("mysql:host=localhost;dbname=final;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $requete = $conn->query("SELECT nom FROM contacts ORDER BY id DESC LIMIT 1");
    $dernierNom = $requete->fetchColumn();

} catch (PDOException $e) {
    $dernierNom = "Inconnu";
}
?>

<header>
    <nav>
        <ul>
            <li><a href="#">Accueil</a></li>
            <li><a href="#contact">Contactez-moi</a></li>
        </ul>
    </nav>
</header>

<main>

    <!-- SECTION 1 -->
    <section class="section1">
        <div class="bloc hover"><img src="https://picsum.photos/200" alt=""></div>
        <div class="bloc hover"><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Porro culpa a dolore fugit consequuntur dolorem provident molestiae tempore aliquid? Unde dolore, exercitationem aliquid similique tempora dolorum cupiditate sunt ea nihil.</p></div>
        <div class="bloc hover"><p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quos rerum, voluptates error odit accusamus harum! Sed repellendus porro quisquam eveniet molestiae vero ipsam, odit adipisci dignissimos at! Numquam, porro consequatur.</p></div>
    </section>

    <!-- SECTION 2 -->
    <section class="section2" id="contact">
        <h2>Formulaire de contact</h2>

        <form id="contactForm">
            <label>Nom :</label>
            <input type="text" id="nom">

            <label>Email :</label>
            <input type="email" id="email">

            <button type="submit">Validez</button>
        </form>

        <p id="msg" class="msg hidden">Votre demande est bien envoyée !</p>
    </section>

</main>

<footer>
    <p>Page web faite par <strong><?php echo $dernierNom ? $dernierNom : "Personne"; ?></strong></p>
</footer>

<script src="script.js"></script>
</body>
</html>
