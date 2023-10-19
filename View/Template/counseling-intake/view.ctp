<?php if (hasAccess('counseling intake management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW COUNSELING INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> STUDENT NAME : </th>
                  <td class="italic">{{ data.CounselingIntake.student_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL : </th>
                  <td class="italic">{{ data.CounselingIntake.year_level_term }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CONTACT NO : </th>
                  <td class="italic">{{ data.CounselingIntake.contact_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE OF BIRTH : </th>
                  <td class="italic">{{ data.CounselingIntake.birth_date }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CURRENT ADDRESS : </th>
                  <td class="italic">{{ data.CounselingIntake.address }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PLACE OF BIRTH : </th>
                  <td class="italic">{{ data.CounselingIntake.birth_place }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('counseling intake management/edit', $currentUser)): ?>
                <a href="#/counseling-intake/edit/{{ data.CounselingIntake.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('counseling intake management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.CounselingIntake)"><i class="fa fa-trash"></i> DELETE </button>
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
