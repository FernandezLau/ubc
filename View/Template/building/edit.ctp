<?php if (hasAccess('building management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT BUILDING</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Building.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Building.name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SHORT NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Building.short_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.Building.description" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CAMPUS <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.Building.campus_id" ng-options="opt.id as opt.value for opt in campus" ng-change="getCampus(data.Building.campus_id)" 
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.Building.college_id" ng-options="opt.id as opt.value for opt in college" ng-change="getCollege(data.Building.college_id)" 
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> FLOORS <i class="required">*</i></label>
                <input type="number" class="form-control" ng-model="data.Building.floors" number data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Building.active" data-validation-engine="validate[required]">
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


          

