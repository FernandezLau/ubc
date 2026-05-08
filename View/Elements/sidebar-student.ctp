<div class="col-md-3 left_col menu_fixed">
  <div class="left_col scroll-view">
    <div class="navbar nav_title" style="border: 0;">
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
    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
      <div class="menu_section">  
        <ul class="nav side-menu">

          <li class="nav-link-side nav-dashboard"><a href="#/dashboard" onclick="change('dashboard')"><i class="fa fa-dashboard"></i> Dashboard </a></li>
          <li class="nav-link-side nav-self-enroll nav-student-assessment nav-certificate-of-registration nav-personal-information nav-class-schedule nav-clearance nav-evaluation-qce"><a><i class="ti ti-write"></i> Registration </a>
            <ul class="nav child_menu collapse collapse-self-enroll collapse-student-assessment collapse-certificate-of-registration collapse-personal-information collapse-class-schedule collapse-clearance collapse-evaluation-qce">
              <li class="nav-link-side nav-self-enroll">
                <a href="#/self-enroll" onclick="change('self-enroll')">Self-Enroll</a>
              </li>
              <li class="nav-link-side nav-student-assessment">
                <a href="#/student-assessment" onclick="change('student-assessment')">Assessment</a>
              </li>
              <li class="nav-link-side nav-certificate-of-registration">
                <a href="#/certificate-of-registration" onclick="change('certificate-of-registration')">Certificate of Registration</a>
              </li>
              <li class="nav-link-side nav-personal-information">
                <a href="#/personal-information" onclick="change('personal-information')">Personal Information</a>
              </li>
              <li class="nav-link-side nav-class-schedule">
                <a href="#/class-schedule" onclick="change('class-schedule')">Class Schedule</a>
              </li>
              <li class="nav-link-side nav-clearance">
                <a href="#/clearance" onclick="change('clearance')">Clearance</a>
              </li>
            </ul>
          </li>
          <li class="nav-link-side nav-faculty-qce"><a><i class="ti ti-briefcase"></i> Evaluation </a>
            <ul class="nav child_menu collapse collapse-faculty-qce">
              <li class="nav-link-side nav-faculty-qce">
                <a href="#/faculty-qce" onclick="change('faculty-qce')">Faculty (QCE)</a>
              </li>
            </ul>
          </li>
          <li class="nav-link-side nav-grades"><a><i class="ti ti-agenda"></i> Academic </a>
            <ul class="nav child_menu collapse collapse-grades">
              <li class="nav-link-side nav-grades">
                <a href="#/grades" onclick="change('grades')">Grade</a>
              </li>
            </ul>
          </li>
          <li class="nav-link-side nav-accounts nav-student-ledger"><a><i class="ti ti-user"></i> Student </a>
            <ul class="nav child_menu collapse collapse-accounts collapse-student-ledger">
              <li class="nav-link-side nav-accounts">
                <a href="#/accounts" onclick="change('accounts')">Accounts</a>
              </li>
              <li class="nav-link-side nav-student-ledger">
                <a href="#/student-ledger/view/<?php echo $currentUser['User']['studentId'] ?>" onclick="change('student-ledger')">Student Ledger</a>
              </li>
            </ul>
          </li>

        </ul>
      </div>
    </div>
    <!-- /sidebar menu -->
  </div>
</div>