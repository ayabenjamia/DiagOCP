<?php
session_start();

// التحقق واش المستخدم مسجل الدخول
if (!isset($_SESSION['email'])) {
    header("Location: connexion.html");
    exit;
}

// Connexion à la base
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$basededonnees = "diagocp_db";

$conn = new mysqli($serveur, $utilisateur, $motdepasse, $basededonnees);
if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

// جلب جميع المعلومات ديال المستخدم
$email = $_SESSION['email'];
$sql = "SELECT nom_complet, adresse_email, telephone, specialite, ville FROM employes WHERE adresse_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Utilisateur non trouvé.";
    exit;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil - Réseau</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f7fa; margin:0; padding:0; }
        /* Navbar */
        header { background:#3c7ec6; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
        header .logo { font-size:1.5em; font-weight:bold; }
        nav ul { list-style:none; margin:0; padding:0; display:flex; gap:15px; }
        nav ul li a { color:white; text-decoration:none; padding:8px 12px; border-radius:5px; transition:0.3s; }
        nav ul li a:hover { background:#265a91; }

        /* Hero */
        .hero { background:#3c7ec6; color:white; text-align:center; padding:40px 20px; }
        .hero h1 { margin:0; font-size:2em; }

        /* Container profil */
        .container { max-width:600px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
        .info { margin:15px 0; padding:12px; border-bottom:1px solid #ddd; }
        .info strong { color:#3c7ec6; }
        a.logout { display:block; text-align:center; margin-top:25px; text-decoration:none; background:#3c7ec6; color:white; padding:10px 20px; border-radius:8px; transition:0.3s;}
        a.logout:hover { background:#265a91; }
    </style>
</head>
<body>
<header>
    <div class="logo">DiagOCP</div>
    <nav>
        <ul>
            <li><a href="Accueilll.html">Accueil</a></li>
            <li><a href="technicienss.html">Techniciens</a></li>
            <li><a href="partenaires.html">Partenaires</a></li>
            <li><a href="contacter.html">Contacter-nous</a></li>
        </ul>
    </nav>
</header>

<div class="hero">
    <h1>Profil Technicien - Réseau</h1>
</div>

<div class="container">
    <h2>Bienvenue, <?php echo htmlspecialchars($user['nom_complet']); ?> !</h2>

    <div class="info"><strong>Email :</strong> <?php echo htmlspecialchars($user['adresse_email']); ?></div>
    <div class="info"><strong>Téléphone :</strong> <?php echo htmlspecialchars($user['telephone']); ?></div>
    <div class="info"><strong>Spécialité :</strong> <?php echo htmlspecialchars($user['specialite']); ?></div>
    <div class="info"><strong>Ville :</strong> <?php echo htmlspecialchars($user['ville']); ?></div>

    <a href="deconnecter.php" class="logout">Se déconnecter</a>
</div>
</body>
</html>