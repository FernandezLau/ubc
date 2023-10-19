<?php

class FacultyQce extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllQce($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $student_id = @$conditions['student_id'];

    return "SELECT

        SubjectList.id,

        SubjectList.status,

        Course.code,

        Course.title,

        CONCAT(IFNULL(Employee.code,'No employee number'),' - ',Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

      FROM

        subject_lists as SubjectList LEFT JOIN

        course_schedules as CourseSchedule ON SubjectList.course_schedule_id = CourseSchedule.id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id

      WHERE

        SubjectList.visible = true $academic_term_id $student_id AND

        CourseSchedule.visible = true AND

        Course.visible = true AND

        Employee.visible = true AND

        ClassSchedule.visible = true AND

        CourseSchedule.active = true AND

        ClassSchedule.active = true AND

        (

          SubjectList.id         LIKE  '%$search%' OR

          Course.code            LIKE  '%$search%' OR

          Course.title           LIKE  '%$search%' OR

          Employee.family_name   LIKE  '%$search%' OR

          Employee.given_name    LIKE  '%$search%' OR

          Employee.middle_name   LIKE  '%$search%'

        )

      GROUP BY

        SubjectList.id

      ORDER BY 

        Course.code ASC,

        Employee.family_name ASC,

        Employee.given_name ASC,

        Employee.middle_name ASC
        
    ";

  }

  public function countAllQce($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $student_id = @$conditions['student_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        SubjectList.id

      FROM

        subject_lists as SubjectList LEFT JOIN

        course_schedules as CourseSchedule ON SubjectList.course_schedule_id = CourseSchedule.id LEFT JOIN

        class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id LEFT JOIN

        courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

        employees as Employee ON Employee.id = ClassSchedule.faculty_id

      WHERE

        SubjectList.visible = true $academic_term_id $student_id AND

        (

          SubjectList.id         LIKE  '%$search%' OR

          Course.code            LIKE  '%$search%' OR

          Course.title           LIKE  '%$search%' OR

          Employee.family_name   LIKE  '%$search%' OR

          Employee.given_name    LIKE  '%$search%' OR

          Employee.middle_name   LIKE  '%$search%'

        )

      GROUP BY

        SubjectList.id

    ) as SubjectList ";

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