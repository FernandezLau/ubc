<?php

App::uses('AppController', 'Controller');

class CurriculumsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public $uses = array(

    'Curriculum',

    'CurriculumCourse',

    'CurriculumCoursePrerequisite',

    'CurriculumCourseCorequisite',

    'CurriculumCourseEquivalency',

    'CurriculumCourseFee',

    'Course',

    'YearLevelTerm',

    'CurriculumYearLevelTermLoad',
    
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

    $this->paginate = array('Curriculum'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Curriculum');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['Curriculum']['id'],

         'code'         => $datas['Curriculum']['code'],

         'description'  => $datas['Curriculum']['description'],

         'educational_level' => $datas['Curriculum']['educational_level'],

         'locked'       => $datas['Curriculum']['locked'] ? 'True' : 'False',

         'active'       => $datas['Curriculum']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Curriculum']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Curriculum->find('first', array(

      'contain' => array(

        'CurriculumYearLevelTermLoad' => array(

          'YearLevelTerm' => array(

            'conditions' => array(

              'YearLevelTerm.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumYearLevelTermLoad.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Curriculum.visible' => true ,

        'Curriculum.id'      => $id,

      )

    ));

    $data['Curriculum']['active_view'] = $data['Curriculum']['active'] ? 'True' : 'False';

    $data['Curriculum']['locked_view'] = $data['Curriculum']['locked'] ? 'True' : 'False';

    $data['Curriculum']['curriculum_view'] = $data['Curriculum']['code'].' - '.$data['Curriculum']['description'];

    if(empty($data['CurriculumYearLevelTermLoad'])){

      $year_term = Set::extract('{}.YearLevelTerm',$this->YearLevelTerm->find('all', array(

        'conditions' => array(
            
          'YearLevelTerm.visible' => true,

          'YearLevelTerm.educational_level' => $data['Curriculum']['educational_level']

        ),

        'order' => array(

          'CAST(YearLevelTerm.chronological_order AS DECIMAL)' => 'ASC',

        )

      )));

      $data['CurriculumYearLevelTermLoad'] = $year_term;

    }else{

      foreach ($data['CurriculumYearLevelTermLoad'] as $key => $value) {

        $data['CurriculumYearLevelTermLoad'][$key]['description'] = @$value['YearLevelTerm']['description'];

      }

    }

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

    $main = $this->request->data['Curriculum'];

    if($this->Curriculum->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Curriculum has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Curriculum cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Curriculum'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Curriculum->save($main)) {
    
      $this->CurriculumYearLevelTermLoad->updateAll(

        array('CurriculumYearLevelTermLoad.visible' => 0),

        array('CurriculumYearLevelTermLoad.curriculum_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Curriculum has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Curriculum cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Curriculum->findById($id);

    if ($this->Curriculum->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Curriculum has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Management', 'Delete',$main['Curriculum']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Curriculum cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_activate($id = null){

    $app = $this->Curriculum->findById($id);

    $data['id'] = $id;

    $data['active'] = 1;

    $this->Curriculum->create();

    if($this->Curriculum->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Curriculum has been successfully activated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum', 'Activated',@$app['Curriculum']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Curriculum cannot be activated this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function api_deactivate($id = null){

    $app = $this->Curriculum->findById($id);

    $data['id'] = $id;

    $data['active'] = 0;

    $this->Curriculum->create();

    if($this->Curriculum->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Curriculum has been successfully deactivated.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum', 'Deactivate',@$app['Curriculum']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Curriculum cannot be deactivated this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function api_lock($id = null){

    $app = $this->Curriculum->findById($id);

    $data['id'] = $id;

    $data['locked'] = 1;

    $data['locked_by_id'] = $this->Session->read('Auth.User.id');

    $this->Curriculum->create();

    if($this->Curriculum->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Curriculum has been successfully locked.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum', 'Lock',@$app['Curriculum']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Curriculum cannot be locked this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function api_unlock($id = null){

    $app = $this->Curriculum->findById($id);

    $data['id'] = $id;

    $data['locked'] = 0;

    $data['unlocked_by_id'] = $this->Session->read('Auth.User.id');

    $this->Curriculum->create();

    if($this->Curriculum->save($data)){

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Curriculum has been successfully unlocked.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum', 'Unlock',@$app['Curriculum']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Curriculum cannot be unlocked this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

  public function api_course($id = null) {

    $main = $this->request->data['CurriculumCourse'];

    $prerequisite = $this->request->data['CurriculumCoursePrerequisite'];

    $corequisite = $this->request->data['CurriculumCourseCorequisite'];

    $equivalency = $this->request->data['CurriculumCourseEquivalency'];

    $fee = $this->request->data['CurriculumCourseFee'];
    
    $main['curriculum_id'] = $main['id'];

    unset($main['id']);

    unset($main['active']);

    unset($main['visible']);

    unset($main['created']);

    unset($main['modified']);

    if($this->CurriculumCourse->save($main)) {

      $id = $this->CurriculumCourse->getLastInsertId();

      if(!empty($prerequisite)){
        
        foreach ($prerequisite as $key => $value) {

          $prerequisite[$key]['curriculum_id'] = $main['curriculum_id'];

          $prerequisite[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCoursePrerequisite->savemany($prerequisite);
      
      }

      if(!empty($corequisite)){
        
        foreach ($corequisite as $key => $value) {

          $corequisite[$key]['curriculum_id'] = $main['curriculum_id'];

          $corequisite[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseCorequisite->savemany($corequisite);
      
      }

      if(!empty($equivalency)){
        
        foreach ($equivalency as $key => $value) {

          $equivalency[$key]['curriculum_id'] = $main['curriculum_id'];

          $equivalency[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseEquivalency->savemany($equivalency);
      
      }

      if(!empty($fee)){
        
        foreach ($fee as $key => $value) {

          $fee[$key]['curriculum_id'] = $main['curriculum_id'];

          $fee[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseFee->savemany($fee);
      
      }

      $response = array(

        'ok'    => true,

        'data'  => $main,

        'msg'   => 'Curriculum Course has been successfully saved'

      );  

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Course', 'Add Course',$main['code']); 

    }else{

      $response = array(

        'ok'    => false,

        'data'  => $main,

        'msg'   => 'Curriculum Course cannot be saved this time.'

      );  

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
 
  public function api_course_view($id = null){

    $data = $this->CurriculumCourse->find('first', array(

      'contain' => array(

        'CurriculumCoursePrerequisite' => array(

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCoursePrerequisite.visible' => true

          ),

        ),

        'CurriculumCourseCorequisite' => array(

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCourseCorequisite.visible' => true

          ),

        ),

        'CurriculumCourseEquivalency' => array(

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCourseEquivalency.visible' => true

          ),

        ),

        'CurriculumCourseFee' => array(

          'AccountFee' => array(

            'ChartOfAccount' => array(

              'conditions' => array(

                'ChartOfAccount.visible' => true

              ),

            ),

            'conditions' => array(

              'AccountFee.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCourseFee.visible' => true

          ),

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),

        'Course' => array(

          'conditions' => array(

            'Course.visible' => true

          ),

        ),

        'YearLevelTerm' => array(

          'conditions' => array(

            'YearLevelTerm.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CurriculumCourse.visible' => true ,

        'CurriculumCourse.id'      => $id,

      )

    ));

    $data['CurriculumCourse']['curriculum_view'] = $data['Curriculum']['code'].' - '.$data['Curriculum']['description'];

    $data['CurriculumCourse']['course_view'] = $data['Course']['code'].' - '.$data['Course']['title'];

    $response = array(

      'ok'   => true,

      'data' => $data,

    );
      
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function api_course_delete($id = null) {

    $main = $this->request->data['data'];

    if ($this->CurriculumCourse->hide($main['id'])) {
    
      $this->CurriculumCoursePrerequisite->updateAll(

        array('CurriculumCoursePrerequisite.visible' => 0),

        array('CurriculumCoursePrerequisite.curriculum_course_id' => $main['id'])

      );

      $this->CurriculumCourseCorequisite->updateAll(

        array('CurriculumCourseCorequisite.visible' => 0),

        array('CurriculumCourseCorequisite.curriculum_course_id' => $main['id'])

      );
    
      $this->CurriculumCourseEquivalency->updateAll(

        array('CurriculumCourseEquivalency.visible' => 0),

        array('CurriculumCourseEquivalency.curriculum_course_id' => $main['id'])

      );
    
      $this->CurriculumCourseFee->updateAll(

        array('CurriculumCourseFee.visible' => 0),

        array('CurriculumCourseFee.curriculum_course_id' => $main['id'])

      );

      $response = array(

        'ok'    => true,

        'data'  => $main,

        'msg'   => 'Curriculum has been successfully saved'

      );  

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Management', 'Delete Course',@$main['code']); 

    }else{

      $response = array(

        'ok'    => false,

        'data'  => $main,

        'msg'   => 'Curriculum cannot be saved this time.'

      );  

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_course_update($id = null) {

    $curriculum = $this->request->data['Curriculum'];

    $main = $this->request->data['CurriculumCourse'];

    $prerequisite = $this->request->data['CurriculumCoursePrerequisite'];

    $corequisite = $this->request->data['CurriculumCourseCorequisite'];

    $equivalency = $this->request->data['CurriculumCourseEquivalency'];

    $fee = $this->request->data['CurriculumCourseFee'];
    
    $main['curriculum_id'] = $main['curriculum_id'];

    if($this->CurriculumCourse->save($main)) {
    
      $this->CurriculumCoursePrerequisite->updateAll(

        array('CurriculumCoursePrerequisite.visible' => 0),

        array('CurriculumCoursePrerequisite.curriculum_course_id' => $main['id'])

      );

      $this->CurriculumCourseCorequisite->updateAll(

        array('CurriculumCourseCorequisite.visible' => 0),

        array('CurriculumCourseCorequisite.curriculum_course_id' => $main['id'])

      );
    
      $this->CurriculumCourseEquivalency->updateAll(

        array('CurriculumCourseEquivalency.visible' => 0),

        array('CurriculumCourseEquivalency.curriculum_course_id' => $main['id'])

      );
    
      $this->CurriculumCourseFee->updateAll(

        array('CurriculumCourseFee.visible' => 0),

        array('CurriculumCourseFee.curriculum_course_id' => $main['id'])

      );

      if(!empty($prerequisite)){
        
        foreach ($prerequisite as $key => $value) {

          $prerequisite[$key]['curriculum_id'] = $main['curriculum_id'];

          $prerequisite[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCoursePrerequisite->savemany($prerequisite);
      
      }

      if(!empty($corequisite)){
        
        foreach ($corequisite as $key => $value) {

          $corequisite[$key]['curriculum_id'] = $main['curriculum_id'];

          $corequisite[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseCorequisite->savemany($corequisite);
      
      }

      if(!empty($equivalency)){
        
        foreach ($equivalency as $key => $value) {

          $equivalency[$key]['curriculum_id'] = $main['curriculum_id'];

          $equivalency[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseEquivalency->savemany($equivalency);
      
      }

      if(!empty($fee)){
        
        foreach ($fee as $key => $value) {

          $fee[$key]['curriculum_id'] = $main['curriculum_id'];

          $fee[$key]['curriculum_course_id'] = $id;

        }

        $this->CurriculumCourseFee->savemany($fee);
      
      }

      $response = array(

        'ok'    => true,

        'data'  => $main,

        'msg'   => 'Curriculum Course has been successfully saved'

      );  

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Curriculum Course', 'Add Course',@$curriculum['code']); 

    }else{

      $response = array(

        'ok'    => false,

        'data'  => $main,

        'msg'   => 'Curriculum Course cannot be saved this time.'

      );  

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_year_level_term_load($id = null) {

    $main = $this->request->data['Curriculum'];

    $year_term = $this->request->data['CurriculumYearLevelTermLoad'];

    if(!empty($year_term)){
      
      foreach ($year_term as $key => $value) {

        $id = is_null(@$value['year_term_id']) ? $value['id'] : $value['year_term_id'];

        $year_term[$key]['id'] = is_null(@$value['year_term_id']) ? null : $value['id'];

        unset($year_term[$key]['active']);

        unset($year_term[$key]['visible']);

        unset($year_term[$key]['created']);

        unset($year_term[$key]['modified']);

        $year_term[$key]['curriculum_id'] = $main['id'];

        $year_term[$key]['year_term_id'] = $id;

      }

      $this->CurriculumYearLevelTermLoad->savemany($year_term);
    
    }

    $response = array(

      'ok'    => true,

      'data'  => $main,

      'msg'   => 'Year Level and Term Load has been successfully saved'

    );  

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Year Level and Term Load', 'Add Course',$main['code']); 

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}