app.config(function($routeProvider) {

  $routeProvider

  .when('/student-registration', {

    templateUrl: tmp + 'student_registration__index',

    controller: 'StudentRegistrationController',

  })

  .when('/student-registration/view/:id', {

    templateUrl: tmp + 'student_registration__view',

    controller: 'StudentRegistrationViewController',

  });

});


