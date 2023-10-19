<?php

class EnrollmentSchedule extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array (

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    )

  );

  public function getAllSchedule($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

      EnrollmentSchedule.id,

      EnrollmentSchedule.enroll_sched_from,

      EnrollmentSchedule.enroll_sched_to,

      EnrollmentSchedule.acd_sched_from,

      EnrollmentSchedule.acd_sched_to,

      EnrollmentSchedule.self_sched_from,

      EnrollmentSchedule.self_sched_to,

      AcademicTerm.school_year,

      AcademicTerm.semester,

      EnrollmentSchedule.active

      FROM

        enrollment_schedules AS EnrollmentSchedule LEFT JOIN

        academic_terms AS AcademicTerm ON EnrollmentSchedule.academic_term_id = AcademicTerm.id

      WHERE

        EnrollmentSchedule.visible = true AND

        AcademicTerm.visible = true AND

        (

          AcademicTerm.school_year      LIKE  '%$search%' OR

          AcademicTerm.semester         LIKE  '%$search%' 

        )

      ORDER BY 

        AcademicTerm.school_year ASC

    ";

  }

  public function countAllSchedule($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        enrollment_schedules as EnrollmentSchedule LEFT JOIN

        academic_terms as AcademicTerm ON EnrollmentSchedule.academic_term_id = AcademicTerm.id

      WHERE

        EnrollmentSchedule.visible = true AND

        AcademicTerm.visible = true AND

        (

          AcademicTerm.school_year      LIKE  '%$search%' OR

          AcademicTerm.semester         LIKE  '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllSchedule($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllSchedule($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}