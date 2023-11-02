<?php

App::uses('AppController', 'Controller');

class ValidationsController extends AppController {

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

         'is_valid'         => ($data['StudentRegistration']['isvalidated']) ? 'YES' : 'NO',

         'academic_term'         => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'],

         'year_level_term'         => $data['YearLevelTerm']['description'],

         'transaction'  =>$data['TransactionType']['transaction_type'],

         'payment'  => 'OR :: '.$data['Payment'][0]['primary_refno'],

         'validation'   =>  ($data['StudentRegistration']['validation_type'] == null) ? 'NONE' : $data['StudentRegistration']['validation_type'],

         'validated_by'  => ($data['StudentRegistration']['validated_by'] == null) ? 'NONE' : $data['User']['last_name'].', '.$data['User']['first_name'].' '.$data['User']['middle_name'],

         'payment_id' => $data['Payment'][0]['id'],

       );

      }

    }

    // $totalCount = $this->Paginator->params()['paging']['StudentRegistration']['count'];

    $response = array(

      'ok'        => true,  

      'data'      => $datas,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentRegistration'],

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  


  public function api_validate($id = null){


    $main = $this->StudentRegistration->findById($id);

    $main['StudentRegistration']['isvalidated'] = 1;

    $main['StudentRegistration']['validated_by'] = $this->Session->read('Auth.User.id');

    $main['StudentRegistration']['validation_date'] = date('Y-m-d H:i:s');

    $main['StudentRegistration']['validation_type'] = $this->request->query['validation_type'];

    if ($this->StudentRegistration->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Has been successfully validated'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Validation', 'Validated',$main['StudentRegistration']['payment_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Cannot be validated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));


  }
 
  // public function view($id = null){

  //   $data = $this->ChartOfAccount->find('first', array(

  //     'contain' => array(
        
  //       'AccountGroup' => array(

  //         'conditions' => array(

  //           'AccountGroup.visible' => true

  //         ),

  //       ),
        
  //       'AccountClassification' => array(

  //         'conditions' => array(

  //           'AccountClassification.visible' => true

  //         ),

  //       ),
        
  //       'AccountCategory' => array(

  //         'conditions' => array(

  //           'AccountCategory.visible' => true

  //         ),

  //       ),
        
  //       'AccountSet' => array(

  //         'conditions' => array(

  //           'AccountCategory.visible' => true

  //         ),

  //       ),

  //     ),

  //     'conditions' => array(

  //       'ChartOfAccount.visible' => true,

  //       'ChartOfAccount.id'      => $id,

  //     )

  //   ));

  //   $data['ChartOfAccount']['active_view'] = $data['ChartOfAccount']['active'] ? 'True' : 'False';

  //   $data['ChartOfAccount']['fixed_amount_view'] = $data['ChartOfAccount']['fixed_amount'] ? 'True' : 'False';

  //   $response = array(

  //     'ok'   => true,

  //     'data' => $data,

  //   );
      
	// 	$this->set(array(

	// 		'response'   => $response,

	// 		'_serialize' => 'response'

	// 	));

	// }

  // public function add() {

  //   $main = $this->request->data['ChartOfAccount'];

  //   if($this->ChartOfAccount->save($main)) {

  //     $response = array(

  //       'ok'  =>true,

  //       'msg' =>'Chart Of Account has been successfully saved.',

  //       'data'=>$this->request->data

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Chart Of Account', 'Add',$main['code']); 
      
  //   } else {

  //     $response = array(

  //       'ok'  =>true,

  //       'data'=>$this->request->data,

  //       'msg' =>'Chart Of Account cannot saved this time.',

  //     );

  //   }

  //   $this->set(array(

  //     'response'=>$response,

  //     '_serialize'=>'response'

  //   ));

  // }  

  // public function edit($id = null){

  //   $main = $this->request->data['ChartOfAccount'];

  //   $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

  //   if($this->ChartOfAccount->save($main)) {

  //     $response = array(

  //       'ok'   => true,

  //       'msg'  => 'Chart Of Account has been successfully updated.',

  //       'data' => $this->request->data,

  //     );

  //     $this->loadModel('UserLog');

  //     $this->UserLog->addLogs('Chart Of Account', 'Edit',$main['code']); 

  //   }else{

  //     $response = array(

  //       'ok'  =>false,

  //       'msg' =>'Chart Of Account cannot be updated this time.',

  //       'data'=>$this->request->data,

  //     );

  //   }

  //   $this->set(array(

  //     'response'=>$response, 

  //     '_serialize'=>'response'

  //   ));

  // }

  public function delete($id = null) {

    $main = $this->StudentRegistration->findById($id);

    $main['StudentRegistration']['isvalidated'] = null;

    $main['StudentRegistration']['validated_by'] = null;

    $main['StudentRegistration']['validation_date'] = null;

    $main['StudentRegistration']['validation_type'] = null;

    if ($this->StudentRegistration->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'has been successfully Invalidated'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Validation', 'Invalidate',$main['StudentRegistration']['payment_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Cannot be Invalidated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}