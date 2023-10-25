<!-- angularjs -->
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular/angular.min.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular/angular-animate.min.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular/angular-route.min.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular/angular-resource.min.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular-loading/loading-bar.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/assets/plugins/angular/angular-selectize.js"></script>
<!-- .angularjs -->

<!-- angularjs app -->
<script type="text/javascript" src="<?php echo $this->base ?>/app/app.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/app/directives.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/app/filters.js?version=<?php echo time() ?>"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/app/services.js"></script>
<script type="text/javascript" src="<?php echo $this->base ?>/app/controllers.js"></script>
<!-- <script type="text/javascript" src="<?php echo $this->base ?>/assets/js/scripts.js"></script> -->

<!-- angularjs scripts -->

<?php

  $scripts = array(

    //ADMIN SIDE BAR

    //CURRICULUM

    'curriculum',

    'year-level-term',

    'academic-term',

    'degree',

    //ADMISSION

    'student-admission',

    'student-details',

    'student-profiles',

    'shifter-transferee',

    'student-standing',

    'student-no-enrollment',
<<<<<<< HEAD
=======

    'student',
>>>>>>> 9dfc838b30557c119b6886c677cd4a57a4127e7e

    //COLLEGES

    'campus',

    'college',

    'qce-admin',

    'qce-admin-counter',

    'qce-admin-student',

    'department',

    'college-department',

    'college-department-program',

    'college-block',

    'building',

    'room-type',

    'schedule-courses',

    'schedule-course-new',

    'course-schedule',

    'class-schedule',

    'room',

    //PROGRAM
    
    'college-program',
    
    'program-major',
    
    'program-term',

    //COURSES

    'course',

    'course-level',

    'course-area',

    'course-mode',

    'course-type-reference',

    //ACCOUNTING

    'chart-of-account',

    'account-group',

    'account-classification',

    'account-category',

    'account-set',

    'account-fees',

    'table-of-fees',

    'student-billing',

    'validation',

    'debit-credit',
    
    //FACULTY

    'faculty',

    'faculty-load-account',

    'faculty-load',

    'designation',

    //REGISTRATION

    'student-advising',

    'enrollment-schedule',

    'enrollment-settings',

    'edit-student-class-schedule',

    'add-course',

    'change-course-schedule',

    'drop-course',

    'withdraw-course',

    'student-cor-cog',

    'student-permanent-record',

    'new-class-list-report',

    'registration',

    'tag-graduating-students',

    'evaluation',

    'register',

    'print-assessment',

    'student-registration',

    'student-subject-list',

    //CASHIER

    'payment',

    'daily-collection',

    'report',

    'receipt',

    'open-payment',

    'other-payment',
    
    //SCHOLARSHIP

    'provider',

    'category',

    'scholarship',

    'credit-scholarship',

    'bulk-scholarship-tagging',

    'scholarship-tagging',

    //HEALTH 

    'student-log',
    
    // SETTINGS

    'settings',
    
    'permissions',

    'roles',

    'users',

    'user-logs',

    'backup',

    //STUDENT SIDEBAR

    'self-enroll',

    'student-assessment',

    'clearance',

    'personal-information',

    'grades',

    'accounts',

    'student-ledger',

    'faculty-qce',

    //ZAM

    'referral-slip',

    'counseling-intake',
      
  );

?>

<?php foreach ($scripts as $script): ?>
  <?php $script = str_replace('__', '/', $script) ?>
  <!-- <?php echo $script ?> -->
  <script type="text/javascript" src="<?php echo $base ?>app/<?php echo $script ?>/service.js<?php echo '?version=' . time() ?>"></script>
  <script type="text/javascript" src="<?php echo $base ?>app/<?php echo $script ?>/route.js<?php echo '?version=' . time() ?>"></script>
  <script type="text/javascript" src="<?php echo $base ?>app/<?php echo $script ?>/controller.js<?php echo '?version=' . time() ?>"></script>
  <!-- .<?php echo $script ?> -->
<?php endforeach ?>

