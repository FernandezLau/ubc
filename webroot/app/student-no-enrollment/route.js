app.config(function($routeProvider) {

  $routeProvider

  .when('/student-no-enrollment', {

    templateUrl: tmp + 'student_no_enrollment__index',

    controller: 'StudentNoEnrollmentController',

  })

  // .when('/student-no-enrollment/add', {

  //   templateUrl: tmp + 'student_no_enrollment__add',

  //   controller: 'StudentProfileAddController',

  // })

  //   .when('/student-no-enrollment/edit/:id', {

  //   templateUrl: tmp + 'student_no_enrollment__edit',

  //   controller: 'StudentProfileEditController',

  // })

  //   .when('/student-no-enrollment/view/:id', {

  //   templateUrl: tmp + 'student_no_enrollment__view',

  //   controller: 'StudentProfileViewController',

  // });
  
});