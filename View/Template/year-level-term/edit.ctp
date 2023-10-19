<?php if (hasAccess('year level and term management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT YEAR LEVEL AND TERM</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.YearLevelTerm.description" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> EDUCATIONAL LEVEL <i class="required">*</i></label>
                <select class="form-control" ng-model="data.YearLevelTerm.educational_level" ng-change = "getOrder(data.YearLevelTerm.educational_level)" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="Elementary School">Elementary School</option>
                  <option value="High School">High School</option>
                  <option value="College(Semestral)">College(Semestral)</option>
                  <option value="College(Trimestral)">College(Trimestral)</option>
                  <option value="Post-Baccalaureate">Post-Baccalaureate</option>
                  <option value="Graduate School">Graduate School</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CHORONOLOGICAL ORDER
                  <i class="required">*</i>&emsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="before_yes_change()" ng-model="data.YearLevelTerm.before_yes"> Before
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="last_yes_change()" ng-model="data.YearLevelTerm.last_yes"> Last
                </label>
                <select class="form-control" ng-model="data.YearLevelTerm.chronological_order_id" ng-disabled = "data.YearLevelTerm.order_disable" ng-options="opt.id as opt.value for opt in year_level_terms">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> YEAR LEVEL <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.YearLevelTerm.year_level" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> SEMESTER </label>
                <select class="form-control" ng-model="data.YearLevelTerm.semester">
                  <option value=""></option>
                  <option value="1st Semester">1st Semester</option>
                  <option value="2nd Semester">2nd Semester</option>
                  <option value="Summer">Summer</option>
                </select>
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.YearLevelTerm.active" data-validation-engine="validate[required]">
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


          

