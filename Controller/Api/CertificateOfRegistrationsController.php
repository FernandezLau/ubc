<?php

App::uses('AppController', 'Controller');

class CertificateOfRegistrationsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public function index(){

    // default page 1

    $conditions['student_id'] = $this->Session->read('Auth.User.studentId');

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $this->paginate = array('CertificateOfRegistration'=>array(

      'conditions' => $conditions,

      'limit' => 30,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('CertificateOfRegistration');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'             => $datas['CertificateOfRegistration']['academic_term_id'], 

          'year_term'      => $datas['CertificateOfRegistration']['school_year'].' '.$datas['CertificateOfRegistration']['term'], 

          'academic_term'  => $datas['AcademicTerm']['school_year'].' '.$datas['AcademicTerm']['semester'], 

          'assess_fee'  => $datas['CertificateOfRegistration']['outstanding_balance'], 

       );

      }

    }

    $response = array(

      'ok'        =>   true,  

      'data'      => $types,

      'paginator' => $this->request->params['paging']['CertificateOfRegistration']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
   
}