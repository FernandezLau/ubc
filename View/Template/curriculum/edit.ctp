<?php if (hasAccess('curriculum management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT CURRICULUM</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Curriculum.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.Curriculum.description" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> EDUCATIONAL LEVEL <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Curriculum.educational_level" data-validation-engine="validate[required]">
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
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Curriculum.active" data-validation-engine="validate[required]">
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


          

