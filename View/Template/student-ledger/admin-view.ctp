<?php if (hasAccess('student ledger/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT LEDGER INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> STUDENT NO. : </th>
                  <td class="italic">{{ data.Student.student_no }}</td>
                </tr>
                <tr>
                  <th class="text-right" style="width:15%"> STUDENT NAME. : </th>
                  <td class="italic">{{ data.Student.last_name }}, {{ data.Student.first_name }} {{ data.Student.middle_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COLLEGE : </th>
                  <td class="italic">{{ data.College.code }} - {{ data.College.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PROGRAM : </th>
                  <td class="italic">{{ data.CollegeProgram.name }}</td>
                </tr>
              </table>
            </div> 
          </div>
        <div class="col-md-12">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">REFERENCE NO</th>
                    <th class="text-center"> TRANSACTION DATE </th>
                    <th class="text-center"> DEBIT </th>
                    <th class="text-center"> CREDIT </th>
                    <th class="text-center"> BALANCE </th>
                    <th class="text-center"> TRANSACTION </th>
                  </tr>
                </thead>
                <tbody ng-repeat="data in datas">
                  <tr>
                    <th class="text-center uppercase" colspan="6">{{ data.academic_term }}</th>
                  </tr>
                  <tr ng-repeat="subs in data.sub">
                    <td class="text-center uppercase"> {{ subs.primary_refno }} </td>
                    <td class="text-center uppercase"> {{ subs.transaction_date }} </td>
                    <td class="text-center uppercase">{{ subs.debit | number : 2 }}</td>
                    <td class="text-left uppercase">{{ subs.credit | number : 2 }}</td>
                    <td class="text-center">{{ subs.balance | number : 2 }}</td>
                    <td class="text-center">{{ subs.transaction_code }}</td>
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

