<?php

App::uses('AppController', 'Controller');

class StudentProfilesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'StudentProfile',

    'StudentAssessment',

    'StudentLedger',

    'PaymentDetail',

    'CorStudentRegistration',

    'AcademicTerm',

    'YearLevelTerm',

    'UserLog'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $header = '';

    $conditions['StudentProfile.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $conditionsPrint .= '&search='.$search;

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(StudentProfile.created) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(StudentProfile.created) >= '$start' AND DATE(StudentProfile.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }


    $this->paginate = array('StudentProfile'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentProfile');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['StudentProfile']['id'],

         'student_id'   => $datas['Student']['id'],

         'student_no'   => $datas['Student']['student_no'],

         'full_name'   => $datas[0]['full_name']

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentProfile']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentProfile->find('first', array(

      'contain' => array(
        
        'Student' => array(

          'conditions' => array(

            'Student.visible' => true

          ),

          'Department',

          'CollegeProgram',

          'College',

          'Curriculum'

        )

      ),

      'conditions' => array(

        'StudentProfile.visible' => true,

        'StudentProfile.id'      => $id,

      )

    ));

    $data['Student']['date_of_birth'] = !is_null($data['Student']['date_of_birth'])? date('m/d/Y', strtotime($data['Student']['date_of_birth'])):null;



    $regular = false;

    if($data['Student']['regular_yes']){

      $data['Student']['regular_yes'] = 'Yes';

    }else{
      $data['Student']['regular_yes'] = 'False';
    }

    if($data['Student']['year_level']=='1'){

      $data['Student']['year_level'] = 'First Year';

    }else if($data['Student']['year_level']=='2'){

      $data['Student']['year_level'] = 'Second Year';

    }else if($data['Student']['year_level']=='3'){

      $data['Student']['year_level'] = 'Third Year';

    }else if($data['Student']['year_level']=='4'){

      $data['Student']['year_level'] = 'Fourth Year';

    }else if($data['Student']['year_level']=='5'){

      $data['Student']['year_level'] = 'Fifth Year';

    }

    $student_id = $data['Student']['id'];

    $data['StudentLedger'] = $this->StudentLedger->find('first', array(

      'conditions' => array(

        'StudentLedger.visible' => true,

        'StudentLedger.student_id'      => $student_id,

      )

    ));



    // end onload functions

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

    $request = $this->request->data;

    $code = date('Y').rand(100, 99999);

    $main = array(

      'student_id'          => $request['Student']['id'],

      'account_fees_id'     => $request['Student']['feesID'],

      'academic_term_id'    => $request['Student']['academic_term_id'],

      'year_term_id'        => $request['Student']['year_term_id'],

      'assess_fee'          => $request['Student']['assess_fee'],
      
      'server_date'         => date('Y-m-d'),
      
      'transaction_date'    => date('Y-m-d'),

      'program_id'          => $request['Student']['program_id'],

      'college_id'          => $request['Student']['college_id'],

      'outstanding_balance' => $request['Student']['assess_fee'],

      'actual_payment'      => 0.00,

      'additional_balance'  => 0.00,

      'enrollment_transaction'  => 'E',

      'payment_refno'       => $code,

      'year_level'          => $request['Student']['year_level'],

      'transaction_type_id' => 1

    );

    $sub = $request['StudentAssessment'];

    if($this->StudentProfile->save($main)) {

      $id = $this->StudentProfile->getLastInsertId();

      if(!empty($sub)){
      
        $details = array();
        
        foreach ($sub as $key => $value) {

          $sub[$key]['student_registration_id'] = $id;

          $details[] = array(

            'student_id'              => $request['Student']['id'],

            'term_id'                 => $request['Student']['academic_term_id'],

            'year_term_id'            => $request['Student']['year_term_id'],

            'debit'                   => $value['fee_amount'],

            'primary_refno'           => $code,

            'account_id'              => $value['account_fees_id'],

            'server_date'             => date('Y-m-d'),

            'transaction_date'        => date('Y-m-d'),

            'student_registration_id' => $id

          );

        }

        $this->StudentAssessment->create();

        $this->StudentAssessment->savemany($sub);

        $this->PaymentDetail->create();

        $this->PaymentDetail->savemany($details);
      
      }

      $ledger = array(

        'student_id'         => $request['Student']['id'],

        'term_id'            => $request['Student']['academic_term_id'],

        'primary_refno'      => $code,

        'transaction_code'   => 'REG',

        'debit'              => $request['Student']['assess_fee'],

        'balance'            => $request['Student']['assess_fee'],

        'remarks'            => 'ENROLLMENT',

        'transaction_date'   => date('Y-m-d'),

        'credit'             => 0.00

      );

      $academic_term = $this->AcademicTerm->findById($request['Student']['academic_term_id']);

      $year_level = $this->YearLevelTerm->findById($request['Student']['year_term_id']);

      $this->StudentLedger->create();

      $this->StudentLedger->save($ledger);

      $cor = array(

        'student_id'         => $request['Student']['id'],

        'student_no'         => $request['Student']['student_no'],

        'last_name'          => $request['Student']['last_name'],

        'first_name'         => $request['Student']['first_name'],

        'middle_name'        => $request['Student']['middle_name'],

        'curriculum_id'      => $request['Student']['curriculum_id'],

        'curriculum_code'    => $request['Curriculum']['code'],

        'term'               => @$academic_term['AcademicTerm']['semester'],

        'school_year'        => @$academic_term['AcademicTerm']['school_year'],

        'year_term'          => $request['Student']['year_term_id'],

        'year_term_description' => @$year_level['YearLevelTerm']['id'],

        'student_registration_number' => @$year_level['YearLevelTerm']['description'],

        'program_id'         => $request['Student']['program_id'],

        'program_code'       => $request['CollegeProgram']['name'],

        'college_id'         => $request['Student']['college_id'],

        'college_name'       => $request['College']['name'],

        'academic_term_id'   => $request['Student']['academic_term_id'],

        'outstanding_balance'=> $request['Student']['assess_fee'],

        'actual_payment'     => 0.00,

        'additional_balance' => 0.00,

        'active'             => 0

      );

      $this->CorStudentProfile->create();

      $this->CorStudentProfile->save($cor);
      

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

        'msg' =>'Student Registration has been successfully saved.',

      );

    }else{
      
      $response = array(

        'ok'   => false,

        'data' => $this->request->data,

        'msg' =>'Student Registration cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Student'];

    $profile = $this->request->data['StudentProfile'];

    $main['date_of_birth'] = isset($main['date_of_birth'])? date('Y-m-d', strtotime($main['date_of_birth'])):null;

    if($this->Student->save($main)) {

      // save profile

      $profile['student_id'] = $id;

      $profile_save = $this->StudentProfile->save($profile);

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Detail has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Edit',$main['student_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Detail cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Student->findById($id);

    if ($this->Student->hide($id)) {

      $this->StudentProfile->updateAll(

        array('StudentProfile.visible' => 0),

        array('StudentProfile.student_id'=>$id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Detail has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Delete',$main['Student']['student_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Detail cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}