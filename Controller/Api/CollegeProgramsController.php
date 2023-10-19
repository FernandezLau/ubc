<?php

App::uses('AppController', 'Controller');

class CollegeProgramsController extends AppController {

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

    $this->paginate = array('CollegeProgram'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CollegeProgram');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CollegeProgram']['id'],

         'code'         => $datas['CollegeProgram']['code'],

         'name'         => $datas['CollegeProgram']['name'],

         'short_name'   => $datas['CollegeProgram']['short_name'],

         'term'         => $datas['CollegeProgram']['term'],

         'active'       => $datas['CollegeProgram']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CollegeProgram']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CollegeProgram->find('first', array(

      'contain' => array(
        
        'ProgramTerm' => array(

          'conditions' => array(

            'ProgramTerm.visible' => true

          ),

        ),
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CollegeProgram.visible' => true,

        'CollegeProgram.id'      => $id,

      )

    ));

    $data['CollegeProgram']['active_view'] = $data['CollegeProgram']['active'] ? 'True' : 'False';

    $data['CollegeProgram']['no_of_years'] = intval($data['CollegeProgram']['no_of_years']);

    $data['CollegeProgram']['no_of_terms'] = intval($data['CollegeProgram']['no_of_terms']);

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

    $main = $this->request->data['CollegeProgram'];

    if($this->CollegeProgram->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'College Program has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Program Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'College Program cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CollegeProgram'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CollegeProgram->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Program has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Program Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'College Program cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CollegeProgram->findById($id);

    if ($this->CollegeProgram->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Program has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Program Management', 'Delete',$main['CollegeProgram']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'College Program cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}