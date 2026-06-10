<!--Connection à la base de donnée, retour à l'index si échec-->
<?php
session_start();

    $dataconnection = $_POST;

    //test présence des paramêtres
    if (
        !isset($dataconnection['baseId'])
        || empty($dataconnection['login'])
        || empty($dataconnection['mdp'])
    ) {
        header('location:index.php');
       // echo ('données manquantes');
       // return;
    
    }
    //test de connection à la base
    $_SESSION['login'] = htmlspecialchars($_POST['login']);
    $_SESSION['mdp'] = htmlspecialchars($_POST['mdp']);
    $_SESSION['collection'] = htmlspecialchars($_POST['baseId']);

    try	{
        $bdd = new PDO('mysql:host='.$_SESSION['domaine'].';dbname='.$_SESSION['collection'].';charset=utf8', $_SESSION['login'], $_SESSION['mdp'],array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
        echo "Connected successfully";
        // $manager = new TimbresManager($bdd);

        $_SESSION['isConnect']= true;
        // $_SESSION['bdd'] = $manager;
       // header("location:accueil.php");
       //header('location:'.$_POST['baseId'].'.php');
       header('location:collection.php');
    }
    catch (Exception $e){
    $_SESSION['login'] = '';
    die('Erreur : ' . $e->getMessage());

    }


?>
