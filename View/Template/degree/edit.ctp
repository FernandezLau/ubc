<?php if (hasAccess('degree management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT DEGREE </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Degree.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Degree.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SHORT NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Degree.short_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DEFAULT FEES <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Degree.fee_id" ng-options="opt.id as opt.value for opt in fees" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> ADD/DROP/CHANGE FEES <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Degree.add_drop_change_fee_id" ng-options="opt.id as opt.value for opt in fees" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12" >
              <div class="form-group">
                <label> CLOSE YEAR TERM SUBJECTS <i> Students are not allowed to select subjects from other year term. </i> <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Degree.close" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">TRUE</option>
                  <option value="0">FALSE</option>
                </select>
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Degree.active" data-validation-engine="validate[required]">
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
              <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE </button>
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


          

