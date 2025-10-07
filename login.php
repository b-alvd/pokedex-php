<?php
require_once("utils/databaseManager.php");
$title = "Login";

$errors = [];

// est ce que j'ai validé le form
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["username"], $_POST["password"])
) {
    //Validation des données
    //Verifier si les identifiants
    $pdo = connectDB();
    // Recuperer User avec les memes identifiants
    $response = $pdo->prepare("SELECT username, password FROM utilisateur WHERE username = :username AND password = :password");
    $response->execute([
        ":username" => $_POST["username"],
        ":password" => $_POST["password"]
    ]);

    $user = $response->fetch();

    // fetch renvoie false si il n'y a pas de resultat ou erreur
    if($user !== false){
       //Connexion réussie 
        session_start();
        $_SESSION["username"] = $_POST["username"];

        header("Location: http://localhost/pokemon/admin/index.php");

    }else {
        $errors["global"] = "Identifiants invalides";
    }

} else {
    $errors["global"] = "Identifiants manquants";
}


include_once("block/header.php");
?>

<div class="container">

    <h1 class="text-center m-3"><?php echo ($title) ?></h1>

    <form method="POST">

        <label for="username">Username</label>
        <input type="text" name="username" id="username">
        <label for="password">Password</label>
        <input type="text" name="password" id="password">

        <?php
        if (isset($errors["global"])) {
            echo ("<p>" . $errors["global"] . "</p>");
        }
        ?>

        <input type="submit" value="Valider">
    </form>

</div>



<?php
include_once("block/footer.php");
?>