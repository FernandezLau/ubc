<?php

App::uses('AppController', 'Controller');

class DesignationsController extends AppController {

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

    $this->paginate = array('Designation'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Designation');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Designation']['id'],

         'name'         => $datas['Designation']['name'],

         'short_name'   => $datas['Designation']['short_name'],

         'wec'          => $datas['Designation']['wec'],

         'active'       => $datas['Designation']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Designation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Designation->find('first', array(

      'conditions' => array(

        'Designation.visible' => true ,

        'Designation.id'      => $id,

      )

    ));

    $data['Designation']['active_view'] = $data['Designation']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['Designation'];

    if($this->Designation->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Designation has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Designation Management', 'Add',$main['name']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Designation cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Designation'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Designation->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Designation has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Designation Management', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Designation cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Designation->findById($id);

    if ($this->Designation->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Designation has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Designation Management', 'Delete',$main['Designation']['name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Designation cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}