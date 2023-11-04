<?php

App::uses('AppController', 'Controller');

class StudentAssessmentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['student'] = '';

    if($this->Session->read('Auth.User.studentId')!=null){

      $student_id = $this->Session->read('Auth.User.studentId');

      $conditions['student'] = " AND StudentRegistration.student_id = $student_id"; 

      $conditionsPrint .= '&student='.$student_id;

    }

    // var_dump($this->Session->read('Auth.User.studentId'));

    $this->paginate = array('StudentAssessment'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));



    $tmpData = $this->paginate('StudentAssessment');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'              => $datas['StudentAssessment']['id'],

         'description'     => $datas['StudentAssessment']['description'],

         'code'            => $datas['StudentAssessment']['code'],

         'term'            => $datas['StudentAssessment']['term'],

         'assess_fee'      => $datas['StudentAssessment']['assess_fee'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentAssessment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

}