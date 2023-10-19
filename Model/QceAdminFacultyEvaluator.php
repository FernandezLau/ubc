<?php

class QceAdminFacultyEvaluator extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllEvaluator($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    $course_id = @$conditions['course_id'];

    return "SELECT * FROM (

      SELECT

        QuestionnaireEvaluated.id,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

        Student.student_no

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

        (

          SELECT 

            QuestionnaireComment.evaluated_id,

            QuestionnaireComment.comment

          FROM 

            questionnaire_comments as QuestionnaireComment

          WHERE 

            QuestionnaireComment.visible = true 

        ) as QuestionnaireComment ON QuestionnaireComment.evaluated_id = QuestionnaireEvaluated.id LEFT JOIN

        (

          SELECT 

            QuestionnaireResult.evaluated_id,

            GROUP_CONCAT(CONCAT(QuestionnaireResult.question,'$',QuestionnaireResult.rating,'$',QuestionnaireResult.type)) as results

          FROM

            questionnaire_results as QuestionnaireResult

          WHERE

            QuestionnaireResult.visible = true

          GROUP BY

            QuestionnaireResult.evaluated_id

        ) as QuestionnaireResult ON QuestionnaireResult.evaluated_id = QuestionnaireEvaluated.id

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id $course_id AND

        Student.visible = true

      GROUP BY

        QuestionnaireEvaluated.id

      ORDER BY 

        QuestionnaireEvaluated.id ASC
        
    ) as QceAdminFacultyEvaluator ";

  }

  public function countAllEvaluator($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    $course_id = @$conditions['course_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        QuestionnaireEvaluated.id

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id $course_id AND

        Student.visible = true

      GROUP BY

        QuestionnaireEvaluated.id
        
    ) as QceAdminFacultyEvaluator ";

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