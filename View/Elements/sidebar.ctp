<div class="col-md-3 left_col menu_fixed font-change" id="sidebar">
  <div class="left_col scroll-view" id="sidebarLeft">
    <div class="navbar nav_title" style="border: 0;" id="sidebarName">
      <a href="#/dashboard" class="site_title">&nbsp;<img width="45" height="45" src="<?php echo $this->base ?>/assets/img/bu-logo.png"> <span>Bicol University</span></a>
    </div>

    <div class="clearfix"></div>

    <!-- menu profile quick info -->
    <div class="profile clearfix">
      <div class="profile_pic">

        <?php if (is_null($currentUser['User']['image']) && $currentUser['User']['image'] == "" || !file_exists('uploads/users/'.$currentUser['User']['id'].'/'.$currentUser['User']['image'])) { ?>

          <img class="img-circle profile_img" src="assets/img/user.jpg">

        <?php } else { ?>

          <img class="img-circle profile_img" src="<?php echo $this->base . '/uploads/users/'.$currentUser['User']['id'].'/'.$currentUser['User']['image']; ?>">

        <?php  }?>

      </div>
      <div class="profile_info">
        <span>Welcome,</span>
        <h2><?php echo $currentUser['User']['first_name'] . ' ' . $currentUser['User']['last_name'] ?> </h2>
      </div>
    </div>
    <!-- /menu profile quick info -->

    <br />

    <!-- sidebar menu -->
    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu bg-change">
      <div class="menu_section">  
        <ul class="nav side-menu">

          <li class="nav-link-side nav-dashboard"><a href="#/dashboard" onclick="change('dashboard')"><i class="fa fa-dashboard"></i> Dashboard </a></li>
          <?php if (hasAccess('curriculum/menu', $currentUser)): ?>
            <li class="nav-link-side nav-curriculum nav-year-level-term nav-academic-term nav-degree nav-counseling-intake"><a><i class="ti ti-agenda"></i> Curriculum </a>
              <ul class="nav child_menu collapse collapse-curriculum collapse-year-level-term collapse-academic-term collapse-degree collapse-counseling-intake">
                <?php if (hasAccess('curriculum management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-curriculum">
                    <a href="#/curriculum" onclick="change('curriculum')">Curriculum Management</a>
                  </li>
                <?php endif ?>

                <?php if (hasAccess('counseling intake management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-counseling">
                    <a href="#/counseling-intake" onclick="change('counseling-intake')">Counseling Intake Management</a>
                  </li>
                <?php endif ?>


                <?php if (hasAccess('referral slip management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-referral-slip">
                    <a href="#/referral-slip" onclick="change('referral-slip')">Referral Slip Management</a>
                  </li>
                <?php endif ?>



                <?php if (hasAccess('year level and term management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-year-level-term">
                    <a href="#/year-level-term" onclick="change('year-level-term')">Year Level and Term Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('academic term management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-academic-term">
                    <a href="#/academic-term" onclick="change('academic-term')">Academic Term Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('degree management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-degree">
                    <a href="#/degree" onclick="change('degree')">Degree Management</a>
                  </li>
                <?php endif ?>
              </ul>
            </li>
          <?php endif ?>
          <?php if (hasAccess('admission/menu', $currentUser)): ?>
            <li class="nav-link-side nav-student-admission nav-student-details nav-student-profile nav-student-class-standing nav-shifter-transferee nav-student-no-enrollment"><a><i class="ti ti-bookmark-alt"></i> Admissions </a>
              <ul class="nav child_menu collapse collapse-student-admission collapse-student-details collapse-student-profile collapse-student-class-standing collapse-shifter-transferee collapse-student-no-enrollment">
                <?php if (hasAccess('student admission management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-admission">
                    <a href="#/student-admission" onclick="change('student-admission')">Student Admission Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('student details management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-details">
                    <a href="#/student-details" onclick="change('student-details')">Student Details Management</a>
                  </li>
                <?php endif ?>
                <li class="nav-link-side nav-student-profile">
                  <a href="#/student-profile" onclick="change('student-profile')">Student Profile Management</a>
                </li>
                <li class="nav-link-side nav-student-class-standing">
                  <a href="#/student-class-standing" onclick="change('student-class-standing')">Student Class Standing Management</a>
                </li>
                <li class="nav-link-side nav-shifter-transferee">
                  <a href="#/shifter-transferee" onclick="change('shifter-transferee')">Shifter and Transferee Management</a>
                </li>
                <li class="nav-link-side nav-student-no-enrollment">
                  <a href="#/student-no-enrollment" onclick="change('student-no-enrollment')">Student(No Enrollment) Management</a>
                </li>
              </ul>
            </li>
          <?php endif ?>

          <li class="nav-link-side nav-campus nav-college nav-qce-admin nav-qce-admin-counter nav-qce-admin-student nav-department nav-college-department nav-college-department-program nav-class-event nav-college-block nav-building nav-room-type nav-room nav-schedule-courses nav-schedule-courses-new"><a><i class="fa fa-institution"></i> Colleges </a>
            <ul class="nav child_menu collapse collapse-campus collapse-college collapse-qce-admin collapse-qce-admin-counter collapse-qce-admin-student collapse-department collapse-college-department collapse-college-department-program collapse-class-event collapse-college-block collapse-building collapse-room-type collapse-room collapse-schedule-courses collapse-schedule-courses-new">
              <?php if (hasAccess('campus management/index', $currentUser)): ?>
                <li class="nav-link-side nav-campus">
                  <a href="#/campus" onclick="change('campus')">Campus Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('college management/index', $currentUser)): ?>
                <li class="nav-link-side nav-college">
                  <a href="#/college" onclick="change('college')">College Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('qce admin management/index', $currentUser)): ?>
                <li class="nav-link-side nav-qce-admin">
                  <a href="#/qce-admin" onclick="change('qce-admin')">QCE Admin Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('qce admin counter management/index', $currentUser)): ?>
                <li class="nav-link-side nav-qce-admin-counter">
                  <a href="#/qce-admin-counter" onclick="change('qce-admin-counter')">QCE Admin Counter Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('qce admin student management/index', $currentUser)): ?>
                <li class="nav-link-side nav-qce-admin-student">
                  <a href="#/qce-admin-student" onclick="change('qce-admin-student')">QCE Admin Student Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('department management/index', $currentUser)): ?>
                <li class="nav-link-side nav-department">
                  <a href="#/department" onclick="change('department')">Department Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('college department management/index', $currentUser)): ?>
                <li class="nav-link-side nav-college-department">
                  <a href="#/college-department" onclick="change('college-department')">College Department Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('college department program management/index', $currentUser)): ?>
                <li class="nav-link-side nav-college-department-program">
                  <a href="#/college-department-program" onclick="change('college-department-program')">College Department Program Management</a>
                </li>
              <?php endif ?>
              <li class="nav-link-side nav-class-event">
                <a href="#/class-event" onclick="change('class-event')">Class Events Management</a>
              </li>
              <?php if (hasAccess('college block management/index', $currentUser)): ?>
                <li class="nav-link-side nav-college-block">
                  <a href="#/college-block" onclick="change('college-block')">College Block Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('building management/index', $currentUser)): ?>
                <li class="nav-link-side nav-building">
                  <a href="#/building" onclick="change('building')">Building Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('room type management/index', $currentUser)): ?>
                <li class="nav-link-side nav-room-type">
                  <a href="#/room-type" onclick="change('room-type')">Room Type Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('room management/index', $currentUser)): ?>
                <li class="nav-link-side nav-room">
                  <a href="#/room" onclick="change('room')">Room Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('schedule of courses management/index', $currentUser)): ?>
                <li class="nav-link-side nav-schedule-courses">
                  <a href="#/schedule-courses" onclick="change('schedule-courses')">Schedule of Courses Management</a>
                </li>
              <?php endif ?>
              <li class="nav-link-side nav-schedule-courses-new">
                <a href="#/schedule-courses-new" onclick="change('schedule-courses-new')">Schedule of Courses Management - New</a>
            </ul>
          </li>

          <li class="nav-link-side nav-college-program nav-program-major nav-program-term"><a><i class="ti ti-package"></i> Programs </a>
            <ul class="nav child_menu collapse collapse-college-program collapse-program-major collapse-program-term">
              <?php if (hasAccess('program management/index', $currentUser)): ?>
                <li class="nav-link-side nav-program">
                  <a href="#/college-program" onclick="change('college-program')">Program Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('program major management/index', $currentUser)): ?>
                <li class="nav-link-side nav-program-major">
                  <a href="#/program-major" onclick="change('program-major')">Program Major Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('program term management/index', $currentUser)): ?>
                <li class="nav-link-side nav-program-term">
                  <a href="#/program-term" onclick="change('program-term')">Program Term Management</a>
                </li>
              <?php endif ?>
            </ul>
          </li>

          <li class="nav-link-side nav-course nav-course-level nav-course-area nav-course-mode nav-course-type-reference"><a><i class="ti ti-briefcase"></i> Courses </a>
            <ul class="nav child_menu collapse collapse-course collapse-course-level collapse-course-area collapse-course-mode collapse-course-type-reference">
              <?php if (hasAccess('course management/index', $currentUser)): ?>
                <li class="nav-link-side nav-course">
                  <a href="#/course" onclick="change('course')">Course Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('course level management/index', $currentUser)): ?>
                <li class="nav-link-side nav-course-level">
                  <a href="#/course-level" onclick="change('course-level')">Course Level Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('course area management/index', $currentUser)): ?>
                <li class="nav-link-side nav-course-area">
                  <a href="#/course-area" onclick="change('course-area')">Course Area Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('course mode management/index', $currentUser)): ?>
                <li class="nav-link-side nav-course-mode">
                  <a href="#/course-mode" onclick="change('course-mode')">Course Mode Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('course type reference management/index', $currentUser)): ?>
                <li class="nav-link-side nav-course-type-reference">
                  <a href="#/course-type-reference" onclick="change('course-type-reference')">Course Type Reference Management</a>
                </li>
              <?php endif ?>
            </ul>
          </li>

          <?php if (hasAccess('accounting/menu', $currentUser)): ?>
            <li class="nav-link-side nav-chart-of-account nav-account-group nav-account-classification nav-account-category nav-account-set nav-account-fees nav-table-of-fees nav-student-ledger nav-assessment-billing nav-validation nav-debit-credit"><a><i class="fa fa-calculator"></i> Accounting </a>
              <ul class="nav child_menu collapse collapse-chart-of-account collapse-account-group collapse-account-classification collapse-account-category collapse-account-set collapse-account-fees collapse-table-of-fees collapse-student-ledger collapse-assessment-billing collapse-validation collapse-debit-credit">
                <?php if (hasAccess('chart of account/index', $currentUser)): ?>
                  <li class="nav-link-side nav-chart-of-account">
                    <a href="#/chart-of-account" onclick="change('chart-of-account')">Chart of Account</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('account group management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-account-group">
                    <a href="#/account-group" onclick="change('account-group')">Account Group Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('account classification management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-account-classification">
                    <a href="#/account-classification" onclick="change('account-classification')">Account Classification Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('account category management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-account-category">
                    <a href="#/account-category" onclick="change('account-category')">Account Category Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('account set management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-account-set">
                    <a href="#/account-set" onclick="change('account-set')">Account Set Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('account fees management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-account-fees">
                    <a href="#/account-fees" onclick="change('account-fees')">Account Fees Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('table of fees/index', $currentUser)): ?>
                  <li class="nav-link-side nav-table-of-fees">
                    <a href="#/table-of-fees" onclick="change('table-of-fees')">Table of Fees</a>
                  </li>
                <?php endif ?>
                <li class="nav-link-side nav-student-ledger">
                  <a href="#/student-ledger" onclick="change('student-ledger')">Student Ledger</a>
                </li>
                <li class="nav-link-side nav-assessment-billing">
                  <a href="#/student-billing" onclick="change('assessment-billing')">Assessment/Billing</a>
                </li>
                <li class="nav-link-side nav-validation">
                  <a href="#/validation" onclick="change('validation')">Validation</a>
                </li>
                <li class="nav-link-side nav-debit-credit">
                  <a href="#/debit-credit" onclick="change('debit-credit')">Debit and Credit</a>
                </li>
              </ul>
            </li>
          <?php endif ?>
          <?php if (hasAccess('registration/menu', $currentUser)): ?>
            <li class="nav-link-side nav-student-advising nav-enrollment-schedule nav-enrollment-settings nav-edit-student-class-schedule nav-add-course nav-change-course-schedule nav-drop-course nav-withdraw-course nav-student-cor-cog nav-student-permanent-record nav-new-class-list-report nav-registration nav-tag-graduating-students nav-evaluation nav-register nav-print-assessment nav-student-registration nav-student-subject-list"><a><i class="ti ti-write"></i> Registration </a>
              <ul class="nav child_menu collapse collapse-student-advising collapse-enrollment-schedule collapse-enrollment-settings collapse-edit-student-class-schedule collapse-add-course collapse-change-course-schedule collapse-drop-course collapse-withdraw-course collapse-student-cor-cog collapse-student-permanent-record collapse-new-class-list-report collapse-registration collapse-tag-graduating-students collapse-evaluation collapse-register collapse-print-assessment collapse-student-registration collapse-student-subject-list">
                <?php if (hasAccess('student advising/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-advising">
                    <a href="#/student-advising" onclick="change('student-advising')">Student Advising</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('enrollment schedule management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-enrollment-schedule">
                    <a href="#/enrollment-schedule" onclick="change('enrollment-schedule')">Enrollment Schedule Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('enrollment settings management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-enrollment-settings">
                    <a href="#/enrollment-settings" onclick="change('enrollment-settings')">Enrollment Settings Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('edit student class schedule/index', $currentUser)): ?>
                  <li class="nav-link-side nav-edit-student-class-schedule">
                    <a href="#/edit-student-class-schedule" onclick="change('edit-student-class-schedule')">Edit Student Class Schedule</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('add course/index', $currentUser)): ?>
                  <li class="nav-link-side nav-add-course">
                    <a href="#/add-course" onclick="change('add-course')">Add Course</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('change course schedule/index', $currentUser)): ?>
                  <li class="nav-link-side nav-change-course-schedule">
                    <a href="#/change-course-schedule" onclick="change('change-course-schedule')">Change Course/Schedule</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('drop course/index', $currentUser)): ?>
                  <li class="nav-link-side nav-drop-course">
                    <a href="#/drop-course" onclick="change('drop-course')">Drop Course</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('withdraw course/index', $currentUser)): ?>
                  <li class="nav-link-side nav-withdraw-course">
                    <a href="#/withdraw-course" onclick="change('withdraw-course')">Withdraw Course</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('student cor cog/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-cor-cog">
                    <a href="#/student-cor-cog" onclick="change('student-cor-cog')">Student (COR and COG)</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('student permanent record/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-permanent-record">
                    <a href="#/student-permanent-record" onclick="change('student-permanent-record')">Student Permanent Record</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('new class list report/index', $currentUser)): ?>
                  <li class="nav-link-side nav-new-class-list-report">
                    <a href="#/new-class-list-report" onclick="change('new-class-list-report')">New Class List Report</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('registration reports/index', $currentUser)): ?>
                  <li class="nav-link-side nav-registration">
                    <a href="#/registration" onclick="change('registration')">Registration Report</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('tag graduating students/index', $currentUser)): ?>
                  <li class="nav-link-side nav-tag-graduating-students">
                    <a href="#/tag-graduating-students" onclick="change('tag-graduating-students')">Tag Graduating Students</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('evaluation/index', $currentUser)): ?>
                  <li class="nav-link-side nav-evaluation">
                    <a href="#/evaluation" onclick="change('evaluation')">Evaluation</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('register/index', $currentUser)): ?>
                  <li class="nav-link-side nav-register">
                    <a href="#/register" onclick="change('register')">Register</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('print assessment/index', $currentUser)): ?>
                  <li class="nav-link-side nav-print-assessment">
                    <a href="#/print-assessment" onclick="change('print-assessment')">Print Assessment</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('student registration management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-registration">
                    <a href="#/student-registration" onclick="change('student-registration')">Student Registration Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('student subject list/index', $currentUser)): ?>
                  <li class="nav-link-side nav-student-subject-list">
                    <a href="#/student-subject-list" onclick="change('student-subject-list')">Student Subject List Management</a>
                  </li>
                <?php endif ?>
              </ul>
            </li>
          <?php endif ?>
          <?php if (hasAccess('faculty/menu', $currentUser)): ?>
            <li class="nav-link-side nav-faculty nav-faculty-load-account nav-faculty-load nav-designation"><a><i class="fa fa-users"></i> Faculty </a>
              <ul class="nav child_menu collapse collapse-faculty collapse-faculty-load-account collapse-faculty-load collapse-designation">
                <?php if (hasAccess('faculty management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-faculty">
                    <a href="#/faculty" onclick="change('faculty')">Faculty Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('faculty load and accounts/index', $currentUser)): ?>
                  <li class="nav-link-side nav-faculty-load-account">
                    <a href="#/faculty-load-account" onclick="change('faculty-load-account')">Faculty Load and Account Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('faculty load/index', $currentUser)): ?>
                  <li class="nav-link-side nav-faculty-load">
                    <a href="#/faculty-load" onclick="change('faculty-load')">Faculty Load</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('designation management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-designation">
                    <a href="#/designation" onclick="change('designation')">Designation Management</a>
                  </li>
                <?php endif ?>
              </ul>
            </li>
          <?php endif ?>
          <li class="nav-link-side nav-payment nav-receipt nav-reports nav-daily-collection nav-open-payment nav-other-payment"><a><i class="fa fa-money"></i> Cashiering </a>
            <ul class="nav child_menu collapse collapse-payment collapse-receipt collapse-reports collapse-daily-collection collapse-open-payment collapse-other-payment">
              <li class="nav-link-side nav-payment">
                <a href="#/payment" onclick="change('payment')">Payment</a>
              </li>
              <li class="nav-link-side nav-receipt">
                <a href="#/receipt" onclick="change('receipt')">Receipt Management</a>
              </li>
              <li class="nav-link-side nav-reports">
                <a href="#/reports" onclick="change('reports')">Reports</a>
              </li>
              <li class="nav-link-side nav-daily-collection">
                <a href="#/daily-collection" onclick="change('daily-collection')">Daily Collection</a>
              </li>
              <li class="nav-link-side nav-open-payment">
                <a href="#/open-payment" onclick="change('open-payment')">Open Payment</a>
              </li>
              <li class="nav-link-side nav-other-payment">
                <a href="#/other-payment" onclick="change('other-payment')">Other Payment</a>
              </li>
            </ul>
          </li>
          <?php if (hasAccess('scholarship/menu', $currentUser)): ?>
            <li class="nav-link-side nav-provider nav-category nav-scholarship nav-credit-scholarship nav-bulk-scholarship-tagging nav-scholarship-tagging nav-scholarship-tagging nav-scholarship-tagging"><a><i class="fa fa-graduation-cap"></i> Scholarship </a>
              <ul class="nav child_menu collapse collapse-provider collapse-category collapse-scholarship collapse-credit-scholarship collapse-bulk-scholarship-tagging nav-scholarship-tagging collapse-scholarship-tagging nav-scholarship-tagging">
                <?php if (hasAccess('provider management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-provider">
                    <a href="#/provider" onclick="change('provider')">Provider Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('category management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-category">
                    <a href="#/category" onclick="change('category')">Category Management</a>
                  </li>
                <?php endif ?>
                <?php if (hasAccess('scholarship management/index', $currentUser)): ?>
                  <li class="nav-link-side nav-scholarship">
                    <a href="#/scholarship" onclick="change('scholarship')">Scholarship Management</a>
                  </li>
                <?php endif ?>
                <li class="nav-link-side nav-credit-scholarship">
                  <a href="#/credit-scholarship" onclick="change('credit-scholarship')">Credit Scholarship</a>
                </li>
                <li class="nav-link-side nav-bulk-scholarship-tagging">
                  <a href="#/bulk-scholarship-tagging" onclick="change('bulk-scholarship-tagging')">Bulk Scholarship Tagging</a>
                </li>
                <li class="nav-link-side nav-scholarship-tagging">
                  <a href="#/scholarship-tagging" onclick="change('scholarship-tagging')">Scholarship Tagging</a>
                </li>
              </ul>
            </li>
          <?php endif ?>

          <?php if (hasAccess('health and medical service/menu', $currentUser)): ?>
            <li class="nav-link-side nav-student-log "><a><i class="fa fa-medkit"></i> Health and Medical Service </a>
              <ul class="nav child_menu collapse collapse-student-log">
            <?php if (hasAccess('student log management/index', $currentUser)): ?>
              <li class="nav-link-side nav-student-log">
                <a href="#/student-log" onclick="change('student-log')">Student Log</a>
              </li>
            <?php endif ?>

            
              </ul>
            </li>
          <?php endif ?>
              

          <li class="nav-link-side nav-permissions nav-roles nav-users nav-user-logs nav-backup"><a><i class="fa fa-cog"></i> Settings </a>
            <ul class="nav child_menu_bot collapse collapse-permissions collapse-roles collapse-users collapse-user-logs collapse-backup">
              <?php if (hasAccess('organization information/index', $currentUser)): ?>
                <li class="nav-link-side nav-settings">
                  <a href="#/settings" onclick="change('settings')"> Organization Information </a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('permission management/index', $currentUser)): ?>
                <li class="nav-link-side nav-permissions">
                  <a href="#/permissions" onclick="change('permissions')">Permission Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('role management/index', $currentUser)): ?>
                <li class="nav-link-side nav-roles">
                  <a href="#/roles" onclick="change('roles')">Role Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('user management/index', $currentUser)): ?>
                <li class="nav-link-side nav-users">
                  <a href="#/users" onclick="change('users')">User Management</a>
                </li>
              <?php endif ?>
              <?php if (hasAccess('user logs/index', $currentUser)): ?>
                <li class="nav-link-side nav-user-logs">
                  <a href="#/user-logs" onclick="change('user-logs')">User Logs</a>
                </li>
              <?php endif ?>
              <?php if (hasaccess('backup manager/index', $currentUser)): ?>
                <li class="nav-link-side nav-backup">
                  <a href="#/backup" onclick="change('backup')">Backup Manager</a>
                </li>
              <?php endif ?>
            </ul>
          </li>

        </ul>
      </div>
    </div>
    <!-- /sidebar menu -->
  </div>
</div>