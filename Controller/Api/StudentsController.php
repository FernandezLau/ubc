<?php

App::uses('AppController', 'Controller');

class StudentsController extends AppController {

  public $layout = null;

  public $components = array('Paginator', 'RequestHandler');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

  public $uses = array(

    'Student',

    'College',

    'Degree',

<<<<<<< HEAD
    'Student',

    'ShifterTransferee',

=======
>>>>>>> 846e2499cf875fee557851c5d622982a1f42ba52
    'StudentProfile',

    'ClassSchedule',

    'StudentRegistration',

    'SubjectList',

    'Evaluation',

    'PreregistrationSubject',

    'AcademicTerm',

    'YearLevelTerm',

    'TableOfFee',

    'CollegeProgram',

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

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $conditionsPrint .= '&degree_id='.$degree_id;

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND Student.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['program_id'] = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND Student.program_id = $program_id";

      $conditionsPrint .= '&program_id='.$program_id;

    }
    $conditions['year_level'] = '';

    if (isset($this->request->query['year_level'])) {

      $year_level = $this->request->query['year_level'];

      $conditions['year_level'] = "AND Student.year_level = $year_level";

      $conditionsPrint .= '&year_level='.$year_level;

    }

    $this->paginate = array('Student'=>array(

      'conditions' => $conditions,

      'limit' => 25,

      'page'  => $page,

      'extra' => array('conditions'=>$conditions)

    ));

    $tmpData = $this->paginate('Student');

    $types = array();

    if(!empty($tmpData)){

      foreach ($tmpData as $datas) {

        $id = $datas['Student']['id'];

        $acad_term = $datas['Student']['academic_term_id'];

        $subjects = $this->SubjectList->find("all",array(

          'conditions' => array(

            'SubjectList.visible' => true,

            'SubjectList.student_id'      => $id,

            'SubjectList.academic_term_id' => $acad_term

          )

        ));

        $gwa=0;

        $sum = 0;

        if(!empty($subjects)){

          foreach ($subjects as $sub) {

            $sum += $sub['SubjectList']['final_grade'];

          }

        }

        if($sum!=0 && $gwa !=0){
          $gwa = $sum/count($subjects);
        }

        $year_level = '';

        if($datas['Student']['year_level']==1){

          $year_level = 'First Year';

        }else if($datas['Student']['year_level']==2){

          $year_level = 'Second Year';

        }else if($datas['Student']['year_level']==3){

          $year_level = 'Third Year';

        }else if($datas['Student']['year_level']==4){

          $year_level = 'Fourth Year';

        }else if($datas['Student']['year_level']==5){

          $year_level = 'Fifth Year';

        }else if($datas['Student']['year_level']==6){

          $year_level = 'Sixth Year';

        }else if($datas['Student']['year_level']==7){

          $year_level = 'Seventh Year';

        }


        $types[] = array(

         'id'           => $datas['Student']['id'],

         'student_no'   => $datas['Student']['student_no'],

         'first_name'   => $datas['Student']['first_name'],

         'middle_name'  => $datas['Student']['middle_name'],

         'last_name'    => $datas['Student']['last_name'],

         'college'      => $datas['Student']['c_name'],

         'program_name' => $datas['Student']['program_name'],

         'department_name' => $datas['Student']['department_name'],

         'year_level'   => $datas['Student']['year_level'],

         'year'         => $year_level,

         'no_registration' => $datas['Student']['no_registration'],

         'regular'      => $datas['Student']['regular_yes'] ? 'True' : 'False',

         'active'       => $datas['Student']['active'] ? 'True' : 'False',

         'gwa'          => round($gwa,2)

       );

      }

    }

    $response = array(

      'ok'        => true,  

      'data'      => $types,

      'header'    => $header,

      'conditionsPrint' => $conditionsPrint,

      'paginator' => $this->request->params['paging']['Student']

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  
 
  public function view($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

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
        
        'PreregistrationSubject' => array(
        
          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => array(

            'PreregistrationSubject.visible' => true

          ),

        ),
        
        'CollegeDepartmentProgram' => array(
        
          'CollegeDepartment' => array(
        
            'Department' => array(

              'conditions' => array(

                'Department.visible' => true,

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true,

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    $data['Student']['date_of_birth'] = !is_null($data['Student']['date_of_birth'])? date('m/d/Y', strtotime($data['Student']['date_of_birth'])):null;

    if(!empty($data['PreregistrationSubject'])){

      foreach ($data['PreregistrationSubject'] as $key => $value) {

        if(is_null($value['CourseSchedule']['title'])){

          $data['PreregistrationSubject'][$key]['Course']['title_tmp'] = $value['Course']['title'];

        }else{

          $data['PreregistrationSubject'][$key]['Course']['title_tmp'] = $value['Course']['title'].'('.$value['CourseSchedule']['title'].')';

        }

        if(is_null($value['CourseSchedule']['class_name'])){

          $data['PreregistrationSubject'][$key]['CourseSchedule']['class_name'] = '-';

        }

        $course_schedule_id = $value['course_schedule_id'];

        $classSchedules = $this->ClassSchedule->query("

          SELECT 

            ClassSchedule.id,

            IFNULL(Room.name,'') as room_name,

            ClassSchedule.start_time,

            ClassSchedule.end_time,

            ClassSchedule.day,

            Employee.full_name

          FROM

            class_schedules as ClassSchedule LEFT JOIN

            (

              SELECT

                Room.id,

                Room.name

              FROM

                rooms as Room

            ) as Room ON Room.id = ClassSchedule.room_id LEFT JOIN

            (

              SELECT

                Employee.id,

                CONCAT(Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

              FROM

                employees as Employee

            ) as Employee ON Employee.id = ClassSchedule.faculty_id 

          WHERE 

            ClassSchedule.visible = true AND

            ClassSchedule.active = true AND

            ClassSchedule.course_schedule_id = $course_schedule_id

          GROUP BY

            ClassSchedule.day,

            ClassSchedule.start_time,

            ClassSchedule.end_time

        ");

        $cs = @$classSchedules[0];

        $sched = '';

        $faculty = '';

        if(!is_null($cs)){

          $timestring1 = $cs['ClassSchedule']['start_time'];

          $count1 = strlen($timestring1);

          if($count1 == 3){

            $hour1 = '0'.substr($timestring1,0,1);

            $minute1 = substr($timestring1,1,3);

          }else{

            $hour1 = substr($timestring1,0,2);

            $minute1 = substr($timestring1,2,4);

          }

          $timestring2 = $cs['ClassSchedule']['end_time'];

          $count2 = strlen($timestring2);

          if($count2 == 3){

            $hour2 = '0'.substr($timestring2,0,1);

            $minute2 = substr($timestring2,1,3);

          } else {

            $hour2 = substr($timestring2,0,2);

            $minute2 = substr($timestring2,2,4);

          }

          $start = $hour1.':'.$minute1;      

          $end = $hour2.':'.$minute2;

          $d1 = fdate($start,'h:i A');

          $d2 = fdate($end,'h:i A');

          $sched .= ' '.dayview($cs['ClassSchedule']['day']).' '.$d1.'-'.$d2.' '.$cs[0]['room_name']; 

          $faculty .= $cs['Employee']['full_name'];

        }

        $data['PreregistrationSubject'][$key]['CourseSchedule']['schedule'] = $sched;

        $data['PreregistrationSubject'][$key]['CourseSchedule']['faculty'] = $faculty;

      }

    }

    $check = false;

    if($data['Degree']['close']){

      $check = true;

    }

    $regular = false;

    if($data['Student']['regular_yes']){

      $regular = true;

    }

    // on load functions

    $registration = $this->StudentRegistration->find('first',array(

      'conditions' => array(

        'StudentRegistration.student_id' => $id,

        'StudentRegistration.transaction_type_id' => 1

      ),

      'order' => array('StudentRegistration.id' => 'DESC')

    ));

    if(!empty($registration)){

      if($data['Student']['college_id'] != 19 && $data['Student']['college_id'] != 16){

        $esubjects = $this->SubjectList->find('all',array(

          'conditions' => array(

            'SubjectList.student_id' => $id,

            'SubjectList.academic_term_id' => $registration['StudentRegistration']['academic_term_id'],

          ),

        ));

        if(!empty($esubjects)){

          foreach ($esubjects as $key => $value) {

            if($value['SubjectList']['is_posted']){

              if($value['SubjectList']['remarks'] == 'FAILED'){

                $regular = false;

              }

              if($value['SubjectList']['remarks'] == 'INCOMPLETE'){

                $cs = $this->CourseSchedule->find('first',array(

                  'conditions' => array(

                    'CourseSchedule.visible' => true,

                    'CourseSchedule.id' => $value['SubjectList']['course_schedule_id']

                  ),

                ));

                $isnotcompleted = $this->Evaluation->find('first',array(

                  'conditions' => array(

                    'Evaluation.visible'    => true,

                    'Evaluation.student_id' => $id,

                    'Evaluation.course_id'  => @$cs['CourseSchedule']['course_id'],

                    'OR' => array(

                      'Evaluattion.remarks' => 'IPASS',

                      'Evaluattion.remarks' => 'PASS',

                      'Evaluattion.remarks' => 'PASSED',

                      'Evaluattion.remarks' => 'FAIL',

                    ),

                  ),

                ));

                if(!empty($isnotcompleted)){

                  if($isnotcompleted['Evaluattion']['remarks'] == 'FAIL'){

                    $regular = false;

                  }

                }else{

                  $regular = false;

                }

              }
              
              if($value['SubjectList']['remarks'] == 'DROPPED'){

                $regular = false;

              }

            }

          }

        }
      
      }

    }

    if(!$regular){

      $query = $this->Student->query("UPDATE students as Student SET Student.regular_yes = false WHERE Student.id = $id");

    }
   
    $academic_lists = $this->AcademicTerm->find('first', array(

      'conditions' => array(

        'AcademicTerm.visible' => true

      ),

      'order' => array(

        'AcademicTerm.id' => 'ASC',

      ),

      'limit' => 1

    ));

    $termID = @$academic_lists['AcademicTerm']['id'];

    #delete subjects selected after three days without submitting

    if(!is_null($termID)){

      $deleted = $this->PreregistrationSubject->query("

        UPDATE 

          preregistration_subjects as PreregistrationSubject

        SET 

          PreregistrationSubject.visible = 0

        WHERE

          PreregistrationSubject.visible = true AND

          PreregistrationSubject.academic_term_id = $termID AND

          DATEDIFF(NOW(),PreregistrationSubject.created) > 3

      ");

    }

    $curriculumID = '';

    $stud_lname = '';

    $stud_fname = '';

    $stud_mname = '';

    $stud_num = '';

    $stud_college = '';

    $stud_program = '';

    $stud_deptprog = '';

    $stud_yl = '';

    $yeartermID = '';

    $showoptions = 'Yes';

    $regular = '';

    $feesID = '';

    $setcurriculum = '';

    $settleaccountability = '';

    $sd = '';

    if(is_null($data['Student']['new_curriculum_id'])){

      if(!is_null($data['Student']['curriculum_id'])){

        $curriculumID = $data['Student']['curriculum_id'];
      
      }else{
       
        $curriculumID = '';

      }

    }else{

      $curriculumID = $data['Student']['new_curriculum_id'];

    }

    $ifenrolled = $this->StudentRegistration->find('first',array(

      'conditions' => array(

        'StudentRegistration.student_id' => $id,

        'StudentRegistration.academic_term_id' => $termID

      ),

    ));
    
    if(!empty($ifenrolled)){

      $showoptions = 'No';

      $stud_lname = $data['Student']['last_name'];

      $stud_fname = $data['Student']['first_name'];

      $stud_mname = $data['Student']['middle_name'];

      $stud_num = $data['Student']['student_no'];

    }else{

      $semester = @$academic_lists['AcademicTerm']['semester'];

      $stud_lname = $data['Student']['last_name'];

      $stud_fname = $data['Student']['first_name'];

      $stud_mname = $data['Student']['middle_name'];

      $stud_num = $data['Student']['student_no'];

      $stud_college = $data['Student']['college_id'];  

      $stud_program = $data['Student']['program_id'];

      $stud_deptprog = $data['Student']['department_id'];

      $stud_yl = $data['Student']['year_level'];

      $regular = $data['Student']['regular_yes'];

      $sd = $data['Student']['degree_id'];      

      $checkyearterm = $this->YearLevelTerm->find('first', array(

        'conditions' => array(

          'YearLevelTerm.visible' => true,

          'YearLevelTerm.year_level' => $stud_yl,

          'YearLevelTerm.semester' => @$academic_lists['AcademicTerm']['semester']

        ),

      ));

      if(!empty($checkyearterm)){

        $yeartermID = $checkyearterm['YearLevelTerm']['id'];

      }else{

        $yeartermID = "";

      }
              
      $defaultfeesId = 406;

      if(!empty($data['Degree'])){

        if(!is_null($data['Degree']['fee_id'])){

          $defaultfeesId = $data['Degree']['fee_id'];

        }

        $emptyfees = $this->TableOfFee->find('first',array(
          
          'conditions' => array(

            'TableOfFee.visible' => true,

            'TableOfFee.active' => true,

            'TableOfFee.id' => $defaultfeesId,

            'TableOfFee.term_id' => $termID

          ),

        ));

        if(empty($emptyfees)){

          $emptyfees = $this->TableOfFee->find('first',array(
            
            'conditions' => array(

              'TableOfFee.visible' => true,

              'TableOfFee.active' => true,

              'TableOfFee.id' => $defaultfeesId

            ),

          ));

        }

        $pr = $this->CollegeProgram->find('first',array(

          'conditions' => array(

            'CollegeProgram.visible' => true,

            'CollegeProgram.id' => $stud_program

          ),

        ));

        if(@$pr['CollegeProgram']['separate_fees'] == 1){
          
          $aofempty = $this->TableOfFee->find('first',array(

            'conditions' => array(

              'TableOfFee.visible' => true,

              'TableOfFee.department_program_id' => $stud_deptprog

            ),

          ));

          if(!empty($aofempty)){

            $feesID = @$aofempty['TableOfFee']['id'];

          }else{

            $feesID = @$emptyfees['TableOfFee']['id'];

          }

        }else{

          $feesID = @$emptyfees['TableOfFee']['id'];

        }
            
        $showoptions = 'Yes';

      }

    }

    // end onload functions

    $response = array(

      'ok'   => true,

      'data' => $data,

      'check'  => $check,

      'regular'  => $regular,

      'feesID'  => $feesID,

      'yeartermID'  => $yeartermID,


    );
      
		$this->set(array(

			'response'   => $response,

			'_serialize' => 'response'

		));

	}

  public function add() {

    $main = $this->request->data['Student'];

    $profile = $this->request->data['StudentProfile'];

    $main['date_of_birth'] = isset($main['date_of_birth'])? date('Y-m-d', strtotime($main['date_of_birth'])):null;

    if($this->Student->save($main)) {

      // save profile

      $profile['student_id'] = $this->Student->getLastInsertId();;

      $profile_save = $this->StudentProfile->save($profile);

      $response = array(

        'ok'  =>true,

        'msg' =>'Student Detail has been successfully saved.',

        'data'=>$this->request->data

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Add',$main['student_no']); 
      
    } else {

      $response = array(

        'ok'  =>true,

        'data'=>$this->request->data,

        'msg' =>'Student Detail cannot saved this time.',

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }  

  public function edit($id = null){

    $main = $this->request->data['Student'];

    $profile = $this->request->data['StudentProfile'];

    $main['date_of_birth'] = isset($main['date_of_birth'])? date('Y-m-d', strtotime($main['date_of_birth'])):null;

    if($this->Student->save($main)) {

      // save profile

      $profile['student_id'] = $id;

      $profile_save = $this->StudentProfile->save($profile);

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Detail has been successfully updated.',

        'data' => $this->request->data,

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Edit',$main['student_no']); 

    }else{

      $response = array(

        'ok'  =>false,

        'msg' =>'Student Detail cannot be updated this time.',

        'data'=>$this->request->data,

      );

    }

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }

  public function delete($id = null) {

    $main = $this->Student->findById($id);

    if ($this->Student->hide($id)) {

      $this->StudentProfile->updateAll(

        array('StudentProfile.visible' => 0),

        array('StudentProfile.student_id'=>$id)

      );

      $response = array(

        'ok'   => true,

        'msg'  => 'Student Detail has been successfully deleted'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Details Management', 'Delete',$main['Student']['student_no']); 

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Student Detail cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

<<<<<<< HEAD
  public function api_shifter_transferees($id = null){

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

      'response'   => $response,

      '_serialize' => 'response'
=======
  public function api_bulk_regular(){

    $request = $this->request->data;

    if(!empty($request)){

      foreach ($request as $key => $value) {

          $this->Student->create();

          $this->Student->save(array(

            'id' => $value['student_id'],

            'regular_yes' => $value['regular_yes']

          ));

      }

    }


    $response = array(

      'ok'   => true,   

      'msg'  => 'Student status updated successfully.'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Student Standing', 'Bulk Regular/irregular Student',''); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_bulk_promote(){

    $request = $this->request->data;

    if(!empty($request)){

      foreach ($request as $key => $value) {

          $this->Student->create();

          $this->Student->save(array(

            'id' => $value['student_id'],

            'year_level' => $value['promote']

          ));

      }

    }


    $response = array(

      'ok'   => true,   

      'msg'  => 'Students promoted successfully.'

    );

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Student Standing', 'Bulk Promote Student',''); 

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }

  public function api_single_regular(){

    $request = $this->request->data;

    $this->Student->create();

    if($this->Student->save($request)){

      //EMAIL VERIFICATION

      $response = array(

        'ok'   => true,

        'data' => $request,       

        'msg'  => 'Student status updated successfully.'

      );

      $this->loadModel('UserLog');

      $this->UserLog->addLogs('Student Standing', 'Single Regular/irregular Student',''); 

    } else {

      $response = array(

        'ok'   => false,

        'data' => $request,

        'msg'  =>'Student status cannot be updated successfully.'

      );

    }

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'
>>>>>>> 846e2499cf875fee557851c5d622982a1f42ba52

    ));

  }

}