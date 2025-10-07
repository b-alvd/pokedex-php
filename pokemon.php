<?php
    $title = "Pokemon Detail";
    
    require_once("utils/databaseManager.php");
    include_once("block/header.php");

    if(isset($_GET['pokedex_id'])) {
        $pokemon_pokedex_id = $_GET['pokedex_id'];
        
        $pdo = connectDB();
        $query = "SELECT * FROM pokemon WHERE pokemon_pokedex_id = :pokemon_pokedex_id";
        $resultat = $pdo->prepare($query);
        $resultat->bindParam(':pokemon_pokedex_id', $pokemon_pokedex_id, PDO::PARAM_INT);
        $resultat->execute();

        $pokemon = $resultat->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "<p>Aucun Pokémon spécifié.</p>";
    }
?>

<?php
if($pokemon) {
?>
    <section class="pokemon_presentation_container">
        <section class="pokemon_presentation">
            <div class="pokemon_presentation_top">
                <div class="pokemon_presentation_top_left">
                    <img src='<?php echo($pokemon['pokemon_image']); ?>' alt='image pokemon' class='img-fluid' width='200'>
                </div>
                <div class="pokemon_presentation_top_middle">
                    <h1> <?php echo($pokemon['pokemon_name_fr']); ?> </h1>
                    <h2>Déclinaisons du nom de <?php echo($pokemon['pokemon_name_fr']); ?> dans d'autres langues:</h2>
                    <h2>Anglais: <span><?php echo($pokemon['pokemon_name_en']); ?></span> | Japonais: <span><?php echo($pokemon['pokemon_name_jp']); ?></span> </h2>
                    <p>Pokedex ID: <?php echo($pokemon['pokemon_pokedex_id']); ?> | ID: <?php echo($pokemon['pokemon_id']); ?> </p>
                </div>
                <div class="pokemon_presentation_top_right">
                    <img src='<?php echo($pokemon['pokemon_image_shiny']) ?>' alt='image pokemon shiny' width='200'>
                </div>
            </div>
            <div class="pokemon_presentation_bottom">
                <div class="pokemon_presentation_bottom_item">
                    <h3>Génération:</h3>
                    <p> <?php echo($pokemon['pokemon_generation']) ?> </p>
                </div>
                <div class="pokemon_presentation_bottom_item">
                    <h3>Catégorie:</h3>    
                    <p> <?php echo($pokemon['pokemon_category']) ?> </p>
                </div>
                <div class="pokemon_presentation_bottom_item">
                    <h3>Taille:</h3>
                    <p> <?php echo($pokemon['pokemon_height']) ?> </p>
                </div>
                <div class="pokemon_presentation_bottom_item">
                    <h3>Poids:</h3>
                    <p> <?php echo($pokemon['pokemon_weight']) ?> </p>
                </div>
                <div class="pokemon_presentation_bottom_item">
                    <h3>Taux de capture:</h3>
                    <p> <?php echo($pokemon['pokemon_catch_rate']) ?> % </p>
                </div>
            </div>
        </section>
    </section>
<?php
} else {
?>
    <p>Le Pokémon demandé n'existe pas.</p>
<?php
}
?>

<?php
    include_once("block/footer.php");
?>