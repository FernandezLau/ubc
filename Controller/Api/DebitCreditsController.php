<?php

App::uses('AppController', 'Controller');

class DebitCreditsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'StudentRegistration'

  );
  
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

    $student_id = null;

    if(isset($this->request->query['student_id'])){

      $student_id = $this->request->query['student_id'];

      $conditions['student_id'] = $student_id;

      $conditionsPrint .= '&student_id='.$student_id;

    }

    $this->Paginator->settings = array(

        'StudentRegistration' => array(

            'conditions' => array(

                'StudentRegistration.visible' => true,

                'StudentRegistration.student_id' => $student_id,

                'OR' => array(

                    'StudentRegistration.payment_refno LIKE' => '%' . $this->request->query('search') . '%',

                ),

                // You can add any other conditions here

            ),

            'limit' => 25,

            'page' => $this->request->query('page'),

            'contain' => array(

                'TransactionType', 

                'AcademicTerm', 

                'YearLevelTerm',

                'Payment',

                'User'

            )

        )

    );

    $TmpData = $this->Paginator->paginate('StudentRegistration');

    $datas = array();

    if(!empty($TmpData)){

      foreach ($TmpData as $data) {

        $datas[] = array(

         'id'           => $data['StudentRegistration']['id'],

         'payment_refno' => $data['StudentRegistration']['payment_refno'],

         'is_valid'         => ($data['StudentRegistration']['isvalidated']) ? 'YES' : 'NO',

         'academic_term'         => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'],

         'transaction'  =>$data['TransactionType']['transaction_type'],

         'assess_fee'  =>$data['StudentRegistration']['assess_fee'],

         'outstanding_balance'  =>$data['StudentRegistration']['outstanding_balance'],

         'payment'  => 'OR :: '.$data['Payment'][0]['primary_refno'],

         'validation'   =>  ($data['StudentRegistration']['validation_type'] == null) ? 'NONE' : $data['StudentRegistration']['validation_type'],

         'validated_by'  => ($data['StudentRegistration']['validated_by'] == null) ? 'NONE' : $data['User']['last_name'].', '.$data['User']['first_name'].' '.$data['User']['middle_name'],

         'payment_id' => $data['Payment'][0]['id'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentRegistration']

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