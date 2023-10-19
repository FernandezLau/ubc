<?php

App::uses('AppController', 'Controller');

class AcademicTermsController extends AppController {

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

    $this->paginate = array('AcademicTerm'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('AcademicTerm');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas) {


        $types[] = array(

         'id'           => $datas['AcademicTerm']['id'],

         'school_year'  => $datas['AcademicTerm']['school_year'].' - '.$datas['AcademicTerm']['semester'],

         'ordinal'      => ($key + 1).ordinal($key + 1),

         'active'       => $datas['AcademicTerm']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['AcademicTerm']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->AcademicTerm->find('first', array(

      'conditions' => array(

        'AcademicTerm.visible' => true ,

        'AcademicTerm.id'      => $id,

      )

    ));

    $data['AcademicTerm']['active_view'] = $data['AcademicTerm']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['AcademicTerm'];

    // Updating chornological order 

    if(@$main['before_yes'] && !is_null(@$main['chronological_order_id'])){

      $order = $this->AcademicTerm->find('first',array(

        'conditions' => array(

          'AcademicTerm.id' => @$main['chronological_order_id'],

          'AcademicTerm.visible' => true

        ),

      ));

      $chronological_order = !empty($order) ? $order['AcademicTerm']['chronological_order'] : 1;

      $main['chronological_order'] = $chronological_order;

      $update_order = $this->AcademicTerm->query("

        UPDATE

          academic_terms as AcademicTerm

        SET

          AcademicTerm.chronological_order = (AcademicTerm.chronological_order + 1)

        WHERE

          AcademicTerm.visible = true AND

          AcademicTerm.chronological_order >= $chronological_order

      ");
    
    }else{

      $order = $this->AcademicTerm->find('first',array(

        'conditions' => array(

          'AcademicTerm.visible' => true

        ),

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'DESC'

        ),

      ));

      $main['chronological_order'] = !empty($order) ? (intval($order['AcademicTerm']['chronological_order']) + 1) : 1;

    }

    // End updating chornological order 

    if($this->AcademicTerm->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Academic Term has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Academic Term Management', 'Add',$main['school_year']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Academic Term cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['AcademicTerm'];

    // Updating chornological order 

    if(@$main['before_yes'] && !is_null(@$main['chronological_order_id'])){

      $order = $this->AcademicTerm->find('first',array(

        'conditions' => array(

          'AcademicTerm.id' => @$main['chronological_order_id'],

          'AcademicTerm.visible' => true

        ),

      ));

      $chronological_order = !empty($order) ? $order['AcademicTerm']['chronological_order'] : 1;

      $main['chronological_order'] = $chronological_order;

      $update_order = $this->AcademicTerm->query("

        UPDATE

          academic_terms as AcademicTerm

        SET

          AcademicTerm.chronological_order = (AcademicTerm.chronological_order + 1)

        WHERE

          AcademicTerm.visible = true AND

          AcademicTerm.chronological_order >= $chronological_order

      ");
    
    }else{

      $order = $this->AcademicTerm->find('first',array(

        'conditions' => array(

          'AcademicTerm.visible' => true

        ),

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'DESC'

        ),

      ));

      $main['chronological_order'] = !empty($order) ? (intval($order['AcademicTerm']['chronological_order']) + 1) : 1;

    }

    // End updating chornological order 

    if($this->AcademicTerm->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Academic Term has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Academic Term Management', 'Edit',$main['school_year']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Academic Term cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->AcademicTerm->findById($id);

    if ($this->AcademicTerm->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Academic Term has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Academic Term Management', 'Delete',$main['AcademicTerm']['school_year']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Academic Term cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}