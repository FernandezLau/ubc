<?php if (hasAccess('college department program management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT COLLEGE DEPARTMENT PROGRAM</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE DEPARTMENT <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.CollegeDepartmentProgram.college_department_id" ng-options="opt.id as opt.value for opt in college_departments" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CURRICULUM <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.CollegeDepartmentProgram.curriculum_id" ng-options="opt.id as opt.value for opt in curriculums" ng-change="getCurriculum(data.CollegeDepartmentProgram.curriculum_id)" 
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE PROGRAM <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.CollegeDepartmentProgram.program_id" ng-options="opt.id as opt.value for opt in college_programs" ng-change="getCollegeProgram(data.CollegeDepartmentProgram.college_program_id)"
                data-validation-engine="validate[required]">
                  <option value=""></option>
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


          

