<?php

App::uses('AppController', 'Controller');

class TableOfFeesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array(

    'TableOfFee',

    'ChartOfAccount',

    'TableOfFeeItem',

    'UserLog'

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

    $this->paginate = array('TableOfFee'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('TableOfFee');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['TableOfFee']['id'],

         'code'         => $datas['TableOfFee']['code'],

         'description'  => $datas['TableOfFee']['description'],

         'year_level'   => $datas['TableOfFee']['year_level'],

         'remarks'       => $datas['TableOfFee']['remarks'],

         'academic_term'      => $datas['AcademicTerm']['academic_term'],

         'department_program' => $datas['CollegeDepartmentProgram']['department_program'],

         'active'       => $datas['TableOfFee']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['TableOfFee']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->TableOfFee->find('first', array(

      'contain' => array(
        
        'TableOfFeeItem' => array(

          'conditions' => array(

            'TableOfFeeItem.visible' => true

          ),

        ),
        
        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ),
        
        'CollegeDepartmentProgram' => array(

          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),
        
          'CollegeDepartment' => array(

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

            'conditions' => array(

              'CollegeDepartment.visible' => true

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'TableOfFee.visible' => true ,

        'TableOfFee.id'      => $id,

      )

    ));

    $data['TableOfFee']['active_view'] = $data['TableOfFee']['active'] ? 'True' : 'False';

    $data['TableOfFee']['academic_term'] = $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'];

    $data['TableOfFee']['department_program'] = @$data['CollegeDepartmentProgram']['CollegeDepartment']['College']['code'].'::'.@$data['CollegeDepartmentProgram']['CollegeDepartment']['Department']['short_name'].'::'.@$data['CollegeDepartmentProgram']['CollegeProgram']['name'];


    if(!empty($data['TableOfFeeItem'])){

      foreach ($data['TableOfFeeItem'] as $key => $value) {

        $data['TableOfFeeItem'][$key]['active_view'] = $value['active'] ? 'True' : 'False';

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

    $main = $this->request->data['TableOfFee'];

    $sub = $this->request->data['TableOfFeeItem'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TableOfFee->save($main)) {

      $id = $this->TableOfFee->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['table_of_fee_id'] = $id;

        }

        $this->TableOfFeeItem->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Table of Fee has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Table of Fees', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Table of Fee cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['TableOfFee'];

    $sub = $this->request->data['TableOfFeeItem'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    if($this->TableOfFee->save($main)) {
    
      $this->TableOfFeeItem->updateAll(

        array('TableOfFeeItem.visible' => 0),

        array('TableOfFeeItem.table_of_fee_id' => $id)

      );
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['table_of_fee_id'] = $id;

        }

        $this->TableOfFeeItem->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Table of Fee has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Table of Fees', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Table of Fee cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->TableOfFee->findById($id);

    if ($this->TableOfFee->hide($id)) {
    
      $this->TableOfFeeItem->updateAll(

        array('TableOfFeeItem.visible' => 0),

        array('TableOfFeeItem.table_of_fee_id' => $id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Table of Fee has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Table of Fees', 'Delete',$main['TableOfFee']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Table of Fee cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}