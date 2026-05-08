<?php

App::uses('AppController', 'Controller');

class StudentLedgersController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Student',

    'StudentLedger',

    'AcademicTerm',

    'SubjectList',

    'QuestionnaireEvaluated',

    'Evaluation',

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

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND Student.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['program_id'] = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND Student.program_id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }
    $conditions['year_level'] = '';

    if (isset($this->request->query['year_level'])) {

      $year_level = $this->request->query['year_level'];

      $conditions['year_level'] = "AND Student.year_level = $year_level";

      $conditionsPrint .= '&year_level='.$year_level;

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

        $id = $datas['Student']['id'];

        $ledgers = $this->StudentLedger->find('first', array(

            'conditions' => array(

              'StudentLedger.student_id' => $id,

              'StudentLedger.visible' => true

            ),

          ));

        
        if($ledgers!=null){
          // var_dump($ledgers);
          $types[] = array(

            'id'           => $datas['Student']['id'],

            'student_no'   => $datas['Student']['student_no'],

            'full_name'   => $datas['Student']['last_name'] .', '.$datas['Student']['first_name']. ' '.$datas['Student']['middle_name'],

            'program'   => $datas['Student']['program_name'],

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

  public function view($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(

        'StudentLedger' => array(

          'conditions' => array(

            'StudentLedger.visible' => true

          ),

          'order' => array(

            'StudentLedger.id' => 'ASC'

          )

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

        ),

      ),

      'conditions' => array(

        'Student.id' => $id,

        'Student.visible' => true

      )

    ));

    $academic_term = $this->AcademicTerm->find('all',array(

      'conditions' => array(

        'AcademicTerm.visible' => true,

      ),

      'order' => array(

        'AcademicTerm.chronological_order' => 'ASC'

      )

    ));

    $datas = array();

    if(!empty($academic_term)){

      foreach ($academic_term as $key => $value) {

        $tmp = array();
        
        if(!empty($data['StudentLedger'])){

          foreach ($data['StudentLedger'] as $keys => $values) {
            
            if($value['AcademicTerm']['id'] == $values['term_id']){

              $tmp[] = array(

                'primary_refno' => $values['primary_refno'],

                'transaction_date' => fdate($values['transaction_date'],'m/d/Y'),

                'debit' => $values['debit'],

                'credit' => $values['credit'],

                'balance' => $values['balance'],

                'transaction_code' => $values['transaction_code'],

              );

              $proceed = 1;

            }else{

              $proceed = 0;

            }

          }

        }

        if($proceed == 1){

          $datas[] = array(

            'academic_term' => $value['AcademicTerm']['school_year'].' '.$value['AcademicTerm']['semester'],

            'sub' => $tmp

          );

        }

      }

    }


    $response = array(

      'ok'   => true,

      'data' => $data,

      'datas' => $datas,

    );
      
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  } 

}