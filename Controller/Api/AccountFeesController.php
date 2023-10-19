<?php

App::uses('AppController', 'Controller');

class AccountFeesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'AccountFee',

    'ChartOfAccount',

    'UserLog'

  );
  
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

    $this->paginate = array('AccountFee'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AccountFee');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['AccountFee']['id'],

         'code'         => $datas[0]['code'],

         'amount'       => $datas['AccountFee']['amount'],

         'date'         => fdate($datas['AccountFee']['date'],'m/d/Y'),

         'active'       => $datas['AccountFee']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AccountFee']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->AccountFee->find('first', array(

      'contain' => array(

        'ChartOfAccount' => array(

          'conditions' => array(

            'ChartOfAccount.visible' => true,

          ),

        ),

      ),

      'conditions' => array(

        'AccountFee.visible' => true ,

        'AccountFee.id'      => $id,

      )

    ));

    $data['AccountFee']['active_view'] = $data['AccountFee']['active'] ? 'True' : 'False';

    $data['AccountFee']['date'] = !is_null($data['AccountFee']['date'])? date('m/d/Y', strtotime($data['AccountFee']['date'])):null;

    $data['AccountFee']['code'] = $data['ChartOfAccount']['code'].' - '.$data['ChartOfAccount']['name'];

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

    $main = $this->request->data['AccountFee'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $account = $this->ChartOfAccount->findById(@$main['account_id']);

    if($this->AccountFee->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Account Fee has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Fees Management', 'Add',@$account['ChartOfAccount']['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Account Fee cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['AccountFee'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $account = $this->ChartOfAccount->findById(@$main['account_id']);

    if($this->AccountFee->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Fee has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Fees Management', 'Edit',@$account['ChartOfAccount']['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Account Fee cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->AccountFee->findById($id);

    $account = $this->ChartOfAccount->findById(@$main['AccountFee']['account_id']);

    if ($this->AccountFee->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account Fee has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Account Fees Management', 'Delete',$account['ChartOfAccount']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account Fee cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}