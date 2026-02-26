<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST & GET</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>POST & GET</h1>
<?php include "meny.php"; ?>
<div class="content">
<?php 
$namn = isset($_GET["namn"]) ? $_GET["namn"] : null; //Här skapar vi en variabel som sparar inputen på GET formuläret, ifall inget skrivs är den null
$telefonNummer = isset($_GET["number"]) ? $_GET["number"] : null;//Här skapar vi en variabel som sparar inputen på GET formuläret, ifall inget skrivs är den null

$namnP = isset($_POST["namnP"]) ? $_POST["namnP"] : null;//Här skapar vi en variabel som sparar inputen på POST formuläret, ifall inget skrivs är den null
$telefonNummerP = isset($_POST["numberP"]) ? $_POST["numberP"] : null;//Här skapar vi en variabel som sparar inputen på POST formuläret, ifall inget skrivs är den null

if((isset($namn) && !empty($namn)) || (isset($telefonNummer) && !empty($telefonNummer))){ //ifall namnet eller telefonnummer skrivs in i GET formuläret och skickas så skickas det med GET
echo " Det här har skickats med Get: {$namn} {$telefonNummer}";
}
elseif((isset($namnP) && !empty($namnP)) || (isset($telefonNummerP) && !empty($telefonNummerP))){//ifall namnet eller telefonnummer skrivs in i POST formuläret och skickas så skickas det med POST
echo "Det här har skickats med Post: {$namnP} {$telefonNummerP}";
}
else {//annars kommer denna utskriften upp
    echo "Väntar på att ta emot....";
}
include "footer.php";
?>
</div>
</body>
</html>