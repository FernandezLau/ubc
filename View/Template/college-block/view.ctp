<?php if (hasAccess('college block management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW COLLEGE BLOCK INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.CollegeBlock.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACADEMIC TERM : </th>
                  <td class="italic">{{ data.AcademicTerm.school_year }} - {{ data.AcademicTerm.semester }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COLLEGE : </th>
                  <td class="italic">{{ data.College.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DEPARTMENT : </th>
                  <td class="italic">{{ data.CollegeDepartment.Department.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PROGRAM : </th>
                  <td class="italic">{{ data.CollegeDepartmentProgram.CollegeProgram.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> TYPE : </th>
                  <td class="italic">{{ data.CollegeBlock.type }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL : </th>
                  <td class="italic">{{ data.CollegeBlock.year_level }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CURRICULUM PLACEMENT : </th>
                  <td class="italic">{{ data.YearLevelTerm.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SIZE : </th>
                  <td class="italic">{{ data.CollegeBlock.size }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SIZE LIMIT : </th>
                  <td class="italic">{{ data.CollegeBlock.size_limit }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.CollegeBlock.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('college program management/edit', $currentUser)): ?>
                <a href="#/college-block/edit/{{ data.CollegeBlock.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('college program management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.CollegeBlock)"><i class="fa fa-trash"></i> DELETE </button>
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
