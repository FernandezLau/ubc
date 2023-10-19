<?php

App::uses('AppController', 'Controller');

class RoomsController extends AppController {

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

    $conditions['Room.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Room'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Room');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Room']['id'],

         'code'         => $datas['Room']['code'],
   
         'name'         => $datas['Room']['name'],

         'short_name'   => $datas['Room']['short_name'],  

         'building'     => $datas['Building']['name'],

         'room_type'    => $datas['RoomType']['room_type'],

         'capacity'     => $datas['Room']['capacity'],

         'remarks'      => $datas['Room']['remarks'],

         'active'       => $datas['Room']['active'] ? 'True' : 'False',


       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Room']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Room->find('first', array(

      'contain' => array (

        'Building' => ('name'),

        'RoomType' => ('room_type')

      ),

      'conditions' => array(

      'Room.visible' => true ,

       'Room.id'      => $id,

      )

    ));

    $data['Room']['active_view'] = $data['Room']['active'] ? 'True' : 'False';

    $data['Room']['capacity'] = intval($data['Room']['capacity']);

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

    $main = $this->request->data['Room'];

    if($this->Room->save($main)) {

      $response = array(  

        'ok'  =>true,

        'msg' =>'Room has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Room Management', 'Add',$main['code']); 
      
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

    $main = $this->request->data['Room'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Room->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Room has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Room Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Room cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Room->findById($id);

    if ($this->Room->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Room has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Room Management', 'Delete',$main['Room']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Room cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}