app.controller('OpenPaymentController', function($scope, Select, OpenPayment) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });


   Select.get({ code: 'student-list-registered' }, function(e) {

    $scope.students = e.data;

  });  

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    OpenPayment.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.getData = function(student_id){

    $scope.student_id = student_id;

    $scope.load({

      student_id: $scope.student_id

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

    $scope.student_id = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

      });

    } else {

      $scope.load();
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

      if (c) {

        OpenPayment.remove({ id: data.id }, function(e) {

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

});


app.controller('OpenPaymentViewController', function($scope, $routeParams, OpenPayment, Select) {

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

    OpenPayment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.total = e.total;

      $scope.ispaid = e.ispaid;

      $scope.payment = e.payment;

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