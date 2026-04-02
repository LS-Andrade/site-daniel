<?php

namespace App\Controllers;

class SiteController extends BaseController{
  public function index(){

    $data["menus"] = $this->menus->listaMenus();
    $data["titulo"] = "Daniel Andrade Advocacia";
    $data["view"] = "home";
    echo view('templates/estrutura', $data);
  }
}
