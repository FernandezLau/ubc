app.config(function($routeProvider) {

  $routeProvider

  .when('/student-billing', {

    templateUrl: tmp + 'student_billing__index',

    controller: 'StudentBillingController',

  })

 .when('/student-billing/add', {

   templateUrl: tmp + 'student_billing__add',

  controller: 'StudentBillingAddController',

 })

 .when('/student-billing/edit/:id', {

   templateUrl: tmp + 'student_billing__edit',

   controller: 'StudentBillingEditController',

  })

 .when('/student-billing/view/:id/:acad', {

    templateUrl: tmp + 'student_billing__view',

    controller: 'StudentBillingViewController',

  });

});


