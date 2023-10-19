<?php

App::uses('AppController', 'Controller');

class QceAdminFacultiesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'Employee',

    'CollegeProgram',

    'ScheduleCourseSchedule',

    'ScheduleCourseClass',

    'College',

    'Employee',

    'QceAdminFaculty',

    'QuestionnaireEvaluated',

    'QceAdminFacultyEvaluation',

    'QceAdminFacultyEvaluator',

    'QceAdminFacultyTurnout',

    'SubjectList'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    $college = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Employee.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

      $collegeData = $this->College->findById($college_id);

      $college = $collegeData['College']['name'];

    }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND Employee.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND Employee.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('QceAdminFaculty'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminFaculty');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Employee']['id'],

         'code'         => $datas['Employee']['employee_no'],

         'name'         => $datas['Employee']['full_name']

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'college'   => $college,

      'faculty'   => $faculty,

      'paginator' => $this->request->params['paging']['QceAdminFaculty']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }    
  
  public function api_evaluations(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    $college = '';

    // if (isset($this->request->query['college_id'])) {

    //   $college_id = $this->request->query['college_id'];

    //   $conditions['college_id'] = "AND Student.college_id = $college_id";

    //   $conditionsPrint .= '&college_id='.$college_id;

    //   $collegeData = $this->College->findById($college_id);

    //   $college = $collegeData['College']['name'];

    // }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $this->paginate = array('QceAdminFacultyEvaluation'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminFacultyEvaluation');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $results = explode(",",$datas['QuestionnaireEvaluated']['results']);

        $a1 = 0;$a2 = 0;$a3 = 0;$a4 = 0;$a5 = 0;

        $b1 = 0;$b2 = 0;$b3 = 0;$b4 = 0;$b5 = 0;

        $c1 = 0;$c2 = 0;$c3 = 0;$c4 = 0;$c5 = 0;

        $d1 = 0;$d2 = 0;$d3 = 0;$d4 = 0;$d5 = 0;

        if(!empty($results)){

          foreach ($results as $k => $v) {

            $eval = explode("$",$v);

            $question  = @$eval[0];

            $rating = @$eval[1];

            $type = @$eval[2];

            if($type == 'A'){

              if($question == '1'){

                $a1 = floatval($rating);

              }

              if($question == '2'){

                $a2 = floatval($rating);

              }

              if($question == '3'){

                $a3 = floatval($rating);

              }

              if($question == '4'){

                $a4 = floatval($rating);

              }

              if($question == '5'){

                $a5 = floatval($rating);

              }

            }else if($type == 'B'){

              if($question == '1'){

                $b1 = floatval($rating);

              }

              if($question == '2'){

                $b2 = floatval($rating);

              }

              if($question == '3'){

                $b3 = floatval($rating);

              }

              if($question == '4'){

                $b4 = floatval($rating);

              }

              if($question == '5'){

                $b5 = floatval($rating);

              }

            }else if($type == 'C'){

              if($question == '1'){

                $c1 = floatval($rating);

              }

              if($question == '2'){

                $c2 = floatval($rating);

              }

              if($question == '3'){

                $c3 = floatval($rating);

              }

              if($question == '4'){

                $c4 = floatval($rating);

              }

              if($question == '5'){

                $c5 = floatval($rating);

              }

            }else if($type == 'D'){

              if($question == '1'){

                $d1 = floatval($rating);

              }

              if($question == '2'){

                $d2 = floatval($rating);

              }

              if($question == '3'){

                $d3 = floatval($rating);

              }

              if($question == '4'){

                $d4 = floatval($rating);

              }

              if($question == '5'){

                $d5 = floatval($rating);

              }

            }

          }

        }

        $types[] = array(

          'id'           => $datas['QuestionnaireEvaluated']['id'],

          'comment'      => $datas['QuestionnaireEvaluated']['comment'],

          'results'      => $datas['QuestionnaireEvaluated']['results'],

          'a1'           => round($a1,2),

          'a2'           => round($a2,2),

          'a3'           => round($a3,2),

          'a4'           => round($a4,2),

          'a5'           => round($a5,2),

          'b1'           => round($b1,2),

          'b2'           => round($b2,2),

          'b3'           => round($b3,2),

          'b4'           => round($b4,2),

          'b5'           => round($b5,2),

          'c1'           => round($c1,2),

          'c2'           => round($c2,2),

          'c3'           => round($c3,2),

          'c4'           => round($c4,2),

          'c5'           => round($c5,2),

          'd1'           => round($d1,2),

          'd2'           => round($d2,2),

          'd3'           => round($d3,2),

          'd4'           => round($d4,2),

          'd5'           => round($d5,2),

          'created'      => fdate($datas['QuestionnaireEvaluated']['created'],'m/d/Y h:i A'),

        );

      }

    }

    $average = array(

      'a1'           => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a2'           => round(Set::extract('0.0.a2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a3'           => round(Set::extract('0.0.a3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a4'           => round(Set::extract('0.0.a4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a5'           => round(Set::extract('0.0.a5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b1'           => round(Set::extract('0.0.b1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b2'           => round(Set::extract('0.0.b2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b3'           => round(Set::extract('0.0.b3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b4'           => round(Set::extract('0.0.b4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b5'           => round(Set::extract('0.0.b5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c1'           => round(Set::extract('0.0.c1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c2'           => round(Set::extract('0.0.c2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c3'           => round(Set::extract('0.0.c3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c4'           => round(Set::extract('0.0.c4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c5'           => round(Set::extract('0.0.c5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd1'           => round(Set::extract('0.0.d1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd2'           => round(Set::extract('0.0.d2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd3'           => round(Set::extract('0.0.d3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd4'           => round(Set::extract('0.0.d4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd5'           => round(Set::extract('0.0.d5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

    );

    $average['a'] = (floatval(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['b'] = (floatval(Set::extract('0.0.b1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['c'] = (floatval(Set::extract('0.0.c1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['d'] = (floatval(Set::extract('0.0.d1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['total'] = round((floatval($average['a']) + floatval($average['b']) + floatval($average['c']) + floatval($average['d'])) / 4,2);

    $average['a'] = round($average['a'],2);

    $average['b'] = round($average['b'],2);

    $average['c'] = round($average['c'],2);

    $average['d'] = round($average['d'],2);

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'average'   => $average,

      'conditionsPrint' => $conditionsPrint,

      'college'   => $college,

      'faculty'   => $faculty,

      'paginator' => $this->request->params['paging']['QceAdminFacultyEvaluation']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
  
  public function api_evaluators(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    $college = '';

    // if (isset($this->request->query['college_id'])) {

    //   $college_id = $this->request->query['college_id'];

    //   $conditions['college_id'] = "AND Student.college_id = $college_id";

    //   $conditionsPrint .= '&college_id='.$college_id;

    //   $collegeData = $this->College->findById($college_id);

    //   $college = $collegeData['College']['name'];

    // }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['course_id'] = '';

    if (isset($this->request->query['course_id'])) {

      $course_id = $this->request->query['course_id'];

      $conditions['course_id'] = "AND QuestionnaireEvaluated.course_id = $course_id";

      $conditionsPrint .= '&course_id='.$course_id;

    }

    $this->paginate = array('QceAdminFacultyEvaluator'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminFacultyEvaluator');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'        => $datas['QceAdminFacultyEvaluator']['id'],

          'code'      => $datas['QceAdminFacultyEvaluator']['student_no'],

          'full_name' => $datas['QceAdminFacultyEvaluator']['full_name']

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['QceAdminFacultyEvaluator']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
  
  public function api_turnouts(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    $college = '';

    // if (isset($this->request->query['college_id'])) {

    //   $college_id = $this->request->query['college_id'];

    //   $conditions['college_id'] = "AND Student.college_id = $college_id";

    //   $conditionsPrint .= '&college_id='.$college_id;

    //   $collegeData = $this->College->findById($college_id);

    //   $college = $collegeData['College']['name'];

    // }

    $conditions['faculty_id'] = '';

    $no_enrollees = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      $conditions['no_enrollees'] = "AND ClassSchedule.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    $acad_no_enrollees = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      $conditions['acad_no_enrollees'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['course_id'] = '';

    if (isset($this->request->query['course_id'])) {

      $course_id = $this->request->query['course_id'];

      $conditions['course_id'] = "AND QuestionnaireEvaluated.course_id = $course_id";

      $conditionsPrint .= '&course_id='.$course_id;

    }

    $this->paginate = array('QceAdminFacultyTurnout'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('QceAdminFacultyTurnout');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $course_id = $datas['QceAdminFacultyTurnout']['course_id'];

        $enrolees = Set::extract('0.0.no_enrollees',$this->QceAdminFacultyTurnout->query("

          SELECT 

            count(*) as no_enrollees

          FROM 

            subject_lists as SubjectList LEFT JOIN

            course_schedules as CourseSchedule ON SubjectList.course_schedule_id = CourseSchedule.id

          WHERE

            SubjectList.visible = true $no_enrollees $acad_no_enrollees AND

            CourseSchedule.visible = true AND

            SubjectList.active = true AND

            CourseSchedule.course_id = $course_id

        "));

        $academic_term_id = @$conditions['academic_term_id'];

        $college_id = @$conditions['college_id'];

        $faculty_id = @$conditions['faculty_id'];

        $evaluator = Set::extract('0.0.no_evaluator',$this->QceAdminFacultyTurnout->query("

          SELECT

            count(*) as no_evaluator

          FROM

            questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

            students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

            courses as Course on Course.id = QuestionnaireEvaluated.course_id

          WHERE

            QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

            Student.visible = true AND

            Course.visible = true AND

            Course.id = $course_id

        "));

        $types[] = array(

          'id'            => $datas['QceAdminFacultyTurnout']['id'],

          'course'        => $datas['QceAdminFacultyTurnout']['course'],

          'no_enrollees'  => $enrolees,

          'no_evaluator'  => $evaluator,

          'percent'       => round(($evaluator / ($enrolees > 0 ? $enrolees : 1)) * 100,2)

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['QceAdminFacultyTurnout']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function delete($id = null) {

    $main = $this->QuestionnaireEvaluated->findById($id);

    if ($this->QuestionnaireEvaluated->hide($id)) {
    
      $this->SubjectList->updateAll(

        array('SubjectList.status' => 0),

        array('SubjectList.id' => $main['QuestionnaireEvaluated']['subject_list_id'])

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Faculty Evaluator been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Faculty Evaluation', 'Delete',$main['QuestionnaireEvaluated']['student_id']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Faculty Evaluator be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}