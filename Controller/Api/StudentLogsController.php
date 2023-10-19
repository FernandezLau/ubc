<?php

App::uses('AppController', 'Controller');

class StudentLogsController extends AppController {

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

    $conditions['StudentLog.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('m-d-Y', strtotime($this->request->query['date']));

      $conditions['date'] = "AND StudentLog.date = '$date'"; 

    }

    $this->paginate = array('StudentLog'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentLog');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'          				    => $datas['StudentLog']['id'],

         'student_name'           => $datas['StudentLog']['student_name'],

         'date'          				  => $datas['StudentLog']['date'],

         'time'           			  => $datas['StudentLog']['time'],

         'concern'           			=> $datas['StudentLog']['concern'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['StudentLog']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentLog->find('first', array(

      'conditions' => array(

     	 'StudentLog.visible' => true ,

      	 'StudentLog.id'      => $id,

      )

    ));

    $data['StudentLog']['student_name'] = ($data['StudentLog']['student_name']);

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

  	$main['date'] = isset($main['date']) ? date('m-d-Y', strtotime($main['date'])) : null;

    $main = $this->request->data['StudentLog'];

    if($this->StudentLog->save($main)) {


      $response = array(

        'ok'  =>true,

        'msg' =>'Student Log has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Log Management', 'Add',$main['student_name']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Log cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['StudentLog'];

    $main['date'] = isset($main['date'])? date('m/d/Y', strtotime($main['date'])):null;

    if($this->StudentLog->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Log has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('StudentLog Management', 'Edit',$main['student_name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Log cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->StudentLog->findById($id);

    if ($this->StudentLog->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Log has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Log Management', 'Delete',$main['StudentLog']['student_name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Log cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}