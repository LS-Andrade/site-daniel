<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <title>Daniel Andrade</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
  <link rel="stylesheet" href="<?php echo(base_url('assets/css/style.css')); ?>">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  
  <script src="https://kit.fontawesome.com/7dc3015a44.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14"></script>
</head>

<body>
  <?php 
    // <div class="bg-loading fsp_loading">
    //   <div class="dv-loading">
    //     <span class="loader"></span>
    //   </div>
    // </div>
  ?>
  
  <?php echo(view('templates/menus')); ?>
  
  <?php if(isset($view) && $view != ""){ echo view($view); } ?>

  <footer class="footer">
    <div class="container">
      <div class="content has-text-centered">
        <div class="soc">
          <a href="#"><i class="fa fa-github-alt fa-lg" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-youtube fa-lg" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-facebook fa-lg" aria-hidden="true"></i></a>
          <a href="#"><i class="fa fa-twitter fa-lg" aria-hidden="true"></i></a>
        </div>
        <p>
          <strong>&copy; <?php echo date("Y"); ?>
          Daniel Andrade Advocacia
          </strong> 
          | Desenvolvido por: <a href="https://landrade.com.br" target="_blank">L-Andrade</a>
        </p>
      </div>
    </div>
  </footer>

  <script type="text/javascript" src="<?php echo(base_url('assets/js/scripts.js') . '?' . filemtime('assets/js/scripts.js')); ?>"></script>
</body>
</html>