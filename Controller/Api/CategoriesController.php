<?php

App::uses('AppController', 'Controller');

class CategoriesController extends AppController {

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

    $conditions['Category.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Category'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Category');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'         => $datas['Category']['id'],

         'name'    		=> $datas['Category']['name'],

         'remarks'    => $datas['Category']['remarks'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Category']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Category->find('first', array(

      'conditions' => array(

        'Category.visible' => true ,

        'Category.id'      => $id,

      )

    ));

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

    $main = $this->request->data['Category'];

    if($this->Category->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Category has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Category Management', 'Add',$main['name']); 

    } else {

      $response = array(

        'ok'  =>false,

        'data'=>$this->request->data,

        'msg' =>'Category cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Category'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Category->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Category has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Category Management', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Category cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Category->findById($id);

    if ($this->Category->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Category has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Category Management', 'Delete',$main['Category']['name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Category cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}