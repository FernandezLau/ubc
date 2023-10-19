<?php

class QceAdminFacultyEvaluation extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllEvaluationAverage($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    $total = $this->query("

      SELECT

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'A' AND QuestionnaireResult.question = '1' THEN QuestionnaireResult.rating ELSE 0 END)),0) as a1,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'A' AND QuestionnaireResult.question = '2' THEN QuestionnaireResult.rating ELSE 0 END)),0) as a2,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'A' AND QuestionnaireResult.question = '3' THEN QuestionnaireResult.rating ELSE 0 END)),0) as a3,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'A' AND QuestionnaireResult.question = '4' THEN QuestionnaireResult.rating ELSE 0 END)),0) as a4,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'A' AND QuestionnaireResult.question = '5' THEN QuestionnaireResult.rating ELSE 0 END)),0) as a5,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'B' AND QuestionnaireResult.question = '1' THEN QuestionnaireResult.rating ELSE 0 END)),0) as b1,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'B' AND QuestionnaireResult.question = '2' THEN QuestionnaireResult.rating ELSE 0 END)),0) as b2,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'B' AND QuestionnaireResult.question = '3' THEN QuestionnaireResult.rating ELSE 0 END)),0) as b3,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'B' AND QuestionnaireResult.question = '4' THEN QuestionnaireResult.rating ELSE 0 END)),0) as b4,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'B' AND QuestionnaireResult.question = '5' THEN QuestionnaireResult.rating ELSE 0 END)),0) as b5,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'C' AND QuestionnaireResult.question = '1' THEN QuestionnaireResult.rating ELSE 0 END)),0) as c1,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'C' AND QuestionnaireResult.question = '2' THEN QuestionnaireResult.rating ELSE 0 END)),0) as c2,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'C' AND QuestionnaireResult.question = '3' THEN QuestionnaireResult.rating ELSE 0 END)),0) as c3,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'C' AND QuestionnaireResult.question = '4' THEN QuestionnaireResult.rating ELSE 0 END)),0) as c4,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'C' AND QuestionnaireResult.question = '5' THEN QuestionnaireResult.rating ELSE 0 END)),0) as c5,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'D' AND QuestionnaireResult.question = '1' THEN QuestionnaireResult.rating ELSE 0 END)),0) as d1,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'D' AND QuestionnaireResult.question = '2' THEN QuestionnaireResult.rating ELSE 0 END)),0) as d2,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'D' AND QuestionnaireResult.question = '3' THEN QuestionnaireResult.rating ELSE 0 END)),0) as d3,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'D' AND QuestionnaireResult.question = '4' THEN QuestionnaireResult.rating ELSE 0 END)),0) as d4,

        IFNULL(SUM((CASE WHEN QuestionnaireResult.type = 'D' AND QuestionnaireResult.question = '5' THEN QuestionnaireResult.rating ELSE 0 END)),0) as d5

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

        questionnaire_results as QuestionnaireResult ON QuestionnaireResult.evaluated_id = QuestionnaireEvaluated.id

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

        Student.visible = true AND

        QuestionnaireResult.visible = true

    ");

    return $total;

  }

  public function getAllEvaluation($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    return "SELECT * FROM (

      SELECT

        QuestionnaireEvaluated.id,

        QuestionnaireComment.comment,

        QuestionnaireEvaluated.created,

        QuestionnaireResult.results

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

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

        Student.visible = true

      GROUP BY

        QuestionnaireEvaluated.id

      ORDER BY 

        QuestionnaireEvaluated.id ASC
        
    ) as QuestionnaireEvaluated ";

  }

  public function countAllEvaluation($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $college_id = @$conditions['college_id'];

    $faculty_id = @$conditions['faculty_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        QuestionnaireEvaluated.id

      FROM

        questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

        students as Student ON Student.id = QuestionnaireEvaluated.student_id

      WHERE

        QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

        Student.visible = true

      GROUP BY

        QuestionnaireEvaluated.id
        
    ) as QuestionnaireEvaluated ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEvaluation($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEvaluation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}