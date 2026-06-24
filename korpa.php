<?php include 'session_checker.php' ?>
<?php include 'conn.php' ?>

<?php
$userId = $_SESSION['userId'];
$sql = "SELECT korpa.korpaId,
               korpa.kolicina,
               proizvod.naziv,
               proizvod.proizvodId,
               proizvod.cena,
               tip.tip,
               vrsta.vrsta 
        FROM korpa
        INNER JOIN proizvod on korpa.proizvodId = proizvod.proizvodId
        LEFT JOIN tip on proizvod.tipId = tip.tipId
        LEFT JOIN vrsta on proizvod.vrstaId = vrsta.vrstaId
        WHERE userId = :userId";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':userId', $userId);
$stmt->execute();
$result = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="korpaStyle.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <title>Korpa</title>
</head>

<body>
    

    <div class="container">
        <a href="korisnik.php" class="back-link">Nazad na proizvode</a>
    <h1 class="section-title">Moja korpa</h1>
    
    <table>
            <thead>
                    <tr>
                        <th>Naziv</th>
                        <th>Tip</th>
                        <th>Vrsta</th>
                        <th>Kolicina</th>
                        <th>Cena/komad</th>
                        <th>Racun</th>
                        <th colspan="2">Akcije</th> 
                    </tr>
                </thead>
                <tbody>
    
                        <?php
                        $suma = 0;
                        foreach ($result as $stavka) { ?>
                            <?php $racun = $stavka['kolicina'] * $stavka['cena'] ?>
                            <?php $suma += $racun ?>
                        
                        
                        <tr>
                            <td data-label="Naziv"><?php echo $stavka['naziv'] ?></td>
                            <td data-label="Tip"><?php echo $stavka['tip'] ?></td>
                            <td data-label="Vrsta"><?php echo $stavka['vrsta'] ?></td>
                            <td data-label="Količina">
                        
                                <form action="upd_korpa.php" method="POST">
                                    <input type="text" hidden name="korpaId" value="<?php echo $stavka['korpaId'] ?>">
                                    <input type="number" name="kolicina" value="<?php echo $stavka['kolicina'] ?>" min="1">
                                    <input type="submit" value="Izmeni">
                                </form> 
                            </td>

                            <td data-label="Cena/komad"><?php echo $stavka['cena'] ?> rsd</td>
                            <td data-label="Račun"><?php echo $racun ?> rsd</td>
                            <td data-label="Obriši">
                                <a href="obrisi_iz_korpe.php?id=<?php echo $stavka['korpaId'] ?>" class="delete-btn">Obrisi</a>
                            </td>
                            </tr>
                        <?php } ?>

                            
                        <form id="racunForma" action="ins_racun.php" method="POST">
                        <tr class="total-row">
                            <input type="hidden" name="user" value=<?php echo $userId ?>>
                            <td colspan="5">Ukupno:</td>                             
                            <td data-label="Ukupan račun"><input type="hidden" name="racun" value=<?php echo $suma ?>><?php echo $suma ?> rsd</td>
                            
                            <?php foreach($result as $i => $stavka): ?>
                            <?php if(!empty($stavka['proizvodId']) && $stavka['proizvodId'] > 0): ?>
                                <input type="hidden" name="stavke[<?php echo $i ?>][proizvodId]" value="<?php echo $stavka['proizvodId'] ?>">
                                <input type="hidden" name="stavke[<?php echo $i ?>][kolicina]" value="<?php echo $stavka['kolicina'] ?>">
                            <?php endif; ?>   
                            <?php endforeach; ?>
                            <td data-label="Kupi"><input type="submit" value="Kupi"></td>
                            <td colspan="2"></td> 
                        </tr>
                        </form>
                        

                </tbody>
            </table>
        </div>
        

</body>
</html>