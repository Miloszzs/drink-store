<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>
<?php

$userId = $_SESSION['userId'];

$sql = "SELECT proizvod.naziv, proizvod.cena, proizvod.proizvodId,
                tip.tip,
                vrsta.vrsta
        FROM proizvod
        LEFT JOIN tip on proizvod.tipId = tip.tipId
        LEFT JOIN vrsta on proizvod.vrstaId = vrsta.vrstaId";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll();

$sql = "SELECT proizvodId
FROM korpa
WHERE userId = :userId";
$stmt = $pdo->prepare($sql);
$stmt->bindParam('userId', $userId);
$stmt->execute();
$mojaKorpa = $stmt->fetchAll();

$brStavki = count( $mojaKorpa );

$por = "";
if(isset($_GET['msg'])){
    if($_GET['msg'] == 'uspesno'){
        $por = "Proizvod je dodat u korpu";
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="korisnikStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <title>Korisnik</title>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Dostupni proizvodi</h1>
            <div class="user-actions">
                <div class="cart-info">
                    <a href="mojePorudzbine.php" class="cart-link">Moje porudzbine</a>
                    <a href="korpa.php" class="cart-link">Moja korpa</a>
                    <span class="cart-count"><?php echo $brStavki; ?></span>
            </div>
        <a href="logOut.php" class="logout-btn">Log out</a>
        </div>
    </div>

    <?php if(!empty($por)){ ?>
        <p class="message"><?php echo $por; ?></p>
    <?php } ?>

    <table>
    <thead>
        <tr>
            <th>Naziv</th>
            <th>Tip</th>
            <th>Vrsta</th>
            <th>Cena/komad</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($result as $proizvod) { ?>
            <?php 
            $uKorpi = 0; 
            foreach($mojaKorpa as $stavka) {
                if ($proizvod['proizvodId'] == $stavka["proizvodId"]) {
                    $uKorpi = 1;
                    break;
                }
            }
            ?>
            <tr>
                <td data-label="Naziv"><?php echo $proizvod['naziv']; ?></td>
                <td data-label="Tip"><?php echo $proizvod['tip']; ?></td>
                <td data-label="Vrsta"><?php echo $proizvod['vrsta']; ?></td>
                <td data-label="Cena/komad"><?php echo $proizvod['cena']; ?></td>
                <td data-label="Akcija">
                    <?php if ($uKorpi == 0) { ?>
                        <form action="ins_korpa.php" method="post">
                            <input type="text" hidden name="userId" value="<?php echo $userId; ?>">
                            <input type="text" hidden name="proizvodId" value="<?php echo $proizvod['proizvodId']; ?>">
                            <input type="number" name="kolicina" value="1" min="1">
                            <input type="submit" value="Dodaj">
                        </form>
                    <?php } else { ?>
                        <span>Već u korpi</span>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
            </div>
</body>

</html>