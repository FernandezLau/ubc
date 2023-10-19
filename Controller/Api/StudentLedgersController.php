<?php

App::uses('AppController', 'Controller');

class StudentLedgersController extends AppController {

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
        
        'StudentRegistration' => array(
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),

          'conditions' => array(

            'StudentRegistration.visible' => true

          ),

          'order' => array(

            'StudentRegistration.id' => 'ASC'

          ),

        ),
        
        'StudentLedger' => array(

          'conditions' => array(

            'StudentLedger.visible' => true,

            'StudentLedger.is_active' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $student_id,

      )

    ));

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $value) {

        $data['StudentRegistration'][$key]['title'] = $value['AcademicTerm']['school_year'].' '.$value['AcademicTerm']['semester'];

        if(!empty($data['StudentLedger'])){

          foreach ($data['StudentLedger'] as $keys => $values) {

            if($value['academic_term_id'] == $values['term_id']){

              $values['transaction_date'] = !is_null($values['transaction_date']) ? fdate($values['transaction_date']) : null;

              $values['remarks_tmp'] = $values['remarks'].' ('.$values['transaction_code'].')';

              if($values['balance'] >= 0){

                $values['balance'] = fnumber($values['balance'],2);

              }else{

                $values['balance'] = '('.fnumber(($values['balance'] * -1),2).')';

              }

              $data['StudentRegistration'][$key]['StudentLedger'][] = $values;

            }

          }

        }

      }

    }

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