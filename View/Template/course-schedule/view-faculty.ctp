<?php if (hasAccess('course schedule management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW COURSE SCHEDULE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> ACADEMIC TERMS : </th>
                  <td class="italic">{{ data.CourseSchedule.term }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COURSE : </th>
                  <td class="italic">{{ data.Course.title }}</td>
                </tr>
                 <tr>
                  <th class="text-right"> FACULTY : </th>
                  <td class="italic">{{ data.Employee.proper_name1 }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CLASS NAME : </th>
                  <td class="italic">{{ data.CourseSchedule.class_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MINIMUM NO. OF STUDENTS : </th>
                  <td class="italic">{{ data.CourseSchedule.min_size }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MAXIMUM NO. OF STUDENTS : </th>
                  <td class="italic">{{ data.CourseSchedule.max_size }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ALTERNATIVE TITLE : </th>
                  <td class="italic">{{ data.CourseSchedule.title }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.CourseSchedule.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('course schedule management/edit', $currentUser)): ?>
                <a href="#/course-schedule/edit-faculty/{{ faculty_id }}/{{ data.CourseSchedule.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('course schedule management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.CourseSchedule)"><i class="fa fa-trash"></i> DELETE </button>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
