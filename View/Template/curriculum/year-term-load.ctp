<?php if (hasAccess('curriculum management/year term load', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW CURRICULUM YEAR LEVEL AND TERM INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.Curriculum.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DESCRIPTION : </th>
                  <td class="italic">{{ data.Curriculum.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> EDUCATIONAL LEVEL : </th>
                  <td class="italic">{{ data.Curriculum.educational_level }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.Curriculum.active_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> LOCKED ? : </th>
                  <td class="italic">{{ data.Curriculum.locked_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> YEAR TERM </th>
                      <th class="text-center" style="width: 15%"> MAX LOAD </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.CurriculumYearLevelTermLoad">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-left">{{ sub.description }}</td>
                      <td class="text-center">
                        <input type="text" class="form-control text-center" ng-model="sub.max_load" decimal>
                      </td>
                    </tr>
                    <tr ng-if="data.CurriculumYearLevelTermLoad == ''">
                      <td class="text-center" colspan="3">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>  
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-danger btn-min btn-sm" ng-click="cancel();"><i class="fa fa-warning"></i> CANCEL </button>
              <button class="btn btn-primary btn-min btn-sm" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE </button>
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
