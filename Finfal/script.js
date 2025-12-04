document.getElementById("contactForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Empêche le changement de page

    const nom = document.getElementById("nom").value.trim();
    const email = document.getElementById("email").value.trim();

    if (nom === "" || email === "") {
        alert("Veuillez remplir les deux champs !");
        return;
    }

    // Envoi des données vers traitement.php
    fetch("traitement.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "nom=" + encodeURIComponent(nom) + "&email=" + encodeURIComponent(email)
    })
    .then(response => response.text())
    .then(data => {
        // Affichage du message
        document.getElementById("msg").classList.remove("hidden");
    });
});
