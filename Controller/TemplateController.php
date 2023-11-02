<?php

class TemplateController extends AppController {

  

  // public $layout = null;

  public $autoRender = false;

  public $uses = array(

    'Member'

  );

  
  public function beforeFilter() {

    parent::beforeFilter();

  }

  public function afterFilter() {

    $view = str_replace('__', '/', $this->request->params['action']);

    $view = str_replace('_', '-', $view);

    $this->render($view);
    
  }

  //CURRICULUM

  public function curriculum__index() {}

  public function curriculum__add() {}

  public function curriculum__edit() {}

  public function curriculum__view() {}

  public function curriculum__add_course() {}

  public function curriculum__view_course() {}

  public function curriculum__edit_course() {}

  public function curriculum__year_term_load() {}

  public function year_level_term__index() {}

  public function year_level_term__add() {}

  public function year_level_term__edit() {}

  public function year_level_term__view() {}

  public function academic_term__index() {}

  public function academic_term__add() {}

  public function academic_term__edit() {}

  public function academic_term__view() {}

  public function degree__index() {}

  public function degree__add() {}

  public function degree__edit() {}

  public function degree__view() {}

  //ADMISSION

  public function student_admission__index() {}

  public function student_admission__add() {}

  public function student_admission__edit() {}

  public function student_admission__view() {}

  public function student_admission__upload_student_information() {}

  public function student_details__index() {}

  public function student_details__add() {}

  public function student_details__edit() {}

  public function student_details__view() {}

  public function student_details__add_shifter_transferee() {}

  public function student_profiles__index() {}

  public function student_profiles__add() {}

  public function student_profiles__edit() {}

  public function student_profiles__view() {}

  public function shifter_transferee__index() {}

  public function shifter_transferee__view() {}

  public function shifter_transferee__edit() {}

  public function student_standing__index() {}

  public function student_standing__add() {}

  public function student_standing__edit() {}

  public function student_standing__view() {}

  public function student_no_enrollment__index() {}

  //COLLEGE

  public function campus__index() {}

  public function campus__add() {}

  public function campus__edit() {}

  public function campus__view() {}

  public function college__index() {}

  public function college__add() {}

  public function college__edit() {}

  public function college__view() {}

  public function qce_admin__index() {}

  public function qce_admin__view() {}

  public function qce_admin__view_faculty() {}

  public function qce_admin_counter__index() {}

  public function qce_admin_student__index() {}

  public function qce_admin_student__view() {}

  public function department__index() {}

  public function department__add() {}

  public function department__edit() {}

  public function department__view() {}

  public function college_department__index() {}

  public function college_department__add() {}

  public function college_department__edit() {}

  public function college_department__view() {}

  public function college_department_program__index() {}

  public function college_department_program__add() {}

  public function college_department_program__edit() {}

  public function college_department_program__view() {}

  public function college_block__index() {}

  public function college_block__add() {}

  public function college_block__edit() {}

  public function college_block__view() {}

  public function building__index() {}

  public function building__add() {}

  public function building__edit() {}

  public function building__view() {}

  public function room__index() {}

  public function room__add() {}

  public function room__edit() {}

  public function room__view() {}

  public function room_type__index() {}

  public function room_type__add() {}

  public function room_type__edit() {}

  public function room_type__view() {}

  public function schedule_courses__index() {}

  public function schedule_courses__by_class() {}

  public function schedule_courses__by_class_programs() {}

  public function schedule_courses__by_class_curriculums() {}

  public function schedule_courses__by_faculty() {}

  public function schedule_courses__by_faculty_schedule() {}

  public function schedule_courses__by_room() {}

  public function schedule_courses__by_room_building() {}

  public function schedule_courses__by_room_rooms() {}

  public function schedule_courses__by_room_utilization() {}

  public function schedule_courses__by_room_schedule() {}

  public function schedule_courses__by_student() {}

  public function schedule_courses__by_student_schedule() {}

  public function schedule_course_new__by_class() {}

  public function schedule_course_new__by_class_programs() {}

  public function schedule_course_new__by_class_curriculums() {}

  public function course_schedule__index() {}

  public function course_schedule__add_faculty() {}

  public function course_schedule__edit_faculty() {}

  public function course_schedule__view_faculty() {}

  public function course_schedule__add() {}

  public function course_schedule__edit() {}

  public function course_schedule__view() {}

  public function class_schedule__index() {}

  public function class_schedule__add() {}

  public function class_schedule__edit() {}

  public function class_schedule__view() {}

  public function class_schedule__edit_faculty() {}

  public function class_schedule__view_faculty() {}

  public function class_schedule__edit_room() {}

  public function class_schedule__view_room() {}

  //PROGRAM

  public function college_program__index() {}

  public function college_program__add() {}

  public function college_program__edit() {}

  public function college_program__view() {}

  public function program_major__index() {}

  public function program_major__add() {}

  public function program_major__edit() {}

  public function program_major__view() {}

  public function program_term__index() {}

  public function program_term__add() {}

  public function program_term__edit() {}

  public function program_term__view() {}

  //COURSE

  public function course__index() {}

  public function course__add() {}

  public function course__edit() {}

  public function course__view() {}

  public function course_level__index() {}

  public function course_level__add() {}

  public function course_level__edit() {}

  public function course_level__view() {}

  public function course_area__index() {}

  public function course_area__add() {}

  public function course_area__edit() {}

  public function course_area__view() {}

  public function course_mode__index() {}

  public function course_mode__add() {}

  public function course_mode__edit() {}

  public function course_mode__view() {}

  public function course_type_reference__index() {}

  public function course_type_reference__add() {}

  public function course_type_reference__edit() {}

  public function course_type_reference__view() {}

  //ACCOUNTING

  public function chart_of_account__index() {}

  public function chart_of_account__add() {}

  public function chart_of_account__edit() {}

  public function chart_of_account__view() {}

  public function account_group__index() {}

  public function account_group__add() {}

  public function account_group__edit() {}

  public function account_group__view() {}

  public function account_classification__index() {}

  public function account_classification__add() {}

  public function account_classification__edit() {}

  public function account_classification__view() {}

  public function account_category__index() {}

  public function account_category__add() {}

  public function account_category__edit() {}

  public function account_category__view() {}

  public function account_set__index() {}

  public function account_set__add() {}

  public function account_set__edit() {}

  public function account_set__view() {}

  public function account_fees__index() {}

  public function account_fees__add() {}

  public function account_fees__edit() {}

  public function account_fees__view() {}

  public function table_of_fees__index() {}

  public function table_of_fees__add() {}

  public function table_of_fees__edit() {}

  public function table_of_fees__view() {}

  public function student_billing__index() {}

  public function student_billing__add() {}

  public function student_billing__edit() {}

  public function student_billing__view() {}

  public function validation__index() {}

  public function debit_credit__index() {}

  public function debit_credit__add() {}

  public function debit_credit__edit() {}

  public function debit_credit__view() {}  

  //FACULTY

  public function faculty__index() {}

  public function faculty__add() {}

  public function faculty__edit() {}

  public function faculty__view() {}

  public function faculty_load_account__index() {}

  public function faculty_load__index() {}

  public function designation__index() {}

  public function designation__add() {}

  public function designation__edit() {}

  public function designation__view() {}

  // REGISTRATION

  public function student_advising__index() {}

  public function student_advising__add() {}

  public function student_advising__edit() {}

  public function student_advising__view() {}

  public function enrollment_schedule__index() {}

  public function enrollment_schedule__add() {}

  public function enrollment_schedule__edit() {}

  public function enrollment_schedule__view() {}

  public function enrollment_settings__index() {}

  public function edit_student_class_schedule__index() {}

  public function add_course__index() {}

  public function add_course__view() {}

  public function change_course_schedule__index() {}

  public function drop_course__index() {}

  public function withdraw_course__index() {}

  public function student_cor_cog__index() {}

  public function student_permanent_record__index() {}

  public function new_class_list_report__index() {}

  public function registration__index() {}

  public function tag_graduating_students__index() {}

  public function evaluation__index() {}

  public function register__index() {}

  public function register__add() {}

  public function print_assessment__index() {}

  public function print_assessment__view() {}

  public function student_registration__index() {}

  public function student_registration__view() {}

  public function student_subject_list__index() {}

  public function student_subject_list__view() {}

  // SCHOLARSHIP

  public function provider__index() {}

  public function provider__add() {}

  public function provider__edit() {}

  public function provider__view() {}

  public function category__index() {}

  public function category__add() {}

  public function category__edit() {}

  public function category__view() {}

  public function credit_scholarship__index() {}

  //CASHIER

  public function payment__index() {}

  public function payment__view() {}

  public function daily_collection__index() {}  

  public function report__index() {}

  public function receipt__index() {}

  public function open_payment__index() {}

  public function open_payment__view() {}

  public function other_payment__index() {}

  public function scholarship__index() {}

  public function scholarship__add() {}

  public function scholarship__edit() {}

  public function scholarship__view() {}

  public function bulk_scholarship_tagging__index( ) {}

  public function scholarship_tagging__index() {}

  public function scholarship_tagging__add() {}

  public function scholarship_tagging__edit() {}

  public function scholarship_tagging__view() {}

  //HEALTH

  public function student_log__index() {}

  public function student_log__add() {}

  public function student_log__edit() {}

  public function student_log__view() {}


  // SETTINGS

  public function settings__index() {}

  public function settings__edit() {}

  public function settings__add() {}

  public function permissions__index() {}

  public function permissions__add() {}

  public function permissions__edit() {}

  public function roles__index() {}

  public function roles__add() {}

  public function roles__view() {}

  public function roles__edit() {}

  public function users__index() {}

  public function users__add() {}

  public function users__edit() {}

  public function users__view() {}

  public function user_logs__index() {}

  public function backup__index() {}
  
  //STUDENT ACCESS

  public function self_enroll__index() {}

  public function personal_information__index() {}

  public function personal_information__edit_basic() {}

  public function personal_information__edit_mother_info() {}

  public function personal_information__address_info() {}

  public function personal_information__edit_father_info() {}

  public function student_assessment__index() {}

  public function clearance__index() {}

  public function grades__index() {}

  public function accounts__index() {}

  public function student_ledger__index() {}

  public function student_ledger__view() {}

  public function faculty_qce__index() {}

  public function faculty_qce__evaluate_faculty() {}

  //ZAM
  //REFERRAL SLIP
  public function referral_slip__index() {}

  public function referral_slip__add() {}

  public function referral_slip__edit() {}

  public function referral_slip__view() {}

  //COUNESLING INTAKE

  public function counseling_intake__index() {}

  public function counseling_intake__add() {}

  public function counseling_intake__edit() {}

  public function counseling_intake__view() {}

}

