<?php

App::uses('AppController', 'Controller');

class ProvidersController extends AppController {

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

    $conditions['Provider.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Provider'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Provider');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Provider']['id'],

         'name'    => $datas['Provider']['name'],

         'remarks'    => $datas['Provider']['remarks'],

         'active'       => $datas['Provider']['active'] ? 'Yes' : 'No',


       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Provider']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Provider->find('first', array(

      'conditions' => array(

        'Provider.visible' => true ,

        'Provider.id'      => $id,

      )

    ));

    $data['Provider']['active_view'] = $data['Provider']['active'] ? 'Yes' : 'No';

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

    $main = $this->request->data['Provider'];

    if($this->Provider->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Provider has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provider', 'Add',$main['name']); 

    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Provider cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Provider'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Provider->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Provider has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provider', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Provider cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Provider->findById($id);

    if ($this->Provider->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Provider has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Provider', 'Delete',$main['Provider']['name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Provider cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}