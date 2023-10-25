app.controller('StudentPermanentRecordController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

   $scope.printPermanent = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/permanent_record_individual?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/permanent_record_individual?print=1');

    }

  }

});