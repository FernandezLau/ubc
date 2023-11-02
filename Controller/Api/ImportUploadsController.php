<?php

App::uses('AppController', 'Controller');

class ImportUploadsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ImportUpload',

    'College',

    'Degree',

    'Student',

    'StudentApplicant',

    'StudentProfile',

    'UserLog'

  );
  
  public function index(){

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $conditionsPrint .= '&search='.$search;

      $header .= ' SEARCH : '.$search;

    }

    $this->paginate = array('ImportUpload'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ImportUpload');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        if (!is_null($datas['ImportUpload']['file_name'])) {

          $imageSrc = $this->base . '/uploads/imports/'. $datas['ImportUpload']['file_name'];

        }

        $types[] = array(

         'id'           => $datas['ImportUpload']['id'],

         'src'          => $imageSrc,

         'file_name'    => $datas['ImportUpload']['file_name'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ImportUpload']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function delete($id = null) {

    $main = $this->ImportUpload->findById($id);

    if ($this->ImportUpload->hide($id)) {

      $path = "uploads/imports/";

      $orgfile = $path . '/' . @$main['ImportUpload']['file_name'];

      if(file_exists($orgfile)){

        unlink(@$orgfile);

      }

      $response = array(

        'ok'   => true,

        'msg'  => 'File has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Imported Student Admission', 'Delete',@$main['ImportUpload']['file_name']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'File cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
   
  public function api_check($id = null){

    $main = $this->ImportUpload->findById($id);

    $filename = 'uploads/imports/'.$main['ImportUpload']['file_name'];

    $data = [];

    // open the file

    if(file_exists($filename)){

      $f = fopen($filename, 'r');

    }else{

      $f = false;

    }

    if ($f === false) {

      $response = array(

        'ok'   => false,

        'data' => $data,       

        'msg'  => 'File not recommended for import : ' .$main['ImportUpload']['file_name']

      );

    } else {

      // read each line in CSV file at a time

      $counter = 0;

      $checkerStudentNo = null;

      while (($row = fgetcsv($f)) !== false) {

        $student_no = $row[$counter];

        $counter += 1;

        $query = $this->StudentApplicant->query("

          SELECT 

            count(*) as total

          FROM

            student_applicants as StudentApplicant

          WHERE

            StudentApplicant.visible = true AND

            StudentApplicant.admitted = false AND

            StudentApplicant.code = '$student_no'

        ");

        if($query[0][0]['total'] > 0){

          $checkerStudentNo = $student_no;

        }

      }

      if(!is_null($checkerStudentNo)){
        
        $response = array(

          'ok'   => false,

          'data' => $data,       

          'msg'  => 'Duplicate record : ' .$checkerStudentNo

        );

      }else{

        $response = array(

          'ok'   => true,

          'data' => $data,       

          'msg'  => 'No error found.'

        );

      }

      // close the file
      
      fclose($f);

    }


    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
   
  public function api_import($id = null){

    $main = $this->ImportUpload->findById($id);

    $filename = 'uploads/imports/'.$main['ImportUpload']['file_name'];

    $data = [];

    if(file_exists($filename)){

      $f = fopen($filename, 'r');

    }else{

      $f = false;

    }

    if ($f === false) {

      $response = array(

        'ok'   => false,

        'data' => $data,       

        'msg'  => 'File not recommended for import : ' .$main['ImportUpload']['file_name']

      );

    } else {

      // read each line in CSV file at a time

      $checkerStudentNo = null;

      $saveData = array();

      while (($row = fgetcsv($f)) !== false) {

        $student_no = $row[1];

        $saveData[] = array(

          'code'        => $row[1],

          'date'        => date('Y-m-d'),

          'first_name'  => $row[2],

          'middle_name' => $row[3],

          'last_name'   => $row[4],

          'college_id'  => $row[5],

          'gender'      => $row[6],

          'date_of_birth' => $row[7],

          'house_no'    => $row[8],

          'barangay'    => $row[9],

          'town'        => $row[10],

          'zip_code'    => $row[11],

          'province'    => $row[12],

          'income_id'   => $row[13],

          'degree_id'   => $row[14],

          'email'       => $row[15],

          'contact_no'  => $row[16],

        );

        $query = $this->StudentApplicant->query("

          SELECT 

            count(*) as total

          FROM

            student_applicants as StudentApplicant

          WHERE

            StudentApplicant.visible = true AND

            StudentApplicant.admitted = false AND

            StudentApplicant.code = '$student_no'

        ");

        if($query[0][0]['total'] > 0){

          $checkerStudentNo = $student_no;

        }

      }

      if(!is_null($checkerStudentNo)){
        
        $response = array(

          'ok'   => false,

          'data' => $data,       

          'msg'  => 'Duplicate record : ' .$checkerStudentNo

        );

      }else{

        $this->StudentApplicant->create();

        if($this->StudentApplicant->saveMany($saveData)){

          $this->ImportUpload->save(array(

            'id' => $id,

            'active' => false

          ));
          
          $response = array(

            'ok'   => true,

            'data' => $data,       

            'msg'  => 'File has been successfully imported.'

          );

        }else{

          $response = array(

            'ok'   => false,

            'data' => $data,       

            'msg'  => 'File cannot be saved this time.'

          );

        }

      }

      // close the file

      fclose($f);

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 

}