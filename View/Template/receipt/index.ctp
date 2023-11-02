<?php if (hasAccess('receipt management/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">RECEIPT MANAGEMENT</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-4 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('receipt management/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchStudentTxt" ng-enter="searchStudent({ search: searchStudentTxt })">
                <sup style="font-color:gray">Press Enter to search</sup> 
              </div>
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

        <div class="col-md-12" ng-show="Student.student_name != null">
          <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
              <tbody>
                <tr>
                  <th class="text-left" style="width: 15%"> STUDENT </th>
                  <td class="text-left uppercase">{{ Student.student_no }} :: {{ Student.student_name }}</td>   
                </tr>
                <tr>
                  <th class="text-left"> COLLEGE PROGRAM </th>
                  <td class="text-left uppercase">{{ Student.program }}</td>   
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th class="w10px" style="width: 50px">NO.</th>
                  <th>REFERENCE NO</th>
                  <th>PAYOR</th>
                  <th>COLLECTING OFFICER</th>
                  <th >ACADEMIC TERM</th>
                  <th>TRANSACTION DATE</th>
                  <th>TRANSACTION TYPE</th>
                  <th>O.R SIGNATORY</th>
                  <th class="w90px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in datas">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-center">{{ data.ref_no }}</td>
                  <td class="text-center uppercase">{{ data.payor }}</td>
                  <td class="text-center uppercase">{{ data.cashier }}</td>
                  <td class="text-center uppercase">{{ data.academic_term }}</td>
                  <td class="text-center">{{ data.transaction_date }}</td>
                  <td class="text-center">{{ data.transaction_type }}</td>
                  <td class="text-center">{{ data.or_signatory }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('receipt management/print', $currentUser)): ?>
                        <a href="javascript:void(0)" class="btn btn-primary" title="PRINT CERTIFICATE"><i class="fa fa-print"></i></a>
                      <?php endif ?>
                      <?php if (hasAccess('receipt management/print', $currentUser)): ?>
                        <a href="javascript:void(0)" class="btn btn-info" title="PRINT OFFICIAL RECEIPT"><i class="fa fa-print"></i></a>
                      <?php endif ?>  
                      <?php if (hasAccess('receipt management/edit', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="editOR(data)" class="btn btn-warning" title="EDIT RECEIPT NO"><i class="fa fa-edit"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('receipt management/edit', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="editORDetails(data)" class="btn btn-primary" title="EDIT OR DETAILS"><i class="fa fa-edit"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('receipt management/delete', $currentUser)): ?>
                      <a href="javascript:void(0)" ng-click="void(data)" class="btn btn-danger" title="VOID"><i class="fa fa-trash"></i></a>
                      <?php endif ?> 
                    </div>
                  </td> 
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="9">No available data</td>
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
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt })"><sub>&raquo;&raquo;</sub> </a>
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


<div class="modal fade" id="account-fees">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit OR Details </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="edit_account_fees">

                   <div class="form-inline p-3">
                        <div class="form-group px-2">
                            <label for="input1" class="mr-2">ACCOUNT:</label>
                            <select style="width:200px;" selectize ng-model="adata.account_id" ng-options="opt.id as opt.value for opt in accounts" data-validation-engine="validate[required]">
                          <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group px-2">
                            <label for="input2" class="mr-2">AMOUNT:</label>
                            <input type="text" ng-model="adata.amount" decimal class="form-control" >
                        </div>
                        <button type="button" ng-click="addORDetail(adata)" class="btn btn-success"><i class="fa fa-plus"></i></button>
                    </div>

                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                          <thead>
                            <tr class="bg-info">
                              <th style="width: 15px;">ID</th>
                              <th class="text-center"> ACOUNT </th>
                              <th class="text-center"> AMOUNT </th>
                              <th class="w90px"></th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr ng-repeat="subs in payment_details">
                              <td class="text-center uppercase">{{subs.id}}</td>
                              <td class="text-center uppercase">{{subs.Account.code}} :: {{subs.Account.name}}</td>
                              <td class="text-center uppercase"><input ng-change="getAmount($index,subs.actual_payment)" class="form-control" type="text" decimal ng-model="subs.actual_payment"></td>
                              <td class="text-center">
                                <div class="btn-group btn-group-xs">
                                  <?php if (hasAccess('receipt management/delete', $currentUser)): ?>
                                  <a href="javascript:void(0)" ng-click="removeORDetail($index)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                                  <?php endif ?> 
                                </div>
                              </td>
                            </tr>
                            <tr ng-if="payment_details == '' || payment_details == null">
                              <td class="text-center" colspan="12">No data available.</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
                <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateORDetails(payment_details)">SAVE</button>
            </div>
        </div>
    </div>
</div>

<?php echo $this->element('modals/search/searched-student-modal') ?>
