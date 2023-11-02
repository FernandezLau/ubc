<?php if (hasAccess('degree management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">DEBIT CREDIT PER ACCOUNT</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">

          	<div class="col-md-6">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-left" colspan="12">ASSESSMENT</th>
                    </tr>
                    <tr>
                      <th class="text-center">#</th>
                      <th class="text-center">ACCOUNT</th>
                      <th class="text-center">DEBIT</th>
                      <th class="text-center">CREDIT</th>
                      <th class="text-center">BALANCE</th>
                    </tr>
                  </thead>
                  <tbody>
                  	<tr ng-repeat="data in datas">
                  		<td class="text-center">{{data.id}}</td>
                  		<td class="text-center">{{data.Account.code}} :: {{data.Account.name}}</td>
                  		<td class="text-center">{{data.debit | number : 2}}</td>
                  		<td class="text-center">{{data.credit | number : 2}}</td>
                  		<td class="text-center">{{data.debit - data.credit | number : 2}}</td>
                  	</tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="col-md-6">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class="bg-info">
                      <th class="text-left" colspan="12">PAYMENT</th>
                    </tr>
                    <tr>
                      <th class="text-center">#</th>
                      <th class="text-center">ACCOUNT</th>
                      <th class="text-center">DEBIT</th>
                      <th class="text-center">CREDIT</th>
                      <th class="text-center">TRANSACTION DATE</th>
                      <th class="text-center">REMARKS</th>
                      <th class="w90px"></th>
                    </tr>
                  </thead>
                  <tbody>
                  	<tr ng-repeat="data in datas">
                  		<td class="text-center">{{data.id}}</td>
                  		<td class="text-center">{{data.Account.code}} :: {{data.Account.name}}</td>
                  		<td class="text-center">{{data.debit | number : 2}}</td>
                  		<td class="text-center">{{data.credit | number : 2}}</td>
                  		<td class="text-center">{{data.transaction_date}}</td>
                  		<td class="text-center">{{data.remarks}}</td>
                  		<td class="text-center">
		                    <div class="btn-group btn-group-xs">
		                      <?php if (hasAccess('debit credit/delete', $currentUser)): ?>
		                      	<button class="btn btn-danger" title="REMOVE"><i class="fa fa-trash"></i></button>
		                      <?php endif ?> 
		                    </div>
		                </td>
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
              <?php if (hasAccess('degree management/debit', $currentUser)): ?>
                <button ng-click="debit(data)" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> DEBIT </button>
               <?php endif ?>
              <?php if (hasAccess('degree management/credit', $currentUser)): ?> 
                <button class="btn btn-info btn-min" ng-click="remove(data.Degree)"><i class="fa fa-edit"></i> CREDIT </button>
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

<div class="modal fade" id="debit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Details </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="add-debit">

                	<div class="row">
			            <div class="col-md-12">
			              <div class="form-group">
			                <label> ACCOUNTS <i class="required">*</i></label>
			                <select class="form-control" ng-model="adata.account_id" ng-options="opt.id as opt.value for opt in account_classifications" data-validation-engine="validate[required]">
			                  <option value=""></option>
			                </select>
			              </div>
			            </div>

			            <div class="col-md-12">
			              <div class="form-group">
			                <label> TRANSACTION <i class="required">*</i></label>
			                <select class="form-control" ng-model="adata.account_classification_id" data-validation-engine="validate[required]">
			                  <option value="SCH">SCHOLAR</option>
			                  <option value="REF">REFUND</option>
			                  <option value="CRE">CREDIT</option>
			                  <option value="DEB">DEBIT</option>
			                </select>
			              </div>
			            </div>

			           	<div class="col-md-12">
			              <div class="form-group">
			                <label> Student Registration No. : </label>
			                <span>202231230</span>
			              </div>
			            </div>
			            <div class="col-md-12">
			              <div class="form-group">
			                <label> Reference No. : </label>
			                <span>123000213</span>
			              </div>
			            </div>
			            <div class="col-md-12">
			              <div class="form-group">
			                <label> Assessment : </label>
			                <input class="form-control" ng-model="adata.assess_fee" type="text" disabled>
			              </div>
			            </div>   
			            <div class="col-md-12">
			              <div class="form-group">
			                <label> Outstanding Balance : </label>
			                <input class="form-control" type="text" ng-model="adata.outstanding_balance" disabled>
			              </div>
			            </div>
			            <div class="col-md-12">
			              <div class="form-group">
			                <label> Debit : <i class="required">*</i></label>
			                <input class="form-control" decimal type="text" data-validation-engine="validate[required]" ng-model="adata.debit">
			              </div>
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
