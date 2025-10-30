<?php
session_start();

// Connexion à la base
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$basededonnees = "diagocp_db";

$conn = new mysqli($serveur, $utilisateur, $motdepasse, $basededonnees);
if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['adresse_email']);
    $password = trim($_POST['mot_de_passe']);

    if (!empty($email) && !empty($password)) {
        // Vérifier si email existe
        $sql = "SELECT * FROM employes WHERE adresse_email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            
            // Vérifier mot de passe hashé
            if (password_verify($password, $row['mot_de_passe'])) {
                $_SESSION['email'] = $row['adresse_email'];
               header("location: profile.php");
               exit;
            } else {
                echo "❌ Mot de passe incorrect.";
            }
        } else {
            echo "❌ Adresse email non trouvée.";
        }
    } else {
        echo "⚠ Veuillez remplir tous les champs.";
    }
}
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contact_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de connexion: " . $conn->connect_error);
}
?>
