<?php

App::uses('AppController', 'Controller');

class AdminStudentRegistrationsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'AdminStudentRegistration',

    'College',

    'Degree',

    'Student',

    'StudentProfile',

    'ClassSchedule',

    'StudentRegistration',

    'SubjectList',

    'Evaluation',

    'PreregistrationSubject',

    'AcademicTerm',

    'YearLevelTerm',

    'TableOfFee',

    'CollegeProgram',

    'CurriculumCourse',

    'Course',

    'ScholarshipTagging',

    'PaymentDetail',

    'StudentLedger',

    'UserLog'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $header = '';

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

    $this->paginate = array('AdminStudentRegistration'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AdminStudentRegistration');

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

      'paginator' => $this->request->params['paging']['AdminStudentRegistration']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'StudentRegistration' => array(
      
          'YearLevelTerm' => array(

            'conditions' => array(

              'YearLevelTerm.visible' => true,

            ),

          ),
      
          'TableOfFee' => array(

            'conditions' => array(

              'TableOfFee.visible' => true,

            ),

          ),
      
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true,

            ),

          ),

          'conditions' => array(

            'StudentRegistration.visible' => true,

          ),

        ),
        
        'CollegeDepartmentProgram' => array(
        
          'CollegeDepartment' => array(
        
            'Department' => array(

              'conditions' => array(

                'Department.visible' => true,

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true,

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    $data['Student']['date_of_birth'] = !is_null($data['Student']['date_of_birth'])? date('m/d/Y', strtotime($data['Student']['date_of_birth'])):null;

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $value) {

        if($value['year_level'] == 1){
  
          $data['StudentRegistration'][$key]['year_term'] = 'First Year'.' '.@$value['AcademicTerm']['semester'];
          
        }elseif($value['year_level'] == 2){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Second Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 3){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Third Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 4){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Fourth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 5){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Fifth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 6){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Sixth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 7){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Seventh Year'.' '.@$value['AcademicTerm']['semester'];

        }
  
        $data['StudentRegistration'][$key]['template'] = $value['TableOfFee']['code'];

        $data['StudentRegistration'][$key]['academic_term'] = @$value['AcademicTerm']['school_year'].' - '.@$value['AcademicTerm']['semester'];

        if($value['outstanding_balance'] < 0){
  
          $data['StudentRegistration'][$key]['balance'] = -1 * float($value['outstanding_balance']);
          
        }else{
  
          $data['StudentRegistration'][$key]['balance'] = $value['outstanding_balance'];

        }

        if($value['transaction_type_id'] == 1){

          $scholar = $this->ScholarshipTagging->find('first',array(

            'contain' => array(

              'ScholarshipSub' => array(

                'conditions' => array(

                  'ScholarshipSub.visible' => true,

                ),

              ),

            ),

            'conditions' => array(

              'ScholarshipTagging.visible' => true,

              'ScholarshipTagging.student_id' => $id,

              'ScholarshipTagging.academic_term_id' => $value['academic_term_id']

            ),

          ));

          if(empty($scholar)){

            $sc = '-';

          }else{

            $sc = $scholar['ScholarshipSub']['subtype_name'];

          }

        }else{

          $sc = '-';

        }
  
        $data['StudentRegistration'][$key]['scholar'] = $sc;

        // LEDGER

        $ledger = $this->StudentLedger->find('all',array(

          'conditions' => array(

            'StudentLedger.visible' => true,

            'StudentLedger.is_active' => true,

            'StudentLedger.student_id' => $id,

            'StudentLedger.term_id' => $value['academic_term_id']
            
          ),

          'order' => array(

            'StudentLedger.id' => 'ASC'

          ),

        ));
        
        if(!empty($ledger)){

          foreach ($ledger as $k => $v) {

            $ledger[$k]['StudentLedger']['transaction_date'] = fdate($v['StudentLedger']['transaction_date'],'m/d/Y h:i A');

            if($v['StudentLedger']['balance'] < 0){
      
              $ledger[$k]['StudentLedger']['balance'] = -1 * float($v['StudentLedger']['balance']);
              
            }else{
      
              $ledger[$k]['StudentLedger']['balance'] = $v['StudentLedger']['balance'];

            }

            //LEDGER DETAILS

            $primary_refno = $v['StudentLedger']['primary_refno'];

            $payment = $this->PaymentDetail->find('all',array(

              'contain' => array(

                'AccountFee' => array(

                  'ChartOfAccount' => array(

                    'conditions' => array(

                      'ChartOfAccount.visible' => true

                    ),

                  ),

                  'conditions' => array(

                    'AccountFee.visible' => true

                  ),

                ),

              ),

              'conditions' => array(

                'PaymentDetail.visible' => true,

                'PaymentDetail.primary_refno' => $primary_refno,

                'PaymentDetail.active' => true

              ),

            ));

            if(empty($payment)){

              $payment = $this->PaymentDetail->find('all',array(

                'contain' => array(

                  'AccountFee' => array(

                    'ChartOfAccount' => array(

                      'conditions' => array(

                        'ChartOfAccount.visible' => true

                      ),

                    ),

                    'conditions' => array(

                      'AccountFee.visible' => true

                    ),

                  ),

                ),

                'conditions' => array(

                  'PaymentDetail.visible' => true,

                  'PaymentDetail.student_id' => $id,

                  'PaymentDetail.active'  => true,

                  'PaymentDetail.term_id' => $v['StudentLedger']['term_id'],

                  'PaymentDetail.remarks LIKE' => "%SCH%",

                  'OR'  => array(

                    'PaymentDetail.primary_refno' => '',

                    'PaymentDetail.primary_refno' => NULL,

                  ),

                ),

              ));
            
            }

          }

          $total_amount = 0;

          if(!empty($payment)){

            foreach ($payment as $i => $pay) {
              
              $payment[$i]['AccountFee']['account'] = @$pay['AccountFee']['ChartOfAccount']['code'].'::'.@$pay['AccountFee']['ChartOfAccount']['name'];

              $payment[$i]['PaymentDetail']['showBtn'] = false;

              if(is_null($pay['PaymentDetail']['payment_id'])){

                if($pay['PaymentDetail']['remarks'] != 'SCH' && $pay['PaymentDetail']['remarks'] != 'REF' && $pay['PaymentDetail']['remarks'] != 'CRE'){

                  $payment[$i]['PaymentDetail']['showBtn'] = true;

                }    

                if($pay['PaymentDetail']['remarks'] == 'SCH' || $pay['PaymentDetail']['remarks'] == 'REF' || $pay['PaymentDetail']['remarks'] == 'CRE'){

                  $total_amount += floatval($pay['credit']);

                  if($pay['PaymentDetail']['remarks'] == 'SCH'){

                    $remarks = 'Scholarship';

                  } else if ($pay['PaymentDetail']['remarks'] == 'REF'){

                    $remarks = 'Refund';

                  } else {

                    $remarks = 'Credit';

                  }
              
                  $payment[$i]['PaymentDetail']['amount'] = $pay['PaymentDetail']['credit'];
              
                  $payment[$i]['PaymentDetail']['remarks'] = $remarks;

                }else{

                  $total_amount += floatval($pay['PaymentDetail']['debit']);
              
                  $payment[$i]['PaymentDetail']['amount'] = $pay['PaymentDetail']['debit'];
              
                  $payment[$i]['PaymentDetail']['remarks'] = '--';

                }

              }else{

                $total_amount += floatval($pay['PaymentDetail']['credit']);
              
                $payment[$i]['PaymentDetail']['amount'] = $pay['PaymentDetail']['credit'];
            
                $payment[$i]['PaymentDetail']['remarks'] = '--';

              }

              $payment[$i]['PaymentDetail']['transaction_date'] = fdate($v['StudentLedger']['transaction_date'],'m/d/Y');

            }

          }

          $ledger[$key]['PaymentDetail'] = $payment;

        }

        $data['StudentRegistration'][$key]['StudentLedger'] = !empty($ledger) ? $ledger : array();

      }

    }

    $response = array(

      'ok'   => true,

      'data' => $data

    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function api_delete_account($id = null) {

    $main = $this->PaymentDetail->findById($id);

    if ($this->PaymentDetail->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Registration', 'Delete',$main['PaymentDetail']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_update_account($id = null) {

    $main = $this->PaymentDetail->findById($id);

    $data = $this->request->data;

    $datax['id'] = $id;

    $datax['active'] = true;

    $datax['debit'] = $data['amount'];

    if ($this->PaymentDetail->save($datax)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account has been successfully updated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Registration', 'Update',$main['PaymentDetail']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account cannot be updated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_hide_account($id = null) {

    $main = $this->PaymentDetail->findById($id);

    $data = $this->request->data;

    $datax['id'] = $id;

    $datax['active'] = false;

    if ($this->PaymentDetail->save($datax)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Account has been successfully hid.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Registration', 'Hide',$main['PaymentDetail']['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Account cannot be hid this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_update_assessment_details($id = null) {

    $data = $this->request->data;

    if ($this->StudentRegistration->save($data)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Assessment details has been successfully updated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Assessment Details', 'Update',$data['id']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Assessment details cannot be updated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_update_transaction_details($id = null) {

    $data = $this->request->data;

    if ($this->StudentLedger->save($data)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Transcation details has been successfully updated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Transaction Details', 'Update',$data['primary_refno']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Transcation details cannot be updated this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}