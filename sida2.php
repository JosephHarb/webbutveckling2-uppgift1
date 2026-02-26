<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bondgårdsdjur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Formulär för bondgårdsdjur</h1>
<?php include "meny.php"; ?>
    <p>På denna sida kan du mata in tre olika djur som man kan hitta på en bondgård. När du klickar på knappen bearbetas dessa med PHP och array-funktioner.</p>
<!--formulär för att mata in olika djur-->
<form action="sida2.php" method="post">
<label>Djur 1</label>
<input type="text" name="djur1">
<label>Djur 2</label>
<input type="text" name="djur2">
<label>Djur 3</label>
<input type="text" name="djur3">
<input type="submit" name="Submit">
</form> 
   <div class="content">
<?php //här kollar vi om olika inputs fyllts i annars fyller vi de med " "
$djur1= isset($_POST["djur1"]) ? $_POST["djur1"] : " ";
$djur2= isset($_POST["djur2"]) ? $_POST["djur2"] : " ";
$djur3= isset($_POST["djur3"]) ? $_POST["djur3"] : " ";
$farmAnimals = array($djur1,$djur2,$djur3);
// om input är tomm skickar vi begärna om påfyllning 
if(empty($djur1)){
    echo "djur1 saknas";}
elseif(empty($djur2)){
    echo "djur2 saknas";}
elseif(empty($djur3)){
        echo "djur3 saknas";}
else{
print_r($farmAnimals); //om alla tre djurinputs är ifyllda skickas en array med alla värden

$farmAnimals[2] = "struts";//här byter sista arraykeyn till strusts
array_push($farmAnimals, "alpacka");//här pushas alpacka till sista platsen 
array_shift($farmAnimals);//här tas det första elementen bort alltså djur1 värde
print_r($farmAnimals); //sedan skickas det ut igen-

}
include "footer.php";

?>
</div>
</body>
</html>
