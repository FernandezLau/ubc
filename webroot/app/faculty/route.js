app.config(function($routeProvider) {

  $routeProvider

  .when('/faculty', {

    templateUrl: tmp + 'faculty__index',

    controller: 'FacultyController',

  })

 .when('/faculty/add', {

   templateUrl: tmp + 'faculty__add',

  controller: 'FacultyAddController',

 })

 .when('/faculty/edit/:id', {

   templateUrl: tmp + 'faculty__edit',

   controller: 'FacultyEditController',

  })

 .when('/faculty/view/:id', {

    templateUrl: tmp + 'faculty__view',

    controller: 'FacultyViewController',

  });

});


