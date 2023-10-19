<?php

class ScheduleCourseRoomSchedule extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllCurriculum($conditions=array()){

    $search = @$conditions['search'];

    $room_id = @$conditions['room_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT

        CourseSchedule.*,

        Course.*,

        ClassEvent.class_event,

        ClassSchedule.id as class_id,

        ClassSchedule.start_time,

        ClassSchedule.end_time,

        Building.code,

        Building.name,

        Room.code,

        GROUP_CONCAT((CASE WHEN ClassSchedule.day = '1' THEN 'Sunday'  WHEN ClassSchedule.day = '2' THEN 'Monday' WHEN ClassSchedule.day = '3' THEN 'Tuesday' WHEN ClassSchedule.day = '4' THEN 'Wednesday' WHEN ClassSchedule.day = '5' THEN 'Thursday' WHEN ClassSchedule.day = '6' THEN 'Friday' WHEN ClassSchedule.day = '7' THEN 'Saturday' ELSE 'Unknown day' END)) as day,

        CONCAT(ClassEvent.id,' - ',ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings,

        CONCAT(IFNULL(Employee.code,'No employee number'),' - ',Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

      FROM

        course_schedules as CourseSchedule LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN

        rooms as Room ON Room.id = ClassSchedule.room_id LEFT JOIN

        buildings as Building ON Building.id = Room.building_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id

      WHERE

        CourseSchedule.visible = true $room_id $academic_term_id AND

        Course.visible = true AND

        ClassSchedule.visible = true AND

        ClassEvent.visible = true AND

        Employee.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.active = true AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          CourseSchedule.class_name       LIKE  '%$search%'

        )

      GROUP BY

        groupings

      ORDER BY 

        Course.code ASC,

        CourseSchedule.class_name ASC,

        ClassEvent.class_event
        
    ";

  }

  public function countAllCurriculum($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $room_id = @$conditions['room_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        CourseSchedule.id,

        CONCAT(ClassEvent.id,' - ',ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

      FROM

        course_schedules as CourseSchedule LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN

        rooms as Room ON Room.id = ClassSchedule.room_id LEFT JOIN

        buildings as Building ON Building.id = Room.building_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id

      WHERE

        CourseSchedule.visible = true $room_id $academic_term_id AND

        Course.visible = true AND

        ClassSchedule.visible = true AND

        ClassEvent.visible = true AND

        Room.visible = true AND

        Building.visible = true AND

        Employee.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.active = true AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          CourseSchedule.class_name       LIKE  '%$search%'

        )

      GROUP BY

        groupings

    ) as CourseSchedule ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCurriculum($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCurriculum($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}