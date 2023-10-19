<?php

App::uses('AppController', 'Controller');

class EnrollmentSchedulesController extends AppController {

	public $layout = null;

	public $components = array('Paginator', 'RequestHandler');

	public function beforeFilter() {

		parent::beforeFilter();

		$this->RequestHandler->ext = 'json';

	}

  public $uses = array(

    'EnrollmentSchedule',

    'AcademicTerm',

    'UserLog'

  );

	public function index(){

		// default page 1

		$page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

		// default conditions

		$conditions = array();

		$conditions['search'] = '';

		// search conditions

		if(isset($this->request->query['search'])){

			$search = $this->request->query['search'];

			$search = strtolower($search);

			$conditions['search'] = $search;

		}

		$this->paginate = array('EnrollmentSchedule'=>array(

			'conditions' => $conditions,

			'limit' => 25,

			'page'  => $page,

			'extra' => array('conditions'=>$conditions)

		));

		$tmpData = $this->paginate('EnrollmentSchedule');

		$types = array();

		if(!empty($tmpData)){

			foreach ($tmpData as $datas) {

				$types[] = array(

					'id'                   => $datas['EnrollmentSchedule']['id'],

					'school_year'          => $datas['AcademicTerm']['school_year'],

					'semester'             => $datas['AcademicTerm']['semester'],

					'v_academic_term'      => $datas['AcademicTerm']['semester'] . ' - ' . $datas['AcademicTerm']['school_year'],

					'enroll_sched_from'    => $datas['EnrollmentSchedule']['enroll_sched_from'],  

					'enroll_sched_to'      => $datas['EnrollmentSchedule']['enroll_sched_to'],

					'v_enrollment_sched'   => date('m/d/Y', strtotime($datas['EnrollmentSchedule']['enroll_sched_from'])) . ' - ' . date('m/d/Y',strtotime($datas['EnrollmentSchedule']['enroll_sched_to'])),

					'acd_sched_from'       => $datas['EnrollmentSchedule']['acd_sched_from'],

					'acd_sched_to'         => $datas['EnrollmentSchedule']['acd_sched_to'],

					'v_acd_sched'          => date('m/d/Y',strtotime($datas['EnrollmentSchedule']['acd_sched_from'])) . ' - ' . date('m/d/Y',strtotime($datas['EnrollmentSchedule']['acd_sched_to'])),

					'self_sched_from'      => $datas['EnrollmentSchedule']['self_sched_from'],

					'self_sched_to'        => $datas['EnrollmentSchedule']['self_sched_to'],

					'v_self_sched'         => date('m/d/Y',strtotime($datas['EnrollmentSchedule']['self_sched_from'])) . ' - ' . date('m/d/Y',strtotime($datas['EnrollmentSchedule']['self_sched_to'])),

					'active'               => $datas['EnrollmentSchedule']['active'] ? 'True' : 'False',

				);

			}

		}

		$response = array(

			'ok'        =>   true,  

			'data'      => $types,

			'paginator' => $this->request->params['paging']['EnrollmentSchedule']

	  );

		$this->set(array(

			'response'=>$response,

			'_serialize'=>'response'

		));

	}  

	public function view($id = null){

		$data = $this->EnrollmentSchedule->find('first', array(

			'contain' => array (

				'AcademicTerm' => array ('school_year','semester')

			),

			'conditions' => array(

		    'EnrollmentSchedule.visible' => true ,

				'EnrollmentSchedule.id' => $id,

			)

		));

		$data['EnrollmentSchedule']['enroll_sched_from'] = date('m/d/Y', strtotime($data['EnrollmentSchedule']['enroll_sched_from']));

		$data['EnrollmentSchedule']['enroll_sched_to'] =  date('m/d/Y', strtotime($data['EnrollmentSchedule']['enroll_sched_to']));

		$data['EnrollmentSchedule']['acd_sched_from'] =  date('m/d/Y', strtotime($data['EnrollmentSchedule']['acd_sched_from']));

		$data['EnrollmentSchedule']['acd_sched_to'] =  date('m/d/Y', strtotime($data['EnrollmentSchedule']['acd_sched_to']));

		$data['EnrollmentSchedule']['self_sched_from'] =  date('m/d/Y', strtotime($data['EnrollmentSchedule']['self_sched_from']));

		$data['EnrollmentSchedule']['self_sched_to'] =  date('m/d/Y', strtotime($data['EnrollmentSchedule']['self_sched_to']));

		$data['EnrollmentSchedule']['active_view'] = $data['EnrollmentSchedule']['active'] ? 'True' : 'False';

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

		$main = $this->request->data['EnrollmentSchedule'];

		$main['enroll_sched_from'] = isset($main['enroll_sched_from'])? date('Y/m/d', strtotime($main['enroll_sched_from'])):null;

		$main['enroll_sched_to'] = isset($main['enroll_sched_to'])? date('Y/m/d', strtotime($main['enroll_sched_to'])):null;

		$main['acd_sched_from'] = isset($main['acd_sched_from'])? date('Y/m/d', strtotime($main['acd_sched_from'])):null;

		$main['acd_sched_to'] = isset($main['acd_sched_to'])? date('Y/m/d', strtotime($main['acd_sched_to'])):null;

		$main['self_sched_from'] = isset($main['self_sched_from'])? date('Y/m/d', strtotime($main['self_sched_from'])):null;

		$main['self_sched_to'] = isset($main['self_sched_to'])? date('Y/m/d', strtotime($main['self_sched_to'])):null;

		if($this->EnrollmentSchedule->save($main)) {

      $AcademicTerm = $this->AcademicTerm->findById($main['academic_term_id']);

			$response = array(

				'ok'   => true,

				'msg'  => 'Enrollment Schedule has been successfully saved.',

				'data' => $this->request->data

			);

			$this->loadModel('UserLog');

			$this->UserLog->addLogs('Enrollment Schedule Management', 'Add',$AcademicTerm['AcademicTerm']['school_year'].' - '.$AcademicTerm['AcademicTerm']['semester']); 

		} else {

			$response = array(

				'ok'   => true,

				'data' => $this->request->data,

				'msg'  => 'Enrollment Schedule cannot saved this time.',

			);

		}

		$this->set(array(

			'response'=>$response,

			'_serialize'=>'response'

		));

	}  

	public function edit($id = null){

		$main = $this->request->data['EnrollmentSchedule'];

		$main['enroll_sched_from'] = isset($main['enroll_sched_from'])? date('Y/m/d', strtotime($main['enroll_sched_from'])):null;

		$main['enroll_sched_to'] = isset($main['enroll_sched_to'])? date('Y/m/d', strtotime($main['enroll_sched_to'])):null;

		$main['acd_sched_from'] = isset($main['acd_sched_from'])? date('Y/m/d', strtotime($main['acd_sched_from'])):null;

		$main['acd_sched_to'] = isset($main['acd_sched_to'])? date('Y/m/d', strtotime($main['acd_sched_to'])):null;

		$main['self_sched_from'] = isset($main['self_sched_from'])? date('Y/m/d', strtotime($main['self_sched_from'])):null;

		$main['self_sched_to'] = isset($main['self_sched_to'])? date('Y/m/d', strtotime($main['self_sched_to'])):null;

		if($this->EnrollmentSchedule->save($main)) {

      $AcademicTerm = $this->AcademicTerm->findById($main['academic_term_id']);

			$response = array(

				'ok'   => true,

				'msg'  => 'Enrollment Schedule has been successfully updated.',

				'data' => $this->request->data,

			);

			$this->loadModel('UserLog');

			$this->UserLog->addLogs('Enrollment Schedule Management', 'Edit',$AcademicTerm['AcademicTerm']['school_year'].' - '.$AcademicTerm['AcademicTerm']['semester']); 

		}else{

			$response = array(

				'ok'   => false,

				'msg'  => 'Enrollment Schedule cannot be updated this time.',

				'data' => $this->request->data,

			);

		}

		$this->set(array(

			'response'=>$response, 

			'_serialize'=>'response'

		));

	}

	public function delete($id = null) {

		$main = $this->EnrollmentSchedule->findById($id);

		if ($this->EnrollmentSchedule->hide($id)) {

      $AcademicTerm = $this->AcademicTerm->findById($main['EnrollmentSchedule']['academic_term_id']);

			$response = array(

				'ok'   => true,

				'msg'  => 'Enrollment Schedule has been successfully deleted'

			);

			$this->loadModel('UserLog');

			$this->UserLog->addLogs('Enrollment Schedule Management', 'Delete',$AcademicTerm['AcademicTerm']['school_year'].' - '.$AcademicTerm['AcademicTerm']['semester']); 

		} else {

			$response = array(

				'ok'  => false,

				'msg' => 'Enrollment Schedule cannot be deleted this time.'

			);

		}

		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response',

		));

	}

}