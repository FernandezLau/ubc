<!DOCTYPE html>

<html class="no-js" lang="en">

  <?php echo $this->element('header') ?>

  <body ng-app="ehris" ng-controller="ForgotPasswordController">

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
              <p><?php echo $this->Global->Settings('lgu_name'); ?></p>
            </div>
            <div class="panel-body">
              <div class="text-center">
                <h3><i class="fa fa-lock fa-4x"></i></h3>
                <h2 class="text-center">Forgot Password?</h2>
                <p>You can reset your password here.</p>
                <div class="col-md-12">
                  <form id="form">
                    <div class="form-group">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                        <input id="email" name="email" ng-model = "data.email" class="form-control" placeholder="Email Address" type="email" data-validation-engine="validate[required]">
                      </div>
                    </div>
                    <div class="form-group">
                      <input name="recover-submit" class="btn btn-lg btn-primary btn-block" ng-click = "sendEmail()" value="Reset Password" type="submit">
                    </div>
                    <input type="hidden" class="hide" name="token" id="token" value=""> 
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

    app.controller('ForgotPasswordController', function($scope, $timeout,ForgotPassword, Select) {

      $('#form').validationEngine('attach');

      $scope.data = {}

      $scope.validateEmail = function(value) {

        var input = document.createElement('input');

        input.type = 'email';

        input.required = true;

        input.value = value;

        return typeof input.checkValidity === 'function' ? input.checkValidity() : /\S+@\S+\.\S+/.test(value);

      }

      $scope.sendEmail = function(){

        valid = $("#form").validationEngine('validate');

        if (valid) {

          if($scope.validateEmail($scope.data.email)){

            bootbox.confirm('Are you sure you want to send reset password link ?', function (c) {

              if (c) {

                ForgotPassword.save($scope.data, function(e) {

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

            });

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  'Email is not valid.',

            });

          }

        }

      }

    });

  </script>
</html>
