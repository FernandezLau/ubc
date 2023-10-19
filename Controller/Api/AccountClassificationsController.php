<?php

App::uses('AppController', 'Controller');

class AccountClassificationsController extends AppController {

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

    $this->paginate = array('AccountClassification'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AccountClassification');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['AccountClassification']['id'],

         'code'         => $datas['AccountClassification']['code'],

         'name'         => $datas['AccountClassification']['name'],

         'short_name'   => $datas['AccountClassification']['short_name'],

         'active'       => $datas['AccountClassification']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AccountClassification']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->AccountClassification->find('first', array(

      'conditions' => array(

        'AccountClassification.visible' => true ,

        'AccountClassification.id'      => $id,

      )

    ));

    $data['AccountClassification']['active_view'] = $data['AccountClassification']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['AccountClassification'];

    if($this->AccountClassification->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Account Classification has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Classification Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Account Classification cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['AccountClassification'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->AccountClassification->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Classification has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Classification Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Account Classification cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->AccountClassification->findById($id);

    if ($this->AccountClassification->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Classification has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Classification Management', 'Delete',$main['AccountClassification']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account Classification cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}