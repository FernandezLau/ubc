app.controller('StudentCorCogController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

  }

  $scope.printReportOfGrade = function(id){

    printTable(base + 'print/report_of_grade?print=1' + id);

  }

  $scope.printActualLoad = function(id){

    printTable(base + 'print/actual_load?print=1' + id);

  }

  $scope.printChedActualLoad = function(id){

    printTable(base + 'print/ched_actual_load?print=1' + id);

  }

});