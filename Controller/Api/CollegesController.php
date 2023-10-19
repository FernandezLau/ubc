<?php

App::uses('AppController', 'Controller');

class CollegesController extends AppController {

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

    $this->paginate = array('College'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('College');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['College']['id'],

         'code'         => $datas['College']['code'],

         'name'         => $datas['College']['name'],

         'short_name'   => $datas['College']['short_name'],

         'year_established'   => $datas['College']['year_established'],

         'campus_name'  => $datas['College']['campus_name'],

         'registrar'    => $datas['College']['registrar'] ? 'True' : 'False',

         'self_enroll'  => $datas['College']['self_enroll'] ? 'True' : 'False',

         'active'       => $datas['College']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['College']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->College->find('first', array(

      'contain' => array(
        
        'Campus' => array(

          'conditions' => array(

            'Campus.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'College.visible' => true,

        'College.id'      => $id,

      )

    ));

    $data['College']['active_view'] = $data['College']['active'] ? 'True' : 'False';

    $data['College']['registrar_view'] = $data['College']['registrar'] ? 'True' : 'False';

    $data['College']['self_enroll_view'] = $data['College']['self_enroll'] ? 'True' : 'False';

    $data['College']['irregular_view'] = $data['College']['irregular'] ? 'True' : 'False';

    $data['College']['year_level_view'] = $data['College']['year_level'] ? 'True' : 'False';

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

    $main = $this->request->data['College'];

    if($this->College->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'College has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'College cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['College'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->College->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'College cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->College->findById($id);

    if ($this->College->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Management', 'Delete',$main['College']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'College cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}