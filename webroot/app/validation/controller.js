app.controller('ValidationController', function($scope, Validation,Select, Validate) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.Student = {}

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Validation.query(options, function(e) {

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

  $scope.removeValidation = function(data) {

    bootbox.confirm('Are you sure you want to invalidate ' + data.payment +' ?', function(c) {

      if (c) {

        Validation.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load({

              student_id : $scope.Student.student_id

            });

          }

        });

      }

    });

  }

  $scope.viewPayment = function(id) {

    $scope.total = 0.0;

    Select.get({ code: 'payment-details', payment_id : id }, function(e) {

      $scope.paymentDetails = e.data;

      angular.forEach($scope.paymentDetails, function(val, key){

        $scope.total += parseFloat(val.credit)

      })

    });


    $("#payment-details").modal("show");

  }

  $scope.validate = function(data) {

    bootbox.confirm('Are you sure you want to validate ' + data.payment +' ?', function(c) {

      if (c) {

        Validate.get({ id: data.id, validation_type : 'PAYMENT' }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load({

              student_id : $scope.Student.student_id

            });

          }

        });

      }

    });

  } 


  $scope.validateByDate = function(data) {

    bootbox.confirm('Are you sure you want to validate ' + data.payment +' ?', function(c) {

      if (c) {

        Validate.get({ id: data.id, validation_type : 'DATE' }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load({

              student_id : $scope.Student.student_id

            });

          }

        });

      }

    });

  } 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/validations?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/validations?print=1');

    }

  }

});

// app.controller('ValidationAddController', function($scope, Validation, Select) {

//   $('#form').validationEngine('attach');

//   $('.datepicker').datepicker({

//     format:'mm/dd/yyyy',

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

//   $scope.save = function() {

//     valid = $("#form").validationEngine('validate');
    
//     if (valid) {

//       Validation.save($scope.data, function(e) {

//         if (e.ok) {

//           $.gritter.add({

//             title: 'Successful!',

//             text:  e.msg,

//           });

//           window.location = '#/validation';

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

// app.controller('ValidationViewController', function($scope, $routeParams, DeleteSelected, Validation, Select) {

//   $scope.id = $routeParams.id;

//   $scope.data = {};

//   // load 
//   $scope.load = function() {

//     Validation.get({ id: $scope.id }, function(e) {

//       $scope.data = e.data;

//     });

//   }

//   $scope.load();  

//   // remove 
//   $scope.remove = function(data) {

//     bootbox.confirm('Are you sure you want to remove '+ data.code +' ?', function(c) {

//       if (c) {

//         Validation.remove({ id: data.id }, function(e) {

//           if (e.ok) {

//             $.gritter.add({

//               title: 'Successful!',

//               text:  e.msg,

//             });

//             window.location = "#/validation";

//           }

//         });

//       }

//     });

//   } 

// });

// app.controller('ValidationEditController', function($scope, $routeParams, Validation, Select) {
  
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

//     Validation.get({ id: $scope.id }, function(e) {

//       $scope.data = e.data;

//     });

//   }

//   $scope.load();

//   $scope.save = function() {

//     valid = $("#form").validationEngine('validate');

//     if (valid) {

//       Validation.update({id:$scope.id}, $scope.data, function(e) {

//         if (e.ok) {

//           $.gritter.add({

//             title: 'Successful!',

//             text:  e.msg,

//           });

//           window.location = '#/validation';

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