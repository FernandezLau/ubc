<?php if (hasAccess('debit credit/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">DEBIT CREDIT MANAGEMENT</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-4 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('debit credit/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4">
              <div class="input-group-prepend">
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchStudentTxt" ng-enter="searchStudent({ search: searchStudentTxt })">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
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

        <div class="clearfix"></div><hr ng-hide="Student.student_name == undefined">

        <div class="col-md-12" ng-hide="Student.student_name == undefined">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px;">
              <h4>{{Student.student_no}} :: {{Student.student_name}}</h4>
            </div>
          </div>
        </div>

        <div class="col-md-12" ng-hide="Student.student_name == undefined">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px;">
              <h5 style="color:hotpink;">{{Student.program}}</h5>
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
                  <th>REFERENCE NO.</th>
                  <th>ACADEMIC TERM</th>
                  <th>TRANSACTION</th>
                  <th>ASSESS FEE</th>
                  <th>SCHOLARSHIP</th>
                  <th>PAYMMENT INFO</th>
                  <th>OUTSTANDING BALANCE</th>
                  <th>VALIDATED?</th>
                  <th>VALDIATION</th>
                  <th>VALDIATED BY</th>
                  <th class="w90px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in datas">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-center">{{ data.payment_refno }}</td>
                  <td class="text-center">{{ data.academic_term }}</td>
                  <td class="text-center">{{ data.transaction }}</td>
                  <td class="text-center">{{ data.assess_fee }}</td>
                  <td class="text-center">{{ data.scholarship }}</td>
                  <td class="text-center">{{ data.payment }}</td>
                  <td class="text-center">{{ data.outstanding_balance }}</td>
                  <td class="text-center">{{ data.is_valid }}</td>
                  <td class="text-center">{{ data.validation }}</td>
                  <td class="text-center">{{ data.validated_by }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('debit credit/view', $currentUser)): ?>
                      	<a href="#/debit-credit/per-account/{{ data.id }}/{{ data.payment_id }}" class="btn btn-success" title="DEBIT-CREDIT/ACCOUNT"><i class="fa fa-eye"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('debit credit/view', $currentUser)): ?>
                        <a href="#/debit-credit/bulk-crediting/{{ data.id }}" class="btn btn-info" title="BULK CREDITING"><i class="fa fa-eye"></i></a>
                      <?php endif ?>
                    </div>
                  </td> 
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="12">No available data</td>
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
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, term_id: term_id, college_id: college_id, department_id: department_id, program_id: program_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, term_id: term_id, college_id: college_id, department_id: department_id, program_id: program_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, term_id: term_id, college_id: college_id, department_id: department_id, program_id: program_id })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, term_id: term_id, college_id: college_id, department_id: department_id, program_id: program_id })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, term_id: term_id, college_id: college_id, department_id: department_id, program_id: program_id })"><sub>&raquo;&raquo;</sub> </a>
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

<?php echo $this->element('modals/search/searched-student-modal') ?>

