<?php
  require_once(__DIR__.'/../src/Services/DatabaseService.php');
   $database = new DatabaseService();
   $pdo = $database->pdo();

$pdo->exec(" CREATE TABLE IF NOT EXISTS migrations ( id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, migration VARCHAR(255) NOT NULL UNIQUE, executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ); ");
$files = glob('migrations/*.php');
sort($files);
foreach ($files as $file) {
    $migrationName = basename($file);
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM migrations WHERE migration = ?');
    $stmt->execute([$migrationName]);
    if ($stmt->fetchColumn() > 0) {
        echo "Already executed: {$migrationName}\n";
        continue;
    }
    $migration = require $file;
    try {
        $pdo->beginTransaction();
        $pdo->exec($migration['up']);
        $stmt = $pdo->prepare('INSERT INTO migrations (migration) VALUES (?)');
        $stmt->execute([$migrationName]);
        $pdo->commit();
        echo "Migrated: {$migrationName}\n";
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "Migration failed: {$migrationName}\n";
        echo $e->getMessage() . "\n";
        exit(1);
    }
}
echo "All migrations completed.\n";
