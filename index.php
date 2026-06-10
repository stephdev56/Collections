<?php
session_start();
$_SESSION['domaine'] = 'localhost';
require_once(__DIR__.'/variables.php');
//require_once(__DIR__.'/functions.php');
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MesCollections</title>
    <link rel="stylesheet" href=<?php echo $pathbootstrapCss;?>>
</head>
<body>

    <div class="container-fluid">
        <?php require_once(__DIR__.'/header.php');?>


    </div> 
    <?php require_once(__DIR__.'/footer.php');?> 


 
    <script src="<?php echo $pathbootstrapJs;?>"></script>



    
</body>
</html>