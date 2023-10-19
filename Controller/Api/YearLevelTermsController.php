<?php

App::uses('AppController', 'Controller');

class YearLevelTermsController extends AppController {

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

    $this->paginate = array('YearLevelTerm'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('YearLevelTerm');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['YearLevelTerm']['id'],

         'description'  => $datas['YearLevelTerm']['description'],

         'educational_level' => $datas['YearLevelTerm']['educational_level'],

         'active'       => $datas['YearLevelTerm']['active'] ? 'True' : 'False'

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['YearLevelTerm']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->YearLevelTerm->find('first', array(

      'conditions' => array(

        'YearLevelTerm.visible' => true ,

        'YearLevelTerm.id'      => $id,

      )

    ));

    $data['YearLevelTerm']['year_level'] = intval($data['YearLevelTerm']['year_level']);

    $data['YearLevelTerm']['active_view'] = $data['YearLevelTerm']['active'] ? 'True' : 'False';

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

    $main = $this->request->data['YearLevelTerm'];

    // Updating chornological order 

    if(@$main['before_yes'] && !is_null(@$main['chronological_order_id'])){

      $educational_level = $main['educational_level'];

      $order = $this->YearLevelTerm->find('first',array(

        'conditions' => array(

          'YearLevelTerm.id' => @$main['chronological_order_id'],

          'YearLevelTerm.visible' => true

        ),

      ));

      $chronological_order = !empty($order) ? $order['YearLevelTerm']['chronological_order'] : 1;

      $main['chronological_order'] = $chronological_order;

      $update_order = $this->YearLevelTerm->query("

        UPDATE

          year_level_terms as YearLevelTerm

        SET

          YearLevelTerm.chronological_order = (YearLevelTerm.chronological_order + 1)

        WHERE

          YearLevelTerm.visible = true AND

          YearLevelTerm.educational_level = '$educational_level' AND

          YearLevelTerm.chronological_order >= $chronological_order

      ");
    
    }else{

      $order = $this->YearLevelTerm->find('first',array(

        'conditions' => array(

          'YearLevelTerm.educational_level' => $main['educational_level'],

          'YearLevelTerm.visible' => true

        ),

        'order' => array(

          'CAST(YearLevelTerm.chronological_order AS DECIMAL)' => 'DESC'

        ),

      ));

      $main['chronological_order'] = !empty($order) ? (intval($order['YearLevelTerm']['chronological_order']) + 1) : 1;

    }

    // End updating chornological order 

    if($this->YearLevelTerm->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Year Level and Term has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Year Level and Term Management', 'Add',$main['description']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Year Level and Term cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['YearLevelTerm'];

    // Updating chornological order 

    if(@$main['before_yes'] && !is_null(@$main['chronological_order_id'])){

      $educational_level = $main['educational_level'];

      $order = $this->YearLevelTerm->find('first',array(

        'conditions' => array(

          'YearLevelTerm.id' => @$main['chronological_order_id'],

          'YearLevelTerm.visible' => true

        ),

      ));

      $chronological_order = !empty($order) ? $order['YearLevelTerm']['chronological_order'] : 1;

      $main['chronological_order'] = $chronological_order;

      $update_order = $this->YearLevelTerm->query("

        UPDATE

          year_level_terms as YearLevelTerm

        SET

          YearLevelTerm.chronological_order = (YearLevelTerm.chronological_order + 1)

        WHERE

          YearLevelTerm.visible = true AND

          YearLevelTerm.educational_level = '$educational_level' AND

          YearLevelTerm.chronological_order >= $chronological_order

      ");
    
    }else{

      $order = $this->YearLevelTerm->find('first',array(

        'conditions' => array(

          'YearLevelTerm.educational_level' => $main['educational_level'],

          'YearLevelTerm.visible' => true

        ),

        'order' => array(

          'CAST(YearLevelTerm.chronological_order AS DECIMAL)' => 'DESC'

        ),

      ));

      $main['chronological_order'] = !empty($order) ? (intval($order['YearLevelTerm']['chronological_order']) + 1) : 1;

    }

    // End updating chornological order 

    if($this->YearLevelTerm->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Year Level and Term has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Year Level and Term Management', 'Edit',$main['description']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Year Level and Term cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->YearLevelTerm->findById($id);

    if ($this->YearLevelTerm->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Year Level and Term has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Year Level and Term Management', 'Delete',$main['YearLevelTerm']['description']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Year Level and Term cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}