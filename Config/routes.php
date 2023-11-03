<?php

  Router::connect('/', array(

    'controller' => 'main',

    'action'     => 'index',

  ));

  Router::connect('/', array(

    'controller' => 'main',

    'action'     => 'index',

  ));

  Router::connect('/login', array(

    'controller' => 'main',

    'action' => 'login',

  ));

  Router::connect('/logout', array(

    'controller' => 'main',

    'action'     => 'logout'

  ));

  Router::connect('/employee_login', array(

    'controller' => 'main',

    'action'     => 'employee_login'

  ));

  Router::connect('/password_request', array(

    'controller' => 'main',

    'action'     => 'password_request'

  ));

  Router::connect('/registers/resetpassword', array(

    'controller' => 'main',

    'action'     => 'resetpassword'

  ));

  Router::connect('/register', array(

    'controller' => 'main',

    'action'     => 'register'

  ));

  Router::connect('/install', array(

    'controller' => 'main',

    'action'     => 'install'

  ));

  Router::connect('/reset', array(

    'controller' => 'main',

    'action'     => 'reset'

  ));

  Router::connect('/test', array(

    'controller' => 'loans',

    'action'     => 'test'

  ));

  Router::connect('/api/member/checkcode', array(

    'controller' => 'members',

    'action'     => 'checkcode'

  ));

  Router::connect('/api/saving/checkcode', array(

    'controller' => 'savings',

    'action'     => 'checkcode'

  ));

  Router::connect('/api/mas-saving/checkcode', array(

    'controller' => 'mas-savings',

    'action'     => 'checkcode'

  ));

  Router::connect('/backup', array(

    'controller' => 'backups',

    'action'     => 'export'

  ));

  Router::connect('/job-opportunity', array(

    'controller' => 'main',

    'action'     => 'job_opportunities'

  ));

  Router::connect('/forgot-password', array(

    'controller' => 'main',

    'action'     => 'forgot_password'

  ));

  Router::connect('/retrieve-password', array(

    'controller' => 'main',

    'action'     => 'retrieve_password'

  ));

  // api resources

  $resources = array(

    //CURRICULUM

    'curriculums',

    'year_level_terms',

    'academic_terms',

    'degrees',

    //ADMISSION

    'student_applicants',

    'import_uploads',

    'students',

    'student_profiles',

    'shifter_transferees',

    'student_standings',

    'student_no_enrollments',
    
    //COLLEGE

    'campuses',

    'colleges',

    'qce_admin_faculties',

    'qce_admin_counters',

    'qce_admin_students',

    'departments',

    'college_departments',

    'college_department_programs',

    'college_blocks',

    'buildings',

    'room_types',

    'schedule_course_by_classes',

    'schedule_course_by_faculties',

    'schedule_course_by_rooms',

    'schedule_course_by_students',

    'schedule_course_news',

    'course_schedules',

    'class_schedules',

    'rooms',


    //CASHIERING

    'payments',

    'open_payments',

    'receipts',

    //PROGRAM

    'college_programs',

    'program_majors',

    'program_terms',
    
    //COURSE

    'courses',

    'course_levels',

    'course_areas',

    'course_modes',

    'course_type_references',

    //ACCOUNTING

    'chart_of_accounts',

    'account_groups',

    'account_classifications',

    'account_categories',

    'account_sets',

    'account_fees',

    'table_of_fees',

    'student_billings',

    'validations',

    'debit_credits',

    //REGISTRATION

    'student_advisings',

    'print_assessments',

    'enrollment_schedules',

    'enrollment_settings',

    'add_courses',

    'student_subject_lists',

    'admin_student_registrations',

    'registers',

    //FACULTY

    'employees',

    'designations',

    'faculty_loads',

    //SCHORLARSHIP

    'providers',

    'categories',

    'scholarships',

    'scholarship_taggings',

    //HEALTH

    'student_logs',
    
    //SETTINGS

    'select',

    'settings',

    'permissions',

    'roles',

    'users',

    'user_permissions',

    'user_logs',

    'backups',

    //STUDENT ACCESS

    'preregistration_subjects',

    'student_registrations',

    'student_assessments',

    'clearances',

    'grades',

    'accounts',

    'student_ledgers',

    'faculty_qces',

    //ZAM

    'referral_slips',

    'counseling_intakes',




  );


  Router::mapResources($resources, array('prefix' => 'api'));

  Router::parseExtensions('json');

  Router::parseExtensions('pdf');

  CakePlugin::routes();

  require CAKE . 'Config' . DS . 'routes.php';

