<?php

App::uses('AppController', 'Controller');

class DebitCreditsController extends AppController {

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

    $this->paginate = array('DebitCredit'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('DebitCredit');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['DebitCredit']['id'],

         'code'         => $datas['DebitCredit']['code'],

         'is_valid'         => ($datas['DebitCredit']['is_validated']) ? 'YES' : 'NO',


       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['DebitCredit']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

 
  public function view($id = null){

    $data = $this->DebitCredit->find('first', array(

      'conditions' => array(

        'DebitCredit.visible' => true,

        'DebitCredit.id'      => $id,

      )

    ));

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

    $main = $this->request->data['DebitCredit'];

    if($this->DebitCredit->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Debit Credit has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Debit Credit', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Debit Credit cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['DebitCredit'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->DebitCredit->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Debit Credit has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Debit Credit', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Debit Credit cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->DebitCredit->findById($id);

    if ($this->DebitCredit->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Debit Credit has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Debit Credit', 'Delete',$main['DebitCredit']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Debit Credit cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}