<?php

App::uses('AppController', 'Controller');

class FacultyQcesController extends AppController {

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

    'QuestionnaireResult',

    'QuestionnaireComment',

    'Evaluation',

    'FacultyQce',

    'UserLog'

  );
  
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

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND SubjectList.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['student_id'] = '';

    if(!is_null($this->Session->read('Auth.User.studentId'))){

      $student_id = $this->Session->read('Auth.User.studentId');

      $conditions['student_id'] = "AND SubjectList.student_id = $student_id";

      $conditionsPrint .= '&student_id='.$student_id;

    }

    $this->paginate = array('FacultyQce'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('FacultyQce');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'        => $datas['SubjectList']['id'],

          'code'      => $datas['Course']['code'],

          'title'     => $datas['Course']['title'],
 
          'full_name' => $datas[0]['full_name'],

          'status'    => $datas['SubjectList']['status'],

        );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => @$types,

      'paginator' => $this->request->params['paging']['FacultyQce']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
 
  public function view($id = null){

    $data = $this->SubjectList->find('first', array(

      'contain' => array(

        'CourseSchedule' => array(

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'Employee' => array(

            'conditions' => array(

              'Employee.visible' => true

            ),

          ),

          'conditions' => array(

            'CourseSchedule.visible' => true

          ),

        ),

        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'SubjectList.visible' => true ,

        'SubjectList.id'      => $id,

      )

    ));

    $data['SubjectList']['active_view'] = $data['SubjectList']['active'] ? 'True' : 'False';

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
      
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function add() {

    $requests = $this->request->data;

    $Alist = @$requests['Alist'];

    $Blist = @$requests['Blist'];

    $Clist = @$requests['Clist'];

    $Dlist = @$requests['Alist'];

    $main = array(

      'subject_list_id'  => @$requests['SubjectList']['id'],

      'student_id'       => @$requests['SubjectList']['student_id'],

      'academic_term_id' => @$requests['SubjectList']['academic_term_id'],

      'course_id'        => @$requests['CourseSchedule']['course_id'],
      
      'faculty_id'       => @$requests['CourseSchedule']['faculty_id']

    );

    if($this->QuestionnaireEvaluated->save($main)) {
      
      $id = $this->QuestionnaireEvaluated->getLastInsertId();

      $this->SubjectList->updateAll(

        array('SubjectList.status' => 1),

        array('SubjectList.id' => @$requests['SubjectList']['id'])

      );

      if(!empty($Alist)){

        $newAlist = [];

        foreach ($Alist as $key => $value) {

          $newAlist[] = array(

            'evaluated_id' => $id,

            'type'         => 'A',

            'question'     => $value['id'],

            'rating'       => @$value['rating'],

          );

        }

        $this->QuestionnaireResult->create();

        $this->QuestionnaireResult->savemany($newAlist);

      }

      if(!empty($Blist)){

        $newBlist = [];

        foreach ($Blist as $key => $value) {

          $newBlist[] = array(

            'evaluated_id' => $id,

            'type'         => 'B',

            'question'     => $value['id'],

            'rating'       => $value['rating'],

          );

        }

        $this->QuestionnaireResult->create();

        $this->QuestionnaireResult->savemany($newBlist);

      }

      if(!empty($Clist)){

        $newClist = [];

        foreach ($Clist as $key => $value) {

          $newClist[] = array(

            'evaluated_id' => $id,

            'type'         => 'C',

            'question'     => $value['id'],

            'rating'       => $value['rating'],

          );

        }

        $this->QuestionnaireResult->create();

        $this->QuestionnaireResult->savemany($newClist);

      }

      if(!empty($Dlist)){

        $newDlist = [];

        foreach ($Dlist as $key => $value) {

          $newDlist[] = array(

            'evaluated_id' => $id,

            'type'         => 'D',

            'question'     => $value['id'],

            'rating'       => $value['rating'],

          );

        }

        $this->QuestionnaireResult->create();

        $this->QuestionnaireResult->savemany($newDlist);

      }

      //comments

      $this->QuestionnaireComment->create();

      $this->QuestionnaireComment->save(array(

        'evaluated_id'  => $id,

        'comment'       => @$requests['FacultyQce']['comment']

      ));
      
      $response = array(

        'ok'   => true,

        'msg'  => 'Faculty Evaluation has been successfully saved.',

        'data' => $requests

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Faculty Evaluation', 'Add'); 
      
    } else {

      $response = array(

        'ok'   => true,

        'data' => $requests,

        'msg'  => 'Faculty Evaluation cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

}