<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>
<?php

$proizvodId = $_GET['proizvodId'];

$sql = "SELECT * FROM proizvod WHERE proizvodId = :proizvodId";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':proizvodId', $proizvodId);
$stmt->execute();

$proizvodZaAzuriranje = $stmt->fetch(PDO::FETCH_ASSOC);


$upit = $pdo->prepare("SELECT * FROM tip");
$upit->execute();
$tipovi = $upit->fetchAll(PDO::FETCH_ASSOC);

$upit = $pdo->prepare("SELECT * FROM vrsta");
$upit->execute();
$vrste = $upit->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="azurirajStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <title>Azuriranje</title>
</head>

<body>
    <div class="form-container">
    <h1>Azuriraj proizvod</h1>
    <form action="updt_proizvod.php" method="POST">
        <div>
            <label for="naziv">Naziv</label>
            <input type="text" name="proizvodId" hidden value="<?php echo $proizvodId ?>">
            <input id="naziv" type="text" name="naziv" value="<?php echo $proizvodZaAzuriranje['naziv'] ?>">
        </div>
        <div>
            <label for="tipId">Tip</label>
            <select name="tipId" id="tipId">
                <?php foreach ($tipovi as $row) {
                    $selected = "";
                    if ($row['tip'] == $proizvodZaAzuriranje['tip']) {
                        $selected = "selected";
                    }

                ?>
                    <option <?php echo $selected ?> value="<?php echo $row['tipId'] ?>"><?php echo $row['tip'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="vrstaId">Vrsta</label>
            <select name="vrstaId" id="vrstaId">
                <?php foreach ($vrste as $row) {
                    $selected = "";
                    if ($row['vrsta'] == $proizvodZaAzuriranje['vrsta']) {
                        $selected = "selected";
                    }
                ?>
                    <option <?php echo $selected ?> value="<?php echo $row['vrstaId'] ?>"><?php echo $row['vrsta'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="cena">Cena</label>
            <input id="cena" type="text" name="cena" value="<?php echo $proizvodZaAzuriranje['cena'] ?>">
        </div>
        <div>
            <input type="submit" value="Sacuvaj">
        </div>
    </form>
    </div>
</body>

</html>