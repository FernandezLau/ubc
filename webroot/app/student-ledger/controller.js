app.controller('StudentLedgerController', function($scope, StudentLedger) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    StudentLedger.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.description +' ?', function(c) {

      if (c) {

        AcademicTerm.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.print = function(){

    printTable(base + 'print/student_ledgers/' + $scope.data.Student.id);

  }

});

app.controller('StudentLedgerViewController', function($scope, $routeParams, StudentLedger, Select) {

  $scope.id = $routeParams.id;

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.data = {};

  $scope.adata = {};

  // load 
  $scope.load = function() {

    StudentLedger.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.datas = e.datas;

    });

  }


  $scope.load();  

  $scope.printOR = function(){

      printTable(base + 'print/html_receipt/' + $scope.data.Student.id);

  }

  $scope.printDot = function(){
    
      printTable(base + 'print/print_payment/' + $scope.data.Student.id);

  }

});