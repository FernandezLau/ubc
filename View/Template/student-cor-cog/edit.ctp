<?php if (hasAccess('academic term management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT ACADEMIC TERM</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> SCHOOL YEAR <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.AcademicTerm.school_year" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> SEMESTER <i class="required">*</i></label>
                <select class="form-control" ng-model="data.AcademicTerm.semester" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1st Semester">1st Semester</option>
                  <option value="2nd Semester">2nd Semester</option>
                  <option value="Summer">Summer</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CHORONOLOGICAL ORDER
                  <i class="required">*</i>&emsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="before_yes_change()" ng-model="data.AcademicTerm.before_yes"> Before
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="last_yes_change()" ng-model="data.AcademicTerm.last_yes"> Last
                </label>
                <select class="form-control" ng-model="data.AcademicTerm.chronological_order_id" ng-disabled = "data.AcademicTerm.order_disable" ng-options="opt.id as opt.value for opt in academic_terms">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.AcademicTerm.active" data-validation-engine="validate[required]">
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


          

