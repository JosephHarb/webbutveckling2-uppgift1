<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sökmotor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Sök efter ord i en mening</h1>
<?php include "meny.php"; ?>
    <p>Här kan du mata in flera ord (separerade med mellanslag) samt ett sökord. Sidan kommer att visa på vilka positioner sökordet förekommer och hur många gånger det hittades.</p>

<form action="sida3.php" method="post">
<label>Skriv</label>
<input type="text" name="text">
<label>Sökord</label>
<input type="text" name="sökord">
<input type="submit" name="Knapp">
</form>    
<div class="content">
<?php 
$text= isset($_POST["text"]) ? $_POST["text"] : " "; //tar //tar textinput värde och stoppar in i variabel
$sökord = isset($_POST["sökord"]) ? $_POST["sökord"] : " "; //tar sökordinput värde och stoppar in i variabel
$counter = 0; //räknare för antal gånger ordet är samma som sökordet
$texten = explode(" ", $text); // separerar ord från texten till en array
print_r($texten); "<br>";
    foreach($texten as $key => $ord) { //går igenom varje värde i arrayen 
        if ($ord === $sökord) { //om värdet matchar berättas platsen ordet hittades och räknare uppdateras för hur många gånger
        echo "<br> sökordet hittades på plats: " . $key . "<br>";
        $counter ++;}
}
echo "ordet {$sökord} hittades {$counter} gånger"; //visar hur många gånger sökordet hittades 
include "footer.php";
?>
</div>
</body>
</html>
