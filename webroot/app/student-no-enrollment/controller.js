app.controller('StudentNoEnrollmentController', function($scope, $window, StudentNoEnrollment,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });


  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    StudentNoEnrollment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.scrollToTop = function() {

    $window.scrollTo(0, 0);

  };

  $scope.scrollToTop();

  $scope.load();

  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search        : search,

        date          : $scope.dateToday,

        startDate     : $scope.startDate,

        endDate       : $scope.endDate

      });

    }else{

      $scope.load({

        date          : $scope.dateToday,

        startDate     : $scope.startDate,

        endDate       : $scope.endDate

      });
    
    }

  }

  $scope.selectedFilter = 'date';

  $scope.changeFilter = function(type){

    $scope.search = {};

    $scope.selectedFilter = type;

    $('.monthpicker').datepicker({format: 'MM', autoclose: true, minViewMode: 'months',maxViewMode:'months'});
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    });

  }

  $scope.searchFilter = function(search) {
   
    $scope.searchTxt = '';

    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    if ($scope.selectedFilter == 'date') {
    
      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if ($scope.selectedFilter == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if ($scope.selectedFilter == 'customRange') {
    
      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');
    
      $scope.endDate = Date.parse(search.endDate).toString('yyyy-MM-dd');

    
    }

    $scope.load({

      date         : $scope.dateToday,

      startDate    : $scope.startDate,

      endDate      : $scope.endDate
    });
  
  } 
  
  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/student_profiles?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/student_profiles?print=1');

    }

  }

  $scope.export = function(){

    if ($scope.conditionsPrint !== undefined && $scope.conditionsPrint !== ''){

      printTable(base + 'print/export_student_profiles?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/export_student_profiles?print=1');

    }

    // Select.get({code: 'daily-list-collection-export'}, function(e){});

  }

  $scope.remove = function(data) {

    // console.log(data);

    bootbox.confirm('Are you sure you want to delete ' + data.student_no +' ?', function(c) {

      if (c) {

        StudentNoEnrollment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

});

app.controller('StudentProfileViewController', function($scope, $routeParams, StudentNoEnrollment, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    StudentNoEnrollment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.requirements = e.requirements;

      $scope.applicationImage = e.applicationImage;

      console.log($scope.data);

    });

  }

  $scope.load();  

  $scope.print = function (id) {
  
    printTable(base + "print/certificate_registrations/" + id);
  
  };

});

app.controller('StudentProfileEditController', function($scope, $routeParams, StudentNoEnrollment, Select) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({ code: 'college-list'}, function (e){

    $scope.colleges = e.data;

  });

  Select.get({ code: 'degree-list'}, function (e){

    $scope.degrees = e.data;

  });

  Select.get({ code: 'income-list'}, function (e){

    $scope.incomes = e.data;

  });

  Select.get({ code: 'province-list'}, function (e){

    $scope.provinces = e.data;

  });

  Select.get({ code: 'student-department-list'}, function (e){

    $scope.departments = e.data;

  });

  Select.get({ code: 'student-program-list'}, function (e){

    $scope.programs = e.data;

  });

  Select.get({ code: 'student-curriculum-list'}, function (e){

    $scope.curriculums = e.data;

  });

  // load 

  $scope.load = function() {

    StudentNoEnrollment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.getTown($scope.data.StudentNoEnrollment.province_id);

      $scope.getBarangayLoad($scope.data.StudentNoEnrollment.town_id);

    });

  }

  $scope.load();

  $scope.getTown = function(id){

    if(id !== undefined && id !== '' && id !== null){

      Select.get({ code: 'town-list',province_id: id}, function (e){

        $scope.towns = e.data;

      });

    }else{

      $scope.towns = [];

    }

  }

  $scope.getBarangayLoad = function(id){

    if(id !== undefined && id !== '' && id !== null){

      Select.get({ code: 'barangay-list',town_id: id}, function (e){

        $scope.barangays = e.data;

      });

    }else{

      $scope.barangays = [];
      
    }

  }

  $scope.getBarangay = function(id){

    if(id !== undefined && id !== '' && id !== null){

      Select.get({ code: 'barangay-list',town_id: id}, function (e){

        $scope.barangays = e.data;

      });

      Select.get({ code: 'zip-list',town_id: id}, function (e){

        $scope.data.StudentNoEnrollment.zip_code = e.data;

      });

    }else{

      $scope.barangays = [];
      
    }

  }

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/student-details'; 

      }

    });

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      StudentNoEnrollment.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/student-details';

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