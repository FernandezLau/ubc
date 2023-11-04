<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT PROFILE</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Last Name <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.User.last_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>First Name <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.User.first_name" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Username <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.User.username" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Old Password <i class="required">*</i></label>
                <input type="password" class="form-control" ng-model="data.User.old_password" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>New Password <i class="required">*</i></label>
                <input type="password" class="form-control" ng-model="data.User.password" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Confirm New Password <i class="required">*</i></label>
                <input type="password" class="form-control" ng-model="data.User.confirm_password" data-validation-engine="validate[required]">
              </div>
            </div>
            
            
          </div>
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button type="button" class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE CHANGES </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
