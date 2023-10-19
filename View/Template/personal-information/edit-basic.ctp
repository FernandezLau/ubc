
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT BASIC INFORMATION</div>
        <div class="clearfix"></div><hr>
        <form id="form">

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> ID NUMBER <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Student.student_no" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> FAMILY NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Student.last_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> GIVEN NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Student.first_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> MIDDLE NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Student.middle_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> GENDER<i class="required">*</i></label>
                <select class="form-control" ng-model="data.Student.gender" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="MALE">MALE</option>
                  <option value="FEMALE">FEMALE</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> NATIONALITY <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentProfile.nationality" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> PERSONAL EMAIL <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Student.email" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> MOBILE NO <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentProfile.contact_no" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE OF BIRTH <i class="required">*</i></label>
                <input type="test" class="form-control datepicker" ng-model="data.Student.date_of_birth" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> PLACE OF BIRTH <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentProfile.place_of_birth" data-validation-engine="validate[required]">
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

<script>
$('#form').validationEngine('attach');
</script>
