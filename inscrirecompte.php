<?php
session_start(); // ➤ Démarrer la session

// 1. معلومات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "diagocp_db";

// 2. الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// 3. استلام البيانات من الفورم
$nom_complet   = $_POST['nom_complet'];
$adresse_email = $_POST['adresse_email'];
$telephone     = $_POST['telephone'];
$specialite    = $_POST['specialite'];
$ville         = $_POST['ville'];
$mot_de_passe  = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); 

// 4. إدخال البيانات في الجدول
$sql = "INSERT INTO employes (nom_complet, adresse_email, telephone, specialite, ville, mot_de_passe)
        VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $nom_complet, $adresse_email, $telephone, $specialite, $ville, $mot_de_passe);

if ($stmt->execute() === TRUE) {
    // ➤ Stocker email f session pour la page profil
    $_SESSION['email'] = $adresse_email;

    // ➤ Redirection vers profil
    header("Location: profile.php");
    exit;
} else {
    echo "Erreur : " . $conn->error;
}

$conn->close();
?>