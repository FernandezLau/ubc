<?php

App::uses('AppController', 'Controller');

class ScholarshipTaggingsController extends AppController {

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

    $conditions['ScholarshipTagging.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('ScholarshipTagging'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScholarshipTagging');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'          		  		      => $datas['ScholarshipTagging']['id'],

         'student_id'         	   	  => $datas['ScholarshipTagging']['student_id'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['ScholarshipTagging']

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

    $main = $this->request->data;

    $other = $main['Other'];

    $sub = array();

    if(!empty($main['Student'])){

      foreach ($main['Student'] as $key => $value) {
      
        if(@$value['tag']){

          $sub[] = array(

            'student_id' => $value['id'],

            'academic_term_id' => $other['academic_term_id'],

            'scholarship_subtype_id' => $other['scholarship_subtype_id'],

            'student_registration_id' => $value['student_registration_id'],

          );

        }
      
      }

    }

    if(!empty($sub)){

      if($this->ScholarshipTagging->savemany($sub)) {

        $response = array(

          'ok'  =>true,

          'msg' =>'Scholarship Tagging has been successfully saved.',

          'data'=>$this->request->data

        );

        $this->loadModel('UserLog');

        $this->UserLog->addLogs('Scholarship Tagging', 'Add'); 
        
      } else {

        $response = array(

          'ok'  =>true,

          'data'=>$this->request->data,

          'msg' =>'Scholarship Tagging cannot saved this time.',

        );

      }

    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Scholarship Tagging cannot saved this time.',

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

  public function api_untag() {

    $main = $this->request->data;

    $other = $main['Other'];

    $sub = array();

    if(!empty($main['Student'])){

      foreach ($main['Student'] as $key => $value) {
      
        if(@$value['tag']){

          $this->ScholarshipTagging->updateAll(

            array('ScholarshipTagging.visible' => 0),

            array(

              'ScholarshipTagging.student_id' => $value['id'],

              'ScholarshipTagging.academic_term_id' => $other['academic_term_id'],

              'ScholarshipTagging.scholarship_subtype_id' => $other['scholarship_subtype_id'],

              'ScholarshipTagging.student_registration_id' => $value['student_registration_id'],

            )

          );

        }
      
      }

    }

    $response = array(

      'ok'  =>true,

      'msg' =>'Scholarship Tagging has been successfully untagged.',

      'data'=>$this->request->data

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Scholarship Tagging', 'Untag');

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
   
}