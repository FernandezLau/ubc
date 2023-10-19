 <?php if (hasAccess('enrollment schedule management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">NEW ENROLLMENT SCHEDULE</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
          	<div class="col-md-12">
              <div class="form-group">
                <label> ACADEMIC TERM <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.EnrollmentSchedule.academic_term_id" ng-options="opt.id as opt.value for opt in academic_term_list" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ENROLLMENT SCHEDULE (FROM) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.enroll_sched_from" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ENROLLMENT SCHEDULE (TO) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.enroll_sched_to" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ADDING / CHANGING / DROPPING (FROM) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.acd_sched_from" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ADDING / CHANGING / DROPPING (TO) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.acd_sched_to" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SELF SCHEDULE (FROM) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.self_sched_from" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> SELF SCHEDULE (TO) <i class="required">*</i></label>
                <input type="text" class="form-control datepicker" ng-model="data.EnrollmentSchedule.self_sched_to" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.EnrollmentSchedule.active" data-validation-engine="validate[required]">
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


          

