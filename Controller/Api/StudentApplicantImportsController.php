<?php
class StudentApplicantImportsController extends AppController {

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'ImportUpload'

  );

  public function api_index() {

    if(isset($_SERVER["CONTENT_TYPE"]) and strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

    $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

    $data = json_decode($_POST['data'], true);

    $ha = json_decode($_POST['data'], true);
    
    if(!empty($_FILES)){

      foreach($_FILES as $image){

        for($ctr = 0; $ctr < count($image['name']); $ctr++){

          $path = "uploads/imports";

          if(!file_exists('uploads')) mkdir('uploads');

          if(!file_exists('uploads/imports')) mkdir('uploads/imports');

          if(!file_exists($path)) mkdir($path);
          
          move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

        }

      }

    }
    if(!empty($data)){

      foreach ($data as $key => $value) {
        
        if(is_null(@$value['file_name'])){

          unset($data[$key]);

        }

      }

    }

    if($this->ImportUpload->saveMany($data)){

      $response = array(

        'ok'  => true,

        'msg' => 'File has been successfully uploaded.',

        'data' => $data,

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'File cannot be saved this time.'

      );

    }
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response'

    ));

  }

}
