<?php if (hasAccess('program management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT PROGRAM</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CollegeProgram.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CollegeProgram.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SHORT NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CollegeProgram.short_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.CollegeProgram.description" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NO. OF YEARS <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.CollegeProgram.no_of_years" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TOTAL NO. OF TERMS <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.CollegeProgram.no_of_terms" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> WITH SEPARATE FEES <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeProgram.separate_fees" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">TRUE</option>
                  <option value="0">FALSE</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> PROGRAM TERM <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeProgram.program_term_id" ng-options="opt.id as opt.value for opt in program_terms" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeProgram.college_id" ng-options="opt.id as opt.value for opt in colleges" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CollegeProgram.active" data-validation-engine="validate[required]">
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


          

