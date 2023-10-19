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
          <h5 class="table-top-title mb-2"> CLASS SCHEDULES </h5>
        </div>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th style="width: 15px;">#</th>
                  <th class="text-center"> EVENT </th>
                  <th class="text-center"> DAYS </th>
                  <th class="text-center"> START TIME </th>
                  <th class="text-center"> END TIME </th>
                  <th class="text-center"> BUILDING </th>
                  <th class="text-center"> ROOM </th>
                  <th class="text-center"> INSTRUCTOR </th>
                  <th style="width: 100px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="class in data.ClassSchedule">
                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                  <td class="text-left">{{ class.class_event }}</td>
                  <td class="text-center">{{ class.day }}</td>
                  <td class="text-center">{{ class.start_time_tmp }}</td>
                  <td class="text-center">{{ class.end_time_tmp }}</td>
                  <td class="text-left">{{ class.building }}</td>
                  <td class="text-left">{{ class.room }}</td>
                  <td class="text-left">{{ class.faculty }}</td>
                  <td class="w90px text-center">
                    <div class="btn-group btn-group-xs"></div>
                    <a href="#/class-schedule/edit/{{ curriculum_id }}/{{ data.CourseSchedule.id }}/{{ class.id }}" class="btn btn-xs btn-success" ng-click="editClass($index, class)"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeClass(class)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <tr ng-if="data.ClassSchedule == ''">
                  <td class="text-center" colspan="9">No data available.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-md-12">
          <div class="clearfix"></div><hr>
        </div>
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('class schedule/add', $currentUser)): ?>
              <a href="#/class-schedule/add/{{ curriculum_id }}/{{ data.CourseSchedule.id }}" class="btn btn-success btn-min"><i class="fa fa-plus"></i> ADD CLASS SCHEDULE </a>
             <?php endif ?>
            <?php if (hasAccess('course schedule management/edit', $currentUser)): ?>
              <a href="#/course-schedule/edit/{{ program_id }}/{{ curriculum_id }}/{{ data.CourseSchedule.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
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
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
