<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Beräkna omkrets och area av en rektangel</h1>
<?php include "meny.php"; ?>
    <p>Fyll i längd och bredd för att beräkna omkrets och area av en rektangel.</p>

<form action="sida4.php" method="post">
<label>Length</label>
<input type="number" name="Length">
<label>Width</label>
<input type="number" name="Width">
<input type="submit" name="Beräkna" value="Beräkna">
</form>    
<div class="content">
<?php //här tog jag formeln för att beräkna area och satte dess två inputs, 
// när funktionen kallas tas dessa värden och multipliceras med varandra för att sedan printa ut resultatet
function calculateArea($length,$width){
$area = ($length * $width);
echo "Area equals {$area}";
}
//jag gjorde samma men för omkrets här.
function calculateCircumferance($length,$width){
$circumference = (2*$length + 2*$width);
echo "cicumference equals {$circumference} <br> ";
//här kallar jag calculate area eftersom jag vill ha med det resultatet när omkrets beräknas
calculateArea($length,$width);
}
$submit = isset($_POST["Beräkna"]) ? $_POST["Beräkna"] : null;
$length = isset($_POST["Length"]) ? $_POST["Length"] : null;
$width = isset($_POST["Width"]) ? $_POST["Width"] : null;

if(isset($submit)){ //om submit är intryckt kommer calculateCircumference att kallas
calculateCircumferance($length,$width);
}
include "footer.php";
?>
</div>

</body>
</html>

