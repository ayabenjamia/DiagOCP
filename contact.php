<?php
// نستدعي connexion.php باش نربطو بالـ DB
include 'connexion.php';

// التحقق من إرسال الفورم
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // إدخال البيانات مع statut = "Non lu"
    $sql = "INSERT INTO messages (nom, email, message, statut) VALUES ('$nom', '$email', '$message', 'Non lu')";

    if ($conn->query($sql) === TRUE) {
        echo "Message envoyé avec succès !";
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contactez-nous</title>
</head>
<body>
    <h2>Contactez-nous</h2>
    <form method="POST" action="">
        <label>Nom:</label>
        <input type="text" name="nom" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Message:</label>
        <textarea name="message" required></textarea><br><br>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>