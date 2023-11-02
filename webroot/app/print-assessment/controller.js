app.controller('PrintAssessmentController', function($scope, PrintAssessment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });



  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    PrintAssessment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.header = e.header;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.printAssessment = function(id){

    printTable(base + 'print/assessment_form?print=1' + id);

  }

});


app.controller('PrintAssessmentViewController', function($scope, $routeParams,PrintAssessment) {

  $scope.id = $routeParams.id;

  $scope.var = 0;

  // load 
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['id'] = $scope.id;

    PrintAssessment.get(options, function(e) {

      $scope.data = e.data;

      // console.log(Object.keys($scope.data).length);

      if(Object.keys($scope.data).length > 1){

        $scope.var = 1;

      }

    });

  }

  $scope.load();


   $scope.printAssessment = function(id){

    printTable(base + 'print/assessment_form/'+ $scope.data.StudentRegistration.id);

  }

});