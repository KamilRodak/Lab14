<?php
echo "<h1>Wielokontenerowy Stack LEMP dziala poprawnie!</h1>";
echo "<p>Wersja PHP: " . phpversion() . "</p>";

$secret_user_path = '/run/secrets/db_user';
$secret_pass_path = '/run/secrets/db_password';
$secret_db_path   = '/run/secrets/db_name';

$user = file_exists($secret_user_path) ? trim(file_get_contents($secret_user_path)) : null;
$pass = file_exists($secret_pass_path) ? trim(file_get_contents($secret_pass_path)) : null;
$db   = file_exists($secret_db_path)   ? trim(file_get_contents($secret_db_path))   : null;
$host = 'mysql';

if ($user && $pass && $db) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        echo "<p style='color:green; font-weight:bold;'>Sukces: Pobrano poswiadczenia z Docker Secrets i polaczono z baza danych MySQL przez siec backend!</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red; font-weight:bold;'>Blad polaczenia PDO: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color:orange; font-weight:bold;'>Blad: Brak dostepu do zamontowanych plikow sekretow.</p>";
}
?>