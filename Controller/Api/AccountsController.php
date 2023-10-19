<?php

App::uses('AppController', 'Controller');

class AccountsController extends AppController {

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

    'StudentRegistration',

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

    $registration = $this->StudentRegistration->find('first',array(

      'conditions' => array(

        'StudentRegistration.visible' => true

      ),

      'order' => array(

        'StudentRegistration.id' => 'DESC'

      ),

    ));

    if(!empty($registration)){

      if($registration["StudentRegistration"]['academic_term_id'] > 88){

        $data['Student']['email_tmp'] = strtolower(str_replace(' ','',str_replace('ñ','n',str_replace('Ñ','N',$data['Student']['first_name'])))).strtolower(str_replace(' ','',str_replace('ñ','n',str_replace('Ñ','N',$data['Student']['middle_name'])))).strtolower(str_replace(' ','',str_replace('ñ','n',str_replace('Ñ','N',$data['Student']['last_name'])))).'@bicol-u.edu.ph';

        if($registration["StudentRegistration"]['academic_term_id'] > 91){

          $data['Student']['emailpass'] = $data['Student']['student_password'];

        }else{

          $data['Student']['emailpass'] = 'BicolUni';

        }

      }else{

        $data['Student']['email_tmp'] = strtolower(str_replace(' ','',str_replace('ñ','n',str_replace('Ñ','N',$data['Student']['first_name'])))).'.'.strtolower(str_replace(' ','',str_replace('ñ','n',str_replace('Ñ','N',$data['Student']['last_name'])))).'@bicol-u.edu.ph'; 
        
        $data['Student']['emailpass'] = 'BicolUni';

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