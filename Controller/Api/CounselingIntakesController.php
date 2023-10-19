<?php

App::uses('AppController', 'Controller');

class CounselingIntakesController extends AppController {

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

    $conditions['CounselingIntake.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $this->paginate = array('CounselingIntake'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CounselingIntake');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'          		  		     			 => $datas['CounselingIntake']['id'],

         'full_name'                  		 => $datas[0]['full_name'],

         'address'          		  		     => $datas['CounselingIntake']['address'],

         'year_level_term'          		   => $datas['CounselingIntake']['year_level_term'],

         'contact_no'          		  		   => $datas['CounselingIntake']['contact_no'],

         
       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CounselingIntake']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CounselingIntake->find('first', array( 

      'conditions' => array(

        'CounselingIntake.visible' => true ,

        'CounselingIntake.id'      => $id,

      )

    ));

    $data['CounselingIntake']['student_name'] = ($data['CounselingIntake']['student_name']);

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

    $main = $this->request->data['CounselingIntake'];

    if($this->CounselingIntake->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Counseling Intake has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Counseling Intake ', 'Add',$main['student_id']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Counseling Intake cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CounselingIntake'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CounselingIntake->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Counseling Intake has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Counseling Intake Management', 'Edit',$main['student_name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Counseling Intake cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CounselingIntake->findById($id);

    if ($this->CounselingIntake->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Counseling Intake has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Counseling Intake Management', 'Delete',$main['CounselingIntake']['student_name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Counseling Intake cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}