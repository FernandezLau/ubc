<?php if (hasAccess('counseling intake management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">ADD NEW COUNSELING INTAKE </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">

            <div class="col-md-6">
              <div class="form-group">
                <label> SEARCH STUDENT </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchTxt" ng-enter="searchStudent({ search: searchTxt })">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> STUDENT <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.CounselingIntake.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.CounselingIntake.student_name }}</td>
                    <td style="{{ data.CounselingIntake.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.CounselingIntake.student_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.CounselingIntake.student_name = null; data.CounselingIntake.student_id = null;" ng-init="data.CounselingIntake.student_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> YEAR LEVEL <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CounselingIntake.year_level_term" data-validation-engine="validate[required]">
                 <option value=""></option>
                 <option value="FIRST YEAR">FIRST YEAR</option>
                 <option value="SECOND YEAR">SECOND YEAR</option></option>
                 <option value="THIRD YEAR">THIRD YEAR</option>
                 <option value="FOURTH YEAR">FOURTH YEAR</option>
               </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> CONTACT NO <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CounselingIntake.contact_no" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> DATE OF BITH <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CounselingIntake.birth_date" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> CURRENT ADDRESS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CounselingIntake.address" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label> PLACE OF BIRTH <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.CounselingIntake.birth_place" data-validation-engine="validate[required]">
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
<?php echo $this->element('modals/search/searched-student-modal') ?>


          

