app.config(function($routeProvider) {

  $routeProvider

  .when('/college-program', {

    templateUrl: tmp + 'college_program__index',

    controller: 'CollegeProgramController',

  })

 .when('/college-program/add', {

   templateUrl: tmp + 'college_program__add',

  controller: 'CollegeProgramAddController',

 })

 .when('/college-program/edit/:id', {

   templateUrl: tmp + 'college_program__edit',

   controller: 'CollegeProgramEditController',

  })

 .when('/college-program/view/:id', {

    templateUrl: tmp + 'college_program__view',

    controller: 'CollegeProgramViewController',

  });

});


