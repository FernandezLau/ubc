<?php

App::uses('AppController', 'Controller');

class ScheduleCourseByRoomsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'College',

    'CollegeProgram',

    'Building',

    'Room',

    'ScheduleCourseRoomSchedule',

    'ScheduleCourseRoomUtilization'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function api_colleges(){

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

    $this->paginate = array('College'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('College');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['College']['id'],

         'code'         => $datas['College']['code'],

         'name'         => $datas['College']['name'],

         'short_name'   => $datas['College']['short_name'],

         'year_established'   => $datas['College']['year_established'],

         'campus_name'  => $datas['College']['campus_name'],

         'registrar'    => $datas['College']['registrar'] ? 'True' : 'False',

         'self_enroll'  => $datas['College']['self_enroll'] ? 'True' : 'False',

         'active'       => $datas['College']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['College']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function api_buildings(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['Building.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Building.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $this->paginate = array('Building'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Building');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Building']['id'],

         'code'         => $datas['Building']['code'],

         'name'         => $datas['Building']['name'],

         'short_name'   => $datas['Building']['short_name'],  

         'description'  => $datas['Building']['description'],

         'floors'       => $datas['Building']['floors'],

         'campus'       => $datas['Campus']['name'],

         'college'      => $datas['College']['name'],

         'active'       => $datas['Building']['active'] ? 'True' : 'False',


       );

      }

    }

    $response = array(

      'ok'        =>  true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Building']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
  
  public function api_rooms(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['Building.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Building.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $conditions['building_id'] = '';

    if(isset($this->request->query['building_id'])){

      $building_id = $this->request->query['building_id'];

      $conditions['building_id'] = "AND Room.building_id = $building_id";

      $conditionsPrint .= '&building_id='.$building_id;

    }

    $this->paginate = array('Room'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Room');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Room']['id'],

         'code'         => $datas['Room']['code'],

         'name'         => $datas['Room']['name'],

       );

      }

    }

    $response = array(

      'ok'        =>  true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Room']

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

    $conditions['room_id'] = '';

    $room = '';

    if(isset($this->request->query['room_id'])){

      $room_id = $this->request->query['room_id'];

      $roomData = $this->Room->findById($room_id);

      $room = $roomData['Room']['code'];
      
      $conditions['room_id'] = "AND Room.id = $room_id";

      $conditionsPrint .= '&room_id='.$room_id;

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('ScheduleCourseRoomSchedule'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScheduleCourseRoomSchedule');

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

          'full_name'   => $datas[0]['full_name'],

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

      'room'      => $room,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ScheduleCourseRoomSchedule']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function api_utilizations(){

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

    $conditions['building_id'] = '';

    $building = '';

    if(isset($this->request->query['building_id'])){

      $building_id = $this->request->query['building_id'];

      $buildingData = $this->Building->findById($building_id);

      $building = $buildingData['Building']['code'].' - '.$buildingData['Building']['name'];
      
      $conditions['building_id'] = "AND Room.building_id = $building_id";

      $conditionsPrint .= '&building_id='.$building_id;

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('ScheduleCourseRoomUtilization'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScheduleCourseRoomUtilization');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $subData = explode(",",$datas['ClassSchedule']['subData']);

        $sunday = 0;

        $monday = 0;

        $tuesday = 0;

        $wednesday = 0;

        $thursday = 0;

        $friday = 0;

        $saturday = 0;

        $total = 0;

        if(!empty($subData)){

          foreach ($subData as $k => $v) {

            $time = explode("$",$v);

            $startTime = @$time[0];

            $endTime = @$time[1];

            $day = @$time[2];

            $startHours = floatval(@$time[0]) / 100;

            $endHours = floatval(@$time[1]) / 100;
            
            $difference = $endHours - $startHours;

            if($startTime != '' && $startTime !== ''){

              if ($startTime % 100 == 30 && $endTime % 100 == 0){
                
                $difference -= 0.5;
              
              }else if ($startTime % 100 == 0 && $endTime % 100 == 30){

                $difference += 0.5;

              }

              if($day == 1){

                $sunday += $difference;

              } else if($day == 2){

                $monday += $difference;

              } else if($day == 3){

                $tuesday += $difference;

              } else if($day == 4){

                $wednesday += $difference;

              } else if($day == 5){

                $thursday += $difference;

              } else if($day == 6){

                $friday += $difference;

              } else if($day == 7){

                $saturday += $difference;

              }

            }

          }

          $total = (floatval($sunday) + floatval($monday) + floatval($tuesday) + floatval($wednesday) + floatval($thursday) + floatval($friday)  + floatval($saturday));

        }

        $types[] = array(

          'id'          => $datas['Room']['id'],

          'name'        => $datas['Room']['code'].' - '.$datas['Room']['name'],

          'subData'     => $subData,

          'sunday'      => $sunday,

          'monday'      => $monday,

          'tuesday'     => $tuesday,

          'wednesday'   => $wednesday,

          'thursday'    => $thursday,

          'friday'      => $friday,

          'saturday'    => $saturday,

          'total'       => $total,

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'room'      => $building,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ScheduleCourseRoomUtilization']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}