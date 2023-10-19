<?php if (hasAccess('account set management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW ACCOUNT SET INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> ACCOUNT CODE : </th>
                  <td class="italic">{{ data.AccountSet.code }}</td>
                </tr>
                <tr>
                  <th class="text-right" style="width:15%"> ACCOUNT NAME : </th>
                  <td class="italic">{{ data.AccountSet.name }}</td>
                </tr>
                <tr>
                  <th class="text-right" style="width:15%"> ACCOUNT SHORT NAME : </th>
                  <td class="italic">{{ data.AccountSet.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.AccountSet.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('account set management/edit', $currentUser)): ?>
                <a href="#/account-set/edit/{{ data.AccountSet.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('account set management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.AccountSet)"><i class="fa fa-trash"></i> DELETE </button>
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
