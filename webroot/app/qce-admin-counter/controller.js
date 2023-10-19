app.controller('QceAdminCounterController', function($scope, QceAdminCounter,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.search = {};

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  Select.get({ code: 'college-list' },function(e){

    $scope.colleges = e.data;

  });

  Select.get({ code: 'student-program-list'}, function (e){

    $scope.programs = e.data;

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    QceAdminCounter.query(options, function(e) {

      if (e.ok) {

        $scope.total = e.total;

        $scope.college = e.college;

        $scope.program = e.program;

      }

    });

  }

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

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.college_id = null;

    if($scope.search.college_id !== undefined && $scope.search.college_id !== '' && $scope.search.college_id !== null){

      $scope.college_id = $scope.search.college_id;

    }

    $scope.program_id = null;

    if($scope.search.program_id !== undefined && $scope.search.program_id !== '' && $scope.search.program_id !== null){

      $scope.program_id = $scope.search.program_id;

    }

    $scope.load({

      academic_term_id : $scope.academic_term_id,

      college_id : $scope.college_id,

      program_id : $scope.program_id

    });

  }

});