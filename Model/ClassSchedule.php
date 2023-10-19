<?php

class ClassSchedule extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'CourseSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),

    'ClassEvent' => array(

      'foreignKey' => 'class_event_id'

    ),

    'Room' => array(

      'foreignKey' => 'room_id'

    ),

    'Employee' => array(

      'foreignKey' => 'faculty_id'

    ),

  );

  public function getAllSched($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

      ClassSchedule.id,

      Course.title,

      Room.room_name,

      Faculty.familyname,

      Faculty.fmiddlename,

      Faculty.givenname,

      ClassSchedule.day,

      ClassSchedule.start_time,

      ClassSchedule.end_time,

      BuildingStatus.status_name

      FROM

        class_schedules as ClassSchedule

      LEFT JOIN courses AS Course ON ClassSchedule.course_schedule_id = Course.id

      LEFT JOIN faculties AS Faculty ON ClassSchedule.faculty_id = Faculty.id

      LEFT JOIN rooms AS Room On ClassSchedule.room_id = Room.id

      LEFT JOIN building_statuses AS BuildingStatus ON ClassSchedule.statusId = BuildingStatus.id

      WHERE

        ClassSchedule.visible = true  AND 

          (

            Course.title LIKE  '%$search%' OR

            Room.room_name LIKE '%$search%' OR

            Faculty.familyname LIKE '%$search%' OR

            Faculty.givenname LIKE '%$search%'

          )


      ORDER BY 

        Course.title ASC
        
    ";

  }

  public function countAllSched($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        class_schedules as ClassSchedule

      LEFT JOIN courses AS Course ON ClassSchedule.course_schedule_id = Course.id

      LEFT JOIN faculties AS Faculty ON ClassSchedule.faculty_id = Faculty.id

      LEFT JOIN rooms AS Room On ClassSchedule.room_id = Room.id

      LEFT JOIN building_statuses AS BuildingStatus ON ClassSchedule.statusId = BuildingStatus.id

      WHERE

        ClassSchedule.visible = true  AND Course.title LIKE  '%$search%'
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSched($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSched($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}