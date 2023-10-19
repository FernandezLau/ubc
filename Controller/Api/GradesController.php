<?php

App::uses('AppController', 'Controller');

class GradesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Student',

    'AcademicTerm',

    'SubjectList',

    'QuestionnaireEvaluated',

    'Evaluation',

    'UserLog'

  );
  
  public function index(){

    $student_id = $this->Session->read('Auth.User.studentId');

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),
        
        'SubjectList' => array(
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(
        
            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CourseSchedule.visible' => true

            ),

          ),

          'conditions' => array(

            'SubjectList.visible' => true

          ),

        ),
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'PreregistrationSubject' => array(
        
          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => array(

            'PreregistrationSubject.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $student_id,

      )

    ));

    $newlist = array();

    if(!empty($data['SubjectList'])){

      $prev = "";

      $curr = "";

      $counter = -1;

      foreach ($data['SubjectList'] as $key => $value) {

        $prev = $curr;

        $curr = $value['academic_term_id'];

        $all_semesters = $this->AcademicTerm->find('all',array(
            
          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ));  

        $sem = array();

        if(!empty($all_semesters)){

          foreach ($all_semesters as $k => $v) {

            $schedules = $this->SubjectList->query("

              SELECT 

                SubjectList.id,

                CourseSchedule.course_id

              FROM

                subject_lists as SubjectList LEFT JOIN

                course_schedules as CourseSchedule ON CourseSchedule.id =  SubjectList.course_schedule_id LEFT JOIN

                class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id =  CourseSchedule.id

              WHERE

                SubjectList.visible = true AND

                CourseSchedule.visible = true AND

                ClassSchedule.visible = true AND

                CourseSchedule.active = true AND

                ClassSchedule.active = true AND

                SubjectList.student_id = $student_id AND

                SubjectList.academic_term_id = $curr

            ");

            if(!empty($schedules)){

              foreach ($schedules as $s => $sched) {

                $academic_term_id = $v['AcademicTerm']['id'];

                $course_id = $sched['CourseSchedule']['course_id'];

                $qe = $this->QuestionnaireEvaluated->query("

                  SELECT 

                    QuestionnaireEvaluated.id

                  FROM

                    questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

                    class_schedules as ClassSchedule ON ClassSchedule.faculty_id =  QuestionnaireEvaluated.faculty_id

                  WHERE

                    QuestionnaireEvaluated.visible = true AND

                    ClassSchedule.visible = true AND

                    QuestionnaireEvaluated.academic_term_id = $academic_term_id AND

                    QuestionnaireEvaluated.course_id = $course_id AND

                    QuestionnaireEvaluated.student_id = $student_id

                ");

                if(!empty($qe)){

                  $sem[] = $v;

                }

              }

            }

          }

        }

        $x = false;

        if(!empty($sem)){

          foreach ($sem as $i => $sems) {

            if($value['academic_term_id'] == $sems['AcademicTerm']['id']){

              $x = true;

            }

          }

        }

        if($x){

          if($value['remarks'] == 'INCOMPLETE'){

            $course_id = $value['CourseSchedule']['course_id'];

            $evaluation = $this->Evaluation->query("

              SELECT 

                Evaluation.id,

                Evaluation.grade

              FROM

                evaluations as Evaluation 

              WHERE 

                Evaluation.visible = true AND

                Evaluation.student_id = $student_id AND

                Evaluation.course_id = $course_id AND

                (

                  Evaluation.remarks = 'IPASS' OR

                  Evaluation.remarks = 'PASS' OR

                  Evaluation.remarks = 'PASSED' OR

                  Evaluation.remarks = 'FAIL'

                )

            "); 

            if(!empty($evaluation)){

              $grade = $evaluation[0]['Evaluation']['grade'];

            }else{

              $grade = $value['final_grade'];

            }

          }else{

            $grade = $value['final_grade'];

          }

        }else{

          $grade = 'Please evaluate all subjects in this semester '.$value['AcademicTerm']['school_year'].' '.$value['AcademicTerm']['semester'];

        }

        if ($prev != $curr){

          $counter ++;

          $newlist[$counter] = array(

            'school_year' => $value['AcademicTerm']['school_year'],

            'semester'    => $value['AcademicTerm']['semester']

          );

          $newlist[$counter]['Sub'][] = array(

            'code'  => $value['CourseSchedule']['Course']['code'],

            'title' => $value['CourseSchedule']['Course']['title'],

            'grade' => $grade,

          );

        }else{

          $newlist[$counter]['Sub'][] = array(

            'code'  => $value['CourseSchedule']['Course']['code'],

            'title' => $value['CourseSchedule']['Course']['title'],

            'grade' => $grade,

          );

        }
      
      }

    }

    $data['SubjectList'] = $newlist;

    $response = array(

      'ok'        => true,  

      'data'      => $data,

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

}