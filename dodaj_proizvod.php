<?php include 'session_checker.php'; ?>
<?php include 'conn.php'; ?>
<?php

$sql = $pdo->prepare("SELECT * FROM tip");
$sql->execute();
$tipovi = $sql->fetchAll(PDO::FETCH_ASSOC);

$sql = $pdo->prepare("SELECT * FROM vrsta");
$sql->execute();
$vrste = $sql->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dodajStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <title>Dodavanje proizvoda</title>
</head>
<body>
    <div class="form-container">
    <h1>Dodaj novi proizvod</h1>
    <form action="ins_proizvod.php" method="POST">
        <div>
            <label for="naziv">Naziv</label>
            <input id="naziv" type="text" name="naziv">
        </div>
        <div>
            <label for="tip">Tip</label>
            <select name="tip" id="tip">
                <?php foreach ($tipovi as $key) { ?>
                    <option value="<?php echo $key['tipId'] ?>"><?php echo $key['tip'] ?> </option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="vrsta">Vrsta</label>
            <select name="vrsta" id="vrsta">
                <?php foreach ($vrste as $key) { ?>
                    <option value="<?php echo $key['vrstaId'] ?>"><?php echo $key['vrsta'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="cena">Cena</label>
            <input id="cena" type="text" name="cena">
        </div>
        <div>
            <input type="submit" value="Sacuvaj">
        </div>
    </form>
    </div>
</body>
</html>
