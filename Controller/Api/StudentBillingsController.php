<?php

App::uses('AppController', 'Controller');

class StudentBillingsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'StudentBilling',

    'ChartOfAccount',

    'StudentBillingSub',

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

    $this->paginate = array('StudentBilling'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentBilling');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['StudentBilling']['id'],

         'code'         => $datas['StudentBilling']['code'],

         'student_no'   => $datas['Student']['student_no'],

         'student_name' => $datas[0]['full_name'],

         'date' => fdate($datas['StudentBilling']['date']),

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentBilling']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentBilling->find('first', array(

      'contain' => array(
        
        'StudentBillingSub' => array(

          'conditions' => array(

            'StudentBillingSub.visible' => true

          ),

        ),

        'Student' => array(

          'conditions' => array(

            'Student.visible' => true

          )

        )
            
      ),

      'conditions' => array(

        'StudentBilling.visible' => true ,

        'StudentBilling.id'      => $id,

      )

    ));


    // if(!empty($data['StudentBillingSub'])){

    //   foreach ($data['StudentBillingSub'] as $key => $value) {

    //     $data['StudentBillingSub'][$key]['active_view'] = $value['active'] ? 'True' : 'False';

    //   }

    // }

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

    $main = $this->request->data['StudentBilling'];

    $sub = $this->request->data['StudentBillingSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->StudentBilling->save($main)) {

      $id = $this->StudentBilling->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['student_billing_id'] = $id;

        }

        $this->StudentBillingSub->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Student Billing has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Billing', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Billing cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['StudentBilling'];

    $sub = $this->request->data['StudentBillingSub'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->StudentBilling->save($main)) {
    
      $this->StudentBillingSub->updateAll(

        array('StudentBillingSub.visible' => 0),

        array('StudentBillingSub.student_billing_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['student_billing_id'] = $id;

        }

        $this->StudentBillingSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Billing has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Billing', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Billing cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->StudentBilling->findById($id);

    if ($this->StudentBilling->hide($id)) {
    
      $this->StudentBillingSub->updateAll(

        array('StudentBillingSub.visible' => 0),

        array('StudentBillingSub.student_billing_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Billing has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Billing', 'Delete',$main['StudentBilling']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Billing cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}