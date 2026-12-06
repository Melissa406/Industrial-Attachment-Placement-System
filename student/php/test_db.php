
<?php

require_once __DIR__ . '/db.php';

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM institutions");
    $count = $stmt->fetchColumn();

    echo "<h2>Database connection successful!</h2>";
    echo "<p>Institutions found: " . htmlspecialchars((string)$count) . "</p>";

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Database query failed.";
}
