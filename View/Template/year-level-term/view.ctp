<?php if (hasAccess('year level and term management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW YEAR LEVEL AND TERM INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> DESCRIPTION : </th>
                  <td class="italic">{{ data.YearLevelTerm.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> EDUCATIONAL LEVEL : </th>
                  <td class="italic">{{ data.YearLevelTerm.educational_level }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CHRONOLOGICAL ORDER : </th>
                  <td class="italic">{{ data.YearLevelTerm.chronological_order }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL : </th>
                  <td class="italic">{{ data.YearLevelTerm.year_level }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.YearLevelTerm.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('year level and term management/edit', $currentUser)): ?>
                <a href="#/year-level-term/edit/{{ data.YearLevelTerm.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('year level and term management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.YearLevelTerm)"><i class="fa fa-trash"></i> DELETE </button>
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
