<?php

class ScheduleCourseRoomUtilization extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllUtilization($conditions=array()){

    $search = @$conditions['search'];

    $building_id = @$conditions['building_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT

        Room.*,

        ClassSchedule.subData

      FROM

        rooms as Room LEFT JOIN

        (

          SELECT 

            ClassSchedule.room_id,

            GROUP_CONCAT(CONCAT(ClassSchedule.start_time,'$',ClassSchedule.end_time,'$',ClassSchedule.day)) as subData

          FROM

            class_schedules as ClassSchedule LEFT JOIN 

            course_schedules as CourseSchedule ON CourseSchedule.id = ClassSchedule.course_schedule_id LEFT JOIN 

            courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN 

            class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN 

            employees as Employee ON Employee.id = ClassSchedule.faculty_id

          WHERE 

            ClassSchedule.visible = true $academic_term_id AND

            CourseSchedule.visible = true AND

            Course.visible = true AND

            ClassEvent.visible = true AND

            ClassSchedule.active = true

          GROUP BY

            ClassSchedule.room_id

          ORDER BY

            Course.code ASC,

            ClassEvent.class_event ASC,
            
            ClassSchedule.start_time ASC,

            ClassSchedule.end_time ASC,

            ClassSchedule.day ASC

        ) as ClassSchedule ON ClassSchedule.room_id = Room.id

      WHERE

        Room.visible = true $building_id AND

        (

          Room.code       LIKE  '%$search%' OR

          Room.name       LIKE  '%$search%'

        )

      GROUP BY

        Room.id

      ORDER BY 

        Room.code ASC
        
    ";

  }

  public function countAllUtilization($conditions = array()) {

    $search = @$conditions['search'];

    $building_id = @$conditions['building_id'];

    $room_id = @$conditions['room_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Room.id

      FROM

        rooms as Room

      WHERE

        Room.visible = true $building_id AND

        (

          Room.code       LIKE  '%$search%' OR

          Room.name       LIKE  '%$search%'

        )

      GROUP BY

        Room.id

    ) as CourseSchedule ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllUtilization($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllUtilization($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}