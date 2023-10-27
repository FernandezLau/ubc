<?php if (hasAccess('student cor cog/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">STUDENT REGISTRATION DETAILS</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('student cor cog/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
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
        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th class="w10px" style="width: 50px">NO.</th>
                  <th>YEAR AND TERM</th>
                  <th>TEMPLATE OF FEES</th>
                  <th>ACADEMIC TERM</th>
                  <th>ASSESS FEE</th>
                  <th style="width: 150px">ACTION</th>
                </tr>
              </thead>
              <tbody>
                <!-- <tr ng-repeat="data in datas">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-center">{{ data.year_term }}</td>
                  <td class="text-left">{{ data.template_fees }}</td>
                  <td class="text-left">{{ data.academic_term }}</td>
                  <td class="text-left">{{ data.assess_fee }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student cor cog/print form', $currentUser)): ?>
                        <button ng-click="printAssessment(data.id)" class="btn btn-danger" title="PRINT ASSESSMENT"><i class="fa fa-print"></i></button>
                      <?php endif ?> 
                    </div>
                  </td> 
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="6">No available data</td>
                </tr> -->
                <tr>
                  <td class="text-center"></td>
                  <td class="text-center"></td>
                  <td class="text-left"></td>
                  <td class="text-left"></td>
                  <td class="text-left"></td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student cor cog/print form', $currentUser)): ?>
                        <button ng-click="printReportOfGrade(data.id)" class="btn btn-orange" title="PRINT REPORT OF GRADE"><i class="fa fa-print"></i> GRADES</button>
                      <?php endif ?> 
                    </div>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student cor cog/print form', $currentUser)): ?>
                        <button ng-click="printActualLoad(data.id)" class="btn btn-blue" title="STUDENT ACTUAL LOAD"><i class="fa fa-print"></i></button>
                      <?php endif ?> 
                    </div>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student cor cog/print form', $currentUser)): ?>
                        <button ng-click="printChedActualLoad(data.id)" class="btn btn-danger" title="CHED billing actual load (if credited)"><i class="fa fa-print"></i></button>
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

<style type="text/css">
  
  .btn-orange {
    background-color: orange;
    color: white;

  }

  .btn-blue {
    background-color: blue;
    color: white;

  }

</style>
