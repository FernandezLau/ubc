<?php if (hasAccess('add course/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT DETAILS INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" data-target ="#information" role="tab"><i class="fa fa-info-circle"></i><b> BASIC INFORMATION </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#address" role="tab"><i class="fa fa-map-marker"></i><b> ADDRESS </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#academic" role="tab"><i class="fa fa-graduation-cap"></i><b> ACADEMIC INFORMATION </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="information">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width:15%"> COLLEGE : </th>
                      <td class="italic">{{ data.College.code }} - {{ data.College.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> STUDENT NO. : </th>
                      <td class="italic">{{ data.Student.student_no }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> FIRST NAME : </th>
                      <td class="italic">{{ data.Student.first_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MIDDLE NAME : </th>
                      <td class="italic">{{ data.Student.middle_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> LAST NAME : </th>
                      <td class="italic">{{ data.Student.last_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MONTHLY FAMILY INCOME : </th>
                      <td class="italic">{{ data.StudentMonthlyFamilyIncome.monthly_income }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> SEX : </th>
                      <td class="italic">{{ data.Student.gender }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> DATE OF BIRTH : </th>
                      <td class="italic">{{ data.Student.date_of_birth }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> LRN : </th>
                      <td class="italic">{{ data.Student.lrn }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PERSONAL EMAIL : </th>
                      <td class="italic">{{ data.Student.email }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MOBILE NO. : </th>
                      <td class="italic">{{ data.StudentProfile.contact_no }}</td>
                    </tr>
                  </table>
                </div> 
              </div>
              <div class="tab-pane fade show" id="address">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width: 15%"> HOUSE # AND STREET : </th>
                      <td class="italic">{{ data.StudentProfile.house_no }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PROVINCE : </th>
                      <td class="italic">{{ data.StudentProfile.province }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> TOWN/CITY : </th>
                      <td class="italic">{{ data.StudentProfile.town }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> BARANGAY : </th>
                      <td class="italic">{{ data.StudentProfile.barangay }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> ZIP CODE : </th>
                      <td class="italic">{{ data.StudentProfile.zip_code }}</td>
                    </tr>
                  </table>
                </div> 
              </div>
              <div class="tab-pane fade show" id="academic">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width: 15%"> DEGREE : </th>
                      <td class="italic">{{ data.Degree.code }} - {{ data.Degree.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> YEAR LEVEL : </th>
                      <td class="italic">{{ data.Student.year_level }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> DEPARTMENT : </th>
                      <td class="italic">{{ data.CollegeDepartmentProgram.CollegeDepartment.Department.code }} :: {{ data.CollegeDepartmentProgram.CollegeDepartment.Department.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PROGRAM : </th>
                      <td class="italic">{{ data.CollegeProgram.code }} :: {{ data.CollegeProgram.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> CURRICULUM : </th>
                      <td class="italic">{{ data.CollegeProgram.code }} :: {{ data.Curriculum.description }} ({{ data.Curriculum.code }})</td>
                    </tr>
                  </table>
                </div> 
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="header-title">REGULAR SUBJECT(s)</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM </label>
              <select class="form-control" ng-model="search.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" ng-change = "filteSubject(search.academic_term_id)">
                <option value=""></option>
              </select>
            </div>
          </div> 
        </div> 
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-lg-12">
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
                      <th class="text-center" style="width: 8%"> Status </th>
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
                      <td class="text-left">{{ sub.CourseSchedule.status }}</td>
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
