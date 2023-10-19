app.config(function($routeProvider) {

  $routeProvider

  .when('/course', {

    templateUrl: tmp + 'course__index',

    controller: 'CourseController',

  })

 .when('/course/add', {

   templateUrl: tmp + 'course__add',

  controller: 'CourseAddController',

 })

 .when('/course/edit/:id', {

   templateUrl: tmp + 'course__edit',

   controller: 'CourseEditController',

  })

 .when('/course/view/:id', {

    templateUrl: tmp + 'course__view',

    controller: 'CourseViewController',

  });

});


