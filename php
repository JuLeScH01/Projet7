<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    if (($_GET['pseudo'] != "") && ($_GET['age'] != "") && ($_GET['mail']!= "")&& ($_GET['espece']!="")){

        $espece = htmlspecialchars($_GET['espece']);
        $pseudo = htmlspecialchars($_GET['pseudo']);
        $age = htmlspecialchars($_GET['age']);
        $mail = htmlspecialchars($_GET['mail']);
        $data = ["pseudo" => $pseudo, "age" => $age, "mail" => $mail, "espece" => $espece];
        file_put_contents('commandes.json', json_encode($data) . "\n", FILE_APPEND);
        
        $pseudos_interdits = ["banane", "tarte", "frite", "fraise"];

        if ((!in_array($pseudo,$pseudos_interdits))&& ($age > 7)&& ($age < 100)){
            
            if ($espece == "saiyan" || $espece == "namek" || $espece == "majin" || $espece == "cyborg"){
                
                if ($espece == "saiyan"){
                    echo '<p> votre premier personnage est :<p>';

                    echo'<p> // nom du personnage<p>';

                }
                if ($espece== "majin"){
                    echo '<p> votre premier personnage est :<p>';

                    echo'<p> // nom du personnage<p>';

                }
                if ($espece == "namek"){
                    echo '<p> votre premier personnage est :<p>';
                    
                    echo'<p> // nom du personnage<p>';

                }
                if ($espece == "cyborg"){
                    echo '<p> votre premier personnage est :<p>';

                    echo'<p> // nom du personnage<p>';

                }
            }
            else{
                 echo'<script>alert("espece non definie")</script>';
            }
        }
        else {
            echo'<script>alert("pseudo ou age non valide")</script>';
        }
    }
    else{
        echo'<script>alert("donnée(s) non valide")</script>';
    }
    ?>
</body>
</html>
