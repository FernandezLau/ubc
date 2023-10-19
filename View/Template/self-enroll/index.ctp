<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">SELF-ENROLL</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="data.Student.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
        </div> 
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h3><b> {{ data.Student.student_no }} : {{ data.Student.full_name | uppercase }} </b></h3>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-lg-12">
            <h6> Campus : {{ data.College.Campus.name }} </h6>
          </div>
          <div class="col-lg-12">
            <h6> College : {{ data.College.name }} </h6>
          </div>
          <div class="col-lg-12">
            <h6> Program : {{ data.CollegeProgram.name }}</h6>
          </div>
          <div class="col-lg-12">
            <h6> Year Level : {{ data.Student.year_level }}</h6>
          </div>
        </div>

      </div>
    </div>
    <div class="card" ng-show = "!check" style="{{ show_subject ? 'margin-bottom: 20px' : '' }}">
      <div class="card-body">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="header-title">SUBJECTS AND SCHEDULES</h4>
            <div class="clearfix"></div><hr>
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> Subject ID </th>
                      <th class="text-center"> Subject </th>
                      <th class="text-center" style="width: 30%"> Schedule <i>{Class}&nbsp;&nbsp;{Sched ID}&nbsp;&nbsp;{Slot}&nbsp;&nbsp;{Time and Room}&nbsp;&nbsp;{Faculty}</i> </th>
                      <th style="width: 10%"> </th>
                    </tr>
                  </thead>
                  <tbody ng-repeat="sub in data.YearLevelTerm">
                    <tr>
                      <td class="text-left" colspan="5">{{ sub.value }}</td>
                    </tr>
                    <tr ng-repeat="subject in sub.subjects">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ subject.CurriculumCourse.id }}</td>
                      <td class="text-left">{{ subject.CurriculumCourse.title }}</td>
                      <td class="text-left">
                        <select selectize ng-model="subject.CurriculumCourse.course_schedule_id" ng-options="opt.id as opt.sched for opt in subject.Schedule">
                          <option value="">Select Schedule</option>
                        </select>
                      </td>
                      <td>
                        <button class="btn btn-info btn-info" ng-click="addSubject(subject.CurriculumCourse)"><i class="fa fa-plus"></i> ADD SUBJECT </button>
                      </td>
                    </tr>
                  </tbody>
                  <tr ng-if="data.YearLevelTerm == ''">
                    <td class="text-center" colspan="5">No data available.</td>
                  </tr>
                </table>
              </div> 
            </div> 
            <div class="clearfix"></div><hr>
            <button class="btn btn-success btn-min" ng-click="showSubject()"><i class="fa fa-eye"></i> SHOW SUBJECTS </button>
          </div>
        </div>
      </div>
    </div>
    <div class="warning2" ng-show = "!regular && show_subject">
      <br>   
      <p><strong>Note for irregular students (undergrad)!</strong> If no subjects appear to your registration page, please contact your registrar for advising.</p>
    </div> 
    <div class="card" ng-show = "check" style="{{ show_subject ? 'margin-bottom: 20px' : '' }}">
      <div class="card-body">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="header-title">SUBJECTS AND SCHEDULES</h4>
            <div class="clearfix"></div><hr>
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> Subject ID </th>
                      <th class="text-center"> Subject </th>
                      <th class="text-center" style="width: 30%"> Schedule <i>{Class}&nbsp;&nbsp;{Sched ID}&nbsp;&nbsp;{Slot}&nbsp;&nbsp;{Time and Room}&nbsp;&nbsp;{Faculty}</i> </th>
                      <th style="width: 10%"> </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.YearLevelTerm">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ sub.id }}</td>
                      <td class="text-left">{{ sub.name }}</td>
                      <td class="text-left">
                        <select selectize ng-model="sub.course_schedule_id" ng-options="opt.id as opt.sched for opt in sub.schedule">
                          <option value="">Select Schedule</option>
                        </select>
                      </td>
                      <td>
                        <button class="btn btn-info btn-info" ng-click="addSubject(sub)"><i class="fa fa-plus"></i> ADD SUBJECT </button>
                      </td>
                    </tr>
                  </tbody>
                  <tr ng-if="data.YearLevelTerm == ''">
                    <td class="text-center" colspan="5">No data available.</td>
                  </tr>
                </table>
              </div> 
            </div> 
            <div class="clearfix"></div><hr>
            <button class="btn btn-success btn-min" ng-click="showSubject()"><i class="fa fa-eye"></i> SHOW SUBJECTS </button>
          </div>
        </div>
      </div>
    </div>
    <div class="card" ng-show = "show_subject" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="header-title"> LIST OF SUBJECT(S) TO APPEAR IN THE CERTIFICATE OF REGISTRATION </h4>
            <div class="clearfix"></div><hr>
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> Sched-ID </th>
                      <th class="text-center"> Course Code </th>
                      <th class="text-center"> Course Title </th>
                      <th class="text-center"> Credit Units </th>
                      <th class="text-center"> Lec Units </th>
                      <th class="text-center"> Lab Units </th>
                      <th class="text-center"> Class Name </th>
                      <th class="text-center"> Schedule </th>
                      <th class="text-center"> Faculty </th>
                      <th class="text-center" style="width: 8%"> Actions </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.PreregistrationSubject">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ sub.course_schedule_id }}</td>
                      <td class="text-center">{{ sub.Course.code }}</td>
                      <td class="text-left">{{ sub.Course.title_tmp }}</td>
                      <td class="text-center">{{ sub.Course.credit_unit }}</td>
                      <td class="text-center">{{ sub.Course.lecture_unit }}</td>
                      <td class="text-center">{{ sub.Course.laboratory_unit }}</td>
                      <td class="text-left">{{ sub.CourseSchedule.class_name }}</td>
                      <td class="text-left">{{ sub.CourseSchedule.schedule }}</td>
                      <td class="text-left">{{ sub.CourseSchedule.faculty }}</td>
                      <td>
                        <button class="btn btn-danger" ng-click="deleteSubject(sub)"><i class="fa fa-trash"></i> DELETE SUBJECT </button>
                      </td>
                    </tr>
                    <tr ng-if="data.PreregistrationSubject == ''">
                      <td class="text-center" colspan="12">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div> 
            <h6> <b>Totals:</b>&nbsp;&nbsp;Subject(s) : {{ ffsemcount }} &nbsp;&nbsp;Credit Units = {{ cunits_total }}&nbsp; Lecture Units = {{ lecunits_total }} &nbsp; Laboratory Units = {{ labunits_total }}</h6>
          </div>
        </div>
      </div>
    </div>
    <div class="row" ng-show = "show_subject">
      <div class="col-md-5">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-lg-12">
                <h4 class="header-title"> ASSESSED FEE </h4>
                <div class="clearfix"></div><hr>
                <div class="single-table">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th style="width: 15px;">#</th>
                          <th class="text-center"> ACCOUNT CODE</th>
                          <th class="text-center" style="width: 15%"> AMOUNT </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.StudentAssessment">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-left">{{ sub.code }}</td>
                          <td class="text-right">{{ sub.fee_amount | number : 2 }}</td>
                        </tr>
                        <tr ng-if="data.StudentAssessment != ''">
                          <th class="text-left" colspan="2">GRAND TOTAL</th>
                          <th class="text-right">{{ data.Student.assess_fee | number : 2 }}</th>
                        </tr>
                        <tr ng-if="data.StudentAssessment == ''">
                          <td class="text-center" colspan="3">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div> 
                </div> 
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-12">
                    <div class="pull-right">
                      <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE REGISTRATION </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-7">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-lg-12">
                <h4 class="header-title"> Class Schedule (Graphical View) </h4>
                <div class="clearfix"></div><hr>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  .warning2 {
    margin-bottom: 15px;
    padding: 4px 12px;
    background-color: #ffffcc;
    border-left: 6px solid #ffeb3b;
  }
</style>
<?php echo $this->element('modals/loading/loading-modal') ?>
<?php echo $this->element('modals/loading/loading-modal-success') ?>
<?php echo $this->element('modals/loading/loading-modal-danger') ?>
<?php echo $this->element('modals/loading/loading-modal-warning') ?>
