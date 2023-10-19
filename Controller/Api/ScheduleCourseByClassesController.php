<?php

App::uses('AppController', 'Controller');

class ScheduleCourseByClassesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'College',

    'CollegeProgram',

    'ScheduleCourseCurriculum'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public function api_colleges(){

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

    $this->paginate = array('College'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('College');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['College']['id'],

         'code'         => $datas['College']['code'],

         'name'         => $datas['College']['name'],

         'short_name'   => $datas['College']['short_name'],

         'year_established'   => $datas['College']['year_established'],

         'campus_name'  => $datas['College']['campus_name'],

         'registrar'    => $datas['College']['registrar'] ? 'True' : 'False',

         'self_enroll'  => $datas['College']['self_enroll'] ? 'True' : 'False',

         'active'       => $datas['College']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['College']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function api_programs(){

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

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND College.id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $this->paginate = array('CollegeProgram'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CollegeProgram');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CollegeProgram']['id'],

         'code'         => $datas['CollegeProgram']['code'],

         'name'         => $datas['CollegeProgram']['name'],

         'short_name'   => $datas['CollegeProgram']['short_name'],

         'term'         => $datas['CollegeProgram']['term'],

         'active'       => $datas['CollegeProgram']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CollegeProgram']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
  
  public function api_curriculums(){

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

    $conditions['program_id'] = '';

    if(isset($this->request->query['program_id'])){

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND CollegeProgram.id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }

    $this->paginate = array('ScheduleCourseCurriculum'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ScheduleCourseCurriculum');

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

      'paginator' => $this->request->params['paging']['ScheduleCourseCurriculum']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}