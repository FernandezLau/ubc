<?php

App::uses('AppController', 'Controller');

class ScheduleCourseByStudentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Student',

    'CollegeProgram',

    'SubjectList'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function api_students(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $header = '';

    $conditions['search'] = '';

    $conditions['view_by_student'] = true;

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

         'full_name'    => $datas['Student']['full_name'],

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
  
  public function api_schedules(){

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

    $student_conn = '';

    $student = '';

    if(isset($this->request->query['student_id'])){

      $student_id = $this->request->query['student_id'];

      $studentData = $this->Student->findById($student_id);

      $student = $studentData['Student']['student_no'].' - '.$studentData['Student']['full_name'];
      
      $student_conn = "AND SubjectList.student_id = $student_id";

      $conditionsPrint .= '&student_id='.$student_id;

    }

    $academic_term_conn = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $academic_term_conn = "AND SubjectList.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $tmpData = $this->SubjectList->query("

      SELECT 

        SubjectList.id

      FROM

        subject_lists as SubjectList LEFT JOIN

        course_schedules as CourseSchedule ON CourseSchedule.id = SubjectList.course_schedule_id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id LEFT JOIN

        rooms as Room ON Room.id = ClassSchedule.room_id

      WHERE

        SubjectList.visible = true $student_conn $academic_term_conn AND

        CourseSchedule.visible = true AND

        ClassSchedule.visible = true AND

        Course.visible = true AND

        ClassEvent.visible = true AND

        Employee.visible = true AND 

        Room.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.active = true

    ");

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'   => $datas['SubjectList']['id']

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'student'   => $student,

      'conditionsPrint' => $conditionsPrint,

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}