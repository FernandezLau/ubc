app.controller('FacultyLoadController', function($scope, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'student-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

  });

  $scope.showAll = 0;

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    Select.get({ code: 'faculty-schedule-list', academic_term_id : $scope.filter.academic_term_id, faculty_id : $scope.employee.id },function(e){

      $scope.datas = e.data;

      $scope.total_teaching_load = 0;

      $scope.total_load = 0;

      if($scope.datas.length > 0){

        $.each($scope.datas, function(i,val){

          $scope.total_teaching_load += parseFloat(val.credit_unit);

          $scope.total_load += parseFloat(val.credit_unit);

        });

      }

    });

    $scope.showAll = 1;

  }

  $scope.print = function(id){

    printTable(base + 'print/faculty_report_of_grades/' + id);

  }

  $scope.printSchedule = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/faculty_class_schedule?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/faculty_class_schedule?print=1');

    }

  }

});