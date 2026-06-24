<?php
include 'session_checker.php';
include 'conn.php';

$user = $_SESSION['imePrezime'];
$userId = $_SESSION['userId'];

// ---------------- KORISNICI ----------------
$sql = "SELECT * FROM user WHERE userId != :userId AND ulogaId = 2 ORDER BY userId DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userId', $userId);
$stmt->execute();
$rezultat = $stmt->fetchAll();

// ---------------- PROIZVODI ----------------
$sql = "SELECT proizvod.naziv, proizvod.cena, proizvod.proizvodId,
               tip.tip,
               vrsta.vrsta
        FROM proizvod
        LEFT JOIN tip on proizvod.tipId = tip.tipId
        LEFT JOIN vrsta on proizvod.vrstaId = vrsta.vrstaId";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll();

// ---------------- PORUDZBINE: PAGINACIJA + SORT ----------------
$perPage = 10; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

$orderBy = "ORDER BY p.porudzbineId DESC"; 
if (isset($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'date_asc': $orderBy = "ORDER BY p.created_at ASC"; break;
        case 'date_desc': $orderBy = "ORDER BY p.created_at DESC"; break;
        case 'price_asc': $orderBy = "ORDER BY p.ukupnaCena ASC"; break;
        case 'price_desc': $orderBy = "ORDER BY p.ukupnaCena DESC"; break;
        case 'name_asc': $orderBy = "ORDER BY proizvodi ASC"; break;
        case 'name_desc': $orderBy = "ORDER BY proizvodi DESC"; break;
    }
}

$sql = "SELECT 
            p.porudzbineId,
            p.ukupnaCena,
            p.created_at,
            p.userId,
            GROUP_CONCAT(CONCAT(pr.naziv, ' (', s.kolicina, 'x)') SEPARATOR ', ') AS proizvodi
        FROM porudzbine p
        INNER JOIN stavka s ON p.porudzbineId = s.porudzbinaId
        INNER JOIN proizvod pr ON s.proizvodId = pr.proizvodId
        GROUP BY p.porudzbineId, p.ukupnaCena
        $orderBy
        LIMIT :perpage OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":perpage", $perPage, PDO::PARAM_INT);
$stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$porudzbine = $stmt->fetchAll(PDO::FETCH_ASSOC);

$countSql = "SELECT COUNT(*) FROM porudzbine";
$totalOrders = $pdo->query($countSql)->fetchColumn();
$totalPages = ceil($totalOrders / $perPage);

// ---------------- STATISTIKA PO MESECIMA ----------------
$yearFilter = isset($_GET['year']) && $_GET['year'] !== '' ? (int)$_GET['year'] : null;

$yearSql = "SELECT DISTINCT YEAR(created_at) AS godina FROM porudzbine ORDER BY godina ASC";
$yearStmt = $pdo->query($yearSql);
$godine = $yearStmt->fetchAll(PDO::FETCH_COLUMN);

if ($yearFilter) {
    $statSql = "SELECT 
                    YEAR(created_at) AS godina,
                    MONTH(created_at) AS mesec,
                    COUNT(*) AS broj_porudzbina,
                    SUM(ukupnaCena) AS ukupna_zarada
                FROM porudzbine
                WHERE YEAR(created_at) = :godina
                GROUP BY godina, mesec
                ORDER BY godina ASC, mesec ASC";
    $statStmt = $pdo->prepare($statSql);
    $statStmt->bindParam(':godina', $yearFilter, PDO::PARAM_INT);
    $statStmt->execute();
} else {
    $statSql = "SELECT 
                    YEAR(created_at) AS godina,
                    MONTH(created_at) AS mesec,
                    COUNT(*) AS broj_porudzbina,
                    SUM(ukupnaCena) AS ukupna_zarada
                FROM porudzbine
                GROUP BY godina, mesec
                ORDER BY godina ASC, mesec ASC";
    $statStmt = $pdo->query($statSql);
}

$statMeseci = $statStmt->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT 
            YEAR(created_at) AS godina,
            COUNT(*) AS broj_porudzbina,
            SUM(ukupnaCena) AS ukupna_zarada
        FROM porudzbine
        GROUP BY godina
        ORDER BY godina DESC";

$stmt = $pdo->query($sql);
$statGodine = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administrator</title>
<link rel="stylesheet" href="administratorStyle.css">
<link rel="icon" type="image/x-icon" href="favicon.ico">

<style>
.sort-form {
    margin: 20px 0 30px 0; padding: 15px 20px; background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(212, 175, 55, 0.1); border-radius: 12px; display: flex; justify-content: flex-end; align-items: center; gap: 15px;
}
.sort-select { appearance: none; background-color: #1a1a1a; color: #e8e8e8; font-size: 14px; padding: 10px 40px 10px 15px; border: 1px solid #444; border-radius: 6px; cursor: pointer; min-width: 250px; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http://www.w3.org/2000/svg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23d4af37%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 15px top 50%; background-size: 10px auto; }
.sort-select:hover { border-color: #d4af37; background-color: #252525; }
.sort-select:focus { outline: none; border-color: #d4af37; box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2); }
.sort-select option { background-color: #1a1a1a; color: #e8e8e8; padding: 10px; }
</style>
</head>

<body>
<div class="admin-wrapper">

    <aside class="sidebar">
        <div class="sidebar-header"><h2>Admin Panel</h2></div>
        <ul class="sidebar-menu">
            <li class="menu-item active" data-tab="users">Korisnici</li>
            <li class="menu-item" data-tab="products">Proizvodi</li>
            <li class="menu-item" data-tab="porudzbine">Porudzbine</li>
            <li class="menu-item" data-tab="statistika">Statistika</li>
            <li><br><br><br></li>
            <li class="menu-item" onclick="location.href='logOut.php'">Log out</li>
        </ul>
    </aside>

    <main class="content">

    <section id="users" class="tab-section active">
        <h2>Korisnici</h2>
        <div class="users-container">
            <?php foreach ($rezultat as $korisnik): ?>
                <div class="user-card">
                    <div class="user-info-card">
                        <div class="user-number"><?php echo $korisnik['userId']; ?></div>
                        <div class="user-details">
                            <div class="user-name-detail"><?php echo $korisnik['imePrezime'] ?></div>
                            <div class="user-username">@<?php echo $korisnik['username'] ?></div>
                        </div>
                        <span class="status-badge <?php echo $korisnik['isActive'] ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $korisnik['isActive'] ? 'Aktivan' : 'Neaktivan'; ?>
                        </span>
                    </div>
                    <div class="action-buttons">
                        <?php if ($korisnik['isActive']): ?>
                            <a href="aktivacija.php?status=0&userId=<?php echo $korisnik['userId'] ?>" class="btn btn-deactivate">Deaktiviraj</a>
                        <?php else: ?>
                            <a href="aktivacija.php?status=1&userId=<?php echo $korisnik['userId'] ?>" class="btn btn-activate">Aktiviraj</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="products" class="tab-section">
        <h2>Proizvodi</h2>
        <div class="add-product-container">
            <a href="dodaj_proizvod.php" class="add-btn">Dodaj proizvod</a>
        </div>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Naziv</th>
                    <th>Tip</th>
                    <th>Vrsta</th>
                    <th>Cena</th>
                    <th>Opcije</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $proizvod): ?>
                    <tr>
                        <td><?php echo $proizvod['naziv']?></td>
                        <td><?php echo $proizvod['tip']?></td>
                        <td><?php echo $proizvod['vrsta']?></td>
                        <td><?php echo $proizvod['cena']?> RSD</td>
                        <td>
                            <a href="azuriraj.php?proizvodId=<?php echo $proizvod['proizvodId'] ?>">Azuriraj</a> |
                            <a href="obrisi.php?proizvodId=<?php echo $proizvod['proizvodId'] ?>">Obrisi</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section id="porudzbine" class="tab-section">   
        <h2>Porudzbine</h2>

        <form method="GET" class="sort-form">
            <input type="hidden" name="tab" value="porudzbine">
            <label for="sort">Sortiraj po:</label>
            <select name="sort" id="sort" class="sort-select" onchange="this.form.submit()">
                <option value="">-- bez sortiranja (podrazumevano) --</option>
                <option value="date_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'date_desc') echo 'selected'; ?>>Datumu (najnovije prvo)</option>
                <option value="date_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'date_asc') echo 'selected'; ?>>Datumu (najstarije prvo)</option>
                <option value="price_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'price_desc') echo 'selected'; ?>>Ukupnoj ceni (najveća prvo)</option>
                <option value="price_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'price_asc') echo 'selected'; ?>>Ukupnoj ceni (najmanja prvo)</option>
                <option value="name_asc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'name_asc') echo 'selected'; ?>>Nazivu proizvoda (A–Z)</option>
                <option value="name_desc" <?php if (isset($_GET['sort']) && $_GET['sort'] === 'name_desc') echo 'selected'; ?>>Nazivu proizvoda (Z–A)</option>
            </select>
        </form>

        <table class="products-table">
            <thead>
                <tr>
                    <th>ID porudzbine</th>
                    <th>ID korisnika</th>
                    <th>Proizvodi (naziv i kolicina)</th>
                    <th>Ukupna cena </th>
                    <th>Datum kupovine</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($porudzbine as $proizvod): ?>
                    <tr>
                        <td><?php echo $proizvod['porudzbineId']?></td>
                        <td><?php echo $proizvod['userId']?></td>
                        <td><?php echo htmlspecialchars($proizvod['proizvodi']); ?></td>
                        <td><?php echo $proizvod['ukupnaCena']?> RSD</td>
                        <td><?php echo $proizvod['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page-1 ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>&tab=porudzbine#porudzbine">&laquo; Prethodna</a>
            <?php endif; ?>

            <?php
            $range = 5;
            $start = max(1, $page - $range);
            $end = min($totalPages, $page + $range);

            if ($start > 1) {
                echo '<a href="?page=1&sort=' . (isset($_GET['sort']) ? $_GET['sort'] : '') . '&tab=porudzbine#porudzbine">1</a>';
                if ($start > 2) echo '<span class="dots">...</span>';
            }

            for ($i = $start; $i <= $end; $i++):
            ?>
                <a href="?page=<?php echo $i ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>&tab=porudzbine#porudzbine" class="<?php echo $i==$page?'active-page':''; ?>"><?php echo $i ?></a>
            <?php endfor; ?>

            <?php
            if ($end < $totalPages) {
                if ($end < $totalPages-1) echo '<span class="dots">...</span>';
                echo '<a href="?page=' . $totalPages . '&sort=' . (isset($_GET['sort']) ? $_GET['sort'] : '') . '&tab=porudzbine#porudzbine">' . $totalPages . '</a>';
            }

            if ($page < $totalPages):
            ?>
                <a href="?page=<?php echo $page+1 ?>&sort=<?php echo isset($_GET['sort']) ? $_GET['sort'] : ''; ?>&tab=porudzbine#porudzbine">Sledeća &raquo;</a>
            <?php endif; ?>
        </div>
    </section>

    <section id="statistika" class="tab-section">
        <h2>Statistika</h2>
            <div style="margin: 20px 0;">
                <a href="export_statistika.php<?php 
                echo $yearFilter ? '?year=' . (int)$yearFilter : ''; ?>" class="add-btn">
                Izvezi JSON
                </a>
            </div>
        <form method="get" class="sort-form">
            <input type="hidden" name="tab" value="statistika">
            <label for="year">Godina:</label>
            <select name="year" id="year" class="sort-select" onchange="this.form.submit()">
              <option value="">Sve godine</option>
                <?php foreach ($godine as $g): ?>
                    <option value="<?php echo $g ?>" <?php echo ($yearFilter === (int)$g)?'selected':''; ?>><?php echo $g ?></option>
                <?php endforeach; ?>
            </select>
        </form>
             
        <div id="chart_statistika" style="width: 100%; height: 400px; margin: 20px 0;"></div>
            <?php if(empty($yearFilter)): ?>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Godina</th>
                        <th>Broj porudžbina</th>
                        <th>Ukupna zarada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($statGodine)): ?>
                        <tr><td colspan="3">Nema podataka.</td></tr>
                    <?php else: ?>
                        <?php foreach($statGodine as $red): ?>
                            <tr>
                                <td><?php echo $red['godina']; ?></td>
                                <td><?php echo $red['broj_porudzbina']; ?></td>
                                <td><?php echo $red['ukupna_zarada']; ?> RSD</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php else:  ?>
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Godina</th>
                                <th>Mesec</th>
                                <th>Broj porudžbina</th>
                                <th>Ukupna zarada </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($statMeseci)): ?>
                                <tr><td colspan="4">Nema podataka za izabrani period.</td></tr>
                            <?php else: 
                                $meseci = [1=>'Januar',2=>'Februar',3=>'Mart',4=>'April',5=>'Maj',6=>'Jun',7=>'Jul',8=>'Avgust',9=>'Septembar',10=>'Oktobar',11=>'Novembar',12=>'Decembar'];
                                foreach($statMeseci as $red):
                            ?>
                                <tr>
                                    <td><?php echo $red['godina'] ?></td>
                                    <td><?php echo $meseci[(int)$red['mesec']] ?></td>
                                    <td><?php echo $red['broj_porudzbina'] ?></td>
                                    <td><?php echo $red['ukupna_zarada'] ?> RSD</td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                    <?php endif;  ?>
                </section>

            </main>
            </div>

        <script>
            const menuItems = document.querySelectorAll(".menu-item");
            const sections = document.querySelectorAll(".tab-section");

        function activateTab(tabId){
            menuItems.forEach(i=>i.classList.remove("active"));
            sections.forEach(sec=>sec.classList.remove("active"));
            document.querySelector(`.menu-item[data-tab="${tabId}"]`)?.classList.add("active");
            document.getElementById(tabId)?.classList.add("active");
        }

        menuItems.forEach(item=>{
            item.addEventListener("click",()=>{ activateTab(item.dataset.tab); });
        });

        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get("tab");
        if(tabParam) activateTab(tabParam);
        else if(urlParams.has("page")) activateTab("porudzbine");
        </script>
        <?php

$meseciChart = [
    1 => 'Januar', 2 => 'Februar', 3 => 'Mart', 4 => 'April',
    5 => 'Maj', 6 => 'Jun', 7 => 'Jul', 8 => 'Avgust',
    9 => 'Septembar', 10 => 'Oktobar', 11 => 'Novembar', 12 => 'Decembar'
];
?>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawStatChart);

function drawStatChart() {
    var data = new google.visualization.DataTable();
    data.addColumn('string', 'Mesec');
    data.addColumn('number', 'Ukupna zarada');
    data.addColumn('number', 'Broj porudžbina');

    data.addRows([
        <?php if (!empty($statMeseci)) : ?>
            <?php foreach ($statMeseci as $red): ?>
                <?php
                    $m = (int)$red['mesec'];
                    $label = $meseciChart[$m] . ' ' . $red['godina']; // npr. "Januar 2024"
                ?>
                ['<?php echo $label; ?>', <?php echo (float)$red['ukupna_zarada']; ?>, <?php echo (int)$red['broj_porudzbina']; ?>],
            <?php endforeach; ?>
        <?php endif; ?>
    ]);

    var options = {
        title: 'Promet i broj porudžbina po mesecima<?php echo $yearFilter ? ' (' . $yearFilter . ')' : ''; ?>',
        legend: { position: 'top' },
        hAxis: {
            title: 'Mesec',
            textStyle: { fontSize: 12, slantedText: true, slantedTextAngle: 45 }
        },
        vAxes: {
            // 0 -> leva osa (zarada), 1 -> desna osa (broj porudžbina)
            0: { title: 'Ukupna zarada (RSD)' },
            1: { title: 'Broj porudžbina' }
        },
        
    };

    var chart = new google.visualization.ColumnChart(
        document.getElementById('chart_statistika')
    );
    chart.draw(data, options);
}
</script>

        </body>
</html>