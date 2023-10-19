<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title"> {{ data.Student.student_no }}::{{ data.Student.proper_name }} </h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              <button type="button" class="btn btn-danger btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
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
                  <th>TRANSACTION DATE</th>
                  <th>DEBIT</th>
                  <th>CREDIT</th>
                  <th>BALANCE</th>
                  <th>TRANSACTION</th>
                </tr>
              </thead>
              <tbody ng-repeat="tmp in data.StudentRegistration">
                <tr>
                  <th class="text-center" colspan="7">{{ tmp.title }}</th>
                </tr>
                <tr ng-repeat="ledger in tmp.StudentLedger">
                  <td class="w10px" style="width: 50px">{{ $index + 1 }}</td>
                  <td class="text-center">{{ ledger.primary_refno }}</td>
                  <td class="text-center">{{ ledger.transaction_date }}</td>
                  <td class="text-right">{{ ledger.debit | number : 2 }}</td>
                  <td class="text-right">{{ ledger.credit | number : 2 }}</td>
                  <td class="text-right">{{ ledger.balance }}</td>
                  <td class="text-left">{{ ledger.remarks_tmp }}</td>
                </tr>
              </tbody>
              <tr ng-show="data.StudentRegistration == null || data.StudentRegistration == ''">
                <td colspan="7">No available data</td>
              </tr>
              <tr>
                <tr class="bg-info">
                  <th class="w10px" style="width: 50px">NO.</th>
                  <th>REFERENCE NO.</th>
                  <th>TRANSACTION DATE</th>
                  <th>DEBIT</th>
                  <th>CREDIT</th>
                  <th>BALANCE</th>
                  <th>TRANSACTION</th>
                </tr>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
