<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dragon Ball Legends</title>
    <link rel="icon" type="image/webp" href="Icône_onglet_page_principale.webp" >
    <link rel="stylesheet" href="Style_page_premier_personnage.css">
    <link href="https://fonts.googleapis.com/css2?family=Bangers&display=swap" rel="stylesheet">
</head>
<body>
    <?php

    if (($_GET['pseudo'] != "") && ($_GET['age'] != "") && ($_GET['mail']!= "")&& ($_GET['espece']!="")){

        $espece = htmlspecialchars(trim($_GET['espece']));
        $pseudo = htmlspecialchars(trim($_GET['pseudo']));
        $age = htmlspecialchars(trim($_GET['age']));
        $mail = htmlspecialchars(trim($_GET['mail']));
        $data = ["pseudo" => $pseudo, "age" => $age, "mail" => $mail, "espece" => $espece];
        file_put_contents('commandes.json', json_encode($data) . "\n", FILE_APPEND);

        $pseudos_interdits = ["banane", "tarte", "frite", "fraise"];
        $interdictionconditionnelementconditionnel = false;

        foreach ($pseudos_interdits as $mots){
            if (str_contains(strtolower($pseudo),$mots)){
                $interdictionconditionnelementconditionnel = true;
                break;
            }
        }
        if ($interdictionconditionnelementconditionnel){
            echo"<script>
            alert('le pseudo contient un mot interdit : $mots');
            window.location.replace('Projet_7.html');
            </script>";
            exit();
        }

        if (!$interdictionconditionnelementconditionnel) {

            if (!ctype_digit($age)) {
                echo '<script>
                alert("age non conventionnel");
                window.location.replace("Projet_7.html");
                </script>';
                exit();
            }
            $age = (int) $age;
            if (($age >= 7)&&($age <= 100)){

                if ($espece == "saiyan" || $espece == "namek" || $espece == "majin" || $espece == "cyborg"){

                    echo "<h2 id='Titre-bravo'>Bravo $pseudo !</h2>";
                    echo "<p>Votre premier personnage de type <strong>$espece</strong> est en cours de chargement...</p>";
                    
                }
                

                else{
                    echo'<script>
                    alert("espece non definie");
                    window.location.replace("Projet_7.html");
                    </script>';
                    exit();
                }
            }
            else{
                    echo'<script>
                    alert("age non valide");
                    window.location.replace("Projet_7.html");
                    </script>';
                    exit();
            }
        }

    }
    else{
        echo'<script>
        alert("Veuillez remplir tous les champs correctement.");
        window.location.replace("Projet_7.html");
        </script>';
        exit();
    }
    ?>
</body>
</html>

