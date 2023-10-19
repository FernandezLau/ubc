app.controller('EnrollmentSettingsController', function($scope, EnrollmentSetting, Select){

  // load business

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    EnrollmentSetting.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.datas;

        $scope.user = e.user;

        // paginator

        $scope.paginator  = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.updateValue = function(data) {

    EnrollmentSetting.save({id:data.id}, data, function(e){

      if(e.response){

        $.gritter.add({

          title: 'Successfully updated!',

          text: e.message

        });

        $scope.load();

      }

    });

  } 

  /*$scope.log = function(){

    Select.get({ code: 'user-logs-info'}, function(e) {});

  }*/
  

});    
  
app.controller('EnrollmentSettingsAddController', function($scope, EnrollmentSetting){

  $("#form").validationEngine('attach');

  EnrollmentSetting.query(function(e) {

    if (e.ok) {

      $scope.settings = e.datas;

    }

  });     

  $scope.save = function(){

    valid = $("#form").validationEngine('validate');

    console.log(valid);

    if(valid){

      EnrollmentSetting.save($scope.settings, function(e){

        if(e.response){

          console.log(e);

          $.gritter.add({ title: 'Successful!', text: e.message });

        }

      });

    }

  }

});

app.controller('EnrollmentSettingsEditController', function($scope, $routeParams, EnrollmentSetting){

  $("#form").validationEngine('attach');

  EnrollmentSetting.get({id:$routeParams.id}, function(e){

    $scope.data = e.result;

  });

  $scope.update = function(){

    valid = $("#form").validationEngine('validate');

    console.log(valid);

    if(valid){

      EnrollmentSetting.save({id:$routeParams.id}, $scope.data, function(e){

        if(e.response){

          console.log(e);

          $.gritter.add({ title: 'Successful!', text: e.message });

          window.location = '#/enrollment-settings';  

        }

      });

    }

  }

});