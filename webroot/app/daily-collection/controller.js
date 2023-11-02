app.controller('DailyCollectionController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.print = function(id){

    printTable(base + 'print/show_cash_count?print=1' + id);

  }

});