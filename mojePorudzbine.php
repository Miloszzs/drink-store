<?php
include 'session_checker.php';
include 'conn.php';

$userId = $_SESSION['userId'];

$perPage = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $perPage;

$orderBy = "ORDER BY p.porudzbineId DESC"; 
if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'date_asc':
            $orderBy = "ORDER BY p.created_at ASC";
            break;
        case 'date_desc':
            $orderBy = "ORDER BY p.created_at DESC";
            break;
        case 'price_asc':
            $orderBy = "ORDER BY p.ukupnaCena ASC";
            break;
        case 'price_desc':
            $orderBy = "ORDER BY p.ukupnaCena DESC";
            break;
        case 'name_asc':
            $orderBy = "ORDER BY proizvodi ASC";
            break;
        case 'name_desc':
            $orderBy = "ORDER BY proizvodi DESC";
            break;
    }
}

// --- GLAVNI UPIT SA LIMIT/OFFSET ---
$sql = "SELECT 
            p.porudzbineId,
            p.ukupnaCena,
            p.created_at,
            GROUP_CONCAT(CONCAT(pr.naziv, ' (', s.kolicina, 'x)') SEPARATOR ', ') AS proizvodi
        FROM porudzbine p
        INNER JOIN stavka s ON p.porudzbineId = s.porudzbinaId
        INNER JOIN proizvod pr ON s.proizvodId = pr.proizvodId
        WHERE p.userId = :userId
        GROUP BY p.porudzbineId, p.ukupnaCena
        $orderBy
        LIMIT :perpage OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->bindParam(':perpage', $perPage, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$porudzbine = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- UKUPAN BROJ PORUDŽBINA (za tog korisnika) ---
$countSql = "SELECT COUNT(*) FROM porudzbine WHERE userId = :userId";
$countStmt = $pdo->prepare($countSql);
$countStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$countStmt->execute();
$totalOrders = $countStmt->fetchColumn();

$totalPages = ceil($totalOrders / $perPage);
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Moje porudžbine</title>
    <link rel="stylesheet" href="korisnikStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <style>

.page-header {
    display: flex;
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 30px;
    flex-wrap: wrap; 
    gap: 20px;
}

.pagination {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}

.pagination a {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #444;
    text-decoration: none;
    color: #e8e8e8;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    transition: all 0.3s ease;
}

.pagination a:hover {
    border-color: #d4af37;
    background-color: #252525;
}

.pagination .active-page {
    background-color: #d4af37;
    color: #000;
    border-color: #d4af37;
}

.pagination .dots {
    padding: 8px 0;
    color: #888;
}


.sort-form {
    margin: 20px 0 30px 0;
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.03); 
    border: 1px solid rgba(212, 175, 55, 0.1); 
    border-radius: 12px;
    box-sizing: border-box;
    display: flex;
    margin: 0;
    justify-content: flex-end;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    width: auto;
}

.sort-form label {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 14px;
    color: #d4af37; 
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.sort-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    
    background-color: #1a1a1a; 
    color: #e8e8e8; 
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    padding: 10px 40px 10px 15px; 
    border: 1px solid #444;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 250px;

    background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23d4af37%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
    background-repeat: no-repeat;
    background-position: right 15px top 50%;
    background-size: 10px auto;
}

.sort-select:hover {
    border-color: #d4af37; 
    background-color: #252525;
}

.sort-select:focus {
    outline: none;
    border-color: #d4af37;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2); 
}

.sort-select option {
    background-color: #1a1a1a;
    color: #e8e8e8;
    padding: 10px;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Moje porudžbine</h1>
            <div class="user-actions">
                <div class="cart-info">
                    <a href="korisnik.php" class="cart-link">Dostupni proizvodi</a>
                    <a href="korpa.php" class="cart-link">Moja korpa</a>
                </div>
                <a href="logOut.php" class="logout-btn">Log out</a>
            </div>
        </div>
        <br>
        <?php if (empty($porudzbine)) { ?>
            <p>Još uvek nemaš nijednu porudžbinu.</p>
        <?php } else { ?>

            <form method="GET" class="sort-form">
                <label for="sort">Sortiraj po:</label>
                <select name="sort" id="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="">-- bez sortiranja (podrazumevano) --</option>
                    <option value="date_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'date_desc') echo 'selected'; ?>>
                        Datumu (najnovije prvo)
                    </option>
                    <option value="date_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'date_asc') echo 'selected'; ?>>
                        Datumu (najstarije prvo)
                    </option>
                    <option value="price_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'price_desc') echo 'selected'; ?>>
                        Ukupnoj ceni (najveća prvo)
                    </option>
                    <option value="price_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'price_asc') echo 'selected'; ?>>
                        Ukupnoj ceni (najmanja prvo)
                    </option>
                    <option value="name_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'name_asc') echo 'selected'; ?>>
                        Nazivu proizvoda (A–Z)
                    </option>
                    <option value="name_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'name_desc') echo 'selected'; ?>>
                        Nazivu proizvoda (Z–A)
                    </option>
                </select>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>ID porudžbine</th>
                        <th>Proizvodi (naziv i količina)</th>
                        <th>Ukupna cena (RSD)</th>
                        <th>Datum kupovine</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($porudzbine as $red) { ?>
                        <tr>
                            <td data-label="ID porudžbine">
                                <?php echo $red['porudzbineId']; ?>
                            </td>
                            <td data-label="Proizvodi">
                                <?php echo htmlspecialchars($red['proizvodi']); ?>
                            </td>
                            <td data-label="Ukupna cena">
                                <?php echo $red['ukupnaCena']; ?>
                            </td>
                            <td data-label="Datum">
                                <?php echo $red['created_at']; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
                        </table>

            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page-1 ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>">&laquo; Prethodna</a>
                <?php endif; ?>

                <?php
                $range = 5;
                $start = max(1, $page - $range);
                $end = min($totalPages, $page + $range);

                if ($start > 1) {
                    echo '<a href="?page=1&sort=' . (isset($_GET['sort']) ? $_GET['sort'] : '') . '">1</a>';
                    if ($start > 2) echo '<span class="dots">...</span>';
                }

                for ($i = $start; $i <= $end; $i++):
                ?>
                    <a href="?page=<?php echo $i ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>" 
                       class="<?php echo $i == $page ? 'active-page' : ''; ?>">
                        <?php echo $i ?>
                    </a>
                <?php endfor;

                if ($end < $totalPages) {
                    if ($end < $totalPages - 1) echo '<span class="dots">...</span>';
                    echo '<a href="?page=' . $totalPages . '&sort=' . (isset($_GET['sort']) ? $_GET['sort'] : '') . '">' . $totalPages . '</a>';
                }

                if ($page < $totalPages):
                ?>
                    <a href="?page=<?php echo $page+1 ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>">Sledeća &raquo;</a>
                <?php endif; ?>
            </div>
        <?php } ?>
    </div>
</body>
</html>