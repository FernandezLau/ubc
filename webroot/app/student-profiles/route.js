app.config(function($routeProvider) {

  $routeProvider

  .when('/student-profile', {

    templateUrl: tmp + 'student_profiles__index',

    controller: 'StudentProfileController',

  })

  .when('/student-profile/add', {

    templateUrl: tmp + 'student_profiles__add',

    controller: 'StudentProfileAddController',

  })

    .when('/student-profile/edit/:id', {

    templateUrl: tmp + 'student_profiles__edit',

    controller: 'StudentProfileEditController',

  })

    .when('/student-profile/view/:id', {

    templateUrl: tmp + 'student_profiles__view',

    controller: 'StudentProfileViewController',

  });
  
});