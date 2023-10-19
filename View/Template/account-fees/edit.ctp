<?php if (hasAccess('account fees management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT ACCOUNT FEES</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> ACCOUNT NAME <i class="required">*</i></label>
                <select class="form-control" ng-model="data.AccountFee.account_id" ng-options="opt.id as opt.value for opt in accounts" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> FEE AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.AccountFee.amount" decimal data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> EFFECTIVITY DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.AccountFee.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.AccountFee.active" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">TRUE</option>
                  <option value="0">FALSE</option>
                </select>
              </div>
            </div>
          </div>  
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> UPDATE </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>


          

