<?php
class SelectController extends AppController {

	public $layout = null;

  public $uses = array(

    'Permission',

    'Role',

    'Campus',

    'College',

    'Department',

    'ProgramTerm',

    'AcademicTerm',

    'CollegeDepartment',

    'CollegeDepartmentProgram',

    'AccountGroup',

    'AccountClassification',

    'AccountCategory',

    'AccountSet',

    'ChartOfAccount',

    'AccountFee',

    'YearLevelTerm',

    'Course',

    'CurriculumCourse',

    'TableOfFee',

    'Building',

    'RoomType',

    'CollegeProgram',

    'EmployeeDesignationCategory',

    'Degree',

    'StudentMonthlyFamilyIncome',

    'Province',

    'Municipality',

    'Barangay',

    'ZipCode',

    'Student',

    'Employee',

    'CourseSchedule',

    'ClassSchedule',

    'PreregistrationSubject',

    'SubjectList',

    'StudentAdvising',

    'StudentRegistration',

    'CurriculumYearLevelTermLoad',

    'Provider',

    'Category',

    'Curriculum',

    'OrsSetting',

    'CourseSpecialFee',

    'ClassEvent',

    'Room',

    'QuestionnaireEvaluated',

    'CollegeBlock',

    'ScholarshipSub',

    'ReferralSlip',

    'Account',

    'TransactionType',

    'Payment'

  );
	
  public function beforeFilter () {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }

	public function index ($arr = array()) {

    $datas = array();
    
    $code  = null;
    
    $year = $this->Global->Settings('active_year');
      
    if (isset($this->request->query['code'])){

      $code = $this->request->query['code'];

    }
      
    if($code == 'all-permissions'){

      $tmp = $this->Permission->find('all', array( 

        'conditions' => array(

          'Permission.visible' => true

        ),

        'order' => array(

          'Permission.module' => 'ASC'

        )

      ));

      $datas = array();

      if(!empty($tmp)){

        foreach ($tmp as $key => $value) {

          $datas[] = array(

            'id'   => $value['Permission']['id'],

            'module' =>  $value['Permission']['module'],

            'action' =>  $value['Permission']['action'],

          );

        }

      }

    } else if ($code == 'roles') {
     
      $tmp = $this->Role->find('all', array(

        'conditions' => array(

          'Role.visible' => true

        ),

        'order' => array(

          'Role.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Role']['id'],

            'value' => $data['Role']['name'],

          );

        }

      }

    } else if ($code == 'campus-list') {
     
      $tmp = $this->Campus->find('all', array(

        'conditions' => array(

          'Campus.visible' => true

        ),

        'order' => array(

          'Campus.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Campus']['id'],

            'value' => $data['Campus']['code'].' - '.$data['Campus']['name'],

          );

        }

      }

    } else if ($code == 'college-list') {
     
      $tmp = $this->College->find('all', array(

        'conditions' => array(

          'College.visible' => true

        ),

        'order' => array(

          'College.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['College']['id'],

            'value' => $data['College']['code'].' - '.$data['College']['name'],

          );

        }

      }

    } else if ($code == 'course-schedule-list') {

      $tmp = $this->CourseSchedule->find('all', array(

        'contain' => array(

          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),

          'Employee' => array(

            'conditions' => array(

              'Employee.visible' => true

            ),

          ),

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CourseSchedule.visible' => true ,

          // 'CourseSchedule.id'      => $id,

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id' => $data['CourseSchedule']['id'],

            'class' => $data['CourseSchedule']['class_name'],

            'faculty' => $data['CourseSchedule']['faculty_name'],

            'code' => $data['Course']['code'],

            'course' => $data['Course']['title'],

            'unit' => $data['Course']['credit_unit'],

          );

        }

      }

    } else if ($code == 'course-schedule-list-admin') {

      $course_id = $this->request->query['course_id'];

      $academic_term_id = $this->request->query['academic_term_id'];

      $tmp = $this->CourseSchedule->find('all', array(

        'contain' => array(

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CourseSchedule.visible' => true,

          'CourseSchedule.course_id' => $course_id,

          'CourseSchedule.academic_term_id' => $academic_term_id

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $schedule = $this->ClassSchedule->find('all', array(

            'conditions' => array(

              'ClassSchedule.visible' => true,

              'ClassSchedule.course_schedule_id' => $data['CourseSchedule']['id'],

            )

          ));

          foreach ($schedule as $x => $datax) {

          $sched = '';

          $sched_arr = array();

          $schedule[$x]['ClassSchedule']['sched'] = '';

            if ($datax['ClassSchedule']['sunday_yes'] == 1) {

              $sched_arr[] = 'Sun';

            }

            if ($datax['ClassSchedule']['monday_yes'] == 1) {

              $sched_arr[] = 'Mon';

            } 

            if ($datax['ClassSchedule']['tuesday_yes'] == 1) {

              $sched_arr[] = 'Tue';

            } 

            if ($datax['ClassSchedule']['wednesday_yes'] == 1) {

              $sched_arr[] = 'Wed';

            } 

            if ($datax['ClassSchedule']['thursday_yes'] == 1) {

              $sched_arr[] = 'Thu';

            } 

            if ($datax['ClassSchedule']['friday_yes'] == 1) {

              $sched_arr[] = 'Fri';

            } 

            if ($datax['ClassSchedule']['saturday_yes'] == 1) {

              $sched_arr[] = 'Sat';

            } 

            $sched = implode(', ', $sched_arr);

            $schedule[$x]['ClassSchedule']['sched'] = $sched;

            $twentyFourHourStartTime = substr($datax['ClassSchedule']['start_time'], 0, 2) . ":" . substr($datax['ClassSchedule']['start_time'], 2, 2) . ":00";

            $twelveHourStartTime = date("h:i A", strtotime($twentyFourHourStartTime));

            $twentyFourHourEndTime = substr($datax['ClassSchedule']['end_time'], 0, 2) . ":" . substr($datax['ClassSchedule']['end_time'], 2, 2) . ":00";

            $twelveHourEndTime = date("h:i A", strtotime($twentyFourHourEndTime));

            $schedule[$x]['ClassSchedule']['time'] = $twelveHourStartTime.' - '.$twelveHourEndTime;

          }

          $enrolled_subjects = $this->SubjectList->find('count', array(

            'conditions' => array(

              'SubjectList.visible' => true,

              'SubjectList.course_schedule_id' => $data['CourseSchedule']['id']

            )

          ));

          $enrolled_students = $data['CourseSchedule']['max_size'] - $enrolled_subjects;

          $datas[] = array(

            'id' => $data['CourseSchedule']['id'],

            'course_id' => $data['CourseSchedule']['course_id'],

            'course_schedule_id' => $data['CourseSchedule']['id'],

            'class' => $data['CourseSchedule']['class_name'],

            'faculty' => $data['CourseSchedule']['faculty_name'],

            'code' => $data['Course']['code'],

            'course' => $data['Course']['title'],

            'unit' => $data['Course']['credit_unit'],

            'enrolled_students' => $enrolled_students,

            'schedule' => $schedule

          );

        }

      }

    } else if ($code == 'class-schedule-list') {

        $tmp = $this->ClassSchedule->find('all', array(

          'contain' => array(

            'CourseSchedule' => array(

              'conditions' => array(

                'CourseSchedule.visible' => true,

              ),

            ),

          ),

          'conditions' => array(

            'ClassSchedule.visible' => true ,

            // 'ClassSchedule.id' => $id,

          )

        ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id' => $data['ClassSchedule']['id'],

            'value' => $data['ClassSchedule']['faculty_name'],

          );

        }

      }

    }else if ($code == 'college-program-list') {

      $id = $this->request->query['college_id'];
     
      $tmp = $this->CollegeProgram->find('all', array(

        'conditions' => array(

          'CollegeProgram.visible' => true,

          'CollegeProgram.college_id' => $id

        ),

        'order' => array(

          'CollegeProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeProgram']['id'],

            'value' => $data['CollegeProgram']['code'].' - '.$data['CollegeProgram']['name'],

          );

        }

      }

    } else if ($code == 'scholarship-sub-list') {
     
      $tmp = $this->ScholarshipSub->find('all', array(

        'conditions' => array(

          'ScholarshipSub.visible' => true

        ),

        'order' => array(

          'ScholarshipSub.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['ScholarshipSub']['id'],

            'value' => $data['ScholarshipSub']['subtype_code'].' - '.$data['ScholarshipSub']['subtype_name'],

          );

        }

      }

    } else if ($code == 'student-for-tagging') {

      $academic_term = '';

      $academic_term2 = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academic_term = "AND StudentRegistration.academic_term_id = $academic_term_id";

        $academic_term2 = "AND SubjectList.academic_term_id = $academic_term_id";

      }
     
      $tmp = $this->Student->query("

        SELECT

          Student.id,

          Student.student_no,

          Student.college_id,

          StudentRegistration.id,

          StudentRegistration.assess_fee,

          StudentRegistration.transaction_date,

          StudentRegistration.transaction_type_id,

          StudentRegistration.isofficiallyenrolled,

          CONCAT(Student.first_name, ', ', IFNULL(Student.last_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name

        FROM 

          students as Student LEFT JOIN 

          student_registrations  as StudentRegistration ON Student.id = StudentRegistration.student_id 

        WHERE 

          Student.visible = true $academic_term AND

          StudentRegistration.visible = true 

        GROUP BY 

          Student.id

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $student_id = $data['Student']['id'];

          $subject = $this->SubjectList->query("

            SELECT

              SubjectList.id,

              SubjectList.is_posted,

              SubjectList.midterm_grade,

              SubjectList.final_grade,

              CourseSchedule.class_name,

              SubjectList.is_posted,

              Course.code,

              Course.title

            FROM 

              subject_lists as SubjectList LEFT JOIN

              course_schedules as CourseSchedule ON CourseSchedule.id = SubjectList.course_schedule_id LEFT JOIN

              courses as Course ON Course.id = CourseSchedule.course_id

            WHERE 

              SubjectList.visible = true $academic_term2 AND

              CourseSchedule.visible = true AND

              Course.visible = true AND

              IFNULL(SubjectList.transaction,'') <> 'M' AND

              SubjectList.student_id = $student_id AND 

              SubjectList.course_schedule_id IS NOT NULL

            GROUP BY

              SubjectList.id

            ORDER BY 

              Course.code ASC

          ");

          if(!empty($subject)){

            foreach ($subject as $k => $v) {

              $midterm = '';

              $final = '';

              if($v['SubjectList']['is_posted']){

                if(!is_null($v['SubjectList']['midterm_grade'])){

                  if(strtoupper($v['SubjectList']['midterm_grade']) != 'DRP' && strtoupper($v['SubjectList']['midterm_grade']) != 'INC'){

                    $midterm = fnumber($v['SubjectList']['midterm_grade'],2);

                  }else{

                    $midterm = $v['SubjectList']['midterm_grade'];

                  }

                }

                if(!is_null($v['SubjectList']['final_grade'])){

                  if(strtoupper($v['SubjectList']['final_grade']) != 'DRP' && strtoupper($v['SubjectList']['final_grade']) != 'INC'){

                    $final = fnumber($v['SubjectList']['final_grade'],2);

                  }else{

                    $final = $v['SubjectList']['final_grade'];

                  }

                }

              }

              $subject[$k]['SubjectList']['midterm'] = $midterm;

              $subject[$k]['SubjectList']['final'] = $final;

            }

          }

          $datas[] = array(
 
            'id'                         => $data['Student']['id'],
 
            'student_registration_id'    => $data['StudentRegistration']['id'],

            'student_no'                 => $data['Student']['student_no'],

            'college_id'                 => $data['Student']['college_id'],

            'full_name'                  => $data[0]['full_name'],

            'subject'                    => $subject,

            'assess_fee'                 => $data['StudentRegistration']['assess_fee'],

            'transaction_date'           => $data['StudentRegistration']['transaction_date'],

            // 'student_id'                 => $data['ScholarshipTagging']['student_id'],

            // 'academic_term_id'           => $data['ScholarshipTagging']['academic_term_id'],

            'isofficiallyenrolled'       => $data['StudentRegistration']['isofficiallyenrolled'],

            'transaction_type_id'        => $data['StudentRegistration']['transaction_type_id']

          );

        }

      }

    } else if ($code == 'department-list') {
     
      $tmp = $this->Department->find('all', array(

        'conditions' => array(

          'Department.visible' => true

        ),

        'order' => array(

          'Department.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Department']['id'],

            'value' => $data['Department']['code'].' - '.$data['Department']['name'],

          );

        }

      }

    }else if ($code == 'student-list-registered') {

     
      $tmp = $this->StudentRegistration->find('all', array(

        'contain' => array(

          'Student' => array(

            'conditions' => array(

              'Student.visible' => true

            )

          )

        ),

        'conditions' => array(

          'StudentRegistration.visible' => true

        ),

        'order' => array(

          'Student.student_no' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Student']['id'],

            'value' => $data['Student']['student_no'].' - '.$data['Student']['last_name'].', '.$data['Student']['first_name'].' '.$data['Student']['middle_name'],

          );

        }

      }

    }else if ($code == 'transaction-list') {

     
      $tmp = $this->TransactionType->find('all', array(

        'conditions' => array(

          'TransactionType.visible' => true

        ),

        'order' => array(

          'TransactionType.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['TransactionType']['id'],

            'value' => $data['TransactionType']['transaction_type'],

          );

        }

      }

    }else if ($code == 'payment-details') {

      $payment_id = $this->request->query['payment_id'];
     
      $tmp = $this->Payment->find('first', array(

        'conditions' => array(

          'Payment.visible' => true,

          'Payment.id' => $payment_id

        ),

        'contain' => array(

          'PaymentDetail' => array(

                'conditions' => array(

                    'PaymentDetail.visible' => true

                ),

                'Account' => array(

                  'conditions' => array(

                    'Account.visible' => true

                  )

                )

            )

        ),

        'order' => array(

          'Payment.id' => 'ASC',

        )

      ));

      foreach ($tmp['PaymentDetail'] as $key => $val) {

          $tmp['PaymentDetail'][$key]['transaction_date'] = fdate($val['transaction_date'], 'm/d/Y');

          if($val['debit'] == null){

            $tmp['PaymentDetail'][$key]['debit'] = floatval(0.00);

          }

      }

      

      $datas = $tmp['PaymentDetail'];

    }else if ($code == 'partial-payment-count') {

      $enrollment_id = 0;

      if(isset($this->request->query['enrollment_id'])){

        $enrollment_id = $this->request->query['enrollment_id'];

      }
     
      $paymentcount = $this->Payment->find('count', array(

        'conditions' => array('enrollment_id' => $enrollment_id )

      ));

      $datas = $paymentcount;



    } else if ($code == 'program-term-list') {
     
      $tmp = $this->ProgramTerm->find('all', array(

        'conditions' => array(

          'ProgramTerm.visible' => true

        ),

        'order' => array(

          'ProgramTerm.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['ProgramTerm']['id'],

            'value' => $data['ProgramTerm']['term'],

          );

        }

      }

    } else if ($code == 'academic-term-list') {

      $conditions = array();

      $conditions['AcademicTerm.visible'] = true;

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['AcademicTerm.id != '] = $id;

      }
     
      $tmp = $this->AcademicTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcademicTerm']['id'],

            'value' => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'].($data['AcademicTerm']['active'] ? '(active semester)' : ''),

          );

        }

      }

    } else if ($code == 'add-course-academic-term-list') {

      $conditions = array();

      $conditions['AcademicTerm.active'] = true;

      $conditions['AcademicTerm.visible'] = true;

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['AcademicTerm.id != '] = $id;

      }
     
      $tmp = $this->AcademicTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcademicTerm']['id'],

            'value' => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester']

          );

        }

      }

    } else if ($code == 'student-subject-list-academic-term-list') {

      $conditions = array();

      $conditions['AcademicTerm.active'] = true;

      $conditions['AcademicTerm.visible'] = true;

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['AcademicTerm.id != '] = $id;

      }
     
      $tmp = $this->AcademicTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcademicTerm']['id'],

            'value' => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester']

          );

        }

      }

    } else if ($code == 'edit-schedule-academic-term-list') {

      $conditions = array();

      $conditions['AcademicTerm.visible'] = true;

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['AcademicTerm.id != '] = $id;

      }
     
      $tmp = $this->AcademicTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'CAST(AcademicTerm.chronological_order AS DECIMAL)' => 'DESC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcademicTerm']['id'],

            'value' => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'].($data['AcademicTerm']['active'] ? '(active semester)' : ''),

          );

        }

      }

    } else if ($code == 'student-academic-term-list') {

      $conditions = array();

      $conditions['AcademicTerm.visible'] = true;

      $conditions['AcademicTerm.active'] = true;

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['AcademicTerm.id != '] = $id;

      }
     
      $tmp = $this->AcademicTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'AcademicTerm.id' => 'ASC',

        ),

        'limit' => 1

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AcademicTerm']['id'],

            'value' => $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'],

          );

        }

      }

    } else if ($code == 'college-department-list') {
      
      $id = $this->request->query['id'];

      $tmp = $this->CollegeDepartment->find('all', array(

        'contain' => array(
        
          'College' => array(

            'conditions' => array(

              'College.visible' => true

            ),

          ),
          
          'Department' => array(

            'conditions' => array(

              'Department.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartment.visible' => true,

          'CollegeDepartment.college_id' => $id

        ),

        'order' => array(

          'CollegeDepartment.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeDepartment']['id'],

            'value' => $data['Department']['code'].'::'.$data['Department']['name'],

          );

        }

      }

    } else if ($code == 'college-department-program-list') {
      
      $id = $this->request->query['id'];

      $tmp = $this->CollegeDepartmentProgram->find('all', array(

        'contain' => array(
        
          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartmentProgram.visible' => true,

          'CollegeDepartmentProgram.college_department_id' => $id

        ),

        'order' => array(

          'CollegeDepartmentProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeDepartmentProgram']['id'],

            'value' => $data['CollegeProgram']['short_name'],

          );

        }

      }

    } else if ($code == 'edit-student-college-department-program-list') {
      
      $id = $this->request->query['id'];

      $tmp = $this->CollegeDepartmentProgram->find('all', array(

        'contain' => array(
        
          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartmentProgram.visible' => true,

          'CollegeDepartmentProgram.college_department_id' => $id

        ),

        'order' => array(

          'CollegeDepartmentProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $curriculum = $this->Curriculum->findById($data['CollegeDepartmentProgram']['curriculum_id']);

          $datas[] = array(

            'id'      => $data['CollegeDepartmentProgram']['id'],

            'value'   => '['.$data['CollegeDepartmentProgram']['id'].']'.$data['CollegeProgram']['code'].'::'.$data['CollegeProgram']['name'].'('.$curriculum['Curriculum']['code'].')',

            'code'    => $data['CollegeProgram']['code'],

            'name'    => $data['CollegeProgram']['name'],

            'curriculum_id' => $data['CollegeDepartmentProgram']['curriculum_id'],

          );

        }

      }

    } else if ($code == 'new-college-department-program-list') {
      
      $id = $this->request->query['id'];

      $tmp = $this->CollegeDepartmentProgram->find('all', array(

        'contain' => array(
        
          'CollegeDepartment' => array(

            'conditions' => array(

              'CollegeDepartment.visible' => true

            ),

          ),
        
          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartmentProgram.visible' => true,

          'CollegeDepartment.college_id' => $id

        ),

        'order' => array(

          'CollegeDepartmentProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $curriculum = $this->Curriculum->findById($data['CollegeDepartmentProgram']['curriculum_id']);

          $datas[] = array(

            'id'      => $data['CollegeDepartmentProgram']['id'],

            'value'   => '['.$data['CollegeDepartmentProgram']['id'].']'.$data['CollegeProgram']['code'].'::'.$data['CollegeProgram']['name'].')',

            'value'   => '['.$data['CollegeDepartmentProgram']['id'].']'.$data['CollegeProgram']['code'].'::'.$data['CollegeProgram']['name'].'('.$curriculum['Curriculum']['code'].')',

            'code'    => $data['CollegeProgram']['code'],

            'name'    => $data['CollegeProgram']['name'],

            'curriculum_id' => $data['CollegeDepartmentProgram']['curriculum_id'],

          );

        }

      }

    } else if ($code == 'edit-student-course-schedule-list') {

      $program = '';

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $program = "AND CollegeBlock.program_id = $id";

      }

      $academic_term = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academic_term = "AND CourseSchedule.academic_term_id = $academic_term_id";

      }

      $tmp = $this->CollegeBlock->query("

        SELECT 

          CollegeBlock.id,

          Course.code,

          Course.title,

          CourseSchedule.class_name,

          CourseSchedule.id,

          CONCAT(Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

        FROM

          college_blocks as CollegeBlock LEFT JOIN

          course_schedules as CourseSchedule ON CourseSchedule.block_id = CollegeBlock.id  LEFT JOIN

          courses as Course ON Course.id = CourseSchedule.course_id LEFT JOIN

          employees as Employee ON Employee.id = CourseSchedule.faculty_id

        WHERE

          CollegeBlock.visible = true $program $academic_term AND 

          CourseSchedule.visible = true AND 

          Course.visible = true AND 

          Employee.visible = true AND 

          CourseSchedule.active = true

        GROUP BY

          CollegeBlock.id

        ORDER BY

          CollegeBlock.id ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CourseSchedule']['id'],

            'value' => $data['Course']['code'].'::'.$data['Course']['title'].'::'.$data['CourseSchedule']['class_name'].'['.$data['CourseSchedule']['id'].']-'.$data[0]['full_name']

          );

        }

      }

    } else if ($code == 'department-program-list') {
      
      $tmp = $this->CollegeDepartmentProgram->find('all', array(

        'contain' => array(
        
          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),
        
          'CollegeDepartment' => array(

            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

            'Department' => array(

              'conditions' => array(

                'Department.visible' => true

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartmentProgram.visible' => true

        ),

        'order' => array(

          'CollegeDepartmentProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeDepartmentProgram']['id'],

            'value' => '['.($k + 1).']'.$data['CollegeDepartment']['College']['code'].'::'.$data['CollegeDepartment']['Department']['short_name'].'::'.$data['CollegeProgram']['name']

          );

        }

      }

    } else if ($code == 'year-term-list') {

      $conditions = array();

      $conditions['YearLevelTerm.visible'] = true;

      if(isset($this->request->query['educational_level'])){

        $educational_level = $this->request->query['educational_level'];

        $conditions['YearLevelTerm.educational_level'] = $educational_level;

      }

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $conditions['YearLevelTerm.id != '] = $id;

      }

      $tmp = $this->YearLevelTerm->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'YearLevelTerm.chronological_order' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['YearLevelTerm']['id'],

            'value' => $data['YearLevelTerm']['description'],

          );

        }

      }

    } else if ($code == 'edit-student-year-term-list') {

      $conditions = array();

      $conditions['Curriculum.visible'] = true;

      if(isset($this->request->query['curriculum_id'])){

        $curriculum_id = $this->request->query['curriculum_id'];

        $conditions['Curriculum.id'] = $curriculum_id;

      }

      $curr = $this->Curriculum->find('first', array(

        'conditions' => $conditions,

      ));

      if(!empty($curr)){

        $tmp = $this->YearLevelTerm->find('all',array(
        
          'conditions' => array(

            'YearLevelTerm.active' => true,

            'YearLevelTerm.visible' => true,

            'YearLevelTerm.educational_level' => $curr['Curriculum']['educational_level']

          ),

          'order' => array(

            'YearLevelTerm.id' => 'ASC'

          ),

        ));
      
      }else{

        $tmp = $this->YearLevelTerm->find('all',array(
        
          'conditions' => array(

            'YearLevelTerm.active' => true,

            'YearLevelTerm.visible' => true

          ),

          'order' => array(

            'YearLevelTerm.id' => 'ASC'

          ),

        ));

      }

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['YearLevelTerm']['id'],

            'value' => $data['YearLevelTerm']['description'],

          );

        }

      }

    } else if ($code == 'curriculum-course-list') {

      $year_term_id = $this->request->query['year_term_id'];

      $curriculum_id = $this->request->query['curriculum_id'];

      $academic_term_id = $this->request->query['academic_term_id'];

      $tmp = $this->CurriculumCourse->query("

        SELECT 

          CurriculumCourse.*,

          Course.id,

          Course.code,

          Course.title,

          CourseSchedule.title,

          CourseSchedule.id

        FROM  

          curriculum_courses as CurriculumCourse LEFT JOIN 

          courses as Course ON Course.id = CurriculumCourse.course_id LEFT JOIN 

          course_schedules as CourseSchedule ON CourseSchedule.course_id = Course.id

        WHERE 

          Course.visible = true AND 

          CurriculumCourse.year_term_id = $year_term_id AND 

          CurriculumCourse.curriculum_id = $curriculum_id AND 

          CourseSchedule.academic_term_id = $academic_term_id

        ORDER BY 

          Course.id ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Course']['id'],

            'value' => $data['CourseSchedule']['title'].' :: '.$data['Course']['code'].' :: '.$data['Course']['title'],

          );

        }

      }

    } else if ($code == 'account-group-list') {

      $tmp = $this->AccountGroup->find('all', array(

        'conditions' => array(

          'AccountGroup.visible' => true,

        ),

        'order' => array(

          'AccountGroup.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AccountGroup']['id'],

            'value' => $data['AccountGroup']['name'],

          );

        }

      }

    } else if ($code == 'account-classification-list') {

      $tmp = $this->AccountClassification->find('all', array(

        'conditions' => array(

          'AccountClassification.visible' => true,

        ),

        'order' => array(

          'AccountClassification.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AccountClassification']['id'],

            'value' => $data['AccountClassification']['name'],

          );

        }

      }

    } else if ($code == 'account-category-list') {

      $tmp = $this->AccountCategory->find('all', array(

        'conditions' => array(

          'AccountCategory.visible' => true,

        ),

        'order' => array(

          'AccountCategory.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AccountCategory']['id'],

            'value' => $data['AccountCategory']['name'],

          );

        }

      }

    } else if ($code == 'account-set-list') {

      $tmp = $this->AccountSet->find('all', array(

        'conditions' => array(

          'AccountSet.visible' => true,

        ),

        'order' => array(

          'AccountSet.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['AccountSet']['id'],

            'value' => $data['AccountSet']['name'],

          );

        }

      }

    } else if ($code == 'account-list') { 

      $tmp = $this->ChartOfAccount->find('all', array(

        'conditions' => array(

          'ChartOfAccount.visible' => true,

        ),

        'order' => array(

          'ChartOfAccount.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['ChartOfAccount']['id'],

            'value' => $data['ChartOfAccount']['name'],

          );

        }

      }

    } else if ($code == 'account-list-billing') { 

      $tmp = $this->Account->find('all', array(

        'conditions' => array(

          'Account.visible' => true,

        ),

        'order' => array(

          'Account.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Account']['id'],

            'value' => $data['Account']['code']. ' - ' .$data['Account']['name'],

          );

        }

      }

    }else if ($code == 'find-account') { 

        $account_id = $this->request->query['account_id'];

      $tmp = $this->Account->find('first', array(

        'conditions' => array(

          'Account.visible' => true,

          'Account.id' => $account_id

        ),

        'order' => array(

          'Account.id' => 'ASC',

        )

      ));

        $datas = $tmp;

    } else if ($code == 'account-item-list') {

      $tmp = $this->AccountFee->find('all', array(

        'contain' => array(

          'ChartOfAccount' => array(

            'conditions' => array(

              'ChartOfAccount.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'AccountFee.visible' => true,

        ),

        'order' => array(

          'AccountFee.account_id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['ChartOfAccount']['id'],

            'value'   => $data['ChartOfAccount']['code'].' :: '.$data['ChartOfAccount']['name'].' :: Php '.$data['AccountFee']['amount'],

            'name'    => $data['ChartOfAccount']['code'].' :: '.$data['ChartOfAccount']['name'],

            'code'    => $data['ChartOfAccount']['code'],

            'amount'  => $data['AccountFee']['amount'],

          );

        }

      }

    } else if ($code == 'course-list') {

      $tmp = $this->Course->find('all', array(

        'conditions' => array(

          'Course.visible' => true,

        ),

        'order' => array(

          'Course.code' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Course']['id'],

            'value'   => $data['Course']['code'].' - '.$data['Course']['title']

          );

        }

      }

    } else if ($code == 'get-prerequisite-list') {

      $curriculum = '';

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $id";

      }

      $year_term = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

        $yearData = $this->YearLevelTerm->findById($year_term_id);

        $order = $yearData['YearLevelTerm']['chronological_order'];

        $year_term = "AND YearLevelTerm.chronological_order < $order";

      }

      $tmp = $this->YearLevelTerm->query("

        SELECT 

          Course.*,

          CurriculumCourse.course_id

        FROM

          courses as Course LEFT JOIN

          curriculum_courses AS CurriculumCourse ON Course.id = CurriculumCourse.course_id LEFT JOIN

          year_level_terms as YearLevelTerm ON YearLevelTerm.id = CurriculumCourse.year_term_id

        WHERE

          Course.visible = true $curriculum $year_term AND

          CurriculumCourse.visible = true AND

          YearLevelTerm.visible = true

        GROUP BY

          Course.id

        ORDER BY

          CAST(YearLevelTerm.chronological_order AS DECIMAL) ASC,

          Course.code ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Course']['id'],

            'value' => $data['Course']['code'].' - '.$data['Course']['title']

          );

        }

      }

    } else if ($code == 'get-corerequisite-list') {

      $curriculum = '';

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $id";

      }

      $year_term = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

        $year_term = "AND CurriculumCourse.year_term_id = $year_term_id";

      }

      $tmp = $this->YearLevelTerm->query("

        SELECT 

          Course.*,

          CurriculumCourse.course_id

        FROM

          courses as Course LEFT JOIN

          curriculum_courses AS CurriculumCourse ON Course.id = CurriculumCourse.course_id

        WHERE

          Course.visible = true $curriculum $year_term AND

          CurriculumCourse.visible = true AND

          CurriculumCourse.active = true
        
        GROUP BY

          Course.id

        ORDER BY

          Course.code ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Course']['id'],

            'value' => $data['Course']['code'].' - '.$data['Course']['title']

          );

        }

      }

    } else if ($code == 'curriculum-course-list') {

      $conditions = array();

      $year_terms = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

        $year_terms = "AND CurriculumCourse.year_term_id = $year_term_id";

      }

      $curriculum = '';

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $id";

      }

      $tmp = $this->CurriculumCourse->query("

        SELECT

          CurriculumCourse.*,

          Course.id,

          Course.code,

          Course.title

        FROM

          curriculum_courses as CurriculumCourse LEFT JOIN

          courses as Course ON Course.id = CurriculumCourse.course_id LEFT JOIN

          year_level_terms as YearLevelTerm ON YearLevelTerm.id = CurriculumCourse.year_term_id

        WHERE

          CurriculumCourse.visible = true $curriculum $year_terms AND

          CurriculumCourse.active = true AND

          CurriculumCourse.visible = true

        GROUP BY

          CurriculumCourse.id

        ORDER BY

          CAST(YearLevelTerm.chronological_order AS DECIMAL) ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['CurriculumCourse']['id'],

            'code'   => $data['Course']['code'],

            'title'  => $data['Course']['title'],

            'value'  => $data['Course']['id'].'::'.$data['Course']['code'].'::'.$data['Course']['title'],

          );

        }

      }

    } else if ($code == 'edit-student-curriculum-course-list') {

      $conditions = array();

      $year_terms = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

        $year_terms = "AND CurriculumCourse.year_term_id = $year_term_id";

      }

      $curriculum = '';

      if(isset($this->request->query['id'])){

        $id = $this->request->query['id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $id";

      }

      $tmp = $this->CurriculumCourse->query("

        SELECT

          CourseSchedule.*,

          Course.id,

          Course.code,

          Course.title

        FROM

          curriculum_courses as CurriculumCourse LEFT JOIN

          courses as Course ON Course.id = CurriculumCourse.course_id LEFT JOIN

          year_level_terms as YearLevelTerm ON YearLevelTerm.id = CurriculumCourse.year_term_id LEFT JOIN

          course_schedules as CourseSchedule ON CourseSchedule.course_id = Course.id

        WHERE

          CurriculumCourse.visible = true $curriculum $year_terms AND

          CurriculumCourse.active = true AND

          CurriculumCourse.visible = true

        GROUP BY

          CurriculumCourse.id

        ORDER BY

          CAST(YearLevelTerm.chronological_order AS DECIMAL) ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'     => $data['CourseSchedule']['id'],

            'code'   => $data['Course']['code'],

            'title'  => $data['Course']['title'],

            'value'  => $data['Course']['id'].'::'.$data['Course']['code'].'::'.$data['Course']['title'],

          );

        }

      }

    } else if ($code == 'fee-list') {

      $tmp = $this->AccountFee->query("

        SELECT

          AccountFee.*,

          ChartOfAccount.*

        FROM

          account_fees as AccountFee LEFT JOIN

          chart_of_accounts as ChartOfAccount ON ChartOfAccount.id = AccountFee.account_id

        WHERE

          AccountFee.visible = true AND

          ChartOfAccount.visible = true

        GROUP BY

          AccountFee.id

        ORDER BY

          ChartOfAccount.code ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['AccountFee']['id'],

            'value'   => $data['ChartOfAccount']['code'].' - '.$data['ChartOfAccount']['name'].'(P'.fnumber($data['AccountFee']['amount'],2).')'

          );

        }

      }

    } else if ($code == 'table-of-fees-list') {

      $tmp = $this->TableOfFee->find('all', array(

        'conditions' => array(

          'TableOfFee.visible' => true,

          'TableOfFee.active' => true,

          'LOWER(TableOfFee.remarks) LIKE' => '%default%',

        ),

        'order' => array(

          'TableOfFee.code' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['TableOfFee']['id'],

            'value'   => $data['TableOfFee']['code'].' :: '.$data['TableOfFee']['description']

          );

        }

      }

    } else if ($code == 'building-list') {

      $tmp = $this->Building->find('all', array(

        'conditions' => array(

          'Building.visible' => true,

        ),

        'order' => array(

          'Building.code' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Building']['id'],

            'value'   => $data['Building']['code'].' :: '.$data['Building']['name']

          );

        }

      }

    } else if ($code == 'room-type-list') {

      $tmp = $this->RoomType->find('all', array(

        'conditions' => array(

          'RoomType.visible' => true,

        ),

        'order' => array(

          'RoomType.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['RoomType']['id'],

            'value'   => $data['RoomType']['room_type']

          );

        }

      } 

    } else if ($code == 'program-list') {

      $tmp = $this->CollegeProgram->find('all', array(

        'conditions' => array(

          'CollegeProgram.visible' => true,

        ),

        'order' => array(

          'CollegeProgram.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['CollegeProgram']['id'],

            'value'   => $data['CollegeProgram']['code'].' :: '.$data['CollegeProgram']['name']

          );

        }

      }

    } else if ($code == 'employee-designation-category-list') {

      $tmp = $this->EmployeeDesignationCategory->find('all', array(

        'conditions' => array(

          'EmployeeDesignationCategory.visible' => true,

        ),

        'order' => array(

          'EmployeeDesignationCategory.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['EmployeeDesignationCategory']['id'],

            'value'   => $data['EmployeeDesignationCategory']['name']

          );

        }

      }

    } else if ($code == 'degree-list') {

      $tmp = $this->Degree->find('all', array(

        'conditions' => array(

          'Degree.visible' => true,

        ),

        'order' => array(

          'Degree.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Degree']['id'],

            'value'   => $data['Degree']['code'].' - '.$data['Degree']['name']

          );

        }

      }

    } else if ($code == 'income-list') {

      $tmp = $this->StudentMonthlyFamilyIncome->find('all', array(

        'conditions' => array(

          'StudentMonthlyFamilyIncome.visible' => true,

        ),

        'order' => array(

          'StudentMonthlyFamilyIncome.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['StudentMonthlyFamilyIncome']['id'],

            'value'   => $data['StudentMonthlyFamilyIncome']['monthly_income']

          );

        }

      }

    } else if ($code == 'province-list') {

      $tmp = $this->Province->find('all', array(

        'conditions' => array(

          'Province.visible' => true,

        ),

        'order' => array(

          'Province.provDesc' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Province']['id'],

            'value'   => $data['Province']['provDesc']

          );

        }

      }

    } else if ($code == 'town-list') {

      $conditions = array();

      $conditions['Municipality.visible'] = true;

      if(isset($this->request->query['province_id'])){

        $province_id = $this->request->query['province_id'];

        $provinceData = $this->Province->findById($province_id);

        $conditions['Municipality.provCode'] = $provinceData['Province']['provCode'];

      }

      $tmp = $this->Municipality->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'Municipality.citymunDesc' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Municipality']['id'],

            'value'   => $data['Municipality']['citymunDesc']

          );

        }

      }

    } else if ($code == 'barangay-list') {

      $conditions = array();

      $conditions['Barangay.visible'] = true;

      if(isset($this->request->query['town_id'])){

        $town_id = $this->request->query['town_id'];

        $townData = $this->Municipality->findById($town_id);

        $conditions['Barangay.citymunCode'] = $townData['Municipality']['citymunCode'];

      }

      $tmp = $this->Barangay->find('all', array(

        'conditions' => $conditions,

        'order' => array(

          'Barangay.brgyDesc' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Barangay']['id'],

            'value'   => $data['Barangay']['brgyDesc']

          );

        }

      }

    } else if ($code == 'zip-list') {

      $conditions = array();

      $conditions['ZipCode.visible'] = true;

      if(isset($this->request->query['town_id'])){

        $town_id = $this->request->query['town_id'];

        $townData = $this->Municipality->findById($town_id);
        
        $conditions['LOWER(ZipCode.citymunDesc)'] = strtolower($townData['Municipality']['citymunDesc']);

      }

      $tmp = $this->ZipCode->find('first', array(

        'conditions' => $conditions,

      ));

      if(!empty($tmp)){

        $datas = $tmp['ZipCode']['zip_code'];

      }

    } else if ($code == 'student-department-list') {

      $tmp = $this->AccountFee->query("

        SELECT

          CollegeDepartmentProgram.id,

          Department.code,

          CollegeProgram.name

        FROM

          college_departments as CollegeDepartment LEFT JOIN

          college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.college_department_id = CollegeDepartment.id LEFT JOIN

          departments as Department ON Department.id = CollegeDepartment.department_id LEFT JOIN

          college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id

        WHERE

          CollegeDepartment.active = true AND

          CollegeDepartment.visible = true AND

          CollegeDepartmentProgram.visible = true AND

          Department.visible = true AND

          CollegeProgram.visible = true

        GROUP BY

          CollegeProgram.id

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['CollegeDepartmentProgram']['id'],

            'value'   => $data['Department']['code'].'::'.$data['CollegeProgram']['name']

          );

        }

      }

    } else if ($code == 'student-program-list') {

      $tmp = $this->AccountFee->query("

        SELECT

          CollegeProgram.id,

          CollegeProgram.code,

          CollegeProgram.name

        FROM

          college_department_programs as CollegeDepartmentProgram LEFT JOIN

          college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

          college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id

        WHERE

          CollegeDepartmentProgram.visible = true AND

          CollegeDepartment.visible = true AND

          CollegeProgram.visible = true

        GROUP BY

          CollegeDepartmentProgram.id

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['CollegeProgram']['id'],

            'value'   => $data['CollegeProgram']['code'].'::'.$data['CollegeProgram']['name']

          );

        }

      }

    } else if ($code == 'student-curriculum-list') {

      $tmp = $this->AccountFee->query("

        SELECT

          Curriculum.id,

          CollegeProgram.code,

          Curriculum.description,

          Curriculum.code

        FROM

          college_department_programs as CollegeDepartmentProgram LEFT JOIN

          college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

          college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id LEFT JOIN

          curriculums as Curriculum ON Curriculum.id = CollegeDepartmentProgram.curriculum_id

        WHERE

          CollegeDepartmentProgram.active = true AND

          CollegeDepartmentProgram.visible = true AND

          CollegeDepartment.visible = true AND

          CollegeProgram.visible = true AND

          Curriculum.visible = true

        GROUP BY

          Curriculum.id

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'      => $data['Curriculum']['id'],

            'value'   => $data['CollegeProgram']['code'].'::'.$data['Curriculum']['description'].'('.$data['Curriculum']['code'].')'

          );

        }

      }

    } else if ($code == 'search-employees') {

      $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

      $conditions = array();

      $conditions['search'] = '';

      // search conditions

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      // Setting up paging parameters

      $this->paginate = array('Employee'=>array(

        'limit'      => 25,

        'page'       => $page,

        'extra'      => array('conditions'=>$conditions)

      ));

      $tmpData = $this->paginate('Employee');

      $datas = array();

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $value) {

          $datas[] = array(

            'id'   => $value['Employee']['id'],

            'code' =>  $value['Employee']['code'],

            'name' =>  $value['Employee']['full_name']

          );

        }

      }

      $datas = array(

        'result'     => $datas,

        'paginator'  => $this->request->params['paging']['Employee']

      );

    } else if ($code == 'search-student') {

      $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

      $conditions = array();

      $conditions['search'] = '';

      // search conditions

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      // Setting up paging parameters

      $this->paginate = array('Student'=>array(

        'limit'      => 25,

        'page'       => $page,

        'extra'      => array('conditions'=>$conditions)

      ));

      $tmpData = $this->paginate('Student');

      $datas = array();

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $value) {

          $datas[] = array(

            'id'   => $value['Student']['id'],

            'code' =>  $value['Student']['student_no'],

            'name' =>  $value['Student']['full_name'],

            'email' => $value['Student']['email'],

            'college' => $value['Student']['c_name'],

            'program' => $value['Student']['program_name'],

            'year_level'   => $value['Student']['year_level'],

            'date_of_birth' =>  $value['Student']['date_of_birth'],

            'curriculum_id' =>  $value['Student']['curriculum_id']

          );

        }

      }

      $datas = array(

        'result'     => $datas,

        'paginator'  => $this->request->params['paging']['Student']

      );

    } else if ($code == 'close-student-curriculum-course-list') {

      $set = $this->Global->EnrollmentSettings('class_schedule_by_campus');

      $conditions = array();

      $curriculum = '';

      if(isset($this->request->query['curriculum_id'])){

        $curriculum_id = $this->request->query['curriculum_id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $curriculum_id";

      }

      $academic_term = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $academic_term = "AND CourseSchedule.academic_term_id = $academic_term_id";

      }

      $student = '';

      $campus = '';

      $college = '';

      $year_level = '';

      $studentData = array();

      $check = false;

      if(!is_null($this->Session->read('Auth.User.studentId'))){

        $student_id = $this->Session->read('Auth.User.studentId');

        $studentData = $this->Student->find('first', array(

          'contain' => array(
          
            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

          
            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        $campus_id = $studentData['College']['campus_id'];

        if(!is_null($campus_id)){

          $campus = "AND College.campus_id = $campus_id";

        }

        $college_id = $studentData['College']['id'];

        if(!is_null($college_id)){
            
          $college = "AND CollegeDepartment.college_id = $college_id";

        }

        if(!empty($studentData)){

          if($studentData['Degree']['close']){

            $check = true;

          }

          $stud_yl = $studentData['Student']['year_level'];

          $year_level_term = $this->YearLevelTerm->find('first',array(

            'conditions' => array(

              'YearLevelTerm.year_level' => $stud_yl,

              'YearLevelTerm.semester' => $academicData['AcademicTerm']['semester']

            ),

          ));

          if(!empty($year_level_term)){

            $year_level_term_id = $year_level_term['YearLevelTerm']['id'];

            $year_level = "AND CurriculumCourse.year_term_id = $year_level_term_id";

          }

        }

      }

      $tmp = $this->YearLevelTerm->query("

        SELECT

          YearLevelTerm.id,

          YearLevelTerm.description

        FROM

          curriculum_courses as CurriculumCourse LEFT JOIN

          year_level_terms as YearLevelTerm ON YearLevelTerm.id = CurriculumCourse.year_term_id

        WHERE

          CurriculumCourse.visible = true AND

          YearLevelTerm.visible = true $curriculum

        GROUP BY

          CurriculumCourse.year_term_id

      ");
      
      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $year_term_id = $data['YearLevelTerm']['id'];
          
          $subjects = $this->CurriculumCourse->query("SELECT * FROM (

            SELECT 

              CurriculumCourse.*,

              CONCAT(Course.code,'::',Course.title) as title

            FROM

              curriculum_courses as CurriculumCourse LEFT JOIN

              courses as Course ON Course.id = CurriculumCourse.course_id LEFT JOIN

              (

                SELECT

                  CourseSchedule.course_id,

                  count(*) as total

                FROM

                  course_schedules AS CourseSchedule

                WHERE

                  CourseSchedule.visible = true

              ) as CourseSchedule ON CourseSchedule.course_id = CurriculumCourse.id LEFT JOIN

              (

                SELECT

                  CourseSchedule.course_id,

                  count(*) as total

                FROM

                  course_schedules AS CourseSchedule LEFT JOIN

                  subject_lists as SubjectList ON SubjectList.course_schedule_id = CourseSchedule.id

                WHERE

                  CourseSchedule.visible = true AND

                  SubjectList.visible = true AND

                  SubjectList.remarks = 'PASSED'

              ) as SubjectList ON SubjectList.course_id = CurriculumCourse.id

            WHERE 

              CurriculumCourse.visible  = true AND

              Course.visible = true AND

              Course.visible = true AND

              CurriculumCourse.year_term_id = $year_term_id $curriculum 

              -- AND

              -- IFNULL(CourseSchedule.total,0) > 0 AND

              -- IFNULL(SubjectList.total,0) <= 0
 
          ) as CurriculumCourse ");

          if(!empty($subjects)){

            foreach ($subjects as $key => $value) {

              $course_id = $value['CurriculumCourse']['course_id'];

              if(!$check){

                $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                  SELECT 

                    CourseSchedule.id,

                    IFNULL(CourseSchedule.class_name,'-') AS class_name,

                    CurriculumCourse.course_id,

                    CourseSchedule.max_size

                  FROM

                    course_schedules as CourseSchedule LEFT JOIN

                    curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id

                  WHERE 

                    CourseSchedule.visible = true AND

                    CurriculumCourse.visible = true AND

                    CourseSchedule.is_active = true AND

                    CurriculumCourse.active = true AND

                    CourseSchedule.active = true $academic_term $curriculum AND

                    CourseSchedule.course_id = $course_id

                  ORDER BY

                    CourseSchedule.course_id

                ) AS CourseSchedule "));

                if(!empty($schedule)){

                  foreach ($schedule as $s => $scheds) {

                    $course_schedule_id = $scheds['id'];

                    $course_id = $scheds['course_id'];

                    $sched = '';

                    $checkSchedule = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        class_schedules as ClassSchedule

                      WHERE 

                        ClassSchedule.visible = true AND

                        ClassSchedule.active = true AND

                        ClassSchedule.course_schedule_id = $course_schedule_id

                    ");

                    $count = $checkSchedule[0][0]['total'];

                    if($count > 0){

                      $classname = $scheds['class_name'];

                      $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                    }

                    $checkCurriculum = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        curriculum_courses as CurriculumCourse

                      WHERE 

                        CurriculumCourse.visible = true $curriculum AND

                        CurriculumCourse.course_id = $course_id

                    ");

                    $countCurriculum = $checkCurriculum[0][0]['total'];

                    if($countCurriculum > 0){

                      $numofenrolledstudents = 0;

                      $countPreSubjects = $this->PreregistrationSubject->query("

                        SELECT 

                          count(*) as total

                        FROM

                          preregistration_subjects as PreregistrationSubject

                        WHERE 

                          PreregistrationSubject.visible = true AND

                          PreregistrationSubject.course_schedule_id = $course_schedule_id

                      ");

                      $countSubjectList = $this->SubjectList->query("

                        SELECT 

                          count(*) as total

                        FROM

                          subject_lists as SubjectList

                        WHERE 

                          SubjectList.visible = true AND

                          SubjectList.course_schedule_id = $course_schedule_id

                      ");

                      $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                      $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                      $classSchedules = $this->ClassSchedule->query("

                        SELECT 

                          ClassSchedule.id,

                          IFNULL(Room.name,'') as room_name,

                          ClassSchedule.start_time,

                          ClassSchedule.end_time,

                          ClassSchedule.day,

                          Employee.full_name,

                          CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                          groupings

                      ");

                      if(!empty($classSchedules)){

                        foreach ($classSchedules as $k => $cs) {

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

                          $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                        }

                      }

                    }

                    $schedule[$s]['sched'] = $sched;

                  }

                }

                $subjects[$key]['Schedule'] = !empty($schedule) ? $schedule : array();
              
              }else{

                if($set == 1){

                  $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                    SELECT

                      CourseSchedule.id,

                      IFNULL(CourseSchedule.class_name,'-') AS class_name,

                      CurriculumCourse.course_id,

                      CourseSchedule.max_size

                    FROM

                      course_schedules as CourseSchedule LEFT JOIN

                      curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                      college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                      college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                      college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                      colleges as College ON College.id = CollegeDepartment.college_id

                    WHERE 

                      CourseSchedule.visible = true AND

                      CurriculumCourse.visible = true AND

                      CollegeBlock.visible = true AND

                      CollegeDepartment.visible = true AND

                      CollegeDepartmentProgram.visible = true AND

                      CourseSchedule.is_active = true AND

                      CurriculumCourse.active = true AND

                      CourseSchedule.active = true $academic_term $curriculum $campus AND

                      CourseSchedule.course_id = $course_id

                    ORDER BY

                      CourseSchedule.course_id ASC

                  ) AS CourseSchedule "));

                  if(!empty($schedule)){

                    foreach ($schedule as $s => $scheds) {

                      $course_schedule_id = $scheds['id'];

                      $course_id = $scheds['course_id'];

                      $sched = '';

                      $checkSchedule = $this->ClassSchedule->query("

                        SELECT 

                          count(*) as total

                        FROM

                          class_schedules as ClassSchedule

                        WHERE 

                          ClassSchedule.visible = true AND

                          ClassSchedule.active = true AND

                          ClassSchedule.course_schedule_id = $course_schedule_id

                      ");

                      $count = $checkSchedule[0][0]['total'];

                      if($count > 0){

                        $classname = $scheds['class_name'];

                        $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                      }

                      $checkCurriculum = $this->ClassSchedule->query("

                        SELECT 

                          count(*) as total

                        FROM

                          curriculum_courses as CurriculumCourse

                        WHERE 

                          CurriculumCourse.visible = true $curriculum AND

                          CurriculumCourse.course_id = $course_id

                      ");

                      $countCurriculum = $checkCurriculum[0][0]['total'];

                      if($countCurriculum > 0){

                        $numofenrolledstudents = 0;

                        $countPreSubjects = $this->PreregistrationSubject->query("

                          SELECT 

                            count(*) as total

                          FROM

                            preregistration_subjects as PreregistrationSubject

                          WHERE 

                            PreregistrationSubject.visible = true AND

                            PreregistrationSubject.course_schedule_id = $course_schedule_id

                        ");

                        $countSubjectList = $this->SubjectList->query("

                          SELECT 

                            count(*) as total

                          FROM

                            subject_lists as SubjectList

                          WHERE 

                            SubjectList.visible = true AND

                            SubjectList.course_schedule_id = $course_schedule_id

                        ");

                        $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                        $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                        $classSchedules = $this->ClassSchedule->query("

                          SELECT 

                            ClassSchedule.id,

                            IFNULL(Room.name,'') as room_name,

                            ClassSchedule.start_time,

                            ClassSchedule.end_time,

                            ClassSchedule.day,

                            Employee.full_name,

                            CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                          groupings

                        ");

                        if(!empty($classSchedules)){

                          foreach ($classSchedules as $k => $cs) {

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

                            $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                          }

                        }

                      }

                      $schedule[$s]['sched'] = $sched;

                    }

                  }

                  $subjects[$key]['Schedule'] = !empty($schedule) ? $schedule : array();

                }else{

                  $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                    SELECT 

                      CourseSchedule.id,

                      IFNULL(CourseSchedule.class_name,'-') AS class_name,

                      CurriculumCourse.course_id,

                      CourseSchedule.max_size

                    FROM

                      course_schedules as CourseSchedule LEFT JOIN

                      curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                      college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                      college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                      college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                      colleges as College ON College.id = CollegeDepartment.college_id

                    WHERE 

                      CourseSchedule.visible = true AND

                      CurriculumCourse.visible = true AND

                      CollegeBlock.visible = true AND

                      CollegeDepartment.visible = true AND

                      CollegeDepartmentProgram.visible = true AND

                      CourseSchedule.is_active = true AND

                      CurriculumCourse.active = true AND

                      CourseSchedule.active = true $academic_term $curriculum $college AND

                      CourseSchedule.course_id = $course_id

                    ORDER BY

                      CourseSchedule.course_id ASC

                  ) AS CourseSchedule "));

                  if(!empty($schedule)){

                    foreach ($schedule as $s => $scheds) {

                      $course_schedule_id = $scheds['id'];

                      $course_id = $scheds['course_id'];

                      $sched = '';

                      $checkSchedule = $this->ClassSchedule->query("

                        SELECT 

                          count(*) as total

                        FROM

                          class_schedules as ClassSchedule

                        WHERE 

                          ClassSchedule.visible = true AND

                          ClassSchedule.active = true AND

                          ClassSchedule.course_schedule_id = $course_schedule_id

                      ");

                      $count = $checkSchedule[0][0]['total'];

                      if($count > 0){

                        $classname = $scheds['class_name'];

                        $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                      }

                      $checkCurriculum = $this->ClassSchedule->query("

                        SELECT 

                          count(*) as total

                        FROM

                          curriculum_courses as CurriculumCourse

                        WHERE 

                          CurriculumCourse.visible = true $curriculum AND

                          CurriculumCourse.course_id = $course_id

                      ");

                      $countCurriculum = $checkCurriculum[0][0]['total'];

                      if($countCurriculum > 0){

                        $numofenrolledstudents = 0;

                        $countPreSubjects = $this->PreregistrationSubject->query("

                          SELECT 

                            count(*) as total

                          FROM

                            preregistration_subjects as PreregistrationSubject

                          WHERE 

                            PreregistrationSubject.visible = true AND

                            PreregistrationSubject.course_schedule_id = $course_schedule_id

                        ");

                        $countSubjectList = $this->SubjectList->query("

                          SELECT 

                            count(*) as total

                          FROM

                            subject_lists as SubjectList

                          WHERE 

                            SubjectList.visible = true AND

                            SubjectList.course_schedule_id = $course_schedule_id

                        ");

                        $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                        $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                        $classSchedules = $this->ClassSchedule->query("

                          SELECT 

                            ClassSchedule.id,

                            IFNULL(Room.name,'') as room_name,

                            ClassSchedule.start_time,

                            ClassSchedule.end_time,

                            ClassSchedule.day,

                            Employee.full_name,

                            CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                          groupings

                        ");

                        if(!empty($classSchedules)){

                          foreach ($classSchedules as $k => $cs) {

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

                            $sched .= ' '.dayview($cs['ClassSchedule']['day']).' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                          }

                        }

                      }

                      $schedule[$s]['sched'] = $sched;

                    }

                  }

                  $subjects[$key]['Schedule'] = !empty($schedule) ? $schedule : array();

                }

              }

            }

          }

          $datas[] = array(

            'id'         => $data['YearLevelTerm']['id'],

            'value'      => $data['YearLevelTerm']['description'],

            'subjects'   => !empty($subjects) ? $subjects : array()

          );

        }

      }

    } else if ($code == 'open-student-curriculum-course-list') {

      $set = $this->Global->EnrollmentSettings('class_schedule_by_campus');

      $conditions = array();

      $curriculum = '';

      $curriculum_advising = '';

      $campus = '';

      $college = '';

      if(isset($this->request->query['curriculum_id'])){

        $curriculum_id = $this->request->query['curriculum_id'];

        $curriculum = "AND CurriculumCourse.curriculum_id = $curriculum_id";

        $curriculum_advising = "AND StudentAdvising.curriculum_id = $curriculum_id";

      }

      $academic_term = '';

      $academic_term_advising = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $academic_term_advising = "AND StudentAdvising.academic_term_id = $academic_term_id";

        $academic_term = "AND CourseSchedule.academic_term_id = $academic_term_id";

      }

      $studentData = array();

      $studreg = false;

      $student = '';

      $student_adivising = '';

      $year_level = '';

      $check = false;

      if(!is_null($this->Session->read('Auth.User.studentId'))){

        $student_id = $this->Session->read('Auth.User.studentId');

        $student_adivising = "AND StudentAdvising.student_id = $student_id";

        $studentData = $this->Student->find('first', array(

          'contain' => array(
          
            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

          
            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        if(!empty($studentData)){

          if($studentData['Student']['regular_yes']){

            $studreg = true;

          }

          $campus_id = $studentData['College']['campus_id'];

          if(!is_null($campus_id)){

            $campus = "AND College.campus_id = $campus_id";

          }

          $college_id = $studentData['College']['id'];

          if(!is_null($college_id)){
              
            $college = "AND CollegeDepartment.college_id = $college_id";

          }

          if($studentData['Degree']['close']){

            $check = true;

          }

          $year_level = '';

          $stud_yl = $studentData['Student']['year_level'];

          $year_level_term = $this->YearLevelTerm->find('first',array(

            'conditions' => array(

              'YearLevelTerm.year_level' => $stud_yl,

              'YearLevelTerm.semester' => $academicData['AcademicTerm']['semester']

            ),

          ));

          if(!empty($year_level_term)){

            $year_level_term_id = $year_level_term['YearLevelTerm']['id'];

            $year_level = "AND CurriculumCourse.year_term_id = $year_level_term_id";

          }

        }

      }

      if($studreg){
      
        $tmp = $this->CurriculumCourse->query("

          SELECT

            CurriculumCourse.id,

            Course.name,

            CurriculumCourse.course_id

          FROM

            curriculum_courses as CurriculumCourse LEFT JOIN

            (

              SELECT

                Course.id,

                CONCAT(Course.code,'::',Course.title) as name

              FROM

                courses as Course
              
              WHERE

                Course.visible = true

            ) as Course ON Course.id = CurriculumCourse.course_id

          WHERE

            CurriculumCourse.visible = true $curriculum $year_level

          GROUP BY

            CurriculumCourse.id

        ");

        if(!empty($tmp)){

          foreach ($tmp as $k => $data) {

            $course_id = $data['CurriculumCourse']['course_id'];

            if(!$check){

              $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                SELECT 

                  CourseSchedule.id,

                  IFNULL(CourseSchedule.class_name,'-') AS class_name,

                  CurriculumCourse.course_id,

                  CourseSchedule.max_size

                FROM

                  course_schedules as CourseSchedule LEFT JOIN

                  curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id

                WHERE 

                  CourseSchedule.visible = true AND

                  CurriculumCourse.visible = true AND

                  CourseSchedule.is_active = true AND

                  CurriculumCourse.active = true AND

                  CourseSchedule.active = true $academic_term $curriculum AND

                  CourseSchedule.course_id = $course_id

                ORDER BY

                  CourseSchedule.course_id

              ) AS CourseSchedule "));

              if(!empty($schedule)){

                foreach ($schedule as $key => $scheds) {

                  $course_schedule_id = $scheds['id'];

                  $course_id = $scheds['course_id'];

                  $sched = '';

                  $checkSchedule = $this->ClassSchedule->query("

                    SELECT 

                      count(*) as total

                    FROM

                      class_schedules as ClassSchedule

                    WHERE 

                      ClassSchedule.visible = true AND

                      ClassSchedule.active = true AND

                      ClassSchedule.course_schedule_id = $course_schedule_id

                  ");

                  $count = $checkSchedule[0][0]['total'];

                  if($count > 0){

                    $classname = $scheds['class_name'];

                    $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                  }

                  $checkCurriculum = $this->ClassSchedule->query("

                    SELECT 

                      count(*) as total

                    FROM

                      curriculum_courses as CurriculumCourse

                    WHERE 

                      CurriculumCourse.visible = true $curriculum AND

                      CurriculumCourse.course_id = $course_id

                  ");

                  $countCurriculum = $checkCurriculum[0][0]['total'];

                  if($countCurriculum > 0){

                    $numofenrolledstudents = 0;

                    $countPreSubjects = $this->PreregistrationSubject->query("

                      SELECT 

                        count(*) as total

                      FROM

                        preregistration_subjects as PreregistrationSubject

                      WHERE 

                        PreregistrationSubject.visible = true AND

                        PreregistrationSubject.course_schedule_id = $course_schedule_id

                    ");

                    $countSubjectList = $this->SubjectList->query("

                      SELECT 

                        count(*) as total

                      FROM

                        subject_lists as SubjectList

                      WHERE 

                        SubjectList.visible = true AND

                        SubjectList.course_schedule_id = $course_schedule_id

                    ");

                    $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                    $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                    $classSchedules = $this->ClassSchedule->query("

                      SELECT 

                        ClassSchedule.id,

                        IFNULL(Room.name,'') as room_name,

                        ClassSchedule.start_time,

                        ClassSchedule.end_time,

                        ClassSchedule.day,

                        Employee.full_name,

                        CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                      groupings

                    ");

                    if(!empty($classSchedules)){

                      foreach ($classSchedules as $key => $cs) {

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

                        $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                      }

                    }

                  }

                  $schedule[$key]['sched'] = $sched;

                }

              }
            
            }else{

              if($set == 1){

                $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                  SELECT

                    CourseSchedule.id,

                    IFNULL(CourseSchedule.class_name,'-') AS class_name,

                    CurriculumCourse.course_id,

                    CourseSchedule.max_size

                  FROM

                    course_schedules as CourseSchedule LEFT JOIN

                    curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                    college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                    college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                    college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                    colleges as College ON College.id = CollegeDepartment.college_id

                  WHERE 

                    CourseSchedule.visible = true AND

                    CurriculumCourse.visible = true AND

                    CollegeBlock.visible = true AND

                    CollegeDepartment.visible = true AND

                    CollegeDepartmentProgram.visible = true AND

                    CourseSchedule.is_active = true AND

                    CurriculumCourse.active = true AND

                    CourseSchedule.active = true $academic_term $curriculum $campus AND

                    CourseSchedule.course_id = $course_id

                  ORDER BY

                    CourseSchedule.course_id ASC

                ) AS CourseSchedule "));

                if(!empty($schedule)){

                  foreach ($schedule as $key => $scheds) {

                    $course_schedule_id = $scheds['id'];

                    $course_id = $scheds['course_id'];

                    $sched = '';

                    $checkSchedule = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        class_schedules as ClassSchedule

                      WHERE 

                        ClassSchedule.visible = true AND

                        ClassSchedule.active = true AND

                        ClassSchedule.course_schedule_id = $course_schedule_id

                    ");

                    $count = $checkSchedule[0][0]['total'];

                    if($count > 0){

                      $classname = $scheds['class_name'];

                      $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                    }

                    $checkCurriculum = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        curriculum_courses as CurriculumCourse

                      WHERE 

                        CurriculumCourse.visible = true $curriculum AND

                        CurriculumCourse.course_id = $course_id

                    ");

                    $countCurriculum = $checkCurriculum[0][0]['total'];

                    if($countCurriculum > 0){

                      $numofenrolledstudents = 0;

                      $countPreSubjects = $this->PreregistrationSubject->query("

                        SELECT 

                          count(*) as total

                        FROM

                          preregistration_subjects as PreregistrationSubject

                        WHERE 

                          PreregistrationSubject.visible = true AND

                          PreregistrationSubject.course_schedule_id = $course_schedule_id

                      ");

                      $countSubjectList = $this->SubjectList->query("

                        SELECT 

                          count(*) as total

                        FROM

                          subject_lists as SubjectList

                        WHERE 

                          SubjectList.visible = true AND

                          SubjectList.course_schedule_id = $course_schedule_id

                      ");

                      $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                      $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                      $classSchedules = $this->ClassSchedule->query("

                        SELECT 

                          ClassSchedule.id,

                          IFNULL(Room.name,'') as room_name,

                          ClassSchedule.start_time,

                          ClassSchedule.end_time,

                          ClassSchedule.day,

                          Employee.full_name,

                          CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                        groupings

                      ");

                      if(!empty($classSchedules)){

                        foreach ($classSchedules as $key => $cs) {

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

                          $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                        }

                      }

                    }

                    $schedule[$key]['sched'] = $sched;

                  }

                }

              }else{

                $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                  SELECT 

                    CourseSchedule.id,

                    IFNULL(CourseSchedule.class_name,'-') AS class_name,

                    CurriculumCourse.course_id,

                    CourseSchedule.max_size

                  FROM

                    course_schedules as CourseSchedule LEFT JOIN

                    curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                    college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                    college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                    college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                    colleges as College ON College.id = CollegeDepartment.college_id

                  WHERE 

                    CourseSchedule.visible = true AND

                    CurriculumCourse.visible = true AND

                    CollegeBlock.visible = true AND

                    CollegeDepartment.visible = true AND

                    CollegeDepartmentProgram.visible = true AND

                    CourseSchedule.is_active = true AND

                    CurriculumCourse.active = true AND

                    CourseSchedule.active = true $academic_term $curriculum $college AND

                    CourseSchedule.course_id = $course_id

                  ORDER BY

                    CourseSchedule.course_id ASC

                ) AS CourseSchedule "));

                if(!empty($schedule)){

                  foreach ($schedule as $key => $scheds) {

                    $course_schedule_id = $scheds['id'];

                    $course_id = $scheds['course_id'];

                    $sched = '';

                    $checkSchedule = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        class_schedules as ClassSchedule

                      WHERE 

                        ClassSchedule.visible = true AND

                        ClassSchedule.active = true AND

                        ClassSchedule.course_schedule_id = $course_schedule_id

                    ");

                    $count = $checkSchedule[0][0]['total'];

                    if($count > 0){

                      $classname = $scheds['class_name'];

                      $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                    }

                    $checkCurriculum = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        curriculum_courses as CurriculumCourse

                      WHERE 

                        CurriculumCourse.visible = true $curriculum AND

                        CurriculumCourse.course_id = $course_id

                    ");

                    $countCurriculum = $checkCurriculum[0][0]['total'];

                    if($countCurriculum > 0){

                      $numofenrolledstudents = 0;

                      $countPreSubjects = $this->PreregistrationSubject->query("

                        SELECT 

                          count(*) as total

                        FROM

                          preregistration_subjects as PreregistrationSubject

                        WHERE 

                          PreregistrationSubject.visible = true AND

                          PreregistrationSubject.course_schedule_id = $course_schedule_id

                      ");

                      $countSubjectList = $this->SubjectList->query("

                        SELECT 

                          count(*) as total

                        FROM

                          subject_lists as SubjectList

                        WHERE 

                          SubjectList.visible = true AND

                          SubjectList.course_schedule_id = $course_schedule_id

                      ");

                      $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                      $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                      $classSchedules = $this->ClassSchedule->query("

                        SELECT 

                          ClassSchedule.id,

                          IFNULL(Room.name,'') as room_name,

                          ClassSchedule.start_time,

                          ClassSchedule.end_time,

                          ClassSchedule.day,

                          Employee.full_name,

                          CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                        groupings

                      ");

                      if(!empty($classSchedules)){

                        foreach ($classSchedules as $key => $cs) {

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

                          $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                        }

                      }

                    }

                    $schedule[$key]['sched'] = $sched;

                  }

                }

              }

            }

            $datas[] = array(

              'id'         => $data['CurriculumCourse']['course_id'],

              'course_id'  => $data['CurriculumCourse']['course_id'],

              'name'       => @$data[0]['name'],

              'schedule'   => !empty($schedule) ? $schedule : array()

            );

          }

        }

      }else{

        $tmp = $this->StudentAdvising->query("

          SELECT

            StudentAdvising.id,

            Course.name,

            StudentAdvising.course_id

          FROM

            student_advisings as StudentAdvising LEFT JOIN

            (

              SELECT

                Course.id,

                CONCAT(Course.code,'::',Course.title) as name

              FROM

                courses as Course
              
              WHERE

                Course.visible = true

            ) as Course ON Course.id = StudentAdvising.course_id

          WHERE

            StudentAdvising.visible = true $curriculum_advising $student_adivising $academic_term_advising AND 

            StudentAdvising.active = true

          GROUP BY

            StudentAdvising.id

        ");

        if(!empty($tmp)){

          foreach ($tmp as $k => $data) {

            $course_id = $data['StudentAdvising']['course_id'];

            if(!$check){

              $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                SELECT 

                  CourseSchedule.id,

                  IFNULL(CourseSchedule.class_name,'-') AS class_name,

                  CurriculumCourse.course_id,

                  CourseSchedule.max_size

                FROM

                  course_schedules as CourseSchedule LEFT JOIN

                  curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id

                WHERE 

                  CourseSchedule.visible = true AND

                  CurriculumCourse.visible = true AND

                  CourseSchedule.is_active = true AND

                  CurriculumCourse.active = true AND

                  CourseSchedule.active = true $academic_term $curriculum AND

                  CourseSchedule.course_id = $course_id

                ORDER BY

                  CourseSchedule.course_id

              ) AS CourseSchedule "));

              if(!empty($schedule)){

                foreach ($schedule as $key => $scheds) {

                  $course_schedule_id = $scheds['id'];

                  $course_id = $scheds['course_id'];

                  $sched = '';

                  $checkSchedule = $this->ClassSchedule->query("

                    SELECT 

                      count(*) as total

                    FROM

                      class_schedules as ClassSchedule

                    WHERE 

                      ClassSchedule.visible = true AND

                      ClassSchedule.active = true AND

                      ClassSchedule.course_schedule_id = $course_schedule_id

                  ");

                  $count = $checkSchedule[0][0]['total'];

                  if($count > 0){

                    $classname = $scheds['class_name'];

                    $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                  }

                  $checkCurriculum = $this->ClassSchedule->query("

                    SELECT 

                      count(*) as total

                    FROM

                      curriculum_courses as CurriculumCourse

                    WHERE 

                      CurriculumCourse.visible = true $curriculum AND

                      CurriculumCourse.course_id = $course_id

                  ");

                  $countCurriculum = $checkCurriculum[0][0]['total'];

                  if($countCurriculum > 0){

                    $numofenrolledstudents = 0;

                    $countPreSubjects = $this->PreregistrationSubject->query("

                      SELECT 

                        count(*) as total

                      FROM

                        preregistration_subjects as PreregistrationSubject

                      WHERE 

                        PreregistrationSubject.visible = true AND

                        PreregistrationSubject.course_schedule_id = $course_schedule_id

                    ");

                    $countSubjectList = $this->SubjectList->query("

                      SELECT 

                        count(*) as total

                      FROM

                        subject_lists as SubjectList

                      WHERE 

                        SubjectList.visible = true AND

                        SubjectList.course_schedule_id = $course_schedule_id

                    ");

                    $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                    $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                    $classSchedules = $this->ClassSchedule->query("

                      SELECT 

                        ClassSchedule.id,

                        IFNULL(Room.name,'') as room_name,

                        ClassSchedule.start_time,

                        ClassSchedule.end_time,

                        ClassSchedule.day,

                        Employee.full_name,

                        CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                      groupings

                    ");

                    if(!empty($classSchedules)){

                      foreach ($classSchedules as $key => $cs) {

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

                        $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                      }

                    }

                  }

                  $schedule[$key]['sched'] = $sched;

                }

              }
            
            }else{

              if($set == 1){

                $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                  SELECT

                    CourseSchedule.id,

                    IFNULL(CourseSchedule.class_name,'-') AS class_name,

                    CurriculumCourse.course_id,

                    CourseSchedule.max_size

                  FROM

                    course_schedules as CourseSchedule LEFT JOIN

                    curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                    college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                    college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                    college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                    colleges as College ON College.id = CollegeDepartment.college_id

                  WHERE 

                    CourseSchedule.visible = true AND

                    CurriculumCourse.visible = true AND

                    CollegeBlock.visible = true AND

                    CollegeDepartment.visible = true AND

                    CollegeDepartmentProgram.visible = true AND

                    CourseSchedule.is_active = true AND

                    CurriculumCourse.active = true AND

                    CourseSchedule.active = true $academic_term $curriculum $campus AND

                    CourseSchedule.course_id = $course_id

                  ORDER BY

                    CourseSchedule.course_id ASC

                ) AS CourseSchedule "));

                if(!empty($schedule)){

                  foreach ($schedule as $key => $scheds) {

                    $course_schedule_id = $scheds['id'];

                    $course_id = $scheds['course_id'];

                    $sched = '';

                    $checkSchedule = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        class_schedules as ClassSchedule

                      WHERE 

                        ClassSchedule.visible = true AND

                        ClassSchedule.active = true AND

                        ClassSchedule.course_schedule_id = $course_schedule_id

                    ");

                    $count = $checkSchedule[0][0]['total'];

                    if($count > 0){

                      $classname = $scheds['class_name'];

                      $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                    }

                    $checkCurriculum = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        curriculum_courses as CurriculumCourse

                      WHERE 

                        CurriculumCourse.visible = true $curriculum AND

                        CurriculumCourse.course_id = $course_id

                    ");

                    $countCurriculum = $checkCurriculum[0][0]['total'];

                    if($countCurriculum > 0){

                      $numofenrolledstudents = 0;

                      $countPreSubjects = $this->PreregistrationSubject->query("

                        SELECT 

                          count(*) as total

                        FROM

                          preregistration_subjects as PreregistrationSubject

                        WHERE 

                          PreregistrationSubject.visible = true AND

                          PreregistrationSubject.course_schedule_id = $course_schedule_id

                      ");

                      $countSubjectList = $this->SubjectList->query("

                        SELECT 

                          count(*) as total

                        FROM

                          subject_lists as SubjectList

                        WHERE 

                          SubjectList.visible = true AND

                          SubjectList.course_schedule_id = $course_schedule_id

                      ");

                      $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                      $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                      $classSchedules = $this->ClassSchedule->query("

                        SELECT 

                          ClassSchedule.id,

                          IFNULL(Room.name,'') as room_name,

                          ClassSchedule.start_time,

                          ClassSchedule.end_time,

                          ClassSchedule.day,

                          Employee.full_name,

                          CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                        groupings

                      ");

                      if(!empty($classSchedules)){

                        foreach ($classSchedules as $key => $cs) {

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

                          $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                        }

                      }

                    }

                    $schedule[$key]['sched'] = $sched;

                  }

                }

              }else{

                $schedule = Set::extract('{}.CourseSchedule',$this->CourseSchedule->query("SELECT * FROM (

                  SELECT 

                    CourseSchedule.id,

                    IFNULL(CourseSchedule.class_name,'-') AS class_name,

                    CurriculumCourse.course_id,

                    CourseSchedule.max_size

                  FROM

                    course_schedules as CourseSchedule LEFT JOIN

                    curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = CourseSchedule.course_id LEFT JOIN

                    college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN

                    college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = CollegeBlock.program_id LEFT JOIN

                    college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

                    colleges as College ON College.id = CollegeDepartment.college_id

                  WHERE 

                    CourseSchedule.visible = true AND

                    CurriculumCourse.visible = true AND

                    CollegeBlock.visible = true AND

                    CollegeDepartment.visible = true AND

                    CollegeDepartmentProgram.visible = true AND

                    CourseSchedule.is_active = true AND

                    CurriculumCourse.active = true AND

                    CourseSchedule.active = true $academic_term $curriculum $college AND

                    CourseSchedule.course_id = $course_id

                  ORDER BY

                    CourseSchedule.course_id ASC

                ) AS CourseSchedule "));

                if(!empty($schedule)){

                  foreach ($schedule as $key => $scheds) {

                    $course_schedule_id = $scheds['id'];

                    $course_id = $scheds['course_id'];

                    $sched = '';

                    $checkSchedule = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        class_schedules as ClassSchedule

                      WHERE 

                        ClassSchedule.visible = true AND

                        ClassSchedule.active = true AND

                        ClassSchedule.course_schedule_id = $course_schedule_id

                    ");

                    $count = $checkSchedule[0][0]['total'];

                    if($count > 0){

                      $classname = $scheds['class_name'];

                      $sched = $scheds['class_name'].':: ['.$course_schedule_id.']::';

                    }

                    $checkCurriculum = $this->ClassSchedule->query("

                      SELECT 

                        count(*) as total

                      FROM

                        curriculum_courses as CurriculumCourse

                      WHERE 

                        CurriculumCourse.visible = true $curriculum AND

                        CurriculumCourse.course_id = $course_id

                    ");

                    $countCurriculum = $checkCurriculum[0][0]['total'];

                    if($countCurriculum > 0){

                      $numofenrolledstudents = 0;

                      $countPreSubjects = $this->PreregistrationSubject->query("

                        SELECT 

                          count(*) as total

                        FROM

                          preregistration_subjects as PreregistrationSubject

                        WHERE 

                          PreregistrationSubject.visible = true AND

                          PreregistrationSubject.course_schedule_id = $course_schedule_id

                      ");

                      $countSubjectList = $this->SubjectList->query("

                        SELECT 

                          count(*) as total

                        FROM

                          subject_lists as SubjectList

                        WHERE 

                          SubjectList.visible = true AND

                          SubjectList.course_schedule_id = $course_schedule_id

                      ");

                      $numofenrolledstudents = intval($countPreSubjects[0][0]['total']) + intval($countSubjectList[0][0]['total']);

                      $sched .= '('.$numofenrolledstudents.' of '.$scheds['max_size'].')::';

                      $classSchedules = $this->ClassSchedule->query("

                        SELECT 

                          ClassSchedule.id,

                          IFNULL(Room.name,'') as room_name,

                          ClassSchedule.start_time,

                          ClassSchedule.end_time,

                          ClassSchedule.day,

                          Employee.full_name,

                          CONCAT(ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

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

                        groupings

                      ");

                      if(!empty($classSchedules)){

                        foreach ($classSchedules as $key => $cs) {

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

                          $sched .= ' '.$cs['ClassSchedule']['day'].' '.$d1.'-'.$d2.' '.$cs[0]['room_name'].'::'.$cs['Employee']['full_name']; 

                        }

                      }

                    }

                    $schedule[$key]['sched'] = $sched;

                  }

                }

              }

            }

            $datas[] = array(

              'id'         => $data['StudentAdvising']['course_id'],

              'course_id'  => $data['StudentAdvising']['course_id'],

              'name'       => @$data[0]['name'],

              'schedule'   => !empty($schedule) ? $schedule : array()

            );

          }

        }

      }

    } else if ($code == 'validate-registration') {

      $conditions = array();

      $conditions['StudentRegistration.visible'] = true;

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $conditions['StudentRegistration.student_id'] = $student_id;

      }
      
      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $conditions['StudentRegistration.academic_term_id'] = $academic_term_id;

      }

      $count = $this->StudentRegistration->find('count',array(

        'conditions' => $conditions,

      ));

      $year_term_id = '';

      if(!is_null($this->Session->read('Auth.User.studentId'))){

        $student_id = $this->Session->read('Auth.User.studentId');

        $student_adivising = "AND StudentAdvising.student_id = $student_id";

        $studentData = $this->Student->find('first', array(

          'contain' => array(
          
            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

          
            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        if(!empty($studentData)){

          $stud_yl = $studentData['Student']['year_level'];

          $year_level_term = $this->YearLevelTerm->find('first',array(

            'conditions' => array(

              'YearLevelTerm.year_level' => $stud_yl,

              'YearLevelTerm.semester' => $academicData['AcademicTerm']['semester']

            ),

          ));

          if(!empty($year_level_term)){

            $year_term_id = $year_level_term['YearLevelTerm']['id'];

          }

        }

      }

      if($count > 0){

        $datas = array(

          'ok'       => false,

          'msg'      => 'Already registered! Unable to add another subject.'

        );

      }else{

        $datas = array(

          'ok'       => true,

          'msg'      => 'Subject has been successfully added.',

          'year_term_id' => $year_term_id

        );

      }

    } else if ($code == 'validate-registration-admin') {

      $conditions = array();

      $conditions['StudentRegistration.visible'] = true;

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $conditions['StudentRegistration.student_id'] = $student_id;

      }
      
      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $conditions['StudentRegistration.academic_term_id'] = $academic_term_id;

      }

      $count = $this->StudentRegistration->find('count',array(

        'conditions' => $conditions,

      ));

      $year_term_id = '';

      $student_adivising = "AND StudentAdvising.student_id = $student_id";

      $studentData = $this->Student->find('first', array(

        'contain' => array(
        
          'College' => array(

            'conditions' => array(

              'College.visible' => true

            ),

          ),

        
          'Degree' => array(

            'conditions' => array(

              'Degree.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'Student.visible' => true,

          'Student.id'      => $student_id,

        )

      ));

      if(!empty($studentData)){

        $stud_yl = $studentData['Student']['year_level'];

        $year_level_term = $this->YearLevelTerm->find('first',array(

          'conditions' => array(

            'YearLevelTerm.year_level' => $stud_yl,

            'YearLevelTerm.semester' => $academicData['AcademicTerm']['semester']

          ),

        ));

        if(!empty($year_level_term)){

          $year_term_id = $year_level_term['YearLevelTerm']['id'];

        }

      }

      if($count > 0){

        $datas = array(

          'ok'       => false,

          'msg'      => 'Already registered! Unable to add another subject.'

        );

      }else{

        $datas = array(

          'ok'       => true,

          'msg'      => 'Subject has been successfully added.',

          'year_term_id' => $year_term_id

        );

      }

    } else if ($code == 'validate-prereg-max-unit') {

      $conditions = array();
      
      $academic_term_id = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

      }

      $year_term_id = '';

      $max_units = 0;

      $totalcurrent_units = 0;

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $student_adivising = "AND StudentAdvising.student_id = $student_id";

        $studentData = $this->Student->find('first', array(

          'contain' => array(

            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        $year_term_id = '';

        if(!empty($studentData)){

          $stud_yl = $studentData['Student']['year_level'];

          $year_level_term = $this->YearLevelTerm->find('first',array(

            'conditions' => array(

              'YearLevelTerm.year_level' => $stud_yl,

              'YearLevelTerm.semester' => @$academicData['AcademicTerm']['semester']

            ),

          ));

          if(!empty($year_level_term)){

            $year_term_id = $year_level_term['YearLevelTerm']['id'];

          }

          if($studentData['Degree']['id'] == 1){

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){

              if($year_term_id == ''){
    
                $max_units = $this->Global->EnrollmentSettings('undergrad_max_units');

              }else{

                $yeartermloadempty = $this->CurriculumYearLevelTermLoad->find('first',array(

                  'conditions' => array(

                    'CurriculumYearLevelTermLoad.visible' => true,

                    'CurriculumYearLevelTermLoad.curriculum_id' => $studentData['Student']['curriculum_id'],

                    'CurriculumYearLevelTermLoad.year_term_id' => $year_term_id

                  ),

                ));

                if(!empty($yeartermloadempty)){
    
                  $max_units = $yeartermloadempty['CurriculumYearLevelTermLoad']['max_load'];

                }else{
    
                  $max_units = $this->Global->EnrollmentSettings('undergrad_max_units');

                }

              }

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }else if($studentData['Degree']['id'] == 2){

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){
    
              $max_units = $this->Global->EnrollmentSettings('master_max_units');

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }else if($studentData['Degree']['id'] == 3){

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){
    
              $max_units = $this->Global->EnrollmentSettings('doctorate_max_units');

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }else if($studentData['Degree']['id'] == 7){

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){
    
              $max_units = $this->Global->EnrollmentSettings('master_max_units');

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }else if($studentData['Degree']['id'] == 6){

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){
    
              $max_units = $this->Global->EnrollmentSettings('doctorate_max_units');

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }else{

            if(is_null($studentData['Student']['max_load']) || $studentData['Student']['max_load'] == '' || $studentData['Student']['max_load'] == 0){
    
              $max_units = $this->Global->EnrollmentSettings('medicine_max_units');

            }else{
    
              $max_units = $studentData['Student']['max_load'];

            }

          }

          $subject_check = $this->PreregistrationSubject->query("

            SELECT

              PreregistrationSubject.id,

              IFNULL(SUM(Course.credit_unit),0) as credit_unit

            FROM

              preregistration_subjects as PreregistrationSubject LEFT JOIN

              courses as Course ON Course.id = PreregistrationSubject.course_id

            WHERE 

              PreregistrationSubject.visible = true AND

              Course.visible = true AND

              PreregistrationSubject.academic_term_id = $academic_term_id AND

              PreregistrationSubject.student_id = $student_id

          ");

          if(!empty($subject_check)){

            $totalcurrent_units = $subject_check[0][0]['credit_unit'];

          }else{

            $totalcurrent_units = 0;

          }

        }

      }
      
      $subjectcredit_units = 0;

      if(isset($this->request->query['schedule_id'])){

        $schedule_id = $this->request->query['schedule_id'];

        $csub = $this->CourseSchedule->query("

          SELECT

            CourseSchedule.id,

            IFNULL(Course.credit_unit,0) as credit_unit

          FROM

            course_schedules as CourseSchedule LEFT JOIN

            courses as Course ON Course.id = CourseSchedule.course_id

          WHERE 

            CourseSchedule.visible = true AND

            Course.visible = true AND

            CourseSchedule.id = $schedule_id

        ");

        $subjectcredit_units = $csub[0][0]['credit_unit'];

      }

      $total_max_units = floatval($max_units);

      $total_temp_load_units = floatval($totalcurrent_units) + floatval($subjectcredit_units);

      if ($total_temp_load_units > $total_max_units){

        $datas = array(

          'ok'       => false,

          'msg'      => 'Unable to add subject. Maximum required load(units) has been reach.'

        );

      }else{

        $datas = array(

          'ok'       => true,

          'msg'      => 'Subject has been successfully added.'

        );

      }

    } else if ($code == 'validate-duplicate-course') {

      $conditions = array();
      
      $course_id = '';

      if(isset($this->request->query['course_id'])){

        $course_id = $this->request->query['course_id'];

      }

      $academic_term_id = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

      }

      $year_term_id = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

      }

      $results = array();

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $studentData = $this->Student->find('first', array(

          'contain' => array(

            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        if($studentData['Degree']['id'] == 1){

          $results = $this->PreregistrationSubject->query("

            SELECT

              PreregistrationSubject.id

            FROM

              preregistration_subjects as PreregistrationSubject LEFT JOIN

              course_schedules as CourseSchedule ON CourseSchedule.id = PreregistrationSubject.course_schedule_id

            WHERE 

              PreregistrationSubject.visible = true AND

              CourseSchedule.visible = true AND

              PreregistrationSubject.academic_term_id = $academic_term_id AND

              PreregistrationSubject.student_id = $student_id AND

              PreregistrationSubject.course_id = $course_id AND

              PreregistrationSubject.year_term_id = $year_term_id

          ");

        }else{

          $results = $this->PreregistrationSubject->query("

            SELECT

              PreregistrationSubject.id

            FROM

              preregistration_subjects as PreregistrationSubject LEFT JOIN

              course_schedules as CourseSchedule ON CourseSchedule.id = PreregistrationSubject.course_schedule_id

            WHERE 

              PreregistrationSubject.visible = true AND

              CourseSchedule.visible = true AND

              PreregistrationSubject.academic_term_id = $academic_term_id AND

              PreregistrationSubject.student_id = $student_id AND

              PreregistrationSubject.course_id = $course_id

          ");

        }

      }

      $subjecttaken = $this->PreregistrationSubject->query("

        SELECT

          SubjectList.id,

          SubjectList.isdropped

        FROM

          subject_lists as SubjectList LEFT JOIN

          course_schedules as CourseSchedule ON CourseSchedule.id = SubjectList.course_schedule_id

        WHERE 

          SubjectList.visible = true AND

          CourseSchedule.visible = true AND

          SubjectList.student_id = $student_id AND

          CourseSchedule.course_id = $course_id

      ");

      $returnvalue = '';

      if(empty($results)){

        if(!empty($subjecttaken)){

          if(@$subjecttaken[0]['SubjectList']['isdropped']){

            $returnvalue = 'True;Clear';

          }else{

            if(@$subjecttaken[0]['SubjectList']['remarks'] == "DROPPED" || @$subjecttaken[0]['SubjectList']['remarks'] == "FAILED"  || @$subjecttaken[0]['SubjectList']['remarks'] == "" || is_null(@$subjecttaken[0]['SubjectList']['remarks']) || @$subjecttaken[0]['SubjectList']['remarks'] == "INCOMPLETE"){

              $returnvalue = 'True;Clear';

            }else{

              $returnvalue = "True;Subject already taken last ".$academicData['AcademicTerm']['school_year']." ".$academicData['AcademicTerm']['semester'].".";

            }

          }

        }else{

          $returnvalue = 'True;Clear';

        }

      }else{

        $returnvalue = 'False;The subject you are about to add is already in your subject list.';

      }


      $datas = array(

        'ok'       => true,

        'value'    => $returnvalue

      );

    } else if ($code == 'validate-schedule') {

      $conditions = array();
      
      $course_schedule_id = '';

      if(isset($this->request->query['course_schedule_id'])){

        $course_schedule_id = $this->request->query['course_schedule_id'];

      }

      $academic_term_id = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

      }

      $year_term_id = '';

      if(isset($this->request->query['year_term_id'])){

        $year_term_id = $this->request->query['year_term_id'];

      }

      $row = array();

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $studentData = $this->Student->find('first', array(

          'contain' => array(

            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

        $rows = $this->PreregistrationSubject->query("

          SELECT

            PreregistrationSubject.id,

            ClassSchedule.day,

            ClassSchedule.start_time,

            ClassSchedule.end_time,

            ClassSchedule.course_schedule_id

          FROM

            preregistration_subjects as PreregistrationSubject LEFT JOIN

            class_schedules as ClassSchedule ON ClassSchedule.id = PreregistrationSubject.course_schedule_id

          WHERE 

            PreregistrationSubject.visible = true AND

            ClassSchedule.visible = true AND

            ClassSchedule.active = true AND

            PreregistrationSubject.student_id = $student_id AND

            PreregistrationSubject.academic_term_id = $academic_term_id AND

            PreregistrationSubject.year_term_id = $year_term_id

        ");

      }

      $rowscurrentcourse = $this->PreregistrationSubject->query("

        SELECT

          ClassSchedule.id,

          ClassSchedule.day,

          ClassSchedule.start_time,

          ClassSchedule.end_time,

          ClassSchedule.course_schedule_id

        FROM

          class_schedules as ClassSchedule

        WHERE 

          ClassSchedule.visible = true AND

          ClassSchedule.active = true AND

          ClassSchedule.course_schedule_id = $course_schedule_id

      ");

      $results = 'True';

      $csid = '';

      if(!empty($rowscurrentcourse)){

        foreach ($rowscurrentcourse as $key => $value) {

          if(!empty($rows)){

            foreach ($rows as $keys => $values) {

              $rstarttime = intval($value['ClassSchedule']['start_time']);

              $rendtime = intval($value['ClassSchedule']['end_time']);
            
              $r2starttime = intval($values['ClassSchedule']['start_time']);

              $r2endtime = intval($values['ClassSchedule']['end_time']);

              if($value['ClassSchedule']['day'] == $values['ClassSchedule']['day'] && $value['ClassSchedule']['start_time'] == $values['ClassSchedule']['start_time']){

                $results = 'False';

                $csid = $values['ClassSchedule']['course_schedule_id'];

              }

              if ($value['ClassSchedule']['day'] == $values['ClassSchedule']['day']){

                if(($rstarttime > $r2starttime) && ($rstarttime < $r2endtime)){

                  $results = 'False';

                  $csid = $values['ClassSchedule']['course_schedule_id'];

                }

                if(($rendtime > $r2starttime) && ($rendtime < $r2endtime)){

                  $results = 'False';

                  $csid = $values['ClassSchedule']['course_schedule_id'];

                }

              }

            }

          }

        }

      }

      if($csid == ''){

        $results = $results.';None';

      }else{

        $sched = "";

        $rowscurrentcourse = $this->PreregistrationSubject->query("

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

            ClassSchedule.course_schedule_id = $csid

        ");

        if(!empty($rowscurrentcourse)){

          foreach ($rowscurrentcourse as $key => $classsched) {

            $cs = $this->CourseSchedule->findById($csid);

            $sub = $this->Course->findById($cs['CourseSchedule']['course_id']);

            $ccode = $sub['Course']['code'];

            $ctitle = $sub['Course']['title'];

            $timestring1 = $classsched['ClassSchedule']['start_time'];

            $count1 = strlen($timestring1);

            if($count1 == 3){

              $hour1 = '0'.substr($timestring1,0,1);

              $minute1 = substr($timestring1,1,3);

            }else{

              $hour1 = substr($timestring1,0,2);

              $minute1 = substr($timestring1,2,4);

            }

            $timestring2 = $classsched['ClassSchedule']['end_time'];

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

            $sched .= ' '.dayview($classsched['ClassSchedule']['day']).' '.$d1.'-'.$d2.' '.$classsched[0]['room_name'].'::'.$classsched['Employee']['full_name']; 

            $results .= ';'.$sched;

          }

        }

      }

      $datas = array(

        'ok'       => true,

        'result'    => $results

      );

    } else if ($code == 'validate-course-size') {

      $conditions = array();
      
      $course_schedule_id = '';

      if(isset($this->request->query['course_schedule_id'])){

        $course_schedule_id = $this->request->query['course_schedule_id'];

      }

      $result = false;

      $maxsize = 0;

      $numofenrolledstudents = 0;

      $countprereg = $this->PreregistrationSubject->find('count',array(

        'conditions' => array(

          'PreregistrationSubject.visible' => true,

          'PreregistrationSubject.course_schedule_id' => $course_schedule_id

        ),

      ));

      $countsubject = $this->SubjectList->find('count',array(

        'conditions' => array(

          'SubjectList.visible' => true,

          'SubjectList.course_schedule_id' => $course_schedule_id

        ),

      ));
    
      $numofenrolledstudents = $countprereg + $countsubject;

      $coursesched = $this->CourseSchedule->findById($course_schedule_id);

      if (is_null($coursesched['CourseSchedule']['max_size'])){

        $maxsize = $this->Global->EnrollmentSettings('default_max_size');

      } else {

        $maxsize = $coursesched['CourseSchedule']['max_size'];

      }
      
      if ($numofenrolledstudents >= $maxsize){

        $result = True;

      }

      if($result){

        $datas = array(

          'ok'       => false,

          'result'    => $result

        );

      }else{

        $datas = array(

          'ok'       => true,

          'result'    => $result

        );

      }

    } else if ($code == 'validate-delete-subject') {
      
      $conditions = array();

      $academic_term_id = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

      }

      $student_id = '';

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $studentData = $this->Student->find('first', array(

          'contain' => array(

            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

      }

      $result = true;

      $checkifenrolled = $this->StudentRegistration->find('count',array(

        'conditions' => array(

          'StudentRegistration.student_id' => $student_id,

          'StudentRegistration.academic_term_id' => $academic_term_id

        ),

      ));

      if($checkifenrolled > 0){

        $result = false;

      }

      if($result){

        $datas = array(

          'ok'     => true,

          'result' => $result

        );
      
      }else{

        $datas = array(

          'ok'      => false,

          'result' => $result,

          'msg'    => 'Already registered! Unable to remove subject.'

        );

      }

    } else if ($code == 'get-total-list') {

      $conditions = array();

      $student = '';

      $conditions['PreregistrationSubject.visible'] = true;

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $conditions['PreregistrationSubject.student_id'] = $student_id;

        $student = "AND PreregistrationSubject.student_id = $student_id";

      }
      
      $academic_term = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $conditions['PreregistrationSubject.academic_term_id'] = $academic_term_id;

        $student = "AND PreregistrationSubject.academic_term_id = $academic_term_id";

      }

      if(isset($this->request->query['student_id']) && isset($this->request->query['academic_term_id'])){

        $student_id = $this->request->query['student_id'];

        $conditions['PreregistrationSubject.student_id'] = $student_id;


        $academic_term_id = $this->request->query['academic_term_id'];

        $academicData = $this->AcademicTerm->findById($academic_term_id);

        $conditions['PreregistrationSubject.academic_term_id'] = $academic_term_id;

        $student = "AND PreregistrationSubject.student_id = $student_id AND PreregistrationSubject.academic_term_id = $academic_term_id";

      }

      $ffsemcount = $this->PreregistrationSubject->find('count',array(

        'conditions' => $conditions,

      ));

      $total = $this->PreregistrationSubject->query("

        SELECT 

          IFNULL(SUM(Course.credit_unit),0) as cunits_total,

          IFNULL(SUM(Course.lecture_unit),0) as lecunits_total,

          IFNULL(SUM(Course.laboratory_unit),0) as labunits_total

        FROM

          preregistration_subjects as PreregistrationSubject LEFT JOIN

          courses as Course ON Course.id = PreregistrationSubject.course_id

        WHERE

          PreregistrationSubject.visible = true $student $academic_term AND

          Course.visible = true 

      ");

      $datas = array(

        'ok'              => true,

        'ffsemcount'      => $ffsemcount,

        'cunits_total'    => $total[0][0]['cunits_total'],

        'lecunits_total'  => $total[0][0]['lecunits_total'],

        'labunits_total'  => $total[0][0]['labunits_total']

      );

    } else if ($code == 'provider-list') {
     
      $tmp = $this->Provider->find('all', array(

        'conditions' => array(

          'Provider.visible' => true

        ),

        'order' => array(

          'Provider.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Provider']['id'],

            'value' => $data['Provider']['name'],

          );

        }

      }

    } else if ($code == 'category-list') {
     
      $tmp = $this->Category->find('all', array(

        'conditions' => array(

          'Category.visible' => true

        ),

        'order' => array(

          'Category.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Category']['id'],

            'value' => $data['Category']['name'],

          );

        }

      }

    } else if ($code == 'second-college-department-list') {

      $tmp = $this->CollegeDepartment->find('all', array(

        'contain' => array(
        
          'College' => array(

            'conditions' => array(

              'College.visible' => true

            ),

          ),
          
          'Department' => array(

            'conditions' => array(

              'Department.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CollegeDepartment.visible' => true

        ),

        'order' => array(

          'CollegeDepartment.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeDepartment']['id'],

            'value' => $data['College']['name'].'::'.$data['Department']['name'],

          );

        }

      }

    } else if ($code == 'curriculum-list') {

      $tmp = $this->Curriculum->find('all', array(

        'conditions' => array(

          'Curriculum.visible' => true

        ),

        'order' => array(

          'Curriculum.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Curriculum']['id'],

            'value' => $data['Curriculum']['description'].'('.$data['Curriculum']['code'].')',

          );

        }

      }

    } else if ($code == 'student-assessment-list') {

      $conditions = array();

      $fees = '';

      $conditions['TableOfFee.visible'] = true;

      if(isset($this->request->query['feesID'])){

        $feesID = $this->request->query['feesID'];

        $conditions['TableOfFee.id'] = $feesID;

      }

      $academic_term_id = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

      }

      if(isset($this->request->query['yeartermID'])){

        $yeartermID = $this->request->query['yeartermID'] !== '' ? $this->request->query['yeartermID'] : 1;

      }

      $student_id = '';

      $studentData = array();

      if(isset($this->request->query['student_id'])){

        $student_id = $this->request->query['student_id'];

        $studentData = $this->Student->find('first', array(

          'contain' => array(
          
            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

          
            'Degree' => array(

              'conditions' => array(

                'Degree.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'Student.visible' => true,

            'Student.id'      => $student_id,

          )

        ));

      }

      $curcourse = $this->PreregistrationSubject->query("
        
        SELECT

          IFNULL(SUM(Course.credit_unit),0) as cunits_total

        FROM

          preregistration_subjects as PreregistrationSubject LEFT JOIN

          courses as Course ON Course.id = PreregistrationSubject.course_id

        WHERE 

          PreregistrationSubject.visible = true AND

          Course.visible = true AND

          PreregistrationSubject.student_id = $student_id AND

          PreregistrationSubject.academic_term_id = $academic_term_id

      ");
      
      $cunits_total = $curcourse[0][0]['cunits_total'];

      $tmp = $this->TableOfFee->find('first', array(

        'contain' => array(

          'TableOfFeeItem' => array(

            'ChartOfAccount' => array(

              'conditions' => array(

                'ChartOfAccount.visible' => true

              ),

            ),

            'conditions' => array(

              'TableOfFeeItem.visible' => true

            ),

          ),

        ),

        'conditions' => $conditions,

        'order' => array(

          'TableOfFee.id' => 'ASC',

        )

      ));

      $holder = array();

      $total = 0;

      if(!empty($tmp)){

        if(!empty($tmp['TableOfFeeItem'])){

          foreach ($tmp['TableOfFeeItem'] as $key => $value) {
            
            $default_tuition = 0;

            $account_id = $value['account_id'];

            $searchSetting = $this->OrsSetting->query("

              SELECT

                count(*) as total 

              FROM

                ors_settings as OrsSetting

              WHERE

                OrsSetting.visible = true AND

                OrsSetting.active = true AND

                OrsSetting.value = $account_id AND

                OrsSetting.code LIKE '%default_tuition%'

            ");
            
            if($searchSetting[0][0]['total'] <= 0){

              $default_tuition = $value['account_id'];

            }

            if($value['account_id'] == $default_tuition){

              $value['amount'] = floatval($value['amount']) * floatval($cunits_total);

            }

            $total += $value['amount'];

            $holder[] = array(

              'code'                   => $value['ChartOfAccount']['code'].'::'.$value['ChartOfAccount']['name'],

              'table_of_fee_id'        => $tmp['TableOfFee']['id'],

              'table_of_fee_item_id'   => $value['id'],

              'account_fees_id'        => $value['account_id'],

              'fee_amount'             => $value['amount'],

              'student_id'             => $student_id,

              'transaction_type_id'    => 1,

              'enrollment_transaction' => 'E',

              'term_id'                => $academic_term_id,

              'year_term_id'           => $yeartermID

            );
          
          }

        }

      }

      $row2 = array();

      if(!empty($studentData)){

        if($studentData['Degree']['id'] == 1){

          $row2 = $this->PreregistrationSubject->query("

            SELECT 

              PreregistrationSubject.id,

              PreregistrationSubject.course_id

            FROM

              preregistration_subjects as PreregistrationSubject LEFT JOIN

              courses as Course ON PreregistrationSubject.course_id = Course.id

            WHERE

              PreregistrationSubject.visible = true AND

              Course.visible = true AND

              PreregistrationSubject.year_term_id = $yeartermID AND

              PreregistrationSubject.student_id = $student_id AND

              PreregistrationSubject.academic_term_id = $academic_term_id

          ");
        
        }else{

          $row2 = $this->PreregistrationSubject->query("

            SELECT 

              PreregistrationSubject.id,

              PreregistrationSubject.course_id

            FROM

              preregistration_subjects as PreregistrationSubject LEFT JOIN

              courses as Course ON PreregistrationSubject.course_id = Course.id

            WHERE

              PreregistrationSubject.visible = true AND

              Course.visible = true AND

              PreregistrationSubject.student_id = $student_id AND

              PreregistrationSubject.academic_term_id = $academic_term_id

          ");

        }

      }

      if(!empty($row2)){

        foreach ($row2 as $key => $value) {

          $coursecheck = $this->CurriculumCourse->find('first',array(

            'conditions' => array(
                
              'CurriculumCourse.visible' => true,

              'CurriculumCourse.active' => true,

              'CurriculumCourse.course_id' => $value['PreregistrationSubject']['course_id']

            ),

          ));
          
          if(!empty($coursecheck)){

            $checkifempty = $this->CourseSpecialFee->find('all',array(

              'conditions' => array(

                'CourseSpecialFee.active' => true,

                'CourseSpecialFee.course_id' => $coursecheck['CurriculumCourse']['course_id']

              ),

            ));
            
            if(!empty($checkifempty)){

              foreach ($checkifempty as $key => $valuex) {
                
                $chart = $this->AccountFee->find('first',array(

                  'contain' => array(

                    'ChartOfAccount' => array(

                      'conditions' => array(

                        'ChartOfAccount.visible' => true,

                      ),

                    ),

                  ),

                  'conditions' => array(

                    'AccountFee.id' => $valuex['CourseSpecialFee']['account_fees_id'],

                    'AccountFee.visible' => true,

                    'AccountFee.visible' => true,

                  ),

                ));

                $total += $valuex['CourseSpecialFee']['course_fee'];

                $holder[] = array(

                  'code'                   => $chart['ChartOfAccount']['code'].'::'.$chart['ChartOfAccount']['name'],

                  'table_of_fee_id'        => $tmp['TableOfFee']['id'],

                  'table_of_fee_item_id'   => $valuex['CourseSpecialFee']['id'],

                  'account_fees_id'        => $valuex['CourseSpecialFee']['account_fees_id'],

                  'fee_amount'             => $valuex['CourseSpecialFee']['course_fee'],

                  'student_id'             => $student_id,

                  'transaction_type_id'    => 1,

                  'enrollment_transaction' => 'E',

                  'term_id'                => $academic_term_id,

                  'year_term_id'           => $yeartermID

                );

              }

            }

          }

        }
        
      }

      $datas = array(

        'id'             => @$tmp['TableOfFee']['id'],

        'TableOfFeeItem' => $holder,

        'total'          => $total,

      );

    } else if ($code == '_get_curr_courses') {
      
      $curriculum = '';

      if(isset($this->request->query['curriculum_id'])){

        $curriculum_id = $this->request->query['curriculum_id'];

        $curriculum = "AND Curriculum.id = $curriculum_id";

      }

      $tmp = $this->Curriculum->query("

        SELECT

          Course.id,

          Course.code,

          YearLevelTerm.description

        FROM

          courses as Course LEFT JOIN

          curriculum_courses as CurriculumCourse ON CurriculumCourse.course_id = Course.id LEFT JOIN

          curriculums as Curriculum ON Curriculum.id = CurriculumCourse.curriculum_id LEFT JOIN

          year_level_terms as YearLevelTerm ON YearLevelTerm.id = CurriculumCourse.year_term_id

        WHERE

          Course.visible = true $curriculum AND

          CurriculumCourse.visible = true AND

          Curriculum.visible = true AND

          CurriculumCourse.active = true

        GROUP BY

          Course.id

        ORDER BY

          CAST(YearLevelTerm.chronological_order AS DECIMAL) ASC,

          Course.code ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Course']['id'],

            'value' => $data['Course']['code'],

            'year_level_term' => $data['YearLevelTerm']['description'],

          );

        }

      }

    } else if ($code == 'block-list') {

      $tmp = $this->CollegeBlock->find('all', array(

        'conditions' => array(

          'CollegeBlock.visible' => true

        ),

        'order' => array(

          'CollegeBlock.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['CollegeBlock']['id'],

            'value' => $data['CollegeBlock']['description'].'('.$data['Curriculum']['code'].')',

          );

        }

      }

    } else if ($code == 'class-event-list') {

      $tmp = $this->ClassEvent->find('all', array(

        'conditions' => array(

          'ClassEvent.visible' => true

        ),

        'order' => array(

          'ClassEvent.id' => 'ASC',

        )

      ));

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['ClassEvent']['id'],

            'value' => $data['ClassEvent']['class_event'],

          );

        }

      }

    } else if ($code == 'room-list') {

      $tmp = $this->Room->query("

        SELECT  

          Room.id,

          Room.code,

          Room.name,

          CONCAT(Building.code,' - ',Building.name) as building

        FROM

          rooms as Room LEFT JOIN

          buildings as Building ON Room.building_id = Building.id

        WHERE

          Room.visible = true AND

          Building.visible = true

        ORDER BY

          Building.code ASC,

          Room.code ASC

      ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Room']['id'],

            'value' => $data['Room']['code'],

            'building' => $data[0]['building'],

          );

        }

      }

    } else if ($code == 'evaluation-a-list') {

      $datas[] = array(

        'id'        => 1,

        'value'     => 'Demonstrate sensitivity to students\' ability to attend and absorb content information.',

        'label'     => 'Choose an answer for question #1'

      );

      $datas[] = array(

        'id'        => 2,

        'value'     => 'Integrates sensitively his/her learning objectives with those of the students in a collaborative process.',

        'label'     => 'Choose an answer for question #2'

      );

      $datas[] = array(

        'id'        => 3,

        'value'     => 'Shows concern for the welfare of the students by making himself available beyond official time referring their needs to other concerned units/persons/authorities.',

        'label'     => 'Choose an answer for question #3'

      );

      $datas[] = array(

        'id'        => 4,

        'value'     => 'Comes to class on time.',

        'label'     => 'Choose an answer for question #4'

      );

      $datas[] = array(

        'id'        => 5,

        'value'     => 'Shows enthusiasm for teaching and learning and for the subject being taught.',

        'label'     => 'Choose an answer for question #5'

      );

    } else if ($code == 'evaluation-b-list') {

      $datas[] = array(

        'id'        => 1,

        'value'     => 'Demonstrate mastery of the subject matter.',

        'label'     => 'Choose an answer for question #1'

      );

      $datas[] = array(

        'id'        => 2,

        'value'     => 'Draws and shares information on the state of the art theory and practice in his/her discipline.',

        'label'     => 'Choose an answer for question #2'

      );

      $datas[] = array(

        'id'        => 3,

        'value'     => 'Integrates subject to practical circumstances and learning purposes of students.',

        'label'     => 'Choose an answer for question #3'

      );

      $datas[] = array(

        'id'        => 4,

        'value'     => 'Explain the relevance of present topics to the previous lessons; relates the subject matter to relevant current issues and daily life activities.',

        'label'     => 'Choose an answer for question #4'

      );

      $datas[] = array(

        'id'        => 5,

        'value'     => 'Demonstrate up-to-date knowledge and/or awareness on current trends and issues on the subject.',

        'label'     => 'Choose an answer for question #5'

      );

    } else if ($code == 'evaluation-c-list') {

      $datas[] = array(

        'id'        => 1,

        'value'     => 'Creates teaching strategies that allow students to practice using concepts they need to understand (interactive discussion).',

        'label'     => 'Choose an answer for question #1'

      );

      $datas[] = array(

        'id'        => 2,

        'value'     => 'Enhances students\' self-esteem and recognizes their abilities and performance.',

        'label'     => 'Choose an answer for question #2'

      );

      $datas[] = array(

        'id'        => 3,

        'value'     => 'Allows students to create their own course with objectives and realistically defined student-professor rules and makes them accountable for their performance.',

        'label'     => 'Choose an answer for question #3'

      );

      $datas[] = array(

        'id'        => 4,

        'value'     => 'Allows students to think independently and make their own decisions and holds them accountable for their performance based largely on their success in executing decisions.',

        'label'     => 'Choose an answer for question #4'

      );

      $datas[] = array(

        'id'        => 5,

        'value'     => 'Encourages students to learn beyond what is required and provides activities that develop analytical thinking.',

        'label'     => 'Choose an answer for question #5'

      );

    } else if ($code == 'evaluation-d-list') {

      $datas[] = array(

        'id'        => 1,

        'value'     => 'Creates opportunities for intensive and/or extensive contribution of students in the class activities (e.g. breaks class into dyads, triads, or buzz/task groups).',

        'label'     => 'Choose an answer for question #1'

      );

      $datas[] = array(

        'id'        => 2,

        'value'     => 'Assumes roles as facilitators, resource person, coach, inquisitor, integrator, referee in drawing students to contribute to knowledge and understanding of the concepts at hand.',

        'label'     => 'Choose an answer for question #2'

      );

      $datas[] = array(

        'id'        => 3,

        'value'     => 'Designs and implements learning conditions and experience that promotes healthy exchange and/or confrontations.',

        'label'     => 'Choose an answer for question #3'

      );

      $datas[] = array(

        'id'        => 4,

        'value'     => 'Structures/re-structures learning and teaching/learning context to enhance attainment of collective learning objectives.',

        'label'     => 'Choose an answer for question #4'

      );

      $datas[] = array(

        'id'        => 5,

        'value'     => 'Use of instructional materials such as audio/video materials, films/computers, multi-media, etc. to reinforce learning processes.',

        'label'     => 'Choose an answer for question #5'

      );

    } else if ($code == 'referral-slip-code'){

      $tmp = $this->ReferralSlip->query("

        SELECT 

          count(*) as total

        FROM 

          referral_slips as ReferralSlip

      ");
      
      $datas = 'RS-' . str_pad($tmp[0][0]['total'] + 1, 5, "0", STR_PAD_LEFT);

    }  else if ($code == 'qce-admin-course-list') {

      $college_conn = '';

      // if (isset($this->request->query['college_id'])) {

      //   $college_id = $this->request->query['college_id'];

      //   $college_conn = "AND Student.college_id = $college_id";

      // }

      $faculty_conn = '';

      if (isset($this->request->query['faculty_id'])) {

        $faculty_id = $this->request->query['faculty_id'];

        $faculty_conn = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      }

      $academic_term_conn = '';

      if (isset($this->request->query['academic_term_id'])) {

        $academic_term_id = $this->request->query['academic_term_id'];

        $academic_term_conn = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      }

      $tmp = $this->QuestionnaireEvaluated->query("SELECT * FROM (

        SELECT

          Course.id,

          Course.code,

          Course.title

        FROM

          questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

          courses as Course ON Course.id = QuestionnaireEvaluated.course_id LEFT JOIN

          students as Student ON Student.id = QuestionnaireEvaluated.student_id

        WHERE

          QuestionnaireEvaluated.visible = true $college_conn $academic_term_conn $faculty_conn AND

          Student.visible = true AND

          Course.visible = true

        GROUP BY

          QuestionnaireEvaluated.course_id

        ORDER BY 

          Course.code ASC
          
      ) as Course ");

      if(!empty($tmp)){

        foreach ($tmp as $k => $data) {

          $datas[] = array(

            'id'    => $data['Course']['id'],

            'value' => $data['Course']['code'].' - '.$data['Course']['title'],

          );

        }

      }

    } else if ($code == 'faculty-schedule') {

      $search = '';

      $academic_term_id = 0;

      $course_id = 0;

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

      }

      $conditions['academic_term_id'] = '';

      if(isset($this->request->query['academic_term_id'])){

        $academic_term_id = $this->request->query['academic_term_id'];

      }

      $conditions['course_id'] = '';

      if(isset($this->request->query['course_id'])){

        $course_id = $this->request->query['course_id'];

      }

      $tmp = $this->CourseSchedule->query("

        SELECT 

          CourseSchedule.*

        FROM  

          course_schedules AS CourseSchedule

        WHERE 

          CourseSchedule.visible = true AND 

          CourseSchedule.academic_term_id = $academic_term_id AND 

          CourseSchedule.course_id = $course_id AND 

          (

            CourseSchedule.faculty_name LIKE '%$search%' OR 

            CourseSchedule.title LIKE '%$search%' OR 

            CourseSchedule.class_name LIKE '%$search%'

          )

        GROUP BY 

          CourseSchedule.faculty_id

      ");

      if(!empty($tmp)){

        foreach ($tmp as $key => $value) {
          
          $datas[] = array(

            'id' => $value['CourseSchedule']['id'],

            'value' => $value['CourseSchedule']['faculty_name'],

          );

        }

      }

    } else if ($code == 'faculty-schedule-list') {

      $academic_term_id = $this->request->query['academic_term_id'];

      $faculty_id = $this->request->query['faculty_id'];

      $faculty = $this->Employee->findById($faculty_id);

      $college = $this->College->findById($faculty['Employee']['college_id']);

      $tmp = $this->CourseSchedule->query("

        SELECT 

          CourseSchedule.*,

          Course.code,

          Course.title, 

          Course.description,

          Course.credit_unit,

          Course.lecture_hours,

          Course.laboratory_hours

        FROM  

          course_schedules AS CourseSchedule LEFT JOIN 

          courses as Course ON Course.id = CourseSchedule.course_id

        WHERE 

          CourseSchedule.visible = true AND 

          CourseSchedule.academic_term_id = $academic_term_id AND 

          CourseSchedule.faculty_id = $faculty_id AND 

          Course.visible = true

      ");

      if(!empty($tmp)){

        foreach ($tmp as $key => $value) {

          $schedule = Set::extract('{}.ClassSchedule',$this->ClassSchedule->find('all', array(

            'conditions' => array(

              'ClassSchedule.visible' => true,

              'ClassSchedule.course_schedule_id' => $value['CourseSchedule']['id'],

              'ClassSchedule.faculty_id' => $value['CourseSchedule']['faculty_id'],

            )

          )));

          if(!empty($schedule)){

            foreach ($schedule as $keys => $values) {

              $room = $this->Room->findById($values['room_id']);

              $schedule[$keys]['room'] = $room['Room']['name'];

              $sched = '';

              $sched_arr = array();
              
              if($values['sunday_yes']){

                $sched_arr[] = 'Sun';

              }

              if($values['monday_yes']){

                $sched_arr[] = 'Mon';

              }

              if($values['tuesday_yes']){

                $sched_arr[] = 'Tue';

              }

              if($values['wednesday_yes']){

                $sched_arr[] = 'Wed';

              }

              if($values['thursday_yes']){

                $sched_arr[] = 'Thu';

              }

              if($values['friday_yes']){

                $sched_arr[] = 'Fri';

              }

              if($values['saturday_yes']){

                $sched_arr[] = 'Sat';

              }

              $sched = implode(', ', $sched_arr);

              $twentyFourHourStartTime = substr($values['start_time'], 0, 2) . ":" . substr($values['start_time'], 2, 2) . ":00";

              $twelveHourStartTime = date("h:i A", strtotime($twentyFourHourStartTime));

              $twentyFourHourEndTime = substr($values['end_time'], 0, 2) . ":" . substr($values['end_time'], 2, 2) . ":00";

              $twelveHourEndTime = date("h:i A", strtotime($twentyFourHourEndTime));

              $schedule[$keys]['time'] = $twelveHourStartTime.' - '.$twelveHourEndTime;

              $schedule[$keys]['sched'] = $sched;

            }

          }

          $no_of_students = $this->SubjectList->find('count', array(

            'conditions' => array(

              'SubjectList.visible' => true,

              'SubjectList.course_schedule_id' => $value['CourseSchedule']['id'],

              'SubjectList.academic_term_id' => $academic_term_id

            )

          ));
          
          $datas[] = array(

            'id' => $value['CourseSchedule']['id'],

            'course_title' => $value['Course']['title'],

            'descriptive_title' => $value['Course']['description'],

            'lecture_hours' => $value['Course']['lecture_hours'],

            'lab_hours' => $value['Course']['laboratory_hours'],

            'credit_unit' => $value['Course']['credit_unit'],

            'course' => $value['Course']['code'],

            'class_name' => $value['CourseSchedule']['class_name'],

            'no_of_students' => $no_of_students,

            'schedule' => $schedule,

            'college' => $college['College']['name']

          );

        }

      }

    } else if ($code == 'get-faculty-schedule') {

      $course_schedule_id = $this->request->query['course_schedule_id'];

      $data = $this->CourseSchedule->query("

        SELECT 

          ClassSchedule.*,

          CourseSchedule.class_name

        FROM  

          course_schedules as CourseSchedule LEFT JOIN 

          class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id = CourseSchedule.id

        WHERE

          CourseSchedule.id = $course_schedule_id  AND 

          CourseSchedule.visible = true

      ");

      $tmp = array();

      if(!empty($data)){

        foreach ($data as $key => $value) {
          
          $day = '';

          if($value['ClassSchedule']['sunday_yes']){

            $day = 'Sunday';

          }elseif($value['ClassSchedule']['monday_yes']){

            $day = 'Monday';

          }elseif($value['ClassSchedule']['tuesday_yes']){

            $day = 'Tuesday';

          }elseif($value['ClassSchedule']['wednesday_yes']){

            $day = 'Wednesday';

          }elseif($value['ClassSchedule']['thursday_yes']){

            $day = 'Thursday';

          }elseif($value['ClassSchedule']['friday_yes']){

            $day = 'Friday';

          }elseif($value['ClassSchedule']['saturday_yes']){

            $day = 'Saturday';

          }

          $room = $this->Room->findById($value['ClassSchedule']['room_id']);
          
          $tmp[] = array(

            'day' => $day,

            'faculty_name' => $value['ClassSchedule']['faculty_name'],

            'time_start' => $value['ClassSchedule']['start_time'],

            'time_end' => $value['ClassSchedule']['end_time'],

            'course' => $value['CourseSchedule']['class_name'],

            'room' => $room['Room']['name'],

          );

        }

      }

      $daysOfWeek = array('Subday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');

      $datas = [];

      foreach ($daysOfWeek as $key => $value) {

        $colors = array("#FAEDCB","#C9E4DE","#C6DEF1","#DBCDF0","#F2C6DE","#F7D9C4");

        $perDay = [];
        shuffle($colors);

        foreach ($tmp as $data) {

          if($value==$data['day']){

              $start = date("H:i", strtotime($data['time_start']));

              $end = date("H:i", strtotime($data['time_end']));

              $randomIndex = array_rand($colors);

              // Use the random index to access the randomly selected color
              $randomColor = $colors[$randomIndex];

              $perDay[] = array(

              // 'id'            => $data['id'],

              // 'code'     => $data['code'],

              'faculty_name'   => $data['faculty_name'],

              'day'   => $data['day'],

              'course'        => $data['course'],

              'room'        => $data['room'],

              'time_start'        => $start,

              'time_end'        => $end,

              'color' => $randomColor

            );

              $indexToRemove = array_search($randomColor, $colors);

              if ($indexToRemove !== false) {
                  // Unset the element with the found index
                  unset($colors[$indexToRemove]);
              }
          }

        }

        $datas[] = $perDay;
        
      }

    } else if ($code == 'get-student-schedule') {

      $academic_term_id = $this->request->query['academic_term_id'];

      $student_id = $this->Session->read('Auth.User.studentId');

      $schedules = $this->CourseSchedule->query("

        SELECT 

          ClassSchedule.*

        FROM  

          subject_lists as SubjectList LEFT JOIN 

          class_schedules as ClassSchedule ON SubjectList.course_schedule_id = ClassSchedule.course_schedule_id

        WHERE

          SubjectList.academic_term_id = $academic_term_id  AND 

          SubjectList.student_id = $student_id AND 

          SubjectList.visible = true AND 

          ClassSchedule.visible = true 

      ");

      $tmp = array();

      if(!empty($schedules)){

        foreach ($schedules as $keys => $values) {
        
          $day = '';

          if($values['ClassSchedule']['sunday_yes']){

            $day = 'Sunday';

          }elseif($values['ClassSchedule']['monday_yes']){

            $day = 'Monday';

          }elseif($values['ClassSchedule']['tuesday_yes']){

            $day = 'Tuesday';

          }elseif($values['ClassSchedule']['wednesday_yes']){

            $day = 'Wednesday';

          }elseif($values['ClassSchedule']['thursday_yes']){

            $day = 'Thursday';

          }elseif($values['ClassSchedule']['friday_yes']){

            $day = 'Friday';

          }elseif($values['ClassSchedule']['saturday_yes']){

            $day = 'Saturday';

          }

          $course_schedule = $this->CourseSchedule->findById($values['ClassSchedule']['course_schedule_id']);

          $room = $this->Room->findById($values['ClassSchedule']['room_id']);
          
          $tmp[] = array(

            'day' => $day,

            'faculty_name' => $values['ClassSchedule']['faculty_name'],

            'time_start' => $values['ClassSchedule']['start_time'],

            'time_end' => $values['ClassSchedule']['end_time'],

            'course' => $course_schedule['CourseSchedule']['class_name'],

            'room' => $room['Room']['name'],

          );
          
        }

      }

      $daysOfWeek = array('Subday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');

      $datas = [];

      foreach ($daysOfWeek as $key => $value) {

        $colors = array("#FAEDCB","#C9E4DE","#C6DEF1","#DBCDF0","#F2C6DE","#F7D9C4");

        $perDay = [];
        shuffle($colors);

        foreach ($tmp as $data) {

          if($value==$data['day']){

            $start = date("H:i", strtotime($data['time_start']));

            $end = date("H:i", strtotime($data['time_end']));

            $randomIndex = array_rand($colors);

            // Use the random index to access the randomly selected color
            $randomColor = $colors[$randomIndex];

            $perDay[] = array(

              // 'id'            => $data['id'],

              // 'code'     => $data['code'],

              'faculty_name'   => $data['faculty_name'],

              'day'   => $data['day'],

              'course'        => $data['course'],

              'room'        => $data['room'],

              'time_start'        => $start,

              'time_end'        => $end,

              'color' => $randomColor

            );

            $indexToRemove = array_search($randomColor, $colors);

            if ($indexToRemove !== false) {
              // Unset the element with the found index
              unset($colors[$indexToRemove]);

            }

          }

        }

        $datas[] = $perDay;
        
      }

    } else if ($code == 'get-student-prereg-schedule') {

      $academic_term_id = $this->request->query['academic_term_id'];

      $student_id = $this->request->query['student_id'];

      $schedules = $this->PreregistrationSubject->query("

        SELECT 

          ClassSchedule.*

        FROM  

          preregistration_subjects as PreregistrationSubject LEFT JOIN 

          class_schedules as ClassSchedule ON PreregistrationSubject.course_schedule_id = ClassSchedule.course_schedule_id

        WHERE

          PreregistrationSubject.academic_term_id = $academic_term_id  AND 

          PreregistrationSubject.student_id = $student_id AND 

          PreregistrationSubject.visible = true AND 

          ClassSchedule.visible = true 

      ");

      $tmp = array();

      if(!empty($schedules)){

        foreach ($schedules as $keys => $values) {

          $sched_arr = array();

          if($values['ClassSchedule']['sunday_yes']){

            $sched_arr[] = 'Sunday';

          }

          if($values['ClassSchedule']['monday_yes']){

            $sched_arr[] = 'Monday';

          }

          if($values['ClassSchedule']['tuesday_yes']){

            $sched_arr[] = 'Tuesday';

          }

          if($values['ClassSchedule']['wednesday_yes']){

            $sched_arr[] = 'Wednesday';

          }

          if($values['ClassSchedule']['thursday_yes']){

            $sched_arr[] = 'Thursday';

          }

          if($values['ClassSchedule']['friday_yes']){

            $sched_arr[] = 'Friday';

          }

          if($values['ClassSchedule']['saturday_yes']){

            $sched_arr[] = 'Saturday';

          }

          $course_schedule = $this->CourseSchedule->findById($values['ClassSchedule']['course_schedule_id']);

          $room = $this->Room->findById($values['ClassSchedule']['room_id']);

          foreach ($sched_arr as $k => $datax) {
            
            $tmp[] = array(

              'day' => $datax,

              'faculty_name' => $values['ClassSchedule']['faculty_name'],

              'time_start' => $values['ClassSchedule']['start_time'],

              'time_end' => $values['ClassSchedule']['end_time'],

              'class_name' => $course_schedule['CourseSchedule']['class_name'],

              'room' => $room['Room']['name'],

            );

          }

        }

      }

      $daysOfWeek = array('Subday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');

      $datas = [];

      foreach ($daysOfWeek as $key => $value) {

        $colors = array("#FAEDCB","#C9E4DE","#C6DEF1","#DBCDF0","#F2C6DE","#F7D9C4");

        $perDay = [];
        shuffle($colors);

        foreach ($tmp as $data) {

          if($value==$data['day']){

            $start = date("H:i", strtotime($data['time_start']));

            $end = date("H:i", strtotime($data['time_end']));

            $randomIndex = array_rand($colors);

            // Use the random index to access the randomly selected color
            $randomColor = $colors[$randomIndex];

            $perDay[] = array(

              // 'id'            => $data['id'],

              // 'code'     => $data['code'],

              'faculty_name'   => $data['faculty_name'],

              'day'   => $data['day'],

              'class_name'        => $data['class_name'],

              'room'        => $data['room'],

              'time_start'        => $start,

              'time_end'        => $end,

              'color' => $randomColor

            );

            $indexToRemove = array_search($randomColor, $colors);

            if ($indexToRemove !== false) {
              // Unset the element with the found index
              unset($colors[$indexToRemove]);

            }

          }

        }

        $datas[] = $perDay;
        
      }

    } else if ($code == 'check-old-password') {

      $id = $this->request->query['id'];

      $old_password = $this->request->query['old_password'];

      $user = $this->User->findById($id);

      if ($this->Auth->password($old_password) === $user['User']['password']) {

        $datas = 1;

      } else {

        $datas = 0;

      }

    } else {

      $datas = array();

    }

    $response = array(

      'ok'          => true,

      'data'        => $datas,

      'daysOfWeek'  => @$daysOfWeek,

      'employeeId'  => $this->Session->read('Auth.User.employeeId'),

      'studentId'   => $this->Session->read('Auth.User.studentId')

    );
  
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));



  } 
  
} 

