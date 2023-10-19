<?php

App::uses('AppController', 'Controller');

class ProgramMajorsController extends AppController {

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

    $conditions['term_id'] = '';

    if (isset($this->request->query['term_id'])) {

      $term_id = $this->request->query['term_id'];

      $conditions['term_id'] = "AND ProgramMajor.term_id = $term_id";

      $conditionsPrint .= '&term_id='.$term_id;

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND ProgramMajor.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $conditions['department_id'] = '';

    if (isset($this->request->query['department_id'])) {

      $department_id = $this->request->query['department_id'];

      $conditions['department_id'] = "AND ProgramMajor.term_id = $department_id";

      $conditionsPrint .= '&department_id='.$department_id;

    }

    $conditions['program_id'] = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND ProgramMajor.program_id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }

    $this->paginate = array('ProgramMajor'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ProgramMajor');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['ProgramMajor']['id'],

         'code'         => $datas['ProgramMajor']['code'],

         'program'      => $datas['ProgramMajor']['name'],

         'short_name'   => $datas['ProgramMajor']['short_name'],

         'discipline'   => $datas['ProgramMajor']['discipline'],

         'description'  => $datas['ProgramMajor']['description'],

         'active'       => $datas['ProgramMajor']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ProgramMajor']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->ProgramMajor->find('first', array(

      'contain' => array(
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
      
      ),

      'conditions' => array(

        'ProgramMajor.visible' => true,

        'ProgramMajor.id'      => $id,

      )

    ));

    $data['ProgramMajor']['active_view'] = $data['ProgramMajor']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['ProgramMajor'];

    if($this->ProgramMajor->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Program Major has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Major Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Program Major cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['ProgramMajor'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->ProgramMajor->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Program Major has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Major Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Program Major cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ProgramMajor->findById($id);

    if ($this->ProgramMajor->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Program Major has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Major Management', 'Delete',$main['ProgramMajor']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Program Major cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}