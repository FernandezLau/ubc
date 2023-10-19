<?php if (hasAccess('referral slip management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">ADD NEW REFERRAL SLIP </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
          	<div class="col-md-12">
              <div class="form-group">
                <label> CONTROL NO. <i class="required">*</i></label>
                <input disabled type="text" class="form-control" ng-model="data.ReferralSlip.code" data-validation-engine="validate[required]">
              </div>
            </div>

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
                    <td style="{{ data.ReferralSlip.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ReferralSlip.student_name }}</td>
                    <td style="{{ data.ReferralSlip.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.ReferralSlip.student_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.ReferralSlip.student_name = null; data.ReferralSlip.student_id = null;" ng-init="data.ReferralSlip.student_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group">
                <label> COURSE <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.ReferralSlip.course_id" ng-options="opt.id as opt.value for opt in course" ng-change="getCourse(data.ReferralSlip.course_id)"
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            
            <div class="col-md-12">
            <div class="form-group">
              <label> YEAR LEVEL <i class="required">*</i></label>
              <select class="form-control" ng-model="data.ReferralSlip.year" data-validation-engine="validate[required]">
               <option value=""></option>
               <option value="FIRST YEAR">FIRST YEAR</option>
               <option value="SECOND YEAR">SECOND YEAR</option></option>
               <option value="THIRD YEAR">THIRD YEAR</option>
               <option value="FOURTH YEAR">FOURTH YEAR</option>
             </select>
            </div>
          </div>

            <div class="col-md-12">
            <div class="form-group">
              <label> REASON <i class="required">*</i></label>
              <select class="form-control" ng-model="data.ReferralSlip.reason" data-validation-engine="validate[required]">
               <option value=""></option>
               <option value="Absenteeism">Absenteeism</option>
               <option value="Tardiness">Tardiness</option></option>
               <option value="Cutting Classes">Cutting Classes</option>
               <option value="Incomplete Grades">Incomplete Grades</option>
               <option value="Failing Grades">Failing Grades</option>
               <option value="Family Problem">Family Problem</option>
               <option value="Smoking">Smoking</option>
               <option value="Forgery">Forgery</option>
               <option value="Fist Fighting">Fist Fighting</option>
               <option value="Slandering">Slandering</option>
               <option value="Stealing">Stealing</option>
               <option value="Dating">Dating</option>
               <option value="Cheating">Cheating</option>
               <option value="Vandalism">Vandalism</option>
               <option value="Others, pelase specify">Others, pelase specify</option>
             </select>
            </div>
          </div>

          <div class="col-md-12">
              <div class="form-group" ng-show = "data.ReferralSlip.reason == 'Others, pelase specify' ">
                <label> OTHERS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.ReferralSlip.others" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-12">
              <div class="form-group" ng-show = "data.ReferralSlip.reason == 'Absenteeism' ">
                <label> REMARKS <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.ReferralSlip.remarks" data-validation-engine="validate[required]">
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


          

