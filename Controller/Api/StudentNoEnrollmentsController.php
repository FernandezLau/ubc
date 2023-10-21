<?php

App::uses('AppController', 'Controller');

class StudentNoEnrollmentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Student',

    'StudentProfile',

    'StudentRegistration',

    'StudentAssessment',

    'StudentLedger',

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

    $term = $this->AcademicTerm->find('all', array(

        'conditions' => array(

          'AcademicTerm.active' => true,

          'AcademicTerm.visible' => true

        ),

        'order' => array(

          'AcademicTerm.id' => 'ASC',

        ),

        'limit' => 1

      ));


    // var_dump($term[0]['AcademicTerm']['id']);

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $registration = $this->StudentRegistration->find('all', array(

          'conditions' => array(

            'StudentRegistration.academic_term_id' => $term[0]['AcademicTerm']['id'],

            'StudentRegistration.visible' => true,

            'StudentRegistration.student_id' => $datas['Student']['id']

          ),

        ));

        if(count($registration)==0){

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
 

  public function delete($id = null) {

    $main = $this->Student->findById($id);

    // var_dump($main);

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