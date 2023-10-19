<?php

App::uses('AppController', 'Controller');

class PreregistrationSubjectsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'PreregistrationSubject',

    'CourseSchedule',

    'Course'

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

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $this->paginate = array('PreregistrationSubject'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('PreregistrationSubject');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['PreregistrationSubject']['id'],

         'area'        => $datas['PreregistrationSubject']['area'],

         'active'       => $datas['PreregistrationSubject']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['PreregistrationSubject']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->PreregistrationSubject->find('first', array(

      'conditions' => array(

        'PreregistrationSubject.visible' => true ,

        'PreregistrationSubject.id'      => $id,

      )

    ));

    $data['PreregistrationSubject']['active_view'] = $data['PreregistrationSubject']['active'] ? 'True' : 'False';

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

    $emptyoldterm = $this->PreregistrationSubject->find('count',array(

      'conditions' => array(

        'PreregistrationSubject.visible' => true,

        'PreregistrationSubject.student_id' => $main['student_id'],

        'PreregistrationSubject.academic_term_id <' => $main['academic_term_id'],

      ),

    ));

    if($emptyoldterm > 0){

      $student_id = $main['student_id'];

      $academic_term_id = $main['academic_term_id'];

      $query = $this->PreregistrationSubject->query("

        UPDATE

          preregistration_subjects as PreregistrationSubject

        SET

          PreregistrationSubject.visible = false

        WHERE 

          PreregistrationSubject.visible = true AND

          PreregistrationSubject.student_id $student_id AND

          PreregistrationSubject.academic_term_id < $academic_term_id AND

      ");

    }

    $notselected = $this->PreregistrationSubject->find('count',array(

      'conditions' => array(

        'PreregistrationSubject.visible' => true,

        'PreregistrationSubject.student_id' => $main['student_id'],

        'PreregistrationSubject.academic_term_id' => $main['academic_term_id'],

        'PreregistrationSubject.course_schedule_id' => $main['course_schedule_id'],

      ),

    ));
    
    if($notselected > 0){

      $cs = $this->CourseSchedule->findById($main['course_schedule_id']);

      $fromcsched = $cs['CourseSchedule']['course_id'];

      if ($fromcsched != $main['course_id']){

        $main['course_id'] = $fromcsched;

      }

    }

    if($this->PreregistrationSubject->save($main)) {

      $course = $this->Course->findById($main['course_id']);

      $response = array(

        'ok'  =>true,

        'msg' =>'Subject has been successfully added.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Subject', 'Add - Preregistration Subject',$course['Course']['code'].'::'.$course['Course']['title']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Subject cannot be added this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['PreregistrationSubject'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->PreregistrationSubject->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Area has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Area Management', 'Edit',$main['area']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Course Area cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->PreregistrationSubject->find('first',array(

      'contain' => array(

        'Course' => array(

          'conditions' => array(

            'Course.visible' => true

          ),

        ),
      
        'CourseSchedule' => array(

          'conditions' => array(

            'CourseSchedule.visible' => true,

            'CourseSchedule.active' => true

          ),

        ),

      ),

      'conditions' => array(

        'PreregistrationSubject.id' => $id

      ),
      
    ));

    if ($this->PreregistrationSubject->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Subject has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Subject', 'Delete - Preregistration Subject',$main['Course']['code'].'::'.$main['Course']['title']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Subject cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}