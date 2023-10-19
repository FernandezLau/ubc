<?php

App::uses('AppController', 'Controller');

class UserLogsController extends AppController {

public $uses = array('UserLog','User');

public $components = array('Paginator', 'RequestHandler', 'Global');

public function beforeFilter() {

  parent::beforeFilter();

  $this->RequestHandler->ext = 'json';

}

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $this->UserLog->recursive = 0;

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(UserLog.created) = '$date'"; 

      $conditionsPrint .= '&date='.$date;

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(UserLog.created) >= '$start' AND DATE(UserLog.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

    }

    $this->paginate = array('UserLog' => array(

      'limit' => 25,

      'page' => $page,

      'conditions' => $conditions,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('UserLog');

    //transform data

    $logs = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $data) {

        $log    = $data['UserLog'];

        $user    = $data['User'];

        $logs[] = array(

          'id'          => $log['id'],

          'user'        => $data[0]['full_name'],

          'action'      => $log['action'],

          'code'        => $log['code'],

          'description' => $log['description'],

          'remarks'     => $log['remarks'],

          'accounting_entry_id' => $log['accounting_entry_id'],

          'member_id'    => $log['member_id'],

          'created_tmp'  => date('M d, Y h:i:s A', strtotime($log['created']))

        );

      }

    }

    $response = array(

      'ok'   => true,

      'data' => $logs,

      'conditionsPrint' => $conditionsPrint,

      'paginator'  => $this->request->params['paging']['UserLog']

    );

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

  public function edit($id = null){

    $this->request->data = $this->request->input('json_decode', true);

    if($this->UserLog->save($this->request->data)){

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