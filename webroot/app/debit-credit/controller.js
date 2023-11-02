app.controller('DebitCreditController', function($scope, DebitCredit,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.Student = {};

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    DebitCredit.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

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

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

    $scope.searchStudentTxt = '';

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

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

      if (c) {

        DebitCredit.remove({ id: data.id }, function(e) {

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

  $scope.validate = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

      if (c) {

        Validate.get({ id: data.id }, function(e) {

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

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/debit_credits?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/debit_credits?print=1');

    }

  }

});

app.controller('DebitCreditPerAccountController', function($scope, $routeParams, Validation, Select) {

  $scope.id = $routeParams.id;

  $scope.payment_id = $routeParams.payment_id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });


  $('.yearpicker').datepicker({

    format: "yyyy",

    autoclose: true,

    minViewMode: "years",

    pickTime: false

  });

  Select.get({ code: 'payment-details', payment_id : $scope.payment_id },function(e){

    $scope.datas = e.data;

  });


  $scope.debit = function(data){

    $("#add-debit").validationEngine("attach");

    $("#debit").modal("show");

  }

});

// app.controller('DebitCreditViewController', function($scope, $routeParams, DeleteSelected, DebitCredit, Select) {

//   $scope.id = $routeParams.id;

//   $scope.data = {};

//   // load 
//   $scope.load = function() {

//     DebitCredit.get({ id: $scope.id }, function(e) {

//       $scope.data = e.data;

//     });

//   }

//   $scope.load();  

//   // remove 
//   $scope.remove = function(data) {

//     bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

//       if (c) {

//         DebitCredit.remove({ id: data.id }, function(e) {

//           if (e.ok) {

//             $.gritter.add({

//               title: 'Successful!',

//               text:  e.msg,

//             });

//             window.location = "#/debit-credit";

//           }

//         });

//       }

//     });

//   } 

// });

// app.controller('DebitCreditEditController', function($scope, $routeParams, DebitCredit, Select) {
  
//   $scope.id = $routeParams.id;

//   $("#form").validationEngine('attach');

//   $('.datepicker').datepicker({

//     format:    'mm/dd/yyyy',

//     autoclose: true,

//     todayHighlight: true,

//   });

//   $('.yearpicker').datepicker({

//     format: "yyyy",

//     autoclose: true,

//     minViewMode: "years",

//     pickTime: false

//   });

//   Select.get({ code: 'account-group-list' },function(e){

//     $scope.account_groups = e.data;

//   });

//   Select.get({ code: 'account-classification-list' },function(e){

//     $scope.account_classifications = e.data;

//   });

//   Select.get({ code: 'account-category-list' },function(e){

//     $scope.account_categories = e.data;

//   });

//   Select.get({ code: 'account-set-list' },function(e){

//     $scope.account_sets = e.data;

//   });

//   // load 
//   $scope.load = function() {

//     DebitCredit.get({ id: $scope.id }, function(e) {

//       $scope.data = e.data;

//     });

//   }

//   $scope.load();

//   $scope.save = function() {

//     valid = $("#form").validationEngine('validate');

//     if (valid) {

//       DebitCredit.update({id:$scope.id}, $scope.data, function(e) {

//         if (e.ok) {

//           $.gritter.add({

//             title: 'Successful!',

//             text:  e.msg,

//           });

//           window.location = '#/debit-credit';

//         } else {

//           $.gritter.add({

//             title: 'Warning!',

//             text:  e.msg,
            
//           });

//         }
        
//       }); 

//     }

//   }

// });