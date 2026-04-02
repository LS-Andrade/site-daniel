<?php namespace App\Libraries;

class MenusLibrary {
  public function __construct() {
  }

  public function listaMenus()
  {
    $session = \Config\Services::session();

    $menus = (object)[
      (object)[
        "id" => 1,
        "titulo" => "Home",
        "url" => "#home"
      ],
      (object)[
        "id" => 2,
        "titulo" => "Ramos de Atuação",
        "url" => "#ramos"
      ],
      (object)[
        "id" => 3,
        "titulo" => "Equipe",
        "url" => "#equipe"
      ],
      (object)[
        "id" => 4,
        "titulo" => "Contato",
        "url" => "#contato"
      ],
      (object)[
        "id" => 5,
        "titulo" => "Avaliações",
        "url" => "#avaliacoes"
      ]
    ];

    // $db = db_connect();
    // $menus = 
    //   $db->table('menu')
    //   ->select('menu.*')
    //   ->join('menuxperfil', 'menu.id = menuxperfil.menu_id')
    //   ->where('menu.status',TRUE)
    //   ->where('menu.menu_id is null')
    //   ->where('menuxperfil.perfil_id', (!is_null($session->get('usuario_perfil')) ? $session->get('usuario_perfil') : 0))
    //   ->orderBy('menu.ordem', 'ASC')
    //   ->get()->getResultObject();
    
    // foreach ($menus as $menu){
    //   $submenus = 
    //     $db->table("menu")
    //     ->select('menu.*')
    //     ->join('menuxperfil', 'menu.id = menuxperfil.menu_id')
    //     ->where('menu.status',TRUE)
    //     ->where('menu.menu_id', $menu->id)
    //     ->where('menuxperfil.perfil_id', (!is_null($session->get('usuario_perfil')) ? $session->get('usuario_perfil') : 0))
    //     ->orderBy('menu.ordem', 'ASC')
    //     ->get()->getResultObject();

    //   $menu->submenu = $submenus;
    // }
    return $menus;
  }
}

?>