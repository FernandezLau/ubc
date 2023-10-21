<?php

App::uses('AppController', 'Controller');

class ShifterTransfereesController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Student',

    'ShifterTransferee',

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

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $this->paginate = array('ShifterTransferee'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('ShifterTransferee');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

          'id'           => $datas['ShifterTransferee']['id'],

          'student_no'   => $datas['Student']['student_no'],

          'full_name'   => $datas[0]['full_name'],

          'type'  => $datas['ShifterTransferee']['type'],

          'program_name'   => $datas['CollegeProgram']['program_name'],

          'curriculum'   => $datas[0]['curriculum'],

          'academic_term'   => $datas[0]['academic_term'],

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['ShifterTransferee']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function view($id = null){

    $data = $this->ShifterTransferee->find('first', array(

      'contain' => array(

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          )

        ),

        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          )

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          )

        ),

      ),

      'conditions' => array(

        'ShifterTransferee.visible' => true,

        'ShifterTransferee.id'      => $id,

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

  public function edit($id = null){

    $main = $this->request->data['ShifterTransferee'];

    if($this->ShifterTransferee->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Student Shifter/Transferee has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Shifter/Transferee', 'Add',$main['student_no']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Shifter/Transferee cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->ShifterTransferee->findById($id);

    if ($this->ShifterTransferee->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Shifter/Transferee has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Delete',$main['ShifterTransferee']['student_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Shifter/Transferee cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
 
}