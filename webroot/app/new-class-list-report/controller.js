app.controller('NewClassListReportController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.printClassList = function(id){

    printTable(base + 'print/official_enrolled_students?print=1' + id);

  }

  $scope.printClassSchedule = function(id){

    printTable(base + 'print/class_schedule?print=1' + id);

  }

});