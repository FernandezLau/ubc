<?php

App::uses('AppController', 'Controller');

class BuildingsController extends AppController {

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

    $conditions['Building.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Building'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Building');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Building']['id'],

         'code'         => $datas['Building']['code'],

         'name'         => $datas['Building']['name'],

         'short_name'   => $datas['Building']['short_name'],  

         'description'  => $datas['Building']['description'],

         'floors'       => $datas['Building']['floors'],

         'campus'       => $datas['Campus']['name'],

         'college'      => $datas['College']['name'],

         'active'       => $datas['Building']['active'] ? 'True' : 'False',


       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Building']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Building->find('first', array(

      'contain' => array (

        'Campus' => ('name'),

        'College' => ('name')

      ),

      'conditions' => array(

      'Building.visible' => true ,

       'Building.id'      => $id,

      )

    ));

    $data['Building']['active_view'] = $data['Building']['active'] ? 'True' : 'False';

    $data['Building']['floors'] = intval($data['Building']['floors']);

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

    $main = $this->request->data['Building'];

    if($this->Building->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Building has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Building Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Building cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Building'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Building->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Building has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Building Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Building cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Building->findById($id);

    if ($this->Building->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Building has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Building Management', 'Delete',$main['Building']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Building cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}