<!DOCTYPE html>

<html class="no-js" lang="en">

	<?php echo $this->element('header') ?>

	<body ng-app="ehris" ng-controller="RegisterController">

	  <!-- preloader area start -->

	  <div id="preloader">

	    <div class="loader"></div>

	  </div>

    <div class="login-area login-bg">
      <div class="container">
        <div class="login-box">
          <form id = "form">
            <div class="login-form-head">
            	<img src="<?php echo $this->base ?>/assets/img/zam.png" width="100%"> 
              <h4>Sign up</h4>
              <p><?php echo $this->Global->Settings('lgu_name'); ?></p>
            </div>
            <div class="login-form-body">
              <div class="form-gp">
                <label for="first_name">First Name&emsp;<i class="required" st>*</i></label>
                <input type="text" ng-model="data.first_name" autocomplete="off" data-validation-engine="validate[required]">
                <i class="ti-user"></i>
                <div class="text-danger"></div>
              </div>
              <div class="form-gp">
                <label for="middle_name">Middle Name&emsp;</label>
                <input type="text" ng-model="data.middle_name" autocomplete="off">
                <i class="ti-user"></i>
                <div class="text-danger"></div>
              </div>
              <div class="form-gp">
                <label for="last_name">Last Name&emsp;<i class="required">*</i></label>
                <input type="text" ng-model="data.last_name" autocomplete="off" data-validation-engine="validate[required]">
                <i class="ti-user"></i>
                <div class="text-danger"></div>
              </div>
              <div class="form-gp">
                <label for="username">Username&emsp;<i class="required">*</i></label>
                <input type="text" ng-model="data.username" autocomplete="off" data-validation-engine="validate[required]">
                <i class="ti-email"></i>
                <div class="text-danger"></div>
            	</div>
              <div class="form-gp">
                <label for="password">Password&emsp;<i class="required">*</i></label>
                <input type="password" ng-model="data.password" autocomplete="off" data-validation-engine="validate[required]">
                <i class="ti-lock"></i>
                <div class="text-danger"></div>
              </div>
              <div class="form-gp">
                <label for="confirmPassword">Confirm Password&emsp;<i class="required">*</i></label>
                <input type="password" ng-model="data.confirmPassword" autocomplete="off" data-validation-engine="validate[required]" >
                <i class="ti-lock"></i>
                <div class="text-danger"></div>
              </div>
              <div class="submit-btn-area">
                <button id="form_submit" type="submit" ng-click = "save();">Submit <i class="ti-arrow-right"></i></button>
              </div>
              <div class="form-footer text-center mt-5">
                <p class="text-muted">Don't have an account? <a href="login">Log in</a></p>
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

		app.controller('RegisterController', function($scope, $timeout,Register, Select) {

  		$('#form').validationEngine('attach');

  		Select.get({code: 'selection-process'}, function(e) {

		    $scope.selectionProcess = e.data;

		  });

  		$scope.data = {};

			$scope.save = function() {

		    valid = $("#form").validationEngine('validate');

		    if (valid) {

	        bootbox.confirm('Are you sure you want to register ?', function (c) {

	          if (c) {

	          	if ($scope.data.password != $scope.data.confirmPassword) {

				        $.gritter.add({

				          title: 'Warning!',

				          text:  'Password does not match.',

				        });

				      }else{

		            Register.save($scope.data, function(e) {

		              if (e.ok) {

		                $.gritter.add({

						          title: 'Successful!',

						          text:  e.msg,

						        });

                    setTimeout(function(){

                      window.location = 'login';

                    },750)

		              }else{

		                $.gritter.add({

						          title: 'Warning!',

						          text:  e.msg,

						        });

		              }

		            });

				      }

	          }

	        });

	      }

		  }

		});

	</script>
</html>
