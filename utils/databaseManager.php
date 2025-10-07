<?php
    function connectDB() {
        try {
            $host = "localhost";
            $dbName = "pokedex";
            $user = "root";
            $password = "";
            
            $pdo = new PDO("mysql:host=".$host.";dbname=".$dbName, $user, $password);
            configPdo($pdo);
            return $pdo;
        } catch (Exception $e) {
            //Lancer l'erreur
            //throw $e;
            echo ("Erreur : " .  $e->getMessage());
            exit();
        }
    }

    function configPdo(PDO $pdo){
        // Recevoir les erreurs PDO ( côté SQL )
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Choisir les indices dans les fetchs
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
?>