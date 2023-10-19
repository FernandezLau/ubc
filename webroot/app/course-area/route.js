app.config(function($routeProvider) {

  $routeProvider

  .when('/course-area', {

    templateUrl: tmp + 'course_area__index',

    controller: 'CourseAreaController',

  })

 .when('/course-area/add', {

   templateUrl: tmp + 'course_area__add',

  controller: 'CourseAreaAddController',

 })

 .when('/course-area/edit/:id', {

   templateUrl: tmp + 'course_area__edit',

   controller: 'CourseAreaEditController',

  })

 .when('/course-area/view/:id', {

    templateUrl: tmp + 'course_area__view',

    controller: 'CourseAreaViewController',

  });

});


