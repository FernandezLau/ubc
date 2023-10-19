<?php

App::uses('AppController', 'Controller');

class StudentAdvisingsController extends AppController {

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

    $conditions['StudentAdvising.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('StudentAdvising'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentAdvising');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'          		  		      => $datas['StudentAdvising']['id'],

         'curriculum'         	   	  => $datas['Curriculum']['code'],

         'academic_term'    	        => $datas['AcademicTerm']['school_year'],

         'student'                    => $datas['Student']['student_applicant_id'],

         'course'    	   		          => $datas['Course']['code'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['StudentAdvising']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentAdvising->find('first', array(

      'contain' => array (

        'Curriculum'                => ('code'),

        'AcademicTerm'              => ('school_year'),

        'Student'                   => ('student_applicant_id'),

        'Course'                     => ('code'),

      ),

      'conditions' => array(

      'StudentAdvising.visible' => true ,

       'StudentAdvising.id'      => $id,

      )

    ));

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

	 ));

  }

  public function add() {

    $main = $this->request->data['StudentAdvising'];

    if($this->StudentAdvising->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Student Advising has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Advising', 'Add',$main['curriculum_id']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Advising cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['StudentAdvising'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->StudentAdvising->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Advising has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Advising Management', 'Edit',$main['curriculum_id']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Advising cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->StudentAdvising->findById($id);

    if ($this->StudentAdvising->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Advising has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Advising Management', 'Edit',$main['StudentAdvising']['curriculum_id']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Advising cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}