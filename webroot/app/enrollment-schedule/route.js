app.config(function($routeProvider) {

  $routeProvider

  .when('/enrollment-schedule', {

    templateUrl: tmp + 'enrollment_schedule__index',

    controller: 'EnrollmentSchedulesController',

  })

  .when('/enrollment-schedule/add', {

    templateUrl: tmp + 'enrollment_schedule__add',

    controller: 'EnrollmentSchedulesAddController',

  })

  .when('/enrollment-schedule/edit/:id', {

    templateUrl: tmp + 'enrollment_schedule__edit',

    controller: 'EnrollmentSchedulesEditController',

  })

  .when('/enrollment-schedule/view/:id', {

    templateUrl: tmp + 'enrollment_schedule__view',

    controller: 'EnrollmentSchedulesViewController',

  });

});





