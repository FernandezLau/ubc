<?php

App::uses('AppController', 'Controller');

class ScholarshipsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }
  
  public $uses = array(

    'Scholarship',

    'ScholarshipSub'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['Scholarship.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('Scholarship'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Scholarship');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'             => $datas['Scholarship']['id'], 

         'name'           => $datas['Scholarship']['name'],

         'provider'       => $datas['Provider']['name'],

         'category'       => $datas['Category']['name'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['Scholarship']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Scholarship->find('first', array(

      'contain' => array (

        'Provider' => array(

          'conditions' => array(

            'Provider.visible' => true

          ),

        ),

        'Category' => array(

          'conditions' => array(

            'Category.visible' => true

          ),

        ),

        'ScholarshipSub' => array (

          'conditions' => array (

            'ScholarshipSub.visible' => true

          ),

        ),


      ),
          
      'conditions' => array(

         'Scholarship.visible' => true ,

            'Scholarship.id'      => $id,

       ),

     ));

     if(!empty($data['ScholarshipSub'])){

      foreach ($data['ScholarshipSub'] as $key => $value) {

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

    $main = $this->request->data['Scholarship'];

    $sub = $this->request->data['ScholarshipSub']; 

    if($this->Scholarship->save($main)) { 

        $id = $this->Scholarship->getLastInsertId();
      
      if(!empty($sub)){
        
        foreach ($sub as $key => $value) {

          $sub[$key]['scholarship_id'] = $this->Scholarship->getLastInsertId();

        }

        $this->ScholarshipSub->savemany($sub);
      
      }

      $response = array(

        'ok'  =>true,

        'msg' =>'Scholarship has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship Management', 'Add',$main['name']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Scholarship cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $main = $this->request->data['Scholarship'];

    $sub = $this->request->data['ScholarshipSub'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->Scholarship->save($main)) {
    
      $this->ScholarshipSub->updateAll(

        array('ScholarshipSub.visible' => 0),

        array('ScholarshipSub.scholarship_id' => $id)

      );

     if(!empty($sub)){
        
        foreach ($sub as $key => $value) {


          $sub[$key]['scholarship_id'] = $id;

        }

        $this->ScholarshipSub->savemany($sub);
      
      }

      $response = array(

        'ok'   => true,

        'msg'  => 'Scholarship has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship', 'Edit',$main['name']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Scholarship cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Scholarship->findById($id);

    if ($this->Scholarship->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Scholarship has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Scholarship Management', 'Edit',$main['Scholarship']['name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Scholarship cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}