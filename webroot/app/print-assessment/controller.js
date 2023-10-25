app.controller('PrintAssessmentController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

  }

  $scope.printAssessment = function(id){

    printTable(base + 'print/assessment_form?print=1' + id);

  }

});