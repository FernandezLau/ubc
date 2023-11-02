<?php

App::uses('AppController', 'Controller');

class PrintAssessmentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'StudentRegistration',

    'StudentAssessment',

    'StudentLedger',

    'Student',

    'PaymentDetail',

    'CorStudentRegistration',

    'SubjectList',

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

    $conditions['StudentRegistration.visible'] = true;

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

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $conditionsPrint .= '&degree_id='.$degree_id;

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $this->paginate = array('Student'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Student');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Student']['id'],

         'student_no'   => $datas['Student']['student_no'],

         'first_name'   => $datas['Student']['first_name'],

         'middle_name'  => $datas['Student']['middle_name'],

         'last_name'    => $datas['Student']['last_name'],

         'college'      => $datas['Student']['c_name'],

         'program_name' => $datas['Student']['program_name'],

         'department_name' => $datas['Student']['department_name'],

         'year_level'   => $datas['Student']['year_level'],

         'no_registration' => $datas['Student']['no_registration'],

         'regular'      => $datas['Student']['regular_yes'] ? 'True' : 'False',

         'active'       => $datas['Student']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Student']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentRegistration->find('first', array(

      'contain' => array(

        'Student' => array(

          'conditions' => array(

            'Student.visible' => true

          ),

          'CollegeProgram'

        ),

        'AcademicTerm',


        'YearLevelTerm'

      ),

      'conditions' => array(

        'StudentRegistration.visible' => true,

        'StudentRegistration.student_id'      => $id,

      )

    ));

    // var_dump($data);

    $response = array(

      'ok'   => true,

      'data' => $data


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

    if($this->StudentRegistration->save($main)) {

      $id = $this->StudentRegistration->getLastInsertId();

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

      $this->CorStudentRegistration->create();

      $this->CorStudentRegistration->save($cor);
      
      $preregistration_subjects = $request['PreregistrationSubject'];

      $subject_list = array();

      if(!empty($preregistration_subjects)){

        foreach ($preregistration_subjects as $key => $value) {
            
          $subject_list[] = array(

            'course_schedule_id' => $value['course_schedule_id'],

            'academic_term_id' => $value['academic_term_id'],

            'student_id' => $value['student_id'],

          );

        }

      }

      $this->SubjectList->create();

      $this->SubjectList->savemany($subject_list);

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