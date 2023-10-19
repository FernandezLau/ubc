<?php

class ScheduleCourseSchedule extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllCurriculum($conditions=array()){

    $search = @$conditions['search'];

    $faculty_id = @$conditions['faculty_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT

        CourseSchedule.*,

        Course.*

      FROM

        course_schedules as CourseSchedule LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id

      WHERE

        CourseSchedule.visible = true $faculty_id $academic_term_id AND

        Course.visible = true AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          CourseSchedule.class_name       LIKE  '%$search%'

        )

      GROUP BY

        CourseSchedule.id

      ORDER BY 

        Course.code ASC,

        CourseSchedule.class_name ASC
        
    ";

  }

  public function countAllCurriculum($conditions = array()) {

    $search = @$conditions['search'];

    $faculty_id = @$conditions['faculty_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT

        count(*) as total

       FROM

        course_schedules as CourseSchedule LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id

      WHERE

        CourseSchedule.visible = true $faculty_id $academic_term_id AND

        Course.visible = true AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          CourseSchedule.class_name       LIKE  '%$search%'

        )

    ";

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