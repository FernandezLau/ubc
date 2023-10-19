app.config(function($routeProvider) {

  $routeProvider

  .when('/add-course', {

    templateUrl: tmp + 'add_course__index',

    controller: 'AddCourseController',

  })

  .when('/add-course/view/:id', {

    templateUrl: tmp + 'add_course__view',

    controller: 'AddCourseViewController',

  });

});


