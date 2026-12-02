
<?php

require dirname(__DIR__) . '/vendor/autoload.php';

$appEnv = $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? getenv('APP_ENV');
$dbConnection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');
$dbDatabase = $_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE');

if (
    $appEnv !== 'testing' ||
    $dbConnection !== 'pgsql' ||
    $dbDatabase !== 'residence_pro_test'
) {
    fwrite(
        STDERR,
        "\nERREUR DE SECURITE : les tests sont autorises uniquement sur residence_pro_test.\n"
    );

    exit(1);
}
