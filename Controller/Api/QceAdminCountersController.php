<?php

App::uses('AppController', 'Controller');

class QceAdminCountersController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'SubjectList',

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    $conditionsPrint = '';

    $academic_term_conn = '';

    $academic_term_conn2 = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $academic_term_conn = "AND SubjectList.academic_term_id = $academic_term_id";

      $academic_term_conn2 = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $college_conn = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $college_conn = "AND Student.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $program_conn = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $program_conn = "AND Student.program_id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }

    $tmpData = $this->SubjectList->query("

      SELECT

        IFNULL(SUM(CASE WHEN SubjectList.totalSubject = QuestionnaireEvaluated.totalEvaluated THEN 1 ELSE 0 END),0) as completed,

        IFNULL(SUM(CASE WHEN (SubjectList.totalSubject > QuestionnaireEvaluated.totalEvaluated AND QuestionnaireEvaluated.totalEvaluated > 0) THEN 1 ELSE 0 END),0) as partial,

        IFNULL(SUM(CASE WHEN (IFNULL(QuestionnaireEvaluated.totalEvaluated,0) <= 0) THEN 1 ELSE 0 END),0) as none

      FROM

        students as Student LEFT JOIN

        (

          SELECT

            SubjectList.student_id,

            SUM(1) as totalSubject

          FROM

            subject_lists as SubjectList

          WHERE

            SubjectList.visible = true $academic_term_conn

          GROUP BY

            SubjectList.student_id

        ) as SubjectList ON SubjectList.student_id = Student.id LEFT JOIN

        (

          SELECT

            QuestionnaireEvaluated.student_id,

            SUM(1) as totalEvaluated

          FROM

            questionnaire_evaluateds as QuestionnaireEvaluated

          WHERE

            QuestionnaireEvaluated.visible = true $academic_term_conn2

          GROUP BY

            QuestionnaireEvaluated.student_id

        ) as QuestionnaireEvaluated ON QuestionnaireEvaluated.student_id = Student.id
 
      WHERE 

        Student.visible = true

    ");

    $total = array(

      'complete' => @$tmpData[0][0]['completed'],

      'partial' => @$tmpData[0][0]['partial'],

      'none' => @$tmpData[0][0]['none'],

    );

    $collegeData = $this->SubjectList->query("

      SELECT

        IFNULL(SUM(CASE WHEN SubjectList.totalSubject = QuestionnaireEvaluated.totalEvaluated THEN 1 ELSE 0 END),0) as completed,

        IFNULL(SUM(CASE WHEN (SubjectList.totalSubject > QuestionnaireEvaluated.totalEvaluated AND QuestionnaireEvaluated.totalEvaluated > 0) THEN 1 ELSE 0 END),0) as partial,

        IFNULL(SUM(CASE WHEN (IFNULL(QuestionnaireEvaluated.totalEvaluated,0) <= 0) THEN 1 ELSE 0 END),0) as none

      FROM

        students as Student LEFT JOIN

        (

          SELECT

            SubjectList.student_id,

            SUM(1) as totalSubject

          FROM

            subject_lists as SubjectList

          WHERE

            SubjectList.visible = true $academic_term_conn

          GROUP BY

            SubjectList.student_id

        ) as SubjectList ON SubjectList.student_id = Student.id LEFT JOIN

        (

          SELECT

            QuestionnaireEvaluated.student_id,

            SUM(1) as totalEvaluated

          FROM

            questionnaire_evaluateds as QuestionnaireEvaluated

          WHERE

            QuestionnaireEvaluated.visible = true $academic_term_conn2

          GROUP BY

            QuestionnaireEvaluated.student_id

        ) as QuestionnaireEvaluated ON QuestionnaireEvaluated.student_id = Student.id
 
      WHERE 

        Student.visible = true $college_conn

    ");

    $college = array(

      'complete' => @$collegeData[0][0]['completed'],

      'partial' => @$collegeData[0][0]['partial'],

      'none' => @$collegeData[0][0]['none'],

    );

    $programData = $this->SubjectList->query("

      SELECT

        IFNULL(SUM(CASE WHEN SubjectList.totalSubject = QuestionnaireEvaluated.totalEvaluated THEN 1 ELSE 0 END),0) as completed,

        IFNULL(SUM(CASE WHEN (SubjectList.totalSubject > QuestionnaireEvaluated.totalEvaluated AND QuestionnaireEvaluated.totalEvaluated > 0) THEN 1 ELSE 0 END),0) as partial,

        IFNULL(SUM(CASE WHEN (IFNULL(QuestionnaireEvaluated.totalEvaluated,0) <= 0) THEN 1 ELSE 0 END),0) as none

      FROM

        students as Student LEFT JOIN

        (

          SELECT

            SubjectList.student_id,

            SUM(1) as totalSubject

          FROM

            subject_lists as SubjectList

          WHERE

            SubjectList.visible = true $academic_term_conn

          GROUP BY

            SubjectList.student_id

        ) as SubjectList ON SubjectList.student_id = Student.id LEFT JOIN

        (

          SELECT

            QuestionnaireEvaluated.student_id,

            SUM(1) as totalEvaluated

          FROM

            questionnaire_evaluateds as QuestionnaireEvaluated

          WHERE

            QuestionnaireEvaluated.visible = true $academic_term_conn2

          GROUP BY

            QuestionnaireEvaluated.student_id

        ) as QuestionnaireEvaluated ON QuestionnaireEvaluated.student_id = Student.id
 
      WHERE 

        Student.visible = true $program_conn

    ");

    $program = array(

      'complete' => @$programData[0][0]['completed'],

      'partial' => @$programData[0][0]['partial'],

      'none' => @$programData[0][0]['none'],

    );

    $response = array(

      'ok'         => true,  

      'total'      => $total,

      'college'    => $college,

      'program'    => $program,

      'data'       => $tmpData,

      'conditionsPrint' => $conditionsPrint

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }    
   
}