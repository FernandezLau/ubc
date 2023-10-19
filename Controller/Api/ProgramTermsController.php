<?php

App::uses('AppController', 'Controller');

class ProgramTermsController extends AppController {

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

    $this->paginate = array('ProgramTerm'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ProgramTerm');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['ProgramTerm']['id'],

         'term'         => $datas['ProgramTerm']['term'],

         'remarks'      => $datas['ProgramTerm']['remarks'],

         'active'       => $datas['ProgramTerm']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ProgramTerm']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->ProgramTerm->find('first', array(

      'conditions' => array(

        'ProgramTerm.visible' => true ,

        'ProgramTerm.id'      => $id,

      )

    ));

    $data['ProgramTerm']['active_view'] = $data['ProgramTerm']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['ProgramTerm'];

    if($this->ProgramTerm->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Program Term has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Term Management', 'Add',$main['term']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Program Term cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['ProgramTerm'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->ProgramTerm->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Program Term has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Term Management', 'Edit',$main['term']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Program Term cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ProgramTerm->findById($id);

    if ($this->ProgramTerm->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Program Term has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Program Term Management', 'Delete',$main['ProgramTerm']['term']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Program Term cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}