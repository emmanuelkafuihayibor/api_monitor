<?php

require_once(__DIR__.'/../src/Services/DatabaseService.php');

$database = new DatabaseService();
$pdo = $database->pdo();

// Get all PHP seeder files
$files = glob('seeders/*.php');
sort($files);

if (empty($files)) {
    echo "No seeder files found.\n";
    exit;
}

try {
    $pdo->beginTransaction();

    foreach ($files as $file) {

        $seederName = basename($file);

        echo "Running: {$seederName}\n";

        // Load SQL queries from seeder
        $queries = require $file;

        // Execute queries
        foreach ($queries as $query) {
            $pdo->exec($query);
        }

        echo "Seeded: {$seederName}\n";
    }

    $pdo->commit();

    echo "All seeders completed successfully.\n";

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Seeding failed.\n";
    echo $e->getMessage() . "\n";

    exit(1);
}
