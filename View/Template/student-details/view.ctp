<?php if (hasAccess('student details management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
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
        <div class="col-md-12">
          <div class="clearfix"></div><hr>
        </div>
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('student details management/edit', $currentUser)): ?>
              <a href="#/student-details/edit/{{ data.Student.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
             <?php endif ?>
            <?php if (hasAccess('student details management/delete', $currentUser)): ?> 
              <button class="btn btn-danger btn-min" ng-click="remove(data.Student)"><i class="fa fa-trash"></i> DELETE </button>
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
