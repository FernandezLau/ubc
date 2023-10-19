<?php

App::uses('AppController', 'Controller');

class CollegeDepartmentsController extends AppController {

  public $layout = null;

  public $uses = array(

    'CollegeDepartment',

    'College',

    'Department',

    'UserLog'

  );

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

    $this->paginate = array('CollegeDepartment'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CollegeDepartment');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['CollegeDepartment']['id'],

         'college_name' => $datas['CollegeDepartment']['college_name'],

         'department_name' => $datas['CollegeDepartment']['department_name'],

         'active'       => $datas['CollegeDepartment']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['CollegeDepartment']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->CollegeDepartment->find('first', array(

      'contain' => array(
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'Department' => array(

          'conditions' => array(

            'Department.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CollegeDepartment.visible' => true,

        'CollegeDepartment.id'      => $id,

      )

    ));

    $data['CollegeDepartment']['active_view'] = $data['CollegeDepartment']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['CollegeDepartment'];

    if($this->CollegeDepartment->save($main)) {

      if(isset($main['college_id'])){

        $college = $this->College->findById($main['college_id']);

      }

      if(isset($main['department_id'])){

        $department = $this->Department->findById($main['department_id']);

      }

      $code = @$college['College']['name'].' - '.@$department['Department']['name'];

      $response = array(

        'ok'  =>true,

        'msg' =>'College Department has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Management', 'Add',$code); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'College Department cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['CollegeDepartment'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->CollegeDepartment->save($main)) {

      if(isset($main['college_id'])){

        $college = $this->College->findById($main['college_id']);

      }

      if(isset($main['department_id'])){

        $department = $this->Department->findById($main['department_id']);

      }

      $code = @$college['College']['name'].' - '.@$department['Department']['name'];

      $response = array(

        'ok'   => true,

        'msg'  => 'College Department has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Management', 'Edit',$code); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'College Department cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->CollegeDepartment->find('first', array(

      'contain' => array(
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'Department' => array(

          'conditions' => array(

            'Department.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'CollegeDepartment.visible' => true,

        'CollegeDepartment.id'      => $id,

      )

    ));

    if ($this->CollegeDepartment->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'College Department has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('College Department Management', 'Delete',@$main['College']['name'].' - '.@$main['Department']['name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'College Department cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}