
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT ADDRESS INFORMATION</div>
        <div class="clearfix"></div><hr>

        <form id="form">

          <div class="col-md-12">
            <div class="form-group">
              <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="address_yes_change()" ng-model="data.StudentProfile.address_yes"><label>&nbsp;Check the box for the address not included in the list below.</label> 
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> HOUSE # AND STREET <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.house_no" data-validation-engine="validate[required]">
            </div>
          </div>
          <div ng-show = "data.StudentProfile.address_yes">

            <div class="col-md-12">
              <div class="form-group">
                <label> PROVINCE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.province" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label> TOWN/CITY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.town" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label> BARANGAY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.barangay" data-validation-engine="validate[required]">
              </div>
            </div>
            
          </div>
          <div ng-show = "!data.StudentProfile.address_yes">
            <div class="col-md-12">
              <div class="form-group">
                <label> PROVINCE <i class="required">*</i></label>
                <select selectize ng-model="data.StudentProfile.province_id" ng-options="opt.id as opt.value for opt in provinces" ng-change = "getTown(data.StudentProfile.province_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TOWN/CITY <i class="required">*</i></label>
                <select selectize ng-model="data.StudentProfile.town_id" ng-options="opt.id as opt.value for opt in towns" ng-change = "getBarangay(data.StudentProfile.town_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> BARANGAY <i class="required">*</i></label>
                <select selectize ng-model="data.StudentProfile.barangay_id" ng-options="opt.id as opt.value for opt in barangays" ng-change = "fillBrgy(data.StudentProfile.barangay_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ZIP CODE <i class="required">*</i></label>
              <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.zip_code" data-validation-engine="validate[required]">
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

<script>
$('#form').validationEngine('attach');
</script>
