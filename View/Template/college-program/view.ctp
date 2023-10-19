<?php if (hasAccess('program management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW PROGRAM INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> COLLEGE CODE : </th>
                  <td class="italic">{{ data.College.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COLLEGE NAME : </th>
                  <td class="italic">{{ data.College.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SHORT NAME : </th>
                  <td class="italic">{{ data.College.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR ESTABLISHED : </th>
                  <td class="italic">{{ data.College.year_established }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CAMPUS : </th>
                  <td class="italic">{{ data.Campus.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ALLOW REGISTRAR TO ENROLL : </th>
                  <td class="italic">{{ data.College.registrar_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ALLOW SELF ENROLL: </th>
                  <td class="italic">{{ data.College.self_enroll_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ALLOW IRREGULAR : </th>
                  <td class="italic">{{ data.College.irregular_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ENROLL BY YEAR LEVEL : </th>
                  <td class="italic">{{ data.College.year_level_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL ALLOWED TO ENROLL : </th>
                  <td class="italic">{{ data.College.year_level_allowed }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.College.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('program management/edit', $currentUser)): ?>
                <a href="#/college/edit/{{ data.College.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('program management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.College)"><i class="fa fa-trash"></i> DELETE </button>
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
