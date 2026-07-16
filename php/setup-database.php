<?php
/**
 * Alma Interiors - Database Setup Script
 * Usage: php php/setup-database.php [mysql_root_password]
 */

$projectRoot = dirname(__DIR__);
$password = $argv[1] ?? '';

require_once __DIR__ . '/config.php';

if ($password === '' && defined('DB_PASS') && DB_PASS !== '') {
    $password = DB_PASS;
}

function println(string $message): void
{
    echo $message . PHP_EOL;
}

function runSqlFile(PDO $pdo, string $path): void
{
    if (!is_file($path)) {
        throw new RuntimeException('SQL file not found: ' . $path);
    }

    $sql = file_get_contents($path);
    $sql = preg_replace('/^--.*$/m', '', $sql);
    $sql = preg_replace('/^USE\s+[^;]+;/mi', '', $sql);

    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        if ($statement !== '') {
            $pdo->exec($statement);
        }
    }
}

println('Alma Interiors — Database Setup');
println('==============================');

try {
    $serverDsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
    $pdo = new PDO($serverDsn, DB_USER, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    println('Connected to MySQL server.');

    $pdo->exec(
        'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $pdo->exec('USE `' . DB_NAME . '`');

    println('Database `' . DB_NAME . '` is ready.');

    runSqlFile($pdo, $projectRoot . '/sql/database.sql');
    println('Tables created.');

    $curtainCount = (int) $pdo->query('SELECT COUNT(*) FROM curtain_samples')->fetchColumn();
    if ($curtainCount === 0) {
        runSqlFile($pdo, $projectRoot . '/sql/seed-curtains.sql');
        println('Curtain samples seeded.');
    } else {
        println('Curtain samples already exist (' . $curtainCount . ' rows).');
    }

    runSqlFile($pdo, $projectRoot . '/sql/seed-stats.sql');
    println('Site statistics seeded.');

    if ($password !== '') {
        $pdo->exec("CREATE USER IF NOT EXISTS 'alma_user'@'localhost' IDENTIFIED BY 'alma_pass123'");
        $pdo->exec('GRANT ALL PRIVILEGES ON `' . DB_NAME . '`.* TO \'alma_user\'@\'localhost\'');
        $pdo->exec('FLUSH PRIVILEGES');
        println('Created app user: alma_user / alma_pass123');
        println('Update php/config.php to use DB_USER=alma_user and DB_PASS=alma_pass123 if desired.');
    }

    println('');
    println('Setup complete. The website is now connected to MySQL.');
    println('Restart your PHP server and open http://localhost:8000/gallery.php');
} catch (Throwable $e) {
    println('');
    println('Setup failed: ' . $e->getMessage());
    println('');
    println('Run this command with your MySQL root password:');
    println('  php php/setup-database.php YOUR_MYSQL_PASSWORD');
    exit(1);
}
