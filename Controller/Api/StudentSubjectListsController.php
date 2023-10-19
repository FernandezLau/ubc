<?php

App::uses('AppController', 'Controller');

class StudentSubjectListsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'StudentSubjectList',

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

    $this->paginate = array('StudentSubjectList'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentSubjectList');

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

      'paginator' => $this->request->params['paging']['StudentSubjectList']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $preConn['PreregistrationSubject.visible'] = true;

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $preConn['PreregistrationSubject.academic_term_id'] = $academic_term_id;
    
    }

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
        
        'PreregistrationSubject' => array(
        
          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => $preConn,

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

    if(!empty($data['PreregistrationSubject'])){

      foreach ($data['PreregistrationSubject'] as $key => $value) {
        
        if(is_null($value['course_schedule_id'])){

          $data['PreregistrationSubject'][$key]['course_schedule_id'] = 'NULL';

        }else{

          $data['PreregistrationSubject'][$key]['course_schedule_id'] = $value['CourseSchedule']['class_name'];

        }
        
        if(is_null($value['course_id'])){

          $data['PreregistrationSubject'][$key]['course_code'] = 'NULL';

          $data['PreregistrationSubject'][$key]['course_title'] = 'NULL';
          
        }else{

          $data['PreregistrationSubject'][$key]['course_code'] = $value['Course']['code'];

          $data['PreregistrationSubject'][$key]['course_title'] = $value['Course']['title'];

        }

        $data['PreregistrationSubject'][$key]['academic_term'] = @$value['AcademicTerm']['school_year'].' - '.@$value['AcademicTerm']['semester'];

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

  public function delete($id = null) {

    $main = $this->PreregistrationSubject->findById($id);

    if ($this->PreregistrationSubject->hide($id)) {

      $course = $this->Course->findById($main['PreregistrationSubject']['course_id']);

      $response = array(

        'ok'   => true,

        'msg'  => 'Preregistration Subject has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Subject List', 'Delete',@$course['Course']['code'].' :: '.@$course['Course']['title']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Preregistration Subject cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}