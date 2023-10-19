<?php if (hasAccess('college block management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT COLLEGE BLOCK </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CollegeBlock.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ACADEMIC TERM<i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.college_id" ng-options="opt.id as opt.value for opt in colleges" ng-change = "getDepartment(data.CollegeBlock.college_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> DEPARTMENT <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.department_id" ng-options="opt.id as opt.value for opt in college_departments" ng-change = "getProgram(data.CollegeBlock.department_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> PROGRAM <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.program_id" ng-options="opt.id as opt.value for opt in programs" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> TYPE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.type" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="Block">Block</option>
                  <option value="Free/International">Free/International</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> YEAR LEVEL <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.CollegeBlock.year_level" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CURRICULUM PLACEMENT <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.curriculum_id" ng-options="opt.id as opt.value for opt in curriculums" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> SIZE <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.CollegeBlock.size" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SIZE LIMIT <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.CollegeBlock.size_limit" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeBlock.active" data-validation-engine="validate[required]">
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


          

