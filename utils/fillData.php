<?php
/*
    require_once("./databaseManager.php");

    // URL de l'API Tyradex
    $url = 'https://tyradex.tech/api/v1/pokemon';
    
    // Récupérer les données depuis l'API
    $data = file_get_contents($url);
    if ($data === false) {
        die("Erreur lors de la récupération des données depuis l'API.");
    }
    
    // Convertir les données JSON en tableau associatif
    $pokemonData = json_decode($data, true);
    
    
    try {
        $pdo = databaseManager();
        $stmt = $pdo->prepare("INSERT INTO pokemon (pokemon_pokedex_id, pokemon_generation, pokemon_category, pokemon_name_fr, pokemon_name_en, pokemon_name_jp, pokemon_image, pokemon_image_shiny, pokemon_height, pokemon_weight, pokemon_catch_rate) VALUES (:pokedexId, :generationNumber, :category, :nameFr, :nameEn, :nameJp, :image, :imageShiny, :height, :weight, :catchRate)");
    
        foreach ($pokemonData as $pokemon) {
            $params = array(
                ':pokedexId' => $pokemon['pokedex_id'],
                ':generationNumber' => $pokemon['generation'],
                ':category' => $pokemon['category'],
                ':nameFr' => $pokemon['name']['fr'],
                ':nameEn' => $pokemon['name']['en'],
                ':nameJp' => $pokemon['name']['jp'],
                ':image' => $pokemon['sprites']['regular'],
                ':imageShiny' => $pokemon['sprites']['shiny'],
                ':height' => $pokemon['height'],
                ':weight' => $pokemon['weight'],
                ':catchRate' => $pokemon['catch_rate']
            );
            
            $stmt->execute($params);
        }
    
        echo "Données insérées avec succès dans la base de données.";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
*/
?>