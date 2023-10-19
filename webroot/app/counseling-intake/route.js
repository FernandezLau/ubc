app.config(function($routeProvider) {

  $routeProvider

  .when('/counseling-intake', {

    templateUrl: tmp + 'counseling_intake__index',

    controller: 'CounselingIntakeController',

  })

 .when('/counseling-intake/add', {

   templateUrl: tmp + 'counseling_intake__add',

  controller: 'CounselingIntakeAddController',

 })

 .when('/counseling-intake/edit/:id', {

   templateUrl: tmp + 'counseling_intake__edit',

   controller: 'CounselingIntakeEditController',

  })

 .when('/counseling-intake/view/:id', {

    templateUrl: tmp + 'counseling_intake__view',

    controller: 'CounselingIntakeViewController',

  });

});

