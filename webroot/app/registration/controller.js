app.controller('RegistrationController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.print2 = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2?print=1');

    }

  }

  $scope.print2a = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2a?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2a?print=1');

    }

  }

  $scope.print2b = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2b?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2b?print=1');

    }

  }

});