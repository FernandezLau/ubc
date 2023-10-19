<?php if (hasAccess('chart of account/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW COLLEGE PROGRAM INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.ChartOfAccount.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> NAME : </th>
                  <td class="italic">{{ data.ChartOfAccount.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SHORT NAME : </th>
                  <td class="italic">{{ data.ChartOfAccount.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACCOUNT GROUP : </th>
                  <td class="italic">{{ data.AccountGroup.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACCOUNT CLASSIFICATION : </th>
                  <td class="italic">{{ data.AccountClassification.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACCOUNT CATEGORY : </th>
                  <td class="italic">{{ data.AccountCategory.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACCOUNT SET : </th>
                  <td class="italic">{{ data.AccountSet.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> FIXED AMOUNT ? : </th>
                  <td class="italic">{{ data.ChartOfAccount.fixed_amount_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.ChartOfAccount.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('chart of account/edit', $currentUser)): ?>
                <a href="#/chart-of-account/edit/{{ data.ChartOfAccount.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('chart of account/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.ChartOfAccount)"><i class="fa fa-trash"></i> DELETE </button>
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
