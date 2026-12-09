<?php
// Passphrase secrete connue UNIQUEMENT par l'AuthAPI.
// Elle est lue dans config.php (non versionne, voir config.example.php).
$config = require __DIR__ . '/../config.php';
define('JWT_SECRET', $config['jwt_secret']);
