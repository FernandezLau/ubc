<?php

class QceAdminFacultyTurnout extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllEvaluator($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    $no_enrollees = @$conditions['no_enrollees'];

    $acad_no_enrollees = @$conditions['acad_no_enrollees'];

    return "SELECT * FROM (

      SELECT

        QuestionnaireEvaluated.id,

        CONCAT(Course.code,' - ',Course.title) as course,

        QuestionnaireEvaluated.course_id

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

        courses as Course on Course.id = QuestionnaireEvaluated.course_id 

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

        Student.visible = true AND

        Course.visible = true

      GROUP BY

        QuestionnaireEvaluated.course_id

      ORDER BY 

        Course.code ASC,

        Student.last_name ASC,

        Student.first_name ASC
        
    ) as QceAdminFacultyTurnout ";

  }

  public function countAllEvaluator($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        QuestionnaireEvaluated.id

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

        courses as Course on Course.id = QuestionnaireEvaluated.course_id

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

        Student.visible = true AND

        Course.visible = true

      GROUP BY

        QuestionnaireEvaluated.id
        
    ) as QceAdminFacultyTurnout ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEvaluator($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEvaluator($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}