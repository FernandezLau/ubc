<?php

class EnrollmentSettingsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'EnrollmentSetting'

  );

  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $conditions = array();

    $conditions['EnrollmentSetting.visible'] = true;

    if(isset($this->request->query['search'])){

      $conditions['OR'] = array(

        'EnrollmentSetting.code LIKE'=> '%' . $this->request->query['search'] . '%',

        'EnrollmentSetting.name LIKE'=> '%' . $this->request->query['search'] . '%',

        'EnrollmentSetting.value LIKE'=> '%' . $this->request->query['search'] . '%'

      );

    }

    // paginate data

    $paginatorSettings = array(

      'conditions' => $conditions,

      'limit'      => 25,

      'page'       => $page

    );

    $modelName = 'EnrollmentSetting';

    $this->Paginator->settings = $paginatorSettings;

    $tmpData     = $this->Paginator->paginate($modelName);

    $paginator = $this->request->params['paging'][$modelName];

    
    $response = array(

      'ok'=>true,

      'message'=>'Getting data successful.',

      //'user' => $this->Session->read('Auth.User.id'),

      'paginator'  => $paginator,

      'datas'=>$tmpData

    );
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function view($id = null){

    $data = $this->EnrollmentSetting->find('first', array('conditions'=>array('EnrollmentSetting.id'=>$id)));

    $response = array(

      'response'=>true,

      'result'=>$data,

      'all' => isset($all) ? @$all : array()

    );
    
    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
  
  public function add(){

    $this->request->data = $this->request->input('json_decode', true);

    $settings = array();

    foreach ($this->request->data as $key => $value) {

      //if ($value['Setting']['id'] == 15) $val = $value['Setting']['value'];

      //else $val = properCase(strtolower($value['Setting']['value']));

      $settings[] = array(

        'id' =>  $value['EnrollmentSetting']['id'],

        'value'     =>  $val,

      );

    }

    if($this->EnrollmentSetting->saveMany($e_settings)){

      $response = array(

        'response'=>true,

        'message'=>'Information has been saved.',

        'data'=> $settings,

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function edit($id = null){

    $this->request->data = $this->request->input('json_decode', true);

    if($this->EnrollmentSetting->save($this->request->data)){

      $response = array(

        'response'=>true,

        'message'=>'Information has been saved.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }


}