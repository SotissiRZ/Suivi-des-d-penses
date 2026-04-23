<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une base de données</title>
</head>
<body>
    
    <?php
        $connexion=mysqli_connect("localhost","root","");
        $create="create database suividedepense;";
        $ex_create=mysqli_query($connexion,$create);
        $selctectBD=mysqli_select_db($connexion,'suividedepense');
        $souscripteurs="create table souscripteurs(Nom varchar(40) not null,Prénom varchar(40) not null,Email varchar(50) not null,Password varchar(100));";
        $ex_souscripteurs=mysqli_query($connexion,$souscripteurs);
        $Dépense="create table depenses(id int(11) NOT NULL AUTO_INCREMENT,Email varchar(50) not null,Catégorie varchar(20) not null,Motif varchar(50) not null,Quantite int(10) not null,Prix double, Date date,note varchar(100), primary key(id));";
        $ex_dépense=mysqli_query($connexion,$Dépense);

        echo"La base de donnée a été bien créée ,vous pouvez l'exploité maintement !";

        mysqli_close($connexion);
    
    ?>
</body>
</html>