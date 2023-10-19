<?php

class QceAdminStudentCourse extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllQce($conditions=array()){

    $search = @$conditions['search'];

    $student_id = @$conditions['student_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT * FROM (

      SELECT

        SubjectList.id,

        Course.code

      FROM

        subject_lists as SubjectList LEFT JOIN

        course_schedules as CourseSchedule ON CourseSchedule.id = SubjectList.course_schedule_id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id 

      WHERE

        SubjectList.visible = true $student_id $academic_term_id AND

        CourseSchedule.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.visible = true AND

        ClassSchedule.active = true AND

        Employee.visible = true AND

        Course.visible = true AND

        (

          SubjectList.id   LIKE  '%$search%'

        )

      GROUP BY

        SubjectList.id

      ORDER BY 

        SubjectList.id ASC
        
    ) as Course ";

  }

  public function countAllQce($conditions = array()) {

    $search = @$conditions['search'];

    $student_id = @$conditions['student_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        SubjectList.id

      FROM

        subject_lists as SubjectList LEFT JOIN

        course_schedules as CourseSchedule ON CourseSchedule.id = SubjectList.course_schedule_id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id 

      WHERE

        SubjectList.visible = true $student_id $academic_term_id AND

        CourseSchedule.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.visible = true AND

        ClassSchedule.active = true AND

        Employee.visible = true AND

        Course.visible = true AND

        (

          SubjectList.id   LIKE  '%$search%'

        )

      GROUP BY

        Course.code
        
    ) as Course ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllQce($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllQce($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}