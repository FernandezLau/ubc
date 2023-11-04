<?php

App::uses('AppController', 'Controller');

class CourseSchedulesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public $uses = array(

    'CourseSchedule',

    'CollegeBlock',

    'Employee',

    'ClassSchedule',

    'CollegeProgram',

    'SubjectList',

    'StudentRegistration',

    'ScholarshipTagging',

    'UserLog'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['CourseSchedule.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['course_id'] = '';

    if(isset($this->request->query['course_id'])){

      $course_id = $this->request->query['course_id'];

      $conditions['course_id'] = "AND CourseSchedule.course_id = $course_id";

      $conditionsPrint .= '&course_id='.$course_id;

    }

    $this->paginate = array('CourseSchedule'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CourseSchedule');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'          	=> $datas['CourseSchedule']['id'],

          'faculty'    	  => $datas['Employee']['full_name'],

     	    'class_name'    => $datas['CourseSchedule']['class_name'],

          'active'     	  => $datas['CourseSchedule']['active'] ? 'Yes' : 'No',


       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['CourseSchedule']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CourseSchedule->find('first', array(

      'contain' => array(

        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ),

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true

          ),

        ),

        'Course' => array(

          'conditions' => array(

            'Course.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CourseSchedule.visible' => true ,

        'CourseSchedule.id'      => $id,

      )

    ));

    $data['CourseSchedule']['active_view'] = $data['CourseSchedule']['active'] ? 'Yes' : 'No';

    $data['CourseSchedule']['min_size'] = intval($data['CourseSchedule']['min_size']);

    $data['CourseSchedule']['max_size'] = intval($data['CourseSchedule']['max_size']);

    $data['CourseSchedule']['term'] = $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'];

    $data['CourseSchedule']['cl_name'] = (is_null($data['CourseSchedule']['class_name']) || $data['CourseSchedule']['class_name'] == '') ? 'CL'.$data['CourseSchedule']['id'].'-'.$data['Course']['code'] : $data['CourseSchedule']['class_name'];
     $schedule = $this->ClassSchedule->query("

      SELECT  

        ClassSchedule.*,

        ClassEvent.class_event,

        Building.code as building_code,

        Building.name as building_name,

        Room.code as room_code,

        Room.name,

        Employee.code as employee_code,

        CONCAT(Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name,

        GROUP_CONCAT((CASE WHEN ClassSchedule.day = '1' THEN 'Sunday'  WHEN ClassSchedule.day = '2' THEN 'Monday' WHEN ClassSchedule.day = '3' THEN 'Tuesday' WHEN ClassSchedule.day = '4' THEN 'Wednesday' WHEN ClassSchedule.day = '5' THEN 'Thursday' WHEN ClassSchedule.day = '6' THEN 'Friday' WHEN ClassSchedule.day = '7' THEN 'Saturday' ELSE 'Unknown day' END)) as day,

        (CASE WHEN ClassSchedule.day = '1' THEN 'Sun'  WHEN ClassSchedule.day = '2' THEN 'Mon' WHEN ClassSchedule.day = '3' THEN 'Tue' WHEN ClassSchedule.day = '4' THEN 'Wed' WHEN ClassSchedule.day = '5' THEN 'Thu' WHEN ClassSchedule.day = '6' THEN 'Fri' WHEN ClassSchedule.day = '7' THEN 'Sat' ELSE 'Unknown day' END) as day2,

        CONCAT(ClassEvent.id,' - ',ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

      FROM

        class_schedules as ClassSchedule LEFT JOIN

        class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN

        rooms as Room ON Room.id = ClassSchedule.room_id LEFT JOIN

        buildings as Building ON Building.id = Room.building_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id

      WHERE 

        ClassEvent.visible = true AND

        ClassSchedule.visible = true AND

        Room.visible = true AND

        Building.visible = true AND

        Employee.visible = true AND

        ClassSchedule.course_schedule_id = $id

      GROUP BY

        groupings

      ORDER BY

        ClassSchedule.class_event_id ASC,

        ClassSchedule.start_time ASC,

        ClassSchedule.end_time ASC,

        Building.code ASC,

        Room.code ASC,

        Employee.family_name ASC,

        Employee.given_name ASC,

        Employee.middle_name ASC,

        ClassSchedule.day ASC

    ");
    
    if(!empty($schedule)){

      foreach ($schedule as $key => $value) {
        $day=[];
        if($value['ClassSchedule']['sunday_yes']){
          $day[]='Sunday';
        }

        if($value['ClassSchedule']['monday_yes']){
          $day[]='Monday';
        }

        if($value['ClassSchedule']['tuesday_yes']){
          $day[]='Tuesday';
        }

        if($value['ClassSchedule']['wednesday_yes']){
          $day[]='Wednesday';
        }

        if($value['ClassSchedule']['thursday_yes']){
          $day[]='Thursday';
        }

        if($value['ClassSchedule']['friday_yes']){
          $day[]='Friday';
        }

        if($value['ClassSchedule']['saturday_yes']){
          $day[]='Saturday';
        }

        $day = implode(', ', $day);

        $schedule[$key]['ClassSchedule']['day'] = $day;

        $schedule[$key]['ClassSchedule']['class_event'] = $value['ClassEvent']['class_event'];

        $schedule[$key]['ClassSchedule']['building'] = @$value['Building']['building_code'].' - '.@$value['Building']['building_name'];

        $schedule[$key]['ClassSchedule']['room'] = @$value['Room']['room_code'];

        $schedule[$key]['ClassSchedule']['faculty'] = (!is_null($value['Employee']['employee_code']) ? $value['Employee']['employee_code'] : '   (No employee number)').' - '.$value[0]['full_name'];

        $schedule[$key]['ClassSchedule']['faculty_no_id'] = $value[0]['full_name'];

        $timestring1 = $value['ClassSchedule']['start_time'];

        $count1 = strlen($timestring1);

        if($count1 == 3){

          $hour1 = '0'.substr($timestring1,0,1);

          $minute1 = substr($timestring1,1,3);

        }else{

          $hour1 = substr($timestring1,0,2);

          $minute1 = substr($timestring1,2,4);

        }

        $timestring2 = $value['ClassSchedule']['end_time'];

        $count2 = strlen($timestring2);

        if($count2 == 3){

          $hour2 = '0'.substr($timestring2,0,1);

          $minute2 = substr($timestring2,1,3);

        } else {

          $hour2 = substr($timestring2,0,2);

          $minute2 = substr($timestring2,2,4);

        }

        $start = $hour1.':'.$minute1;      

        $end = $hour2.':'.$minute2;

        $d1 = fdate($start,'h:i A');

        $d2 = fdate($end,'h:i A');

        $schedule[$key]['ClassSchedule']['start_time_tmp'] = $d1;

        $schedule[$key]['ClassSchedule']['end_time_tmp'] = $d2;

        $schedule[$key]['ClassSchedule']['schedule'] = @$value[0]['day2'].' '.$d1.' - '.$d2.' '.$value['Room']['name'];

      }

    }

    $data['ClassSchedule'] = !empty($schedule) ? Set::extract('{}.ClassSchedule',$schedule) : array();

    // getting class list

    $academic_term = '';

    $academic_term_scho = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $academic_term = "AND SubjectList.academic_term_id = $academic_term_id";

      $academic_term_scho = "AND ScholarshipTagging.academic_term_id = $academic_term_id";

    }

    $list = $this->SubjectList->query("SELECT * FROM (

      SELECT 

        SubjectList.id,

        SubjectList.student_id,

        Student.student_no,

        Student.regular_yes,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

        CONCAT('[',CollegeProgram.id,']::',CollegeProgram.code) as program_name

      FROM

        subject_lists as SubjectList LEFT JOIN

        students as Student ON Student.id = SubjectList.student_id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = Student.program_id

      WHERE 

        SubjectList.visible = true AND

        Student.visible = true AND

        CollegeProgram.visible = true AND

        SubjectList.course_schedule_id = $id $academic_term

    ) as ClassList");

    if(!empty($list)){

      foreach ($list as $key => $value) {

        $student_id = $value['ClassList']['student_id'];

        $list[$key]['ClassList']['isofficiallyenrolled'] = false;

        $list[$key]['ClassList']['scholar'] = false;

        $registration = $this->StudentRegistration->query("

          SELECT 

            StudentRegistration.id,

            StudentRegistration.isofficiallyenrolled

          FROM

            student_registrations as StudentRegistration 

          WHERE

            StudentRegistration.visible = true AND

            StudentRegistration.student_id = $student_id

          ORDER BY

            StudentRegistration.id DESC

        ");

        if(!empty($registration)){

          $list[$key]['ClassList']['isofficiallyenrolled'] = $registration[0]['StudentRegistration']['isofficiallyenrolled'] == 0 ? false : true;

        }

        $scholarship = $this->ScholarshipTagging->query("

          SELECT 

            ScholarshipTagging.id

          FROM

            scholarship_taggings as ScholarshipTagging 

          WHERE

            ScholarshipTagging.visible = true AND

            ScholarshipTagging.student_id = $student_id $academic_term_scho

        ");

        if(!empty($scholarship)){

          $list[$key]['ClassList']['scholar'] = true;

        }

      }

    }

    $data['ClassList'] = !empty($list) ? Set::extract('{}.ClassList',$list) : array();
    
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

    $main = $this->request->data['CourseSchedule'];

    if(@$main['by_faculty']){

      $faculty = $this->Employee->findById($main['faculty_id']);

      $main['faculty_name'] = $faculty['Employee']['full_name'];

    }

    if($this->CourseSchedule->save($main)) {

      $id = $this->CourseSchedule->getLastInsertId();

      if(!is_null($main['program_id'])){

        $program_id = @$main['program_id'];

        $program = $this->CollegeProgram->query("

          SELECT 

            CollegeDepartmentProgram. college_department_id ,

            CollegeProgram.id,

            CollegeProgram.college_id 

          FROM

            college_department_programs as CollegeDepartmentProgram LEFT JOIN 

            college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id

          WHERE

            CollegeDepartmentProgram.visible = true AND

            CollegeProgram.visible = true AND

            CollegeProgram.id = $program_id

          GROUP BY

            CollegeProgram.id

        ");

      }

      $this->CollegeBlock->create();

      $this->CollegeBlock->save(array(

        'course_schedule_id'     => $id,

        'code'                   => @$main['class_name'],

        'academic_term_id'       => @$main['academic_term_id'],

        'college_id'             => @$program[0]['CollegeProgram']['college_id'],

        'department_id'          => @$program[0]['CollegeDepartmentProgram']['college_department_id'],

        'program_id'             => @$main['program_id'],

        'type'                   => 'Block'

      ));

      $cid = $this->CollegeBlock->getLastInsertId();

      $this->CourseSchedule->create();

      $this->CourseSchedule->save(array(

        'id'        => $id,

        'block_id'  => $cid,

      ));

      $response = array(

        'ok'  =>true,

        'msg' =>'Course Schedule has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Schedule Management', 'Add',$main['course_id']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Course Schedule cannot saved this time.',

      );

    }

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Course Schedule cannot saved this time.',

      );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CourseSchedule'];

    if(@$main['by_faculty']){

      $faculty = $this->Employee->findById($main['faculty_id']);

      $main['faculty_name'] = $faculty['Employee']['full_name'];

    }

    if($this->CourseSchedule->save($main)) {
    
      $this->CollegeBlock->updateAll(

        array('CollegeBlock.visible' => 0),

        array('CollegeBlock.course_schedule_id' => $id)

      );

      $this->CollegeBlock->create();

      $this->CollegeBlock->save(array(

        'course_schedule_id'     => $id,

        'code'                   => $main['class_name'],

      ));

      $cid = $this->CollegeBlock->getLastInsertId();

      $this->CourseSchedule->create();

      $this->CourseSchedule->save(array(

        'id'        => $id,

        'block_id'  => $cid,

      ));

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Schedule has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Schedule Management', 'Edit',$main['course_id']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Course Schedule cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CourseSchedule->findById($id);

    if ($this->CourseSchedule->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Course Schedule has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Course Schedule Management', 'Edit',$main['CourseSchedule']['course_id']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Course Schedule cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_update_schedule(){

    $search = $this->request->data['Search'];

    $class_list = $this->request->data['ClassList'];

    if(!empty($class_list)){

      foreach ($class_list as $key => $value) {
      
        if(@$value['transfer']){

          $subject_list_id = $value['id'];

          $course_schedule_id = $search['course_schedule_id'];

          $new_course_schedule_id = $search['curriculum_course_id'];

          $update = $this->SubjectList->query("

            UPDATE 

              subject_lists as SubjectList 

            SET 

              SubjectList.course_schedule_id = $new_course_schedule_id 

            WHERE 

              SubjectList.id = $subject_list_id AND 

              SubjectList.course_schedule_id = $course_schedule_id

          ");

        }

      }

    }

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Edit Student Shedule Management', 'Edit'); 

    $response = array(

      'ok'   => true,

      'msg'  => 'Course Schedule has been successfully updated.',

      'data' => $this->request->data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }
   
}