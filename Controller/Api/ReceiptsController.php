<?php

App::uses('AppController', 'Controller');

class ReceiptsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

    public $uses = array(

    'Student',

    'Payment',

    'AcademicTerm',

    'StudentRegistration',

    'PaymentDetail'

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

    if(isset($this->request->query['student_id'])){

      $student_id = $this->request->query['student_id'];

      $conditions['student'] = 'Payment.student_id = '.$student_id;

      $conditionsPrint .= '&search='.$student_id;

    }

    $this->paginate = array('Payment'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'receipt'

      )

    ));

    $tmpData = $this->paginate('Payment');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Payment']['id'],

         'ref_no'           => $datas['Payment']['primary_refno'],

         'payor'           => $datas[0]['full_name'],

         'academic_term'   => $datas['AcademicTerm']['school_year'].' - '.$datas['AcademicTerm']['semester'],

         'transaction_date' => fdate($datas['Payment']['transaction_date'], 'm/d/Y'),

         'transaction_type' => $datas['TransactionType']['transaction_type'],

         'or_signatory' => $datas['Payment']['or_signatory'],

         'cashier' => $datas['Payment']['cashier_id'],

         'enrollment_id' =>$datas['Payment']['enrollment_id'],

         'student_id' => $datas['Payment']['student_id'],

         'term_id' => $datas['Payment']['term_id'],

         'year_term_id' => $datas['Payment']['year_term_id'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Payment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){



    $main = $this->Payment->findById($id);

    $subs = $this->request->data;

    $this->PaymentDetail->updateAll(

      array('PaymentDetail.visible' => 0),

      array('PaymentDetail.payment_id' => $id)

    );

    if(!empty($subs)){

      foreach ($subs as $key => $value) {
        
        $subs[$key]['payment_id'] = $id;

        $amount = str_replace(',', '', $subs[$key]['actual_payment']);

        $credit = str_replace(',', '', $subs[$key]['credit']);

        $first = str_replace(',', '', $subs[$key]['first_payment']);

        $subs[$key]['actual_payment'] = $amount;

        $subs[$key]['credit'] = $credit;

        $subs[$key]['first_payment'] = $first;

      }

          
      if ($this->PaymentDetail->savemany($subs)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'OR Details has been successfully updated'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Receipt OR Details', 'Update',$main['Payment']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'OR Details cannot be deleted this time.'

      );

    }
       
      
    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }  

  public function delete($id = null) {

    $main = $this->Payment->findById($id);

    if ($this->Payment->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Receipt has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Receipt Management', 'Delete',$main['Payment']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Receipt cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_edit_or($id = null) {

    $main = $this->Payment->findById($id);

    $primary_refno = $this->request->data['primary_refno'];
  
    $main['Payment']['primary_refno'] = $primary_refno;

    if ($this->Payment->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'OR number has been successfully updated'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Receipt Management', 'Delete',$main['Payment']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'OR number cannot be updated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }   
 
}