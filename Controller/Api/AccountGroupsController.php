<?php

App::uses('AppController', 'Controller');

class AccountGroupsController extends AppController {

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

    $this->paginate = array('AccountGroup'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AccountGroup');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['AccountGroup']['id'],

         'code'         => $datas['AccountGroup']['code'],

         'name'         => $datas['AccountGroup']['name'],

         'short_name'   => $datas['AccountGroup']['short_name'],

         'active'       => $datas['AccountGroup']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AccountGroup']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->AccountGroup->find('first', array(

      'conditions' => array(

        'AccountGroup.visible' => true ,

        'AccountGroup.id'      => $id,

      )

    ));

    $data['AccountGroup']['active_view'] = $data['AccountGroup']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['AccountGroup'];

    if($this->AccountGroup->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Account Group has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Group Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Account Group cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['AccountGroup'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->AccountGroup->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Group has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Group Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Account Group cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->AccountGroup->findById($id);

    if ($this->AccountGroup->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Group has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Group Management', 'Delete',$main['AccountGroup']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account Group cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}