<?php
class Database
{
    private static ?PDO $pdo = null;

    public static function getInstance(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=sql210.infinityfree.com;port=3306;dbname=if0_43773904_punsh;charset=utf8mb4',
                    'if0_43773904',
                    'AhmKZwzs9kzB6Er',
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                $logDir = __DIR__ . '/../../logs';
                if (!is_dir($logDir)) {
                    @mkdir($logDir, 0755, true);
                }
                @file_put_contents($logDir . '/error.log', date('[Y-m-d H:i:s] ') . $e->getMessage() . "\n", FILE_APPEND);
                die('Database connection failed. Check logs.');
            }
        }
        return self::$pdo;
    }
}