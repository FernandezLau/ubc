<?php

App::uses('AppController', 'Controller');

class ChartOfAccountsController extends AppController {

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

    $this->paginate = array('ChartOfAccount'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ChartOfAccount');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['ChartOfAccount']['id'],

         'code'         => $datas['ChartOfAccount']['code'],

         'name'         => $datas['ChartOfAccount']['name'],

         'short_name'   => $datas['ChartOfAccount']['short_name'],

         'group_name'   => $datas['ChartOfAccount']['group_name'],

         'classification_name' => $datas['ChartOfAccount']['classification_name'],

         'category_name' => $datas['ChartOfAccount']['category_name'],

         'account_set'   => $datas['ChartOfAccount']['account_set'],

         'active'       => $datas['ChartOfAccount']['active'] ? 'True' : 'False',

         'fixed_amount' => $datas['ChartOfAccount']['fixed_amount'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ChartOfAccount']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->ChartOfAccount->find('first', array(

      'contain' => array(
        
        'AccountGroup' => array(

          'conditions' => array(

            'AccountGroup.visible' => true

          ),

        ),
        
        'AccountClassification' => array(

          'conditions' => array(

            'AccountClassification.visible' => true

          ),

        ),
        
        'AccountCategory' => array(

          'conditions' => array(

            'AccountCategory.visible' => true

          ),

        ),
        
        'AccountSet' => array(

          'conditions' => array(

            'AccountCategory.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'ChartOfAccount.visible' => true,

        'ChartOfAccount.id'      => $id,

      )

    ));

    $data['ChartOfAccount']['active_view'] = $data['ChartOfAccount']['active'] ? 'True' : 'False';

    $data['ChartOfAccount']['fixed_amount_view'] = $data['ChartOfAccount']['fixed_amount'] ? 'True' : 'False';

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

    $main = $this->request->data['ChartOfAccount'];

    if($this->ChartOfAccount->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Chart Of Account has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chart Of Account', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Chart Of Account cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['ChartOfAccount'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->ChartOfAccount->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Chart Of Account has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chart Of Account', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Chart Of Account cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ChartOfAccount->findById($id);

    if ($this->ChartOfAccount->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Chart Of Account has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Chart Of Account', 'Delete',$main['ChartOfAccount']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Chart Of Account cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}