<?php

App::uses('AppController', 'Controller');

class ScheduleCourseByFacultiesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Employee',

    'CollegeProgram',

    'ScheduleCourseSchedule',

    'ScheduleCourseClass'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function api_faculty(){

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

    $this->paginate = array('Employee'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Employee');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Employee']['id'],

         'code'         => $datas['Employee']['code'],

         'family_name'  => $datas['Employee']['family_name'],

         'given_name'   => $datas['Employee']['given_name'],

         'middle_name'  => $datas['Employee']['middle_name'],

         'gender'       => $datas['Employee']['gender_tmp'],

         'academic_rank'=> $datas['Employee']['academic_rank'],

         'college'      => $datas['Employee']['college'],

         'name'         => $datas['Employee']['full_name'],

         'active'       => $datas['Employee']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Employee']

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

    $conditions['faculty_id'] = '';

    $faculty = '';

    if(isset($this->request->query['faculty_id'])){

      $faculty_id = $this->request->query['faculty_id'];

      $facultyData = $this->Employee->findById($faculty_id);

      $faculty = (is_null($facultyData['Employee']['code']) ? '(No employee number)' : $facultyData['Employee']['code']).' - '.$facultyData['Employee']['proper_name1'];
      
      $conditions['faculty_id'] = "AND CourseSchedule.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('ScheduleCourseSchedule'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScheduleCourseSchedule');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'         => $datas['CourseSchedule']['id'],

         'code'       => $datas['Course']['code'].' - '.$datas['Course']['title'],

         'class_name' => $datas['CourseSchedule']['class_name'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'faculty'   => $faculty,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ScheduleCourseSchedule']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function api_classes(){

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

    $conditions['faculty_id'] = '';

    $faculty = '';

    if(isset($this->request->query['faculty_id'])){

      $faculty_id = $this->request->query['faculty_id'];

      $facultyData = $this->Employee->findById($faculty_id);

      $faculty = (is_null($facultyData['Employee']['code']) ? '(No employee number)' : $facultyData['Employee']['code']).' - '.$facultyData['Employee']['proper_name1'];
      
      $conditions['faculty_id'] = "AND CourseSchedule.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('ScheduleCourseClass'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScheduleCourseClass');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $timestring1 = $datas['ClassSchedule']['start_time'];

        $count1 = strlen($timestring1);

        if($count1 == 3){

          $hour1 = '0'.substr($timestring1,0,1);

          $minute1 = substr($timestring1,1,3);

        }else{

          $hour1 = substr($timestring1,0,2);

          $minute1 = substr($timestring1,2,4);

        }

        $timestring2 = $datas['ClassSchedule']['end_time'];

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

        $types[] = array(

          'id'          => $datas['ClassSchedule']['class_id'],

          'course_schedule_id' => $datas['CourseSchedule']['id'],

          'course'      => $datas['Course']['code'].' - '.$datas['Course']['title'],

          'class_name'  => $datas['CourseSchedule']['class_name'],

          'class_event' => $datas['ClassEvent']['class_event'],

          'day'         => $datas[0]['day'],

          'start_time'  => $d1,

          'end_time'    => $d2,

          'building'    => $datas['Building']['code'].' - '.$datas['Building']['name'],

          'code'        => $datas['Room']['code'],

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'faculty'   => $faculty,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ScheduleCourseClass']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}