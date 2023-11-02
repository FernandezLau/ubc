<?php if (hasAccess('faculty load and accounts/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h4 class="header-title">FACULTY MANAGEMENT MODULE</h4>
        <div class="clearfix"></div><hr>
        <h6>Manage Faculty Load and Accounts.</h6>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>ACADEMIC TERM</label>
              <select class="form-control" ng-model="search.term_id" ng-options="opt.id as opt.value for opt in academic_terms">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label>COLLEGE</label>
              <select class="form-control" ng-model="search.college_id" ng-options="opt.id as opt.value for opt in colleges">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label>DESIGNATION CATEGORY</label>
              <select class="form-control" ng-model="search.designation_id" ng-options="opt.id as opt.value for opt in designations">
                <option value=""></option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h4 class="header-title">FACULTY CENTER ACCOUNTS</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('print faculty accounts/print', $currentUser)): ?>
                <a ng-click="print_faculty_accounts()" class="btn btn-primary btn-sm btn-min"><i class="fa fa-print"></i> PRINT FACULTY ACCOUNTS </a>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h4 class="header-title">SUMMARIZED FACULTY WORKLOAD BY INDIVIDUAL FACULTY</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('print faculty accounts/view by college', $currentUser)): ?>
                <a ng-click="view_by_college()" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> VIEW BY COLLEGE </a>
              <?php endif ?>
              <?php if (hasAccess('print faculty accounts/print by college', $currentUser)): ?>
                <a ng-click="print_by_college()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PRINT BY COLLEGE </a>
              <?php endif ?>
              <?php if (hasAccess('print faculty accounts/export by college', $currentUser)): ?>
                <a ng-click="export_by_college()" class="btn btn-warning btn-sm btn-min"><i class="fa fa-file-excel-o"></i> EXPORT BY COLLEGE </a>
              <?php endif ?>
              <?php if (hasAccess('print faculty accounts/print all', $currentUser)): ?>
                <a ng-click="print_all_facultyload()" class="btn btn-secondary btn-sm btn-min"><i class="fa fa-print"></i> PRINT ALL </a>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h4 class="header-title">SUMMARIZED FACULTY WORKLOAD DISTRIBUTION BY COLLEGE</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('print faculty accounts/print all', $currentUser)): ?>
                <a ng-click="view_by_college()" class="btn btn-primary btn-sm btn-min"><i class="fa fa-print"></i> VIEW BY COLLEGE </a>
              <?php endif ?>
              <?php if (hasAccess('print faculty accounts/print by college', $currentUser)): ?>
                <a ng-click="print_facultyloading()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PRINT ALL </a>
              <?php endif ?>

              <?php if (hasAccess('print faculty accounts/print by college', $currentUser)): ?>
                <a ng-click="print_facultyloading_bycollege()" class="btn btn-info btn-sm btn-min"><i class="fa fa-print"></i> PRINT BY COLLEGE </a>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">SUMMARIZED FACULTY DESIGNATION</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('print faculty accounts/print', $currentUser)): ?>
                <a ng-click="designation_print()" class="btn btn-primary btn-sm btn-min"><i class="fa fa-eye"></i> PRINT </a>
              <?php endif ?>
              <?php if (hasAccess('print faculty accounts/export', $currentUser)): ?>
                <a ng-click="designation_export()" class="btn btn-info btn-sm btn-min"><i class="fa fa-file-excel-o"></i> EXPORT </a>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<?php echo $this->element('modals/advance-search/advance-search-block') ?>
