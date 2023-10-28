<?php

App::uses('AppController', 'Controller');

class PaymentsController extends AppController {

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

    $conditions['student'] = 'StudentRegistration.student_id = NULL AND';

    if(isset($this->request->query['student_id'])){

      $student_id = $this->request->query['student_id'];

      $conditions['student'] = 'StudentRegistration.student_id = '.$student_id.' AND';

      $conditionsPrint .= '&student_id='.$student_id;

    }    

    $this->paginate = array('Payment'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra'  => array(

        'conditions' => $conditions,

        'type' => 'payment'

      )

    ));

    $tmpData = $this->paginate('Payment');


    // if(!empty($tmpData)){

    //   $this->loadModel('ScholarshipTagging');

    // $tagging = $this->ScholarshipTagging->find('first', array(

    //     'conditions' => array(

    //         'ScholarshipTagging.student_id' => $student_id,

    //         'ScholarshipTagging.scholarship_subtype_id = ScholarshipSubtype.id',

    //         'ScholarshipSubtype.scholarship_id = Scholarship.id',

    //         'OR' => array(

    //             'Scholarship.scholarship_category_id' => 1,

    //             'Scholarship.scholarship_category_id' => 3

    //         ),

    //         'ScholarshipTagging.academic_term_id' => $termID

    //     ),

    //     'fields' => 'ScholarshipTagging.id',

    // ));

    // $taggingIsNotEmpty = !empty($tagging);

    // }

    // debug($tmpData);

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['StudentRegistration']['id'],

         'assess_fee'   => $datas['StudentRegistration']['assess_fee'],

         'outstanding_balance'   => $datas['StudentRegistration']['outstanding_balance'],

         'actual_payment'   => $datas['StudentRegistration']['actual_payment'],

         'account_fees_id'   => $datas['StudentRegistration']['account_fees_id'],

         'program'   => $datas['CollegeProgram']['name'],

         'transaction'   => $datas['TransactionType']['description'],

         'year_term'   => $datas[0]['YearTerm'],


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


  public function view($id = null){

    $data = $this->StudentRegistration->find('first', array(

        'conditions' => array(

            'StudentRegistration.id' => $id,

            'StudentRegistration.visible' => true

        ),

        'contain' => array(

            'Student' => array(

                'conditions' => array(

                    'Student.visible' => true

                ),

                'CollegeProgram' => array(

                    'conditions' => array(

                        'CollegeProgram.visible' => true

                    )

                ),

                'College' => array(

                  'conditions' => array(

                    'College.visible' => true

                  )

                )

            ),

            'StudentAssessment' => array(

                'conditions' => array(

                    'StudentAssessment.visible' => true,

                    'StudentAssessment.active' => true

                ),

                'AccountFee' => array(

                  'conditions' => array(

                    'AccountFee.visible' => true

                  ),

                  'Account' => array(

                    'conditions' => array(

                      'Account.visible' => true

                    )

                  )

                )

            ),

          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            )

          ),

          'TransactionType' => array(

            'conditions' => array(

              'TransactionType.visible' => true

            )

          )

        )

    ));

    $total['total_assessment'] = 0;

    $total['outstanding_balance'] = floatval($data['StudentRegistration']['outstanding_balance']);

    $total['payment'] = floatval($data['StudentRegistration']['actual_payment']);

    foreach($data['StudentAssessment'] as $val){

      $total['total_assessment'] += $val['fee_amount'];

    }



    $payments = $this->Payment->find('all', array(

      'conditions' => array(

        'Payment.visible' => true,

        'Payment.active' => true,

        'Payment.student_id' => $data['StudentRegistration']['student_id'],

        'Payment.term_id' => $data['StudentRegistration']['year_term_id'],

        'Payment.transaction_type_id' => $data['StudentRegistration']['transaction_type_id'],

        'Payment.enrollment_id' => $data['StudentRegistration']['id']

      ),

      'contain' => array(

        'PaymentMode' => array(

          'conditions' => array(

            'PaymentMode.visible' => true 

          )

        )

      )


    ));


    $conditions = array(

        'Payment.student_id' => $data['StudentRegistration']['student_id'],

        'Payment.active' => true,

        'Payment.term_id' => $data['StudentRegistration']['year_term_id'],

        'Payment.transaction_type_id' => $data['StudentRegistration']['transaction_type_id'],

        'Payment.enrollment_id' => $data['StudentRegistration']['id']
    );

    $ispaid = $this->Payment->hasAny($conditions);


    $response = array(

      'ok'   => true,

      'data' => $data,

      'total' => $total,

      'ispaid' => $ispaid,

      'payment' => $payments

    );
      
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }  
 
 
  public function add(){

    $data = $this->request->data;

    $sub = $this->request->data['PaymentDetail'];

    $data['Payment']['transaction_date'] = fdate($data['Payment']['transaction_date'], 'Y-m-d H:i:s');

    $data['Payment']['student_id'] = $data['Main']['student_id'];

    $data['Payment']['term_id'] = $data['Main']['academic_term_id'];

    $data['Payment']['year_term_id'] = $data['Main']['year_term_id'];

    $data['Payment']['enrollment_id'] = $data['Main']['id'];

    $data['Payment']['cash_tentered'] = floatval($data['Payment']['cash_received']);

    $data['Payment']['change'] = floatval($data['Payment']['change']);

    if(isset($data['Payment']['payment_mode']) && $data['Payment']['payment_mode'] == true){

      $data['Payment']['payment_mode_id'] = 2;

    }else{

        $data['Payment']['payment_mode_id'] = 1;

        $data['Payment']['check_no'] = null;
    }

    if($this->Payment->save($data)) {

      $payment_id = $this->Payment->getLastInsertId();

      $subs = array();

      if(!empty($sub)){

        foreach ($sub as $key => $value) {
          
          $subs[$key]['payment_id'] = $payment_id;

          $subs[$key]['student_id'] = $data['Main']['academic_term_id'];

          $subs[$key]['term_id'] = $data['Main']['academic_term_id'];

          $subs[$key]['year_term_id'] = $data['Main']['year_term_id'];

          $subs[$key]['credit'] = $value['AccountFee']['amount'];

          $subs[$key]['primary_refno'] = $data['Payment']['primary_refno'];

          $subs[$key]['first_payment'] = $value['AccountFee']['amount'];

          $subs[$key]['actual_payment'] = $value['AccountFee']['amount'];

          $subs[$key]['account_id'] = $value['AccountFee']['account_id'];

          $subs[$key]['server_date'] = fdate($data['Payment']['transaction_date'], 'Y-m-d');

          $subs[$key]['transaction_date'] = fdate($data['Payment']['transaction_date'], 'Y-m-d');

          $subs[$key]['student_registration_id'] = $data['Main']['id'];

          $subs[$key]['remarks'] = $data['Payment']['remarks'];

          $subs[$key]['payor'] = $data['Payment']['payor_name'];

        }

        $this->PaymentDetail->savemany($subs);
         
      }

      $this->StudentRegistration->updateAll(

          array(

            'StudentRegistration.outstanding_balance' => $data['Main']['outstanding_balance'] - $data['Main']['assess_fee'],

            'StudentRegistration.actual_payment' => $data['Main']['assess_fee'],

            'StudentRegistration.isfullypaid' => true
        ),

          array(

            'StudentRegistration.id' => $data['Main']['id']

        )

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Payment has been successfully saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payment Management', 'Full Payment',$data['Payment']['primary_refno']); 
      
    } else {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

        'msg'  => 'Payment cannot saved this time.',

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  } 

  public function api_partial_payment(){

    $data = $this->request->data;

    $data['Payment']['transaction_date'] = fdate($data['Payment']['transaction_date'], 'Y-m-d H:i:s');

    $data['Payment']['student_id'] = $data['Main']['student_id'];

    $data['Payment']['term_id'] = $data['Main']['academic_term_id'];

    $data['Payment']['year_term_id'] = $data['Main']['year_term_id'];

    $data['Payment']['enrollment_id'] = $data['Main']['id'];

    $data['Payment']['cash_tentered'] = floatval($data['Payment']['cash_received']);

    $data['Payment']['change'] = floatval($data['Payment']['change']);

    if(isset($data['Payment']['payment_mode']) && $data['Payment']['payment_mode'] == true){

      $data['Payment']['payment_mode_id'] = 2;

    }else{

        $data['Payment']['payment_mode_id'] = 1;

        $data['Payment']['check_no'] = null;
    }

    if($this->Payment->save($data)) {

      $this->StudentRegistration->updateAll(

          array(

            'StudentRegistration.outstanding_balance' => $data['Main']['outstanding_balance'] - $data['Payment']['amount'],

            'StudentRegistration.actual_payment' => $data['Payment']['amount'],

            'StudentRegistration.ispartiallypaid' => true
        ),

          array(

            'StudentRegistration.id' => $data['Main']['id']

        )

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Payment has been successfully saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Payment Management', 'Full Payment',$data['Payment']['primary_refno']); 
      
    } else {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

        'msg'  => 'Payment cannot saved this time.',

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }  

}