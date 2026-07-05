<?php
require_once 'db_config.php';

// INPUT VALIDATION
$keyword = $_GET['keyword'] ?? '';
$keyword = trim($keyword);
if(!preg_match("/^[a-zA-Z0-9s]+$/", $keyword)) {
    die("Invalid input");
}

// PREVENTING SQL INJECTION
// using prepared statement
$sql = "SELECT id, name, illness_history FROM patient_records WHERE name LIKE ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$keyword%"]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($results) {
    foreach ($results as $row) {
        // PREVENT REFLECTED XSS / OUTPUT ENCODING 
        // using htmlspecialchars()
        echo "<div>Result found for keyword: " . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Patient: " . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . " | History: " . htmlspecialchars($row['illness_history'], ENT_QUOTES, 'UTF-8') . "</div><hr>";
    }
} else {
    echo "No records found for: " . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
}
