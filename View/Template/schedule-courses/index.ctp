<?php if (hasAccess('schedule of courses management/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">SCHEDULING</h4>
        <div class="clearfix"></div><hr> 
        <?php if (hasAccess('schedule of courses management/view by class', $currentUser)): ?>
        <div class="col-md-4">
          <div class="jumbotron">
            <h3>View by Classes</h3>
            <a href="#/schedule-courses/view-by-class" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> VIEW BY CLASSES </a>
          </div>
        </div>
        <?php endif ?>
        <?php if (hasAccess('schedule of courses management/view by faculty', $currentUser)): ?>
        <div class="col-md-4">
          <div class="jumbotron">
            <h3>View by Faculty</h3>
            <a href="#/schedule-courses/view-by-faculty" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> VIEW BY FACULTY </a>
          </div>
        </div>
        <?php endif ?>
        <?php if (hasAccess('schedule of courses management/view by rooms', $currentUser)): ?>
        <div class="col-md-4">
          <div class="jumbotron">
            <h3>View by Rooms</h3>
            <a href="#/schedule-courses/view-by-room" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> VIEW BY ROOMS </a>
          </div>
        </div>
        <?php endif ?>
        <?php if (hasAccess('schedule of courses management/view by students', $currentUser)): ?>
        <div class="clearfix"></div>
        <div class="col-md-4">
          <div class="jumbotron">
            <h3>View by Students</h3>
            <a href="#/schedule-courses/view-by-student" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> VIEW BY STUDENTS </a>
          </div>
        </div>
        <?php endif ?>
      </div>
    </div>
  </div>
</div>
<?php endif ?>