<?php
/**
 * Singleton PDO — accès à la base de données
 */
class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                http_response_code(500);
                die('<div style="font-family:sans-serif;color:#ef4444;padding:30px;">
                    <h2>Erreur de connexion à la base de données</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>Vérifiez <code>config/database.php</code> et assurez-vous que MySQL est démarré.</p>
                </div>');
            }
        }
        return self::$instance;
    }
}
