<?php if (hasAccess('assessment billing/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW ASSESSMENT BILLING INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.StudentBilling.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> STUDENT NO. : </th>
                  <td class="italic">{{ data.Student.student_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> STUDENT NAME : </th>
                  <td class="italic">{{ data.Student.full_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE : </th>
                  <td class="italic">{{ data.StudentBilling.date }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <h5 class="table-top-title mb-2"> LIST OF BILLINGS </h5>
          </div>
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> ACCOUNT CODE </th>
                      <th class="text-center" style="width: 15%"> AMOUNT </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.StudentBillingSub">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-left">{{ sub.code }}</td>
                      <td class="text-right">{{ sub.amount | number : 2 }}</td>
                    </tr>
                    <tr ng-if="data.StudentBillingSub == ''">
                      <td class="text-center" colspan="4">No data available.</td>
                    </tr>
                    <tr ng-if="data.StudentBillingSub != ''">
                      <th class="text-left" colspan="2">TOTAL</th>
                      <td class="text-right">{{ data.StudentBilling.total | number : 2 }}</td>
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
              <?php if (hasAccess('assessment billing/print', $currentUser)): ?> 
                <button class="btn btn-info btn-min" ng-click="print(data.StudentBilling.id)"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <?php if (hasAccess('assessment billing/edit', $currentUser)): ?>
                <a href="#/student-billing/edit/{{ data.StudentBilling.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('assessment billing/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.StudentBilling)"><i class="fa fa-trash"></i> DELETE </button>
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
