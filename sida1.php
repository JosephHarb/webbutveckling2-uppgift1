<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Namn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Välkommen till PHP</h1>

<?php include "meny.php"; ?>

    <p>Den här sidan är en enkel introduktion till att använda PHP</p>

<!--här används ett formulär för att ta emot information-->
<form action="sida1.php" method="post">
    <label>Namn</label>
    <input type="text" name="namn">
    <input type="submit" name="order">
</form>
<div class="content">
<?php

//här kollas det ifall namn angetts, ifall inget namn angetss sår det null
$namn = isset($_POST["namn"]) ? $_POST["namn"] : null;
if(isset($namn)){
echo "Denna text är genererad med utskriftskommandot i PHP" . "<br>";
echo "Hej {$namn} " . "<br>";
echo "Baklänges: " . strrev($namn) . "<br>"; //vänder om på en
echo "Gemener: " . strtolower($namn) . "<br>";//gör en string till lowercase
echo "Versaler: " . strtoupper($namn) . "<br>"; //tar alla bokstäver och gör det stora
echo "Antal tecken: " . strlen($namn) . "<br>"; //hämtar antal tecken i string
}
else {
echo "Skriv in ditt namn";}
include "footer.php";

?> 
</div>
</body>
</html>
