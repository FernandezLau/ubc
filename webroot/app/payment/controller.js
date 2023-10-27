app.controller('PaymentController', function($scope, Select, Payment) {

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

    Payment.query(options, function(e) {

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

        Payment.remove({ id: data.id }, function(e) {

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


app.controller('PaymentViewController', function($scope, $routeParams, Payment, PartialPayment, Select) {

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

    Payment.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.total = e.total;

      $scope.ispaid = e.ispaid;

      $scope.payment = e.payment;

    });

  }



  // $scope.getTransaction = function (){

    

  // }


  $scope.load();  

  $scope.calculate = function(amount) {


    $scope.adata.change = amount - $scope.adata.amount;

    $scope.adata.change = parseFloat($scope.adata.change).toFixed(2);


  }


  $scope.addFullPayment = function(data,total){

    Select.get({ code: 'transaction-list' }, function(e) {

      $scope.transactions = e.data;

    });

    $("#add_full_payment").validationEngine("attach");

    $scope.adata = {};

    // $scope.adata.amount = total;

    $scope.adata.transaction_type_id = data.TransactionType.id;

    $scope.adata.amount = parseFloat(total.outstanding_balance).toFixed(2);

    $("#full-payment").modal("show");


  }


  $scope.saveFullPayment = function(data) {

    if(data.change > 0 ){

      $scope.datas = {

        Payment : data,

        Main : $scope.data.StudentRegistration,

        PaymentDetail : $scope.data.StudentAssessment

      }

      Payment.save( $scope.datas, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            // window.location = "#/payment";

            $scope.load(); 

          }

        });

      $("#full-payment").modal("hide");

    }else{


      $.gritter.add({

        title: 'Warning!',

        text:  'The Received Cash is insufficient',

      });

    }  

  }


  $scope.addPartialPayment = function(data,total){

    let assess_fee = 0.0;

    Select.get({ code: 'transaction-list' }, function(e) {

      $scope.transactions = e.data;

    });

    angular.forEach($scope.data.StudentAssessment, function(val,key){

      assess_fee += parseFloat(val.fee_amount);

    })

    $("#add_partial_payment").validationEngine("attach");

    $scope.adata = {};

    // $scope.adata.amount = total;

    $scope.adata.transaction_type_id = data.TransactionType.id;


    $scope.adata.first_payment = assess_fee * .5;
    $scope.adata.second_payment = assess_fee * .3;
    $scope.adata.third_payment = assess_fee * .2;

    

    Select.get({ code: 'partial-payment-count', enrollment_id : $scope.data.StudentRegistration.id }, function(e) {

      $scope.payment_count = e.data;

      if($scope.payment_count == 0){

        $scope.adata.amount = parseFloat($scope.adata.first_payment).toFixed(2);

      }else if($scope.payment_count == 1){

        $scope.adata.amount = parseFloat($scope.adata.second_payment).toFixed(2);

      }else if($scope.payment_count == 2){

        $scope.adata.amount = parseFloat($scope.adata.third_payment).toFixed(2);

      } 

    });


    $("#partial-payment").modal("show");


  }

  $scope.savePartialPayment = function(data) {

    if(data.change > 0 ){

      $scope.datas = {

        Payment : data,

        Main : $scope.data.StudentRegistration

      }

      PartialPayment.save( $scope.datas, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            // window.location = "#/payment";

            $scope.load(); 

          }

        });

      $("#partial-payment").modal("hide");

    }else{


      $.gritter.add({

        title: 'Warning!',

        text:  'The Received Cash is insufficient',

      });

    }  

  }  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

      if (c) {

        Payment.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/payment";

          }

        });

      }

    });

  } 

});