<?php

App::uses('AppController', 'Controller');

class CourseModesController extends AppController {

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

    $this->paginate = array('CourseMode'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CourseMode');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CourseMode']['id'],

         'mode'        => $datas['CourseMode']['mode'],

         'active'       => $datas['CourseMode']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CourseMode']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CourseMode->find('first', array(

      'conditions' => array(

        'CourseMode.visible' => true ,

        'CourseMode.id'      => $id,

      )

    ));

    $data['CourseMode']['active_view'] = $data['CourseMode']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['CourseMode'];

    if($this->CourseMode->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Course Mode has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Mode Management', 'Add',$main['mode']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Course Mode cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CourseMode'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CourseMode->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Mode has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Mode Management', 'Edit',$main['mode']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Course Mode cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CourseMode->findById($id);

    if ($this->CourseMode->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Mode has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Mode Management', 'Delete',$main['CourseMode']['mode']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Course Mode cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}