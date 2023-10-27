<?php if (hasAccess('registration reports/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">REGISTRATION REPORTS</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('registration reports/add', $currentUser)): ?>
                <a href="#/student-details/add" class="btn btn-primary btn-sm btn-min text-white"><i class="fa fa-plus"></i> ADD RECORD </a>
              <?php endif ?> 
              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="print2()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> 2 HE BILLING </a>
              <?php endif ?>
              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="print2a()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> 2A HE BILLING </a>
              <?php endif ?>
              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="print2b()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> 2B HE BILLING </a>
              <?php endif ?>
              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="printCor()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> COR DATA ELEMENTS </a>
              <?php endif ?>
              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="printFree()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> FREE HE BILLING </a>
              <?php endif ?>
              <a href="javascript:void(0)" class="btn btn-success  btn-min" ng-click="advance_search()"><i class="fa fa-search"></i> ADVANCE SEARCH</a>
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-5">
              <div class="form-group">
                <label>REPORT TYPES</label>
                <div class="row">
                  <div class="col-md-9">
                    <select class="form-control" ng-model="report_id" data-validation-engine="validate[required]">
                      <option value="" disabled>Select Report to print</option>
                      <option value="0">ENROLLMENT REPORT</option>
                      <option value="1">LIST OF ENROLLED STUDENTS</option>
                      <option value="2">ENROLLED STUDENTS REPORT</option>
                      <option value="3">SUMMARY REPORT OF ENROLLMENT</option>
                      <option value="4">SUMMARY REPORT OF REGISTRATION (ALL REGISTRATION):: Available only on printing</option>
                      <option value="5">REPORT ON ENROLLMENT</option>
                      <option value="6">GEOGRAPHICAL DISTRIBUTION REPORT OF ENROLLMENT</option>
                      <option value="7">STUDENT DIRECTORY</option>
                      <option value="8">ADMISSION REPORT</option>
                      <option value="9">LIST OF OFFICIALLY DROPPED</option>
                      <option value="10">LIST OF CHANGING TRANSACTION</option>
                      <option value="11">LIST OF ADDING TRANSACTION</option>
                      <option value="12">WEIGHTED ENROLLED UNITS</option>
                      <option value="13">LIST OF UNOFFICIALLY ENROLLED STUDENTS</option>
                      <option value="14">LIST OF SCHOLARS BY SCHOLARSHIP</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                      <a ng-click="printReports(report_id)" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> PRINT REPORT</a>
                    <?php endif ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">

              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="printFreeTuition()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> Free Tuition Report </a>
              <?php endif ?>

              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="printTesReport()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> Print TES Beneficiary Report </a>
              <?php endif ?>

              <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                <a ng-click="printStudentList()" class="btn btn-info btn-sm btn-min text-white"><i class="fa fa-print"></i> Print Student List</a>
              <?php endif ?>

            </div>

          </div>
        </div>

      

        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th class="w10px" style="width: 50px">NO.</th>
                  <th style="width: 150px">STUDENT NO.</th>
                  <th>LAST NAME</th>
                  <th>FIRST NAME</th>
                  <th>MIDDLE NAME</th>
                  <th>COLLEGE</th>
                  <th>PROGRAM</th>
                  <th>DEPARTMENT</th>
                  <th>YEAR LEVEL</th>
                  <th># OF REGISTRATION</th>
                  <th>REGULAR</th>
                  <th>ACTIVE</th>
                  <th style="width: 150px">ACTION</th>
                </tr>
              </thead>
              <tbody>
                <tr >
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-center">{{ data.student_no }}</td>
                  <td class="text-left">{{ data.last_name }}</td>
                  <td class="text-left">{{ data.first_name }}</td>
                  <td class="text-left">{{ data.middle_name }}</td>
                  <td class="text-left">{{ data.college }}</td>
                  <td class="text-left">{{ data.program_name }}</td>
                  <td class="text-left">{{ data.department_name }}</td>
                  <td class="text-center">{{ data.year_level }}</td>
                  <td class="text-center">{{ data.no_registration }}</td>
                  <td class="text-center">{{ data.regular }}</td>
                  <td class="text-center">{{ data.active }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                        <a ng-click="printPermanent()" class="btn btn-danger"><i class="fa fa-print"></i> </a>
                      <?php endif ?> 
                      <?php if (hasAccess('registration reports/print', $currentUser)): ?>
                        <a ng-click="printEvaluation()" class="btn btn-info"><i class="fa fa-print"></i> </a>
                      <?php endif ?> 
                    </div>
                  </td> 
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
          <div class="col-md-12">
            <ul class="pagination justify-content-center">
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="text-center" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
