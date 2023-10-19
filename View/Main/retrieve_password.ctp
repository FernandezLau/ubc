<!DOCTYPE html>

<html class="no-js" lang="en">

  <?php echo $this->element('header') ?>

  <body ng-app="ehris" ng-controller="RetrievePasswordController">

    <!-- preloader area start -->

    <div id="preloader">

      <div class="loader"></div>

    </div>

    <div class="login-area login-bg">
      <div class="container">
        <div class="login-box" style="min-height: 0">
          <form id = "form">
            <div class="login-form-head">
              <img src="<?php echo $this->base ?>/assets/img/zam.png" width="100%"> 
              <h4>Sign up</h4>
              <p><?php echo $this->Global->Settings('lgu_name'); ?></p>
            </div>
            <div class="panel-body">
              <div class="text-center">
                <h3><i class="fa fa-key fa-4x"></i></h3>
                <h2 class="text-center">Change your password here.</h2>
                <div class="panel-body">
                  <form id="form">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> Temporary Password <i class="required">*</i></label>
                        <input type="text" class="form-control text-center" ng-model="data.tmp_password" data-validation-engine="validate[required]">
                      </div>
                    </div> 
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> New Password <i class="required">*</i></label>
                        <input type="password" class="form-control text-center" ng-model="data.password" data-validation-engine="validate[required]">
                      </div>
                    </div> 
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> Confirm New Password <i class="required">*</i></label>
                        <input type="password" class="form-control text-center" ng-model="data.confirmPassword" data-validation-engine="validate[required]">
                      </div>
                    </div> 
                    <div class="col-md-12">
                      <div class="form-group">
                        <input name="recover-submit" class="btn btn-lg btn-primary btn-block" ng-click = "save()" value="Reset Password" type="submit">
                      </div>
                      <input type="hidden" class="hide" name="token" id="token" value=""> 
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php echo $this->element('offset') ?>

    <?php echo $this->element('scripts') ?>

    <?php echo $this->element('angularjs') ?>

  </body>
  <script type="text/javascript">

    app.controller('RetrievePasswordController', function($scope, $timeout,RetrievePassword, Select) {

      $('#form').validationEngine('attach');

      $scope.data = {}

      $scope.save = function(){

        valid = $("#form").validationEngine('validate');

        if (valid) {

          if ($scope.data.password != $scope.data.confirmPassword) {

            $.gritter.add({

              title: 'Warning!',

              text:  'Password does not match.',

            });

          } else {

            RetrievePassword.save($scope.data, function(e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                window.location = 'login';

              }else{

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

          }

        }

      }

    });

  </script>
</html>
