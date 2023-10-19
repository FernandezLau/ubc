<?php if (hasAccess('curriculum management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="header-title">VIEW CURRICULUM INFORMATION</div>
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
            <div class="pull-right">
              <?php if (hasAccess('curriculum management/add course', $currentUser)): ?>
                <a href="#/curriculum/add-course/{{ data.Curriculum.id }}" class="btn btn-success btn-min"><i class="fa fa-plus"></i> ADD COURSE </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/year term load', $currentUser)): ?>
                <a href="#/curriculum/year-term-load/{{ data.Curriculum.id }}" class="btn btn-secondary btn-min"><i class="fa fa-eye"></i> YEAR TERM LOAD </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/print', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-info btn-min" ng-click="print_requisites(data.Curriculum.id)"><i class="fa fa-print"></i> PRINT REQUISITES </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/print', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-info btn-min" ng-click="print_fees(data.Curriculum.id)"><i class="fa fa-print"></i> PRINT SPECIAL FEES </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/lock', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-warning btn-min" ng-show = "data.Curriculum.active == 0" ng-click="activate(data.Curriculum)"><i class="fa fa-toggle-off"></i> ACTIVATE </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/unlock', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-warning btn-min" ng-show = "data.Curriculum.active == 1" ng-click="deactivate(data.Curriculum)"><i class="fa fa-toggle-on"></i> DEACTIVATE </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/lock', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-warning btn-min" ng-show = "data.Curriculum.locked == 0" ng-click="lock(data.Curriculum)"><i class="fa fa-lock"></i> LOCK </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/unlock', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-warning btn-min" ng-show = "data.Curriculum.locked == 1" ng-click="unlock(data.Curriculum)"><i class="fa fa-unlock"></i> UNLOCK </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/edit', $currentUser)): ?>
                <a href="#/curriculum/edit/{{ data.Curriculum.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.Curriculum)"><i class="fa fa-trash"></i> DELETE </button>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="header-title">COURSES</div>
        <div class="clearfix"></div><hr>
        <div class="col-md-4">
          <div class="form-group">
            <label> YEAR LEVEL AND TERM </label>
            <select class="form-control" ng-model="year_term_id" ng-options="opt.id as opt.value for opt in year_terms" ng-change = "getRecords(year_term_id)">
              <option value=""></option>
            </select>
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
                    <th class="text-center" style="width: 15%"> COURSE CODE </th>
                    <th class="text-center"> COURSE TITLE </th>
                  <th style="width: 120px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.CurriculumCourse">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left">{{ sub.code }}</td>
                    <td class="text-left">{{ sub.title }}</td>
                    <td class="w90px text-center">
                      <?php if (hasAccess('curriculum management/view course', $currentUser)): ?>
                        <a href="#/curriculum/view-course/{{ sub.id }}" class="btn btn-xs btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                      <?php endif ?>
                      <?php if (hasAccess('curriculum management/delete course', $currentUser)): ?>
                        <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeCourse(sub)" title="REMOVE"><i class="fa fa-trash"></i></a>
                      <?php endif ?>
                    </td>
                  </tr>
                  <tr ng-if="data.CurriculumCourse == ''">
                    <td class="text-center" colspan="4">No data available.</td>
                  </tr>
                </tbody>
              </table>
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
