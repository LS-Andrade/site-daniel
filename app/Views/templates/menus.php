<nav class="navbar">
  <div class="container">
    <div class="navbar-brand">
      <a class="navbar-item" href="#">
        <img src="<?php echo(base_url('assets/images/LOGO.svg')); ?>" alt="Daniel Andrade" class="img-fluid" style="max-height:80px;" />
      </a>
      <span class="navbar-burger burger" data-target="navbarMenu">
        <span></span>
        <span></span>
        <span></span>
      </span>
    </div>
    <div id="navbarMenu" class="navbar-menu">
      <div class="navbar-end">
        <?php
          $itensMenu = (isset($menus)) ? $menus : array();
          if($itensMenu){
            foreach($itensMenu as $menu){
              $link = (isset($menu->link)) ? $menu->link : '#';
              if($link != "#" && $link != ""){
                $linkMenu = (isset(parse_url($link)["scheme"])) ? $link : base_url($link);
              }else{
                $linkMenu = $link;
              }
        ?>
              <a href="<?php echo($linkMenu); ?>" class="navbar-item" target="<?php echo((isset($menu->target)) ? $menu->target : '_self'); ?>">
                <?php echo($menu->titulo); ?>
              </a>
        <?php
            }
          } 
        ?>
      </div>
    </div>
  </div>
</nav>