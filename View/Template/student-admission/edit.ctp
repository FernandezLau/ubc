<?php if (hasAccess('student admission management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT STUDENT ADMISSION </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label> APPLICATION NO. <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.StudentApplicant.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> DATE APPLIED <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.StudentApplicant.date" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> FIRST NAME <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.first_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> MIDDLE NAME <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.middle_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> LAST NAME <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.last_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> COLLEGE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.StudentApplicant.college_id" ng-options="opt.id as opt.value for opt in colleges" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12" >
              <div class="form-group">
                <label> GENDER <i class="required">*</i></label>
                <select class="form-control" ng-model="data.StudentApplicant.gender" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="MALE">MALE</option>
                  <option value="FEMALE">FEMALE</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE OF BIRTH <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.StudentApplicant.date_of_birth" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> HOUSE NO. <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.house_no" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> BARANGAY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.barangay" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> TOWN/CITY <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.town" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> ZIP CODE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.zip_code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> PROVINCE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.province" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label> MONTHLY FAMILY INCOME <i class="required">*</i></label>
                <select class="form-control" ng-model="data.StudentApplicant.income_id" ng-options="opt.id as opt.value for opt in incomes" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> DEGREE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.StudentApplicant.degree_id" ng-options="opt.id as opt.value for opt in degrees"  data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> EMAIL <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.email" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CONTACT NO. <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentApplicant.contact_no" data-validation-engine="validate[required]">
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


          

