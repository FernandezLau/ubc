<?php

App::uses('AppController', 'Controller');

class QceAdminStudentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Student',

    'QceAdminStudent',

    'QceAdminStudentCourse',

    'SubjectList'

  );
  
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

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $conditionsPrint .= '&search='.$search;

      $header .= ' SEARCH : '.$search;

    }

    $this->paginate = array('QceAdminStudent'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminStudent');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Student']['id'],

         'student_no'   => $datas['Student']['student_no'],

         'first_name'   => $datas['Student']['first_name'],

         'middle_name'  => $datas['Student']['middle_name'],

         'last_name'    => $datas['Student']['last_name'],

         'full_name'    => $datas['Student']['full_name'],
 
         'year_level'   => $datas['Student']['year_level'],

         'regular'      => $datas['Student']['regular_yes'] ? 'True' : 'False',

         'active'       => $datas['Student']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['QceAdminStudent']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function view($id = null){

    $student = $this->Student->findById($id);

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['student_id'] = '';

    if(isset($id)){

      $conditions['student_id'] = "AND SubjectList.student_id = $id";

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND SubjectList.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('QceAdminStudentCourse'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminStudentCourse');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Course']['id']

       );

      }

    }

    $response = array(

      'ok'         => true,  

      'data'       => $types,

      'student'    => $student,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['QceAdminStudentCourse']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}