<?php

App::uses('AppController', 'Controller');

class CampusesController extends AppController {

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

    $this->paginate = array('Campus'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Campus');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Campus']['id'],

         'code'         => $datas['Campus']['code'],

         'name'         => $datas['Campus']['name'],

         'short_name'   => $datas['Campus']['short_name'],

         'address'      => $datas['Campus']['address'],

         'active'       => $datas['Campus']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Campus']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Campus->find('first', array(

      'conditions' => array(

        'Campus.visible' => true ,

        'Campus.id'      => $id,

      )

    ));

    $data['Campus']['active_view'] = $data['Campus']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['Campus'];

    if($this->Campus->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Campus has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Campus Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Campus cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Campus'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Campus->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Campus has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Campus Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Campus cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Campus->findById($id);

    if ($this->Campus->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Campus has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Campus Management', 'Delete',$main['Campus']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Campus cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}