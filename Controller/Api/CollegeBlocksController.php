<?php

App::uses('AppController', 'Controller');

class CollegeBlocksController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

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

    $conditions['term_id'] = '';

    if (isset($this->request->query['term_id'])) {

      $term_id = $this->request->query['term_id'];

      $conditions['term_id'] = "AND CollegeBlock.term_id = $term_id";

      $conditionsPrint .= '&term_id='.$term_id;

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND CollegeBlock.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

    }

    $conditions['department_id'] = '';

    if (isset($this->request->query['department_id'])) {

      $department_id = $this->request->query['department_id'];

      $conditions['department_id'] = "AND CollegeBlock.term_id = $department_id";

      $conditionsPrint .= '&department_id='.$department_id;

    }

    $conditions['program_id'] = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND CollegeBlock.program_id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }

    $this->paginate = array('CollegeBlock'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CollegeBlock');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CollegeBlock']['id'],

         'code'         => $datas['CollegeBlock']['code'],

         'year_level'   => $datas['CollegeBlock']['year_level'],

         'type'         => $datas['CollegeBlock']['type'],

         'term'         => $datas['CollegeBlock']['term'],

         'active'       => $datas['CollegeBlock']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CollegeBlock']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CollegeBlock->find('first', array(

      'contain' => array(
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ),
        
        'CollegeDepartment' => array(
        
          'Department' => array(

            'conditions' => array(

              'Department.visible' => true

            ),

          ),

          'conditions' => array(

            'CollegeDepartment.visible' => true

          ),

        ),
        
        'CollegeDepartmentProgram' => array(
        
          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),

          'conditions' => array(

            'CollegeDepartment.visible' => true

          ),

        ),
        
        'YearLevelTerm' => array(

          'conditions' => array(

            'YearLevelTerm.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CollegeBlock.visible' => true,

        'CollegeBlock.id'      => $id,

      )

    ));

    $data['CollegeBlock']['active_view'] = $data['CollegeBlock']['active'] ? 'True' : 'False';

    $data['CollegeBlock']['year_level'] = intval($data['CollegeBlock']['year_level']);

    $data['CollegeBlock']['size'] = intval($data['CollegeBlock']['size']);

    $data['CollegeBlock']['size_limit'] = intval($data['CollegeBlock']['size_limit']);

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

    $main = $this->request->data['CollegeBlock'];

    if($this->CollegeBlock->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'College Block has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Block Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'College Block cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CollegeBlock'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CollegeBlock->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Block has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Block Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'College Block cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CollegeBlock->findById($id);

    if ($this->CollegeBlock->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Program has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Program Management', 'Delete',$main['CollegeBlock']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'College Program cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}