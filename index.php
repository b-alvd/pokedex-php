<?php
    $title = "Accueil";

    require_once("utils/databaseManager.php");
    
    $pdo = connectDB();
    
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * 51;
    $offset++;
    
    $reponse = $pdo->query("SELECT * FROM pokemon LIMIT 51 OFFSET $offset");
    $pokemons = $reponse->fetchAll();
    
    include_once("block/header.php");
?>

<section class="pokemon_cards_container">
    <?php
    foreach ($pokemons as $pokemon) {
    ?>
        <div class="pokemon_card">
            <h1 class="fr_name">
                <?php
                    echo($pokemon['pokemon_name_fr'] . "<br>");
                ?>
            </h1>
            <h2 class="other_names">
                <?php
                    echo($pokemon['pokemon_name_en'] . " | ");
                    echo($pokemon['pokemon_name_jp']);
                ?>
            </h2>
            <p class="pokedex_id">Pokedex ID: <?php echo($pokemon['pokemon_pokedex_id']); ?></p>
            <img src="<?php echo($pokemon['pokemon_image']); ?>" alt="image pokemon" class="img-fluid" width="100">
            <a href="http://localhost/pokemon/pokemon.php?pokedex_id=<?php echo($pokemon['pokemon_pokedex_id']); ?>" class="more_infos">En savoir plus</a>
        </div>
    <?php
    }
    ?>
</section>

<?php
    $total_pages = ceil($pdo->query("SELECT COUNT(*) FROM pokemon")->fetchColumn() / 51);
    $current_page = isset($_GET['page']) ? $_GET['page'] : 1;
    $max_links = 5;
    $lower_limit = max(1, $current_page - $max_links);
    $upper_limit = min($total_pages, $current_page + $max_links);

    echo "<div class='pagination'>";
        if ($current_page > 1) {
            echo "<a href='?page=".($current_page - 1)."'> < </a>";
        }
        for ($i = $lower_limit; $i <= $upper_limit; $i++) {
            echo "<a href='?page=$i'" . ($i == $current_page ? " class='active'" : "") . ">$i</a>";
        }
        if ($current_page < $total_pages) {
            echo "<a href='?page=".($current_page + 1)."'> > </a>";
        }
    echo "</div>";

    include_once("block/footer.php");
?>