<?php if (hasAccess('print assessment/view', $currentUser)): ?>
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
                  <th> {{ data.Student.student_no }} :: {{ data.Student.last_name }}, {{ data.Student.first_name }} {{ data.Student.middle_name }}</th>
                </tr>
                <tr>
                  <td>{{ data.CollegeProgram.name }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;"> YEAR & TERM </th>
                    <th class="text-center"> TEMPLATE OF FEES </th>
                    <th class="text-center"> ACADEMIC TERM</th>
                    <th class="text-center"> ASSESS FEE </th>
                    <th class="text-center"> ACTIONS </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center uppercase"> {{ data.StudentLedger.primary_refno }} </td>
                    <td class="text-center uppercase"> {{ data.StudentLedger.transaction_date }} </td>
                    <td class="text-center uppercase">{{ data.StudentLedger.debit | number : 2 }}</td>
                    <td class="text-left uppercase">{{ data.StudentLedger.credit | number : 2 }}</td>
                    <td class="text-center">{{ data.StudentLedger.balance | number : 2 }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('print assessment/print form', $currentUser)): ?>
                          <button ng-click="printAssessment(data.id)" class="btn btn-danger" title="PRINT ASSESSMENT"><i class="fa fa-print"></i></button>
                        <?php endif ?> 
                      </div>
                    </td>
                  </tr>
                  <tr ng-if="datas == '' || datas == null">
                    <td class="text-center" colspan="7">No data available.</td>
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
