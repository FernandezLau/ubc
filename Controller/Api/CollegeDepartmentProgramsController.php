<?php

App::uses('AppController', 'Controller');

class CollegeDepartmentProgramsController extends AppController {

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

    $conditions['CollegeDepartmentProgram.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('CollegeDepartmentProgram'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CollegeDepartmentProgram');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'         => $datas['CollegeDepartmentProgram']['id'],

         'curriculum' => $datas['Curriculum']['curriculum'],

         'department' => $datas['CollegeDepartment']['department'],

         'program'    => $datas['CollegeProgram']['program']

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['CollegeDepartmentProgram']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CollegeDepartmentProgram->find('first', array(

      'contain' => array (

        'CollegeDepartment' => array(

          'College' => array(

            'conditions' => array(

              'College.visible' => true

            )

          ),

          'Department' => array(

            'conditions' => array(

              'Department.visible' => true,

            )

          ),

          'conditions' => array(

            'CollegeDepartment.visible' => true

          )

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          )

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true,

          )

        ),

      ),

      'conditions' => array(

        'CollegeDepartmentProgram.visible' => true ,

        'CollegeDepartmentProgram.id' => $id,

      )

    ));

    $data['CollegeDepartment']['department'] = @$data['CollegeDepartment']['College']['name'].'::'.@$data['CollegeDepartment']['Department']['name'];

    $data['Curriculum']['curriculum'] = @$data['Curriculum']['code'].'::'.@$data['Curriculum']['description'];

    $data['CollegeProgram']['program'] = @$data['CollegeProgram']['code'].'::'.@$data['CollegeProgram']['name'];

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

    $main = $this->request->data['CollegeDepartmentProgram'];

    if($this->CollegeDepartmentProgram->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Department Program has been successfully saved.',

        'data' => $this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Program Management', 'Add',$main['college_department_id']); 
      
    } else {

      $response = array(

        'ok'   => true,

        'data' => $this->request->data,

        'msg'  => 'College Department Program cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CollegeDepartmentProgram'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CollegeDepartmentProgram->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Department Program has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Program Management', 'Edit',$main['college_department_id']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'College Department Program cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CollegeDepartmentProgram->findById($id);

    if ($this->CollegeDepartmentProgram->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Department Program has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Program Management', 'Edit',$main['CollegeDepartmentProgram']['college_department_id']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'College Department Program cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}