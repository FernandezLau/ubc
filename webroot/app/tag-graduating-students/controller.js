app.controller('TagGraduatingStudentController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.print = function(){
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/gwa_ranking?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/gwa_ranking?print=1');

    }

  }

});