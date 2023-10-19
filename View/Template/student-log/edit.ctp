<?php if (hasAccess('student log management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT STUDENT LOG</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> STUDENT NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentLog.student_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.StudentLog.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TIME <i class="required">*</i></label>
                 <div class="input-group clockpicker">
                <input type="text" class="form-control" ng-model="data.StudentLog.time" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CORCERN <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentLog.concern" data-validation-engine="validate[required]">
              </div>
            </div>
          </div>
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-primary btn-min" id = "save" ng-click="update();"><i class="fa fa-save"></i> UPDATE </button>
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


          

