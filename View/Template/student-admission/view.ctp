<?php if (hasAccess('student admission management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT ADMISSION INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> APPLICATION NO. : </th>
                  <td class="italic">{{ data.StudentApplicant.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE APPLIED : </th>
                  <td class="italic">{{ data.StudentApplicant.date }}</td>
                </tr>
                <tr>
                  <th class="text-right"> FIRST NAME : </th>
                  <td class="italic">{{ data.StudentApplicant.first_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MIDDLE NAME : </th>
                  <td class="italic">{{ data.StudentApplicant.middle_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> LAST NAME : </th>
                  <td class="italic">{{ data.StudentApplicant.last_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COLLEGE : </th>
                  <td class="italic">{{ data.College.code }} - {{ data.College.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> GENDER : </th>
                  <td class="italic">{{ data.StudentApplicant.gender }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE OF BIRTH : </th>
                  <td class="italic">{{ data.StudentApplicant.date_of_birth }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ADDRESS : </th>
                  <td class="italic">{{ data.StudentApplicant.house_no }} {{ data.StudentApplicant.barangay }} {{ data.StudentApplicant.town }} {{ data.StudentApplicant.province }} {{ data.StudentApplicant.zip_code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MONTHLY FAMILY INCOME : </th>
                  <td class="italic">{{ data.Degree.code }} - {{ data.Degree.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DEGREE : </th>
                  <td class="italic">{{ data.Degree.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> EMAIL : </th>
                  <td class="italic">{{ data.StudentApplicant.email }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CONTACT NO. : </th>
                  <td class="italic">{{ data.StudentApplicant.contact_no }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('student admission management/admit', $currentUser)): ?> 
                <button class="btn btn-success btn-min" ng-click="admit(data.StudentApplicant)" ng-dsiabled = "data.StudentApplicant.admitted == 1"><i class="fa fa-check"></i> ADMIT </button>
              <?php endif ?>
              <?php if (hasAccess('student admission management/edit', $currentUser)): ?>
                <a href="#/student-admission/edit/{{ data.StudentApplicant.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('student admission management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.StudentApplicant)"><i class="fa fa-trash"></i> DELETE </button>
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
