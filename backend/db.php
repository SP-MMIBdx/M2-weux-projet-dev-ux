<?php

/**
 * Ouvre et renvoie la connexion PDO à la base Binô.
 */
function connectDatabase(): PDO
{
    // Résout le chemin de la configuration privée depuis le dossier backend.
    $configPath = __DIR__ . '/config/database.local.php';

    if (!is_file($configPath)) {
        throw new RuntimeException('Configuration locale de la base manquante.');
    }

    $config = require $configPath;

    // Construit le DSN qui indique à PDO le serveur, la base et l’encodage.
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );

    return new PDO($dsn, $config['username'], $config['password'], [
        // Signale les erreurs SQL par des exceptions.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Renvoie les lignes avec les noms de colonnes comme clés.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Utilise les requêtes préparées natives de MySQL.
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}