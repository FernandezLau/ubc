app.controller('QceAdminStudentController', function($scope, QceAdminStudent,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    QceAdminStudent.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.pages = paginator($scope.paginator, 5);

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

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_student?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/qce_student?print=1');

    }

  }

});

app.controller('QceAdminStudentViewController', function($scope,$routeParams,QceAdminStudent,Select) {

  $scope.id = $routeParams.id;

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

  // load 

  $scope.load = function() {

    QceAdminStudent.get({ id: $scope.id }, function(e) {

      $scope.datas = e.data;

      $scope.paginator = e.paginator;

      $scope.conditionsPrint = e.conditionsPrint;

      $scope.pages = paginator($scope.paginator, 5);

      $scope.student = e.student;

    });

  }
  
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

    $scope.load({

      academic_term_id : $scope.academic_term_id

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_student?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/qce_student?print=1');

    }

  }

});