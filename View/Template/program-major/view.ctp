<?php if (hasAccess('program major management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW PROGRAM MAJOR INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.ProgramMajor.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PROGRAM : </th>
                  <td class="italic">{{ data.CollegeProgram.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SHORT NAME : </th>
                  <td class="italic">{{ data.ProgramMajor.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DISCIPLINE : </th>
                  <td class="italic">{{ data.ProgramMajor.discipline }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DESCRIPTION : </th>
                  <td class="italic">{{ data.ProgramMajor.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.ProgramMajor.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('program major management/edit', $currentUser)): ?>
                <a href="#/program-major/edit/{{ data.ProgramMajor.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('program major management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.ProgramMajor)"><i class="fa fa-trash"></i> DELETE </button>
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
