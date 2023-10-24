app.controller('ValidationController', function($scope, Validation,Select, Validate) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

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

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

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

        Validation.remove({ id: data.id }, function(e) {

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