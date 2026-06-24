<?php
include 'session_checker.php';
include 'conn.php';

$yearFilter = isset($_GET['year']) && $_GET['year'] !== '' ? (int)$_GET['year'] : null;

// GODIŠNJA STATISTIKA
if ($yearFilter) {
    $sqlGodine = "SELECT 
                    YEAR(created_at) AS godina,
                    COUNT(*) AS broj_porudzbina,
                    SUM(ukupnaCena) AS ukupna_zarada
                  FROM porudzbine
                  WHERE YEAR(created_at) = :godina
                  GROUP BY godina
                  ORDER BY godina DESC";
    $stmt = $pdo->prepare($sqlGodine);
    $stmt->bindParam(':godina', $yearFilter, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $sqlGodine = "SELECT 
                    YEAR(created_at) AS godina,
                    COUNT(*) AS broj_porudzbina,
                    SUM(ukupnaCena) AS ukupna_zarada
                  FROM porudzbine
                  GROUP BY godina
                  ORDER BY godina DESC";
    $stmt = $pdo->query($sqlGodine);
}
$statGodine = $stmt->fetchAll(PDO::FETCH_ASSOC);

// MESEČNA STATISTIKA (samo ako je izabrana godina)
$statMeseci = [];
if ($yearFilter) {
    $sqlMeseci = "SELECT 
                    YEAR(created_at) AS godina,
                    MONTH(created_at) AS mesec,
                    COUNT(*) AS broj_porudzbina,
                    SUM(ukupnaCena) AS ukupna_zarada
                  FROM porudzbine
                  WHERE YEAR(created_at) = :godina
                  GROUP BY godina, mesec
                  ORDER BY godina DESC, mesec DESC";
    $stmtMeseci = $pdo->prepare($sqlMeseci);
    $stmtMeseci->bindParam(':godina', $yearFilter, PDO::PARAM_INT);
    $stmtMeseci->execute();
    $statMeseci = $stmtMeseci->fetchAll(PDO::FETCH_ASSOC);
}

$data = [
    "godine" => $statGodine
];
if ($yearFilter) {
    $data['meseci'] = $statMeseci;
}

$filename = $yearFilter ? "statistika_{$yearFilter}.json" : "statistika.json";
header('Content-Type: application/json');
header("Content-Disposition: attachment; filename=\"{$filename}\"");

echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
exit;
?>