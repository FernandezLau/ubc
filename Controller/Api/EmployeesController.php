<?php

App::uses('AppController', 'Controller');

class EmployeesController extends AppController {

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

    $this->paginate = array('Employee'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Employee');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Employee']['id'],

         'code'         => $datas['Employee']['code'],

         'family_name'  => $datas['Employee']['family_name'],

         'given_name'   => $datas['Employee']['given_name'],

         'middle_name'  => $datas['Employee']['middle_name'],

         'gender'       => $datas['Employee']['gender_tmp'],

         'academic_rank'=> $datas['Employee']['academic_rank'],

         'college'      => $datas['Employee']['college'],

         'active'       => $datas['Employee']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Employee']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Employee->find('first', array(

      'contain' => array(
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Employee.visible' => true,

        'Employee.id'      => $id,

      )

    ));

    $data['Employee']['active_view'] = $data['Employee']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['Employee'];

    if($this->Employee->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Employee has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Employee cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Employee'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Employee->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Employee cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Employee->findById($id);

    if ($this->Employee->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Employee has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Employee Management', 'Delete',$main['Employee']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Employee cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}