<?php if (hasAccess('shifter and transferee management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">UPDATE STUDENT SHIFTER/TRANSFEREE </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="col-md-12">
                <div class="form-group">
                  <label> TYPE <i class="required">*</i></label>
                  <select class="form-control" ng-model="data.ShifterTransferee.type" data-validation-engine="validate[required]">
                    <option value=""></option>
                    <option value="Shifter">Shifter</option>
                    <option value="Transferee">Transferee</option>
                  </select>
                </div>
              </div> 
              <div class="col-md-12">
                <div class="form-group">
                  <label> OLD STUDENT NO. <i class="required">*</i></label>
                  <input type="text" class="form-control" ng-model="data.ShifterTransferee.student_no" data-validation-engine="validate[required]">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label> OLD CURRICULUM <i class="required">*</i></label>
                  <select class="form-control" ng-model="data.ShifterTransferee.curriculum_id" ng-options="opt.id as opt.value for opt in curriculums" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
                </div>
              </div> 
              <div class="col-md-12">
                <div class="form-group">
                  <label> ACADEMIC TERM <i class="required">*</i></label>
                  <select class="form-control" ng-model="data.ShifterTransferee.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
                </div>
              </div> 
              <div class="col-md-12">
                <div class="form-group">
                  <label> OLD DEPARTMENT(PROGRAM) <i class="required">*</i></label>
                  <select class="form-control" ng-model="data.ShifterTransferee.program_id" ng-options="opt.id as opt.value for opt in programs" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
                </div>
              </div> 
              
            </div>
          </div>  
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-danger btn-min btn-sm" ng-click="cancel();"><i class="fa fa-warning"></i> CANCEL </button>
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


          

