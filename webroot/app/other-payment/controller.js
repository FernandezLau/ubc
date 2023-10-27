app.controller('OtherPaymentController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.printSummaryOfAssessment = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/summary_of_assessment?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/summary_of_assessment?print=1');

    }

  }

});