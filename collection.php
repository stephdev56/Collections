<?php
session_start();
require_once(__DIR__.'/variables.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Philatélie</title>
    <link rel="stylesheet" href=<?php echo $pathbootstrapCss;?>>
</head>
<body>

<!-- Barre de navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <span class="navbar-brand"><?php echo $_SESSION['collection']; ?></span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="index.php">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="collection.php" >Vue</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="gestion_timbre.php" >Gestion</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
<!-- affichage graphiques -->
    <div id="carte">
        <//?php include('carte1.php');?>


    </div>


    <script src="<?php echo $pathbootstrapJs;?>"></script>
    <script src="bootstrap-5.3.8/js/jquery-3.6.0.js"></script>
    <script src="librairies/index.js"></script>
    <script src="librairies/map.js"></script>
    <script src="librairies/geodata/worldHigh.js"></script>
    <script src="librairies/themes/Animated.js"></script>
    <script src="librairies/xy.js"></script>
</body>
</html>