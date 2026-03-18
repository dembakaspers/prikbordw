<?php

require_once __DIR__ . '/../config/conn.php';

$action = $_POST['action'];

if($action == "edit")
{
    //Haal variabelen op, doe inputvalidatie
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    if($title == "")
    {
        die("Vul een titel in");
    }

    //1. Haal de verbinding erbij
  

    //2. Schrijf query met placeholders
    $query = "UPDATE berichten SET title = ?, content = ? WHERE id = ?";
    
    //3. Zet query om naar statement
    $statement = $conn->prepare($query);

    //4. Voer statement uit, geef nu waarden mee voor de placeholders
    $statement->execute([$title, $content, $id]);

    //5. Niet van toepassing bij een UPDATE-query

    //Stuur gebruiker terug naar lijst met berichten (index.php in hoofdmap)
    header("Location: /index.php");
    exit;
}


//.... hier komt de delete-code

if($action == "delete")
{
    //Haal variabelen op
    $id = $_POST['id'];

    //1. Haal de verbinding erbij
    // (al gedaan bovenaan)

    //2. Schrijf query met placeholders
    $query = "DELETE FROM berichten WHERE id = ?";
    
    //3. Zet query om naar statement
    $statement = $conn->prepare($query);

    //4. Voer statement uit
    $statement->execute([$id]);

    //5. Niet van toepassing

    //Stuur gebruiker terug
    header("Location: /index.php");
    exit;
}

