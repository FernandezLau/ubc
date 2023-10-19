<?php

App::uses('AppController', 'Controller');

class StudentApplicantsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'StudentApplicant',

    'College',

    'Degree',

    'Student',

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

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(StudentApplicant.date) = '$search_date'"; 

      $conditionsPrint .= '&date='.$search_date;

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(StudentApplicant.date) >= '$start' AND DATE(StudentApplicant.date) <= '$end'";

      $conditionsPrint .= '&startDate='.$start.'&endDate='.$end;

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND StudentApplicant.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND StudentApplicant.degree_id = $degree_id";

      $conditionsPrint .= '&degree_id='.$degree_id;

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $this->paginate = array('StudentApplicant'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('StudentApplicant');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $types[] = array(

         'id'           => $datas['StudentApplicant']['id'],

         'code'         => $datas['StudentApplicant']['code'],

         'first_name'   => $datas['StudentApplicant']['first_name'],

         'middle_name'  => $datas['StudentApplicant']['middle_name'],

         'last_name'    => $datas['StudentApplicant']['last_name'],

         'college'    => $datas['StudentApplicant']['c_name']

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['StudentApplicant']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->StudentApplicant->find('first', array(

      'contain' => array(
        
        'College' => array(

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'StudentApplicant.visible' => true,

        'StudentApplicant.id'      => $id,

      )

    ));

    $data['StudentApplicant']['date'] = !is_null($data['StudentApplicant']['date'])? date('m/d/Y', strtotime($data['StudentApplicant']['date'])):null;

    $data['StudentApplicant']['date_of_birth'] = !is_null($data['StudentApplicant']['date_of_birth'])? date('m/d/Y', strtotime($data['StudentApplicant']['date_of_birth'])):null;

    $response = array(

      'ok'     => true,

      'data'   => $data,

    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function add() {

    $main = $this->request->data['StudentApplicant'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_of_birth'] = isset($main['date_of_birth'])? date('Y-m-d', strtotime($main['date_of_birth'])):null;

    if($this->StudentApplicant->save($main)) {

      $response = array(

        'ok'  =>true,

        'msg' =>'Student Admission has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Admission Management', 'Add',$main['code']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Admission cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['StudentApplicant'];

    $main['date'] = isset($main['date'])? date('Y-m-d', strtotime($main['date'])):null;

    $main['date_of_birth'] = isset($main['date_of_birth'])? date('Y-m-d', strtotime($main['date_of_birth'])):null;

    if($this->StudentApplicant->save($main)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Admission has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Admission Management', 'Edit',$main['code']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Admission cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->StudentApplicant->findById($id);

    if ($this->StudentApplicant->hide($id)) {

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Admission has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Admission Management', 'Delete',$main['StudentApplicant']['code']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Admission cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

  public function api_admit($id = null){

    $app = $this->StudentApplicant->findById($id);

    $data['id'] = $id;

    $data['admitted'] = 1;

    if($this->StudentApplicant->save($data)){

      $this->Student->create();

      $this->Student->save(array(

        'student_applicant_id' => $app['StudentApplicant']['id'],

        'student_no'           => $app['StudentApplicant']['code'],

        'first_name'           => $app['StudentApplicant']['first_name'],

        'middle_name'          => $app['StudentApplicant']['middle_name'],

        'last_name'            => $app['StudentApplicant']['last_name'],

        'college_id'           => $app['StudentApplicant']['college_id'],

        'gender'               => $app['StudentApplicant']['gender'],

        'date_of_birth'        => $app['StudentApplicant']['date_of_birth'],

        'income_id'            => $app['StudentApplicant']['income_id'],

        'degree_id'            => $app['StudentApplicant']['degree_id'],

        'email'                => $app['StudentApplicant']['email'],

      ));

      $student_id = $this->Student->getLastInsertId();

      $this->StudentProfile->create();

      $this->StudentProfile->save(array(

        'student_id'           => $student_id,

        'date_of_birth'        => $app['StudentApplicant']['date_of_birth'],

        'house_no'             => $app['StudentApplicant']['house_no'],

        'barangay'             => $app['StudentApplicant']['barangay'],

        'town'                 => $app['StudentApplicant']['town'],

        'zip_code'             => $app['StudentApplicant']['zip_code'],

        'province'             => $app['StudentApplicant']['province'],

        'contact_no'           => $app['StudentApplicant']['contact_no'],

      ));

      $response = array(

        'ok'   => true,

        'data' => $data,       

        'msg'  => 'Student Admission has been successfully admitted.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Admission', 'ADmit',@$app['StudentApplicant']['code']); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $data,

        'msg'  =>'Student Admission cannot be admitted this time.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  } 
   
}