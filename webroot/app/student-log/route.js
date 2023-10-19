app.config(function($routeProvider) {

  $routeProvider

  .when('/student-log', {

    templateUrl: tmp + 'student_log__index',

    controller: 'StudentLogController',

  })

  .when('/student-log/add', {

    templateUrl: tmp + 'student_log__add',

    controller: 'StudentLogAddController',

  })

    .when('/student-log/edit/:id', {

    templateUrl: tmp + 'student_log__edit',

    controller: 'StudentLogEditController',

  })

    .when('/student-log/view/:id', {

    templateUrl: tmp + 'student_log__view',

    controller: 'StudentLogViewController',

  });
  
});