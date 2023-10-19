<?php

App::uses('AppController', 'Controller');

class DashboardController extends AppController {

  public $uses = array();

  public $components = array('Global');

  public $layout = null;

  public function index(){

    $datas = array();
    
    $this->set(compact('datas'));

  }

}

