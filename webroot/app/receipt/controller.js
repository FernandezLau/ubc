app.controller('ReceiptController', function($scope, Receipt, EditOR, Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.Student = {};


  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Receipt.query(options, function(e) {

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

    $scope.searchStudent = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-student';

    Select.query(options, function(e) {

      $scope.students = e.data.result;
    
      $scope.student = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);
   
      $("#searched-student-modal").modal('show');

    });

  }

  $scope.selectedStudent = function(student) { 

    $scope.student = {

      id   : student.id,

      code : student.code,

      name : student.name,

      program : student.program,

    }; 
    

  }

  $scope.studentData = function(id) {

    $scope.Student.student_id = $scope.student.id;

    $scope.Student.student_name = $scope.student.name;

    $scope.Student.student_no = $scope.student.code;

    $scope.Student.program = $scope.student.program;

    $scope.load({

      student_id : id

    });


  }

  // $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

    $scope.searchStudentTxt = '';

    $scope.student_id = null;

    $scope.Student = {};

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


  $scope.editORDetails = function(data){

    $scope.adata = {};

    $scope.receipt_id = data.id

    $scope.Payment = data;

    Select.get({ code: 'payment-details', payment_id: data.id }, function(e) {

      $scope.payment_details = e.data;

    });

    Select.get({ code: 'account-list-billing' }, function(e) {

      $scope.accounts = e.data;

    });

    $("#edit_account_fees").validationEngine("attach");



    $("#account-fees").modal("show");

  }

  $scope.updateORDetails = function(data,amount){

      bootbox.confirm('Are you sure you want to update ?', function(c) {

      if (c) {

        Receipt.update({ id: $scope.receipt_id },data, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

            $("#account-fees").modal("hide");

          }

        });

      }

    });

  }  


  $scope.getAmount = function(index,amount){


    $scope.payment_details[index].actual_payment = amount;

  }


  $scope.editOR = function(data){  

    bootbox.confirm('Are you sure you want to edit or number?', function(b){

      if(b) {

        bootbox.prompt({

                title: 'Edit OR number',

                centerVertical: true,

                value:data.ref_no,

                callback: function(result) {

                    if(result){

                      $scope.data = {

                        primary_refno : result

                      };

                      EditOR.update({id:data.id},$scope.data, function(e){

                        if(e.ok){

                          $.gritter.add({

                            title : 'Successful!',

                            text: e.msg

                          });

                          $scope.load();

                        }

                      });

                    }

                }
        });

      }

    });

  }


  $scope.addORDetail = function (data){

    Select.get({ code: 'find-account', account_id: data.account_id }, function(e) {

      $scope.account = e.data;

      let payment_detail = {

        student_id : $scope.Payment.student_id,

        term_id : $scope.Payment.term_id,

        year_term_id : $scope.Payment.year_term_id,

        credit : data.amount,

        primary_refno : $scope.Payment.ref_no,

        first_payment : data.amount,

        actual_payment : data.amount,

        account_id : data.account_id,

        server_date : $scope.Payment.transaction_date,

        transaction_date : $scope.Payment.transaction_date,

        student_registration_id : $scope.Payment.enrollment_id,

        Account : $scope.account.Account

      };

    $scope.payment_details.push(payment_detail);

    });


    $scope.adata = {};


  }

  $scope.removeORDetail = function (index){

      $scope.payment_details.splice(index,1);

  }

  $scope.void = function(data) {

    bootbox.confirm('Are you sure you want to void receipt ' + data.ref_no +' ?', function(c) {

      if (c) {

        Receipt.remove({ id: data.id }, function(e) {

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
