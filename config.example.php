<?php
// Copier ce fichier en config.php (ignore par Git) puis renseigner les vraies valeurs.
return [
    // Base de l'API principale (joueurs, rencontres, participations...)
    'db' => [
        'host' => 'localhost',
        'name' => 'r301',
        'user' => 'r301',
        'password' => 'a_renseigner',
    ],
    // Base de l'API d'authentification
    'auth_db' => [
        'host' => 'localhost',
        'name' => 'auth_db',
        'user' => 'root',
        'password' => '',
    ],
    // Cle de signature des JWT (HS256) : une longue chaine aleatoire
    'jwt_secret' => 'a_renseigner',
];
