<?php

App::uses('AppController', 'Controller');

class FacultyLoadsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){
    
  }
   
}