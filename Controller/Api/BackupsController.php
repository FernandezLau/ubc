<?php

App::uses('AppController', 'Controller');

ob_start();

class BackupsController extends AppController {

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array('Backup','BackupFile','UserLog');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $this->BackupFile->recursive = 0;

    $trigerred = 0;

    $search = " ";

    if (isset($this->request->query['date'])) {

      $date = $this->request->query['date'];

      $search = " WHERE DATE(Backup.created) = '$date' ";

      $trigerred = 1;

    }  
      
    // Setting up paging parameters

    $this->paginate = array(

      'BackupFile'=>array('limit' => 25,

      'page'=>$page,

      'conditions'=> array('date'=>$search)));
     
    $response = array(

      'ok'         => true,

      'datas'       => Set::extract('{n}.Backup',$this->paginate('BackupFile')),

      'paginator'  => $this->request->params['paging']['BackupFile']

    );

    $this->set(array(

      'response'   => @$response,

      '_serialize' => 'response'

    ));

    $this->loadModel('UserLog');

    if($trigerred == 0){

      $this->UserLog->addLogs('Back-up Manager', 'Index', ' ');

    }else{

      $this->UserLog->addLogs('Back-up Manager', 'Search', ' ');

    }
    
  }

  public function export() {

    // $this->autoLayout = false;

    $d = $this->Backup->exportDatabase();

    if($d['database']) {

      // echo "SUCCESS";

      // save to database

      $save = $this->BackupFile->save(array(

        'filename' => $d['fname'],

        'user_id'  => session('id')

      ));

      header('Content-Type: application/download');

      header('Content-Disposition: attachment; filename='.$d['fname']);

      header("Content-Length: " . filesize($d['file']));

      $fp = fopen($d['file'], "r");

      fpassthru($fp);

      fclose($fp);

      ob_end_flush();

      $this->UserLog->addLogs('Backup', 'Download - '.$d['fname']);

    }

  }

  public function delete($id = null) {

    $data = $this->BackupFile->findById($id);

    if ($this->BackupFile->delete($id)) {

      unlink('uploads/sql_dump/'.$data['BackupFile']['filename']);

      $this->UserLog->addLogs('Back-up Manager', 'Delete');

      $response = array(

        'ok'   => true,

        'msg'  => 'Backup has been deleted'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Backup cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}