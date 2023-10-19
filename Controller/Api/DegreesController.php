<?php

App::uses('AppController', 'Controller');

class DegreesController extends AppController {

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

    $this->paginate = array('Degree'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Degree');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas) {

        $types[] = array(

         'id'           => $datas['Degree']['id'],

         'code'         => $datas['Degree']['code'],

         'name'         => $datas['Degree']['name'],

         'short_name'   => $datas['Degree']['short_name'],

         'active'       => $datas['Degree']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Degree']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Degree->find('first', array(

      'contain' => array(

        'TableOfFee' => array(

          'conditions' => array(

            'TableOfFee.visible' => true

          ),

        ),

        'TableOfFeeAdd' => array(

          'conditions' => array(

            'TableOfFeeAdd.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Degree.visible' => true ,

        'Degree.id'      => $id,

      )

    ));

    $data['Degree']['active_view'] = $data['Degree']['active'] ? 'True' : 'False';

    $data['Degree']['close_view'] = $data['Degree']['close'] ? 'True' : 'False';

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

    $main = $this->request->data['Degree'];

    if($this->Degree->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Degree has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Degree Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Degree cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Degree'];

    if($this->Degree->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Degree has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Degree Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Degree cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Degree->findById($id);

    if ($this->Degree->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Degree has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Degree Management', 'Delete',$main['Degree']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Degree cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}