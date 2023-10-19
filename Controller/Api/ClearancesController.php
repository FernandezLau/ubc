<?php

App::uses('AppController', 'Controller');

class ClearancesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public $uses = array(

    'Account'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['student_id'] = '';

    if(!is_null($this->Session->read('Auth.User.studentId'))){

      $student_id = $this->Session->read('Auth.User.studentId');
      
      $conditions['student_id'] = "AND Account.student_id = $student_id";

      $conditionsPrint .= '&student_id='.$student_id;

    }

    $tmpData = $this->Account->query($this->Account->getAllAccount($conditions));

    $types = array();

    $status = "CLEARED";

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        if($datas['ClearanceStatus']['status'] == 'UNCLEARED'){

          $status = 'UNCLEARED';

        }

        $types[] = array(

         'id'             => $datas['Account']['id'],

         'remarks'        => $datas['Account']['remarks'],

         'created'        => fdate($datas['Account']['created'],'m/d/Y h:i A'),

         'status'         => $datas['ClearanceStatus']['status'],

         'user'           => $datas['User']['full_name'],

         'role'           => $datas['User']['role'],

       );

      }

    }

    $response = array(

      'ok'          => true,  

      'data'        => $types,

      'status'      => $status,

      'date'        => date('m/d/Y h:i A'),

      'student_id'  => $student_id,

      'conditionsPrint' => $conditionsPrint

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}