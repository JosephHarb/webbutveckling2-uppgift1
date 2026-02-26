<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Information om servern och användaren</h1>
<?php include "meny.php"; ?> <!--inkludering av meny-->
    <p>Här visas information som samlas in med hjälp av PHP:s servervariabel.</p>

    <div class="content"> <!-- Det här är ser till så att all information sätts i en box-->
<?php
echo "Server name: " . $_SERVER['SERVER_NAME'] . "<br>"; //Namn på server// 
echo "IP Adress: " . $_SERVER['REMOTE_ADDR'] . "<br>"; //IP adressen
echo "Filename: " . $_SERVER['SCRIPT_FILENAME'] . "<br>"; //fildirectory
echo "Filename: " . $_SERVER['SERVER_PORT'] . "<br>"; //vilket port 
echo "Filename: " . $_SERVER['REQUEST_METHOD'] . "<br>"; //vilken metod som nyttjades för att hämta
include "footer.php";
?> 
</div>
</body>
</html>
