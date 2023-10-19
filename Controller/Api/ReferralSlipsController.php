<?php

App::uses('AppController', 'Controller');

class ReferralSlipsController extends AppController {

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

    $conditions['ReferralSlip.visible'] = true;

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $this->paginate = array('ReferralSlip'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ReferralSlip');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'          		  		      => $datas['ReferralSlip']['id'],

         'code'          		  		    => $datas['ReferralSlip']['code'],

         'year'          		  		    => $datas['ReferralSlip']['year'],

         'reason'          		  		  => $datas['ReferralSlip']['reason'],

         'remarks'          		  		=> $datas['ReferralSlip']['remarks'],

         'full_name'                  => $datas[0]['full_name'],

         'course'    	   		          => $datas['Course']['code'],

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['ReferralSlip']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->ReferralSlip->find('first', array( 

      'contain' => array (

       
        'Student'              			=> ('student_applicant_id'),

        'Course'                    => ('code'),

      ),

      'conditions' => array(

      'ReferralSlip.visible' => true ,

       'ReferralSlip.id'      => $id,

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

    $main = $this->request->data['ReferralSlip'];

    if($this->ReferralSlip->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Referral Slip has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Referral Slip ', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Referral Slip cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['ReferralSlip'];

    $main['date'] = isset($main['date'])? date('Y/m/d', strtotime($main['date'])):null;

    if($this->ReferralSlip->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Referral Slip has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Referral Slip Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Referral Slip cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ReferralSlip->findById($id);

    if ($this->ReferralSlip->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Referral Slip has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Referral Slip Management', 'Edit',$main['ReferralSlip']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Referral Slip cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
}