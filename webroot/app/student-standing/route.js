app.config(function($routeProvider) {

  $routeProvider

  .when('/student-class-standing', {

    templateUrl: tmp + 'student_standing__index',

    controller: 'StudentStandingController',

  })

 .when('/student-class-standing/add', {

   templateUrl: tmp + 'student_standing__add',

  controller: 'StudentStandingAddController',

 })

 .when('/student-class-standing/edit/:id', {

   templateUrl: tmp + 'student_standing__edit',

   controller: 'StudentStandingEditController',

  })

 .when('/student-class-standing/view/:id', {

    templateUrl: tmp + 'student_standing__view',

    controller: 'StudentStandingViewController',

  });

});


