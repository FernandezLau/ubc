<?php if (hasAccess('edit student class schedule/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">CHANGE CLASS SCHEDULE</h4><br>
        <h5> Changing of student class schedule. </h5>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM <i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> COLLEGE <i class="required">*</i></label>
              <select class="form-control" ng-model="search.college_id" ng-options="opt.id as opt.value for opt in colleges" ng-change = "getDepartment(search.college_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6" ng-show = "search.college_id !== undefined && search.college_id !== null && search.college_id !== ''">
            <div class="form-group">
              <label> DEPARTMENT <i class="required">*</i></label>
              <select class="form-control" ng-model="search.department_id" ng-options="opt.id as opt.value for opt in departments" ng-change = "getProgram(search.department_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6" ng-show = "search.department_id !== undefined && search.department_id !== null && search.department_id !== ''">
            <div class="form-group">
              <label> PROGRAM <i class="required">*</i></label>
              <select class="form-control" ng-model="search.program_id" ng-options="opt.id as opt.value for opt in programs" ng-change = "getCourse(search.program_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6" ng-show = "search.program_id !== undefined && search.program_id !== null && search.program_id !== ''">
            <div class="form-group">
              <label> COURSE SCHEDULE <i class="required">*</i></label>
              <select class="form-control" ng-model="search.course_schedule_id" ng-options="opt.id as opt.value for opt in course_schedules" ng-change = "getSchedule(search.course_schedule_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-primary btn-min" ng-click="showlist()"><i class="glyphicon glyphicon-th-list"></i> DISPLAY CLASS LIST </button>
            </div>
          </div>
        </div> 
      </div>
    </div>
    <div class="card" ng-show = "show_class_list" style="{{ !show_class_list ? 'margin-bottom: 20px' : '' }}">
      <div class="card-body">
        <h4><b> {{ search.code }} :: {{ search.name | uppercase }} </b></h4>
        <div class="clearfix"></div><hr>
        <div class="single-table">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <tbody>
                <tr>
                  <td class="text-right" colspan="2">Subject Code</td>
                  <th class="text-left">{{ schedule.Course.code }}</th>
                  <td class="text-right">Subject Title</td>
                  <th class="text-left" colspan="3">{{ schedule.Course.title }}</th>
                </tr>
                <tr>
                  <td class="text-right" colspan="2">Class Section</td>
                  <th class="text-left">{{ schedule.CourseSchedule.cl_name }}</th>
                  <td class="text-right">Academic Units</td>
                  <th class="text-left">{{ schedule.Course.lecture_unit }}</th>
                  <td class="text-right">Laboratory Units</td>
                  <th class="text-left">{{ schedule.Course.laboratory_unit }}</th>
                </tr>
                <tr>
                  <th class="text-left" colspan="3">Schedules</th>
                  <td class="text-right">Faculty-in-charge</td>
                  <th class="text-left">{{ schedule.Employee.full_name }}</th>
                  <td class="text-right">Credit Units</td>
                  <th class="text-left">{{ schedule.Course.credit_unit }}</th>
                </tr>
                <tr>
                  <td class="text-left" colspan="3"><div ng-repeat = "sched in schedule.ClassSchedule">{{ sched.schedule }}</div><br></td>
                  <td class="text-left" colspan="4"><div ng-repeat = "sched in schedule.ClassSchedule">Faculty : <b>{{ sched.faculty_no_id }}</b></div><br></td>
                </tr>
                <tr>
                  <th class="text-center" style="width: 50px"></th>
                  <th class="text-center">EnrollementID</th>
                  <th class="text-center">Student No</th>
                  <th class="text-center">Full Name</th>
                  <th class="text-center">Program</th>
                  <th class="text-center">Officially<br>Enrolled?</th>
                  <th class="text-center">Remarks</th>
                </tr>
                <tr ng-repeat = "class in schedule.ClassList">
                  <td class="text-center"><input icheck type="checkbox" ng-model="class.transfer" class="iCheck ng-pristine ng-valid"></td>
                  <td class="text-center">{{ class.id }}</td>
                  <td class="text-center">{{ class.student_no }}</td>
                  <td class="text-left">{{ class.full_name }}</td>
                  <td class="text-left">{{ class.program_name }}</td>
                  <td class="text-center">
                    <span class="glyphicon glyphicon-remove" ng-if = "!class.isofficiallyenrolled"></span>
                    <span class="glyphicon glyphicon-ok" ng-if = "class.isofficiallyenrolled"></span>
                  </td>
                  <td class="text-center">
                    <span class="glyphicon glyphicon-remove" ng-if = "!class.scholar"></span>
                    <span class="glyphicon glyphicon-ok" ng-if = "class.scholar"></span>
                  </td>
                </tr>
                <tr ng-show="schedule.ClassList != null && schedule.ClassList != ''">
                  <th class="text-left" colspan="8">Total number of students : {{ schedule.ClassList.length }} </th>
                </tr>    
                <tr ng-show="schedule.ClassList == null || schedule.ClassList == ''">
                  <td colspan="8">No available data</td>
                </tr>                
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> YEAR AND TERM <i class="required">*</i></label>
              <select class="form-control" ng-model="search.year_term_id" ng-options="opt.id as opt.value for opt in terms" ng-change = "getCurriculumCourse(search.year_term_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> COURSE/SUBJECT <i class="required">*</i></label>
              <select class="form-control" ng-model="search.curriculum_course_id" ng-options="opt.id as opt.value for opt in curriculum_courses" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-warning btn-min" ng-click="save()"><i class="fa fa-save"></i> SAVE CHANGES </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>