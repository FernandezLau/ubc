<?php

App::uses('AppController', 'Controller');

class AccountCategoriesController extends AppController {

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

    $this->paginate = array('AccountCategory'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AccountCategory');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['AccountCategory']['id'],

         'code'         => $datas['AccountCategory']['code'],

         'name'         => $datas['AccountCategory']['name'],

         'short_name'   => $datas['AccountCategory']['short_name'],

         'active'       => $datas['AccountCategory']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AccountCategory']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->AccountCategory->find('first', array(

      'conditions' => array(

        'AccountCategory.visible' => true ,

        'AccountCategory.id'      => $id,

      )

    ));

    $data['AccountCategory']['active_view'] = $data['AccountCategory']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['AccountCategory'];

    if($this->AccountCategory->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Account Category has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Category Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Account Category cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['AccountCategory'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->AccountCategory->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Category has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Category Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Account Category cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->AccountCategory->findById($id);

    if ($this->AccountCategory->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Category has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Category Management', 'Delete',$main['AccountCategory']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account Category cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}