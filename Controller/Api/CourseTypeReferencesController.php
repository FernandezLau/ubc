<?php

App::uses('AppController', 'Controller');

class CourseTypeReferencesController extends AppController {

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

    $this->paginate = array('CourseTypeReference'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CourseTypeReference');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CourseTypeReference']['id'],

         'type'         => $datas['CourseTypeReference']['type'],

         'active'       => $datas['CourseTypeReference']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CourseTypeReference']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CourseTypeReference->find('first', array(

      'conditions' => array(

        'CourseTypeReference.visible' => true ,

        'CourseTypeReference.id'      => $id,

      )

    ));

    $data['CourseTypeReference']['active_view'] = $data['CourseTypeReference']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['CourseTypeReference'];

    if($this->CourseTypeReference->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Course Type Reference has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Type Reference Management', 'Add',$main['type']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Course Type Reference cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CourseTypeReference'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CourseTypeReference->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Type Reference has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Type Reference Management', 'Edit',$main['type']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Course Type Reference cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CourseTypeReference->findById($id);

    if ($this->CourseTypeReference->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Type Reference has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Type Reference Management', 'Delete',$main['CourseTypeReference']['type']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Course Type Reference cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}