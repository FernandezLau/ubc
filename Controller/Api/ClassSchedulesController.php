<?php

App::uses('AppController', 'Controller');

class ClassSchedulesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public $uses = array(
    
    'ClassSchedule',

    'Employee',

    'UserLog'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('ClassSchedule'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions' => $conditions)

    ));

    $tmpData = $this->paginate('ClassSchedule');

    $cscheds = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $classsched) {

        $cscheds[] = array(

         'id'               => $classsched['ClassSchedule']['id'],

         'title'            => $classsched['Course']['title'],

         'room_name'        => $classsched['Room']['name'],

         'familyname'       => $classsched['Faculty']['familyname'],

         'fmiddlename'      => $classsched['Faculty']['fmiddlename'],

         'givenname'        => $classsched['Faculty']['givenname'],

         'facultyname'      => $classsched['Faculty']['givenname'] . " " . $classsched['Faculty']['familyname'],

         'day'              => $classsched['ClassSchedule']['day'],

         'start_time'       => $classsched['ClassSchedule']['start_time'],

         'end_time'         => $classsched['ClassSchedule']['end_time'],

         'active'           => $classsched['ClassSchedule']['active'] ? 'TRUE' : 'FALSE',

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $cscheds,

      'paginator' => $this->request->params['paging']['ClassSchedule']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->ClassSchedule->find('first', array(

      'contain' => array(

        'Employee' => array(

          'conditions' => array(

            'Employee.visible' => true,

          ),

        ),

        'CourseSchedule' => array(

          'conditions' => array(

            'CourseSchedule.visible' => true,

          ),

        ),

        'Room' => array(

          'Building' => array(

            'conditions' => array(

              'Building.visible' => true,

            ),

          ),

          'conditions' => array(

            'Room.visible' => true,

          ),

        ),

        'ClassEvent' => array(

          'conditions' => array(

            'ClassEvent.visible' => true,

          ),

        ),

      ),

      'conditions' => array(

        'ClassSchedule.visible' => true ,

        'ClassSchedule.id' => $id,

      )

    ));

    $data['ClassScheduleOld'] = $data['ClassSchedule'];

    $timestring1 = $data['ClassSchedule']['start_time'];

    $count1 = strlen($timestring1);

    if($count1 == 3){

      $hour1 = '0'.substr($timestring1,0,1);

      $minute1 = substr($timestring1,1,3);

    }else{

      $hour1 = substr($timestring1,0,2);

      $minute1 = substr($timestring1,2,4);

    }

    $timestring2 = $data['ClassSchedule']['end_time'];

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

    $data['ClassSchedule']['start_time'] = $d1;

    $data['ClassSchedule']['end_time'] = $d2;

    $data['ClassSchedule']['active_view'] = $data['ClassSchedule']['active'] ? 'True' : 'False';

    $data['ClassSchedule']['building'] = @$data['Room']['Building']['code'].' - '.@$data['Room']['Building']['name'];

    $data['ClassSchedule']['faculty'] = (!is_null($data['Employee']['code']) ? $data['Employee']['code'] : '   (No employee number)').' - '.$data['Employee']['full_name'];

    $course_schedule_id = $data['ClassSchedule']['course_schedule_id'];

    $class_event_id = $data['ClassSchedule']['class_event_id'];

    $room_id = $data['ClassSchedule']['room_id'];

    $schedule = $this->ClassSchedule->query("

      SELECT  

        GROUP_CONCAT((CASE WHEN ClassSchedule.day = '1' THEN 'Sunday'  WHEN ClassSchedule.day = '2' THEN 'Monday' WHEN ClassSchedule.day = '3' THEN 'Tuesday' WHEN ClassSchedule.day = '4' THEN 'Wednesday' WHEN ClassSchedule.day = '5' THEN 'Thursday' WHEN ClassSchedule.day = '6' THEN 'Friday' WHEN ClassSchedule.day = '7' THEN 'Saturday' ELSE 'Unknown day' END)) as day,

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

        ClassSchedule.start_time = '$timestring1' AND

        ClassSchedule.end_time = '$timestring2' AND

        ClassSchedule.course_schedule_id = $course_schedule_id AND

        ClassSchedule.class_event_id = $class_event_id AND

        ClassSchedule.room_id = $room_id

      GROUP BY

        groupings

    ");
    
    if(!empty($schedule)){

      foreach ($schedule as $key => $value) {

        $data['ClassSchedule']['day'] = $value[0]['day'];

      }

    }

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

    $main = $this->request->data['ClassSchedule'];

    $main['start_time'] = fdate($main['start_time'],'H').''.fdate($main['start_time'],'i');

    $main['end_time'] = fdate($main['end_time'],'H').''.fdate($main['end_time'],'i');

    if(@$main['faculty_id']){

      $faculty = $this->Employee->findById($main['faculty_id']);

      $main['faculty_name'] = $faculty['Employee']['full_name'];

    }

    $newMain = array();

    $count = 0;

    if(@$main['sunday_yes']){

      $count ++;

      $main['day'] = 1;

      $newMain[] = $main;
    
    }

    if(@$main['monday_yes']){

      $count ++;

      $main['day'] = 2;

      $newMain[] = $main;

    }

    if(@$main['tuesday_yes']){

      $count ++;

      $main['day'] = 3;

      $newMain[] = $main;

    }

    if(@$main['wednesday_yes']){

      $count ++;

      $main['day'] = 4;

      $newMain[] = $main;

    }

    if(@$main['thursday_yes']){

      $count ++;

      $main['day'] = 5;

      $newMain[] = $main;

    }

    if(@$main['friday_yes']){

      $count ++;

      $main['day'] = 6;

      $newMain[] = $main;

    }

    if(@$main['saturday_yes']){

      $count ++;

      $main['day'] = 7;

      $newMain[] = $main;

    }

    if($count <= 0){

      $main['day'] = 0;

      $newMain[] = $main;

    }

    $this->ClassSchedule->create();

    if($this->ClassSchedule->savemany($newMain)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Class Schedule has been successfully saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Class Schedule', 'Add'); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Class Schedule cannot be saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['ClassSchedule'];

    $old = $this->request->data['ClassScheduleOld'];

    $main['start_time'] = fdate($main['start_time'],'H').''.fdate($main['start_time'],'i');

    $main['end_time'] = fdate($main['end_time'],'H').''.fdate($main['end_time'],'i');

    if(@$main['faculty_id']){

      $faculty = $this->Employee->findById($main['faculty_id']);

      $main['faculty_name'] = $faculty['Employee']['full_name'];

    }

    $main['id'] = null;

    $newMain = array();

    $count = 0;

    if(@$main['sunday_yes']){

      $count ++;

      $main['day'] = 1;

      $newMain[] = $main;
    
    }

    if(@$main['monday_yes']){

      $count ++;

      $main['day'] = 2;

      $newMain[] = $main;

    }

    if(@$main['tuesday_yes']){

      $count ++;

      $main['day'] = 3;

      $newMain[] = $main;

    }

    if(@$main['wednesday_yes']){

      $count ++;

      $main['day'] = 4;

      $newMain[] = $main;

    }

    if(@$main['thursday_yes']){

      $count ++;

      $main['day'] = 5;

      $newMain[] = $main;

    }

    if(@$main['friday_yes']){

      $count ++;

      $main['day'] = 6;

      $newMain[] = $main;

    }

    if(@$main['saturday_yes']){

      $count ++;

      $main['day'] = 7;

      $newMain[] = $main;

    }

    if($count <= 0){

      $main['day'] = 0;

      $newMain[] = $main;

    }
  
    $this->ClassSchedule->updateAll(

      array('ClassSchedule.visible' => 0),

      array('ClassSchedule.start_time' => $old['start_time'],'ClassSchedule.end_time' => $old['end_time'],'ClassSchedule.course_schedule_id' => $old['course_schedule_id'],'ClassSchedule.class_event_id' => $old['class_event_id'],'ClassSchedule.room_id' => $old['room_id'],'ClassSchedule.faculty_id' => $old['faculty_id'])

    );

    $this->ClassSchedule->create();

    if($this->ClassSchedule->savemany($newMain)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Class Schedule type has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Class Schedule', 'Edit'); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Class Schedule cannot be updated this time.',

        'data'=> $this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ClassSchedule->findById($id);

    if ($this->ClassSchedule->updateAll(

      array('ClassSchedule.visible' => 0),

      array('ClassSchedule.start_time' => $main['ClassSchedule']['start_time'],'ClassSchedule.end_time' => $main['ClassSchedule']['end_time'],'ClassSchedule.course_schedule_id' => $main['ClassSchedule']['course_schedule_id'],'ClassSchedule.class_event_id' => $main['ClassSchedule']['class_event_id'],'ClassSchedule.room_id' => $main['ClassSchedule']['room_id'],'ClassSchedule.faculty_id' => $main['ClassSchedule']['faculty_id'])

    )) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Class Schedule has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Class Schedule', 'Delete',@$main['Course']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Class Schedule cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}