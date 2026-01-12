<?php
    require_once "../configuration/connexion.php"
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'annonce</title>
    <style>
        /* Reset et base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            
        }
        /* La piste du scroll */
        ::-webkit-scrollbar-track {
            background: white;
            border-radius: 10px;
        }
        /* la barre de scroll */
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(white, #7F7F7F, black);
            border: 2px solid black;
            border-radius: 10px;
        }
        body {
            background: url("../images/body.png");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: black;
            width: 100%;
            padding: 20px;
            font-family: anton;
    
        }
        h1 {
            text-align: center;            
            border-radius: 15px;
            font-family: 'Anton', sans-serif;
            width: 90%;
            max-width: 600px; 
            margin: 20px auto;
            padding: 15px;
            font-size: clamp(1.5rem, 4vw, 2.5rem); 
            /* clamp est une fonction css qui permet de gerer la responsivite 
            du format clamp(vmin,videal,vmax)
            avec vmin la valeur minimal 
            vmax la valeur maximal 
            et videal la valeur responsive (4vw c'est 4% de la largeur de la fenetre) */
        }
        form {
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(17px);
            border-radius: 15px;
            width: 90%; 
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            gap: 15px;
        }
        input[type="text"],
        textarea{
            width: 100%;
            padding: 15px 15px 15px 50px; 
            border: 2px solid #7f7f7f;
            border-radius: 10px;
            font-size: 1rem;
        }
        input[type="submit"]{
            background:#7f7f7f;
            border-radius: 10px;
            padding: 15px 15px 15px 15px; 
            font-size:20px;
            width:40%;
            margin:40px auto;
            justify-content:center;
            align-items:center;
        }
        textarea{
            resize:none;
        }
        label {
            font-family: 'Anton', sans-serif;
            font-size: clamp(1rem, 3vw, 1.5rem);
            color: black;
            margin-top: 10px;
            justify-content:center;
            text-align:center;
            font-weight:bold;
        }
         @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            h1 {
                width: 95%;
                padding: 10px;
                margin: 10px auto;
            }

            form {
                width: 95%;
                padding: 15px;
                gap: 10px;
            }

            input[type="text"],
            input[type="password"],
            input[type="date"],
            input[type="tel"] {
                padding: 12px 12px 12px 45px;
                font-size: 0.9rem;
            }

            .input-icon,
            #mdp {
                width: 20px;
                height: 20px;
            }
        }

        @media (max-width: 480px) {
            /* h1 {
                font-size: 1.8rem;
                padding: 8px;
            } */

            label {
                font-size: 1.2rem;
            }

            .submit {
                padding: 12px;
                font-size: 1rem;
            }

            form {
                padding: 10px;
            }
        }

        /* Pour très petits écrans */
        @media (max-width: 320px) {
            body {
                padding: 5px;
            }

            form {
                width: 100%;
                border-radius: 10px;
            }

            input[type="text"],
            input[type="password"],
            input[type="date"],
            input[type="tel"] {
                padding: 10px 10px 10px 40px;
            }
       }

    </style>
</head>
<body>
    <h1>Ajout d'annonce</h1>
    <form action="add.php" method="POST">
        <label for="titre">Ajouter le titre de l'annonce:</label>
        <br>
        <input type="text" name="titre" placeholder="Ajouter un titre a votre annonce....." required>
        <br>
        <label for="annonce">Mettez le contenu de l'annonce</label>
        <textarea name="annonce" value="Ajouter un titre a votre annonce" cols="6" rows="7" required></textarea>
        <input type="submit" value="Publier">
    </form>
        <?php
        if(isset($_POST['titre'],$_POST['annonce'])){
            $insertion="INSERT INTO annonce(titre,annonce) VALUES (:titre,:annonce)";
            $annonce=$pdo->prepare($insertion);
            $annonce->execute([
                ':titre'=>$_POST['titre'],
                ':annonce'=>$_POST['annonce']
            ]);
            echo "Information enregistre dans la base de donnee";

        }
        else{
            echo "Ca ne vient pas!";
        }
    ?>
</body>
</html>