app.controller('StudentsController', function($scope, Student,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({

    format: 'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true

  });

  $scope.data = {

    Student : {}

  }

  $scope.load = function() {

    Select.get({ code: 'student-academic-term-list' },function(e){

      $scope.academic_terms = e.data;

      Student.get({ id: e.studentId }, function(response) {

        $scope.data = response.data;

      });

    });

  }

  $scope.load();

});

app.controller('StudentsEditController', function($scope, Student, Select) {

  $("#form").validationEngine('attach');

  $scope.data = {

    Student : {}

  }

  $scope.towns = [];

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  // load 

  $scope.load = function() {

    Select.get({ code: 'student-academic-term-list' },function(e){

      $scope.academic_terms = e.data;

      Student.get({ id: e.studentId }, function(response) {

        $scope.data = response.data;

        if(!$scope.data.StudentProfile.address_yes){

          $scope.getTown($scope.data.StudentProfile.province_id);

          $scope.getBarangay($scope.data.StudentProfile.town_id);

        }

      });

    });

  }

  $scope.load();

  Select.get({code: 'province-list'}, function(e) {

    $scope.provinces = e.data;

  });

  $scope.getTown = function(id){

    if($scope.provinces.length > 0){

      $.each($scope.provinces,function(i,val){

        if(id == val.id){

          $scope.data.StudentProfile.province = val.value;

        }

      });

    }

    if(id !== undefined && id !== '' && id !== null){

      Select.get({ code: 'town-list',province_id: id}, function (e){

        $scope.towns = e.data;

      });

    }else{

      $scope.towns = [];

    }

  }

  $scope.getBarangay = function(id){

    if($scope.towns.length > 0){

      $.each($scope.towns,function(i,val){

        if(id == val.id){

          $scope.data.StudentProfile.town = val.value;

        }

      });

    }

    if(id !== undefined && id !== '' && id !== null){

      Select.get({ code: 'barangay-list',town_id: id}, function (e){

        $scope.barangays = e.data;

      });

      Select.get({ code: 'zip-list',town_id: id}, function (e){

        $scope.data.StudentProfile.zip_code = e.data;

      });

    }else{

      $scope.barangays = [];
      
    }

  }

  $scope.fillBrgy = function(id){

    if($scope.barangays.length > 0){

      $.each($scope.barangays,function(i,val){

        if(id == val.id){

          $scope.data.StudentProfile.barangay = val.value;

        }

      });

    }

  }

  $scope.update = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      Student.update({id:$scope.data.Student.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/personal-information';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });

        }

      }); 

    }

  }

});
