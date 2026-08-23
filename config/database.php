<?php
/**
 * Connexion à la base de données via PDO
 * LACasbl - Gestion et traçabilité des distributions humanitaires
 */

class Database
{
    private static ?PDO $connexion = null;

    // Paramètres de connexion — à adapter à votre environnement
    private const HOST    = 'localhost';
    private const DBNAME  = 'lacasbl_db';
    private const USER    = 'root';
    private const PASS    = '';
    private const CHARSET = 'utf8mb4';

    public static function getConnexion(): PDO
    {
        if (self::$connexion === null) {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DBNAME . ';charset=' . self::CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$connexion = new PDO($dsn, self::USER, self::PASS, $options);
            } catch (PDOException $e) {
                die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
            }
        }

        return self::$connexion;
    }
}
