app.config(function($routeProvider) {

  $routeProvider

  .when('/college', {

    templateUrl: tmp + 'college__index',

    controller: 'CollegeController',

  })

 .when('/college/add', {

   templateUrl: tmp + 'college__add',

  controller: 'CollegeAddController',

 })

 .when('/college/edit/:id', {

   templateUrl: tmp + 'college__edit',

   controller: 'CollegeEditController',

  })

 .when('/college/view/:id', {

    templateUrl: tmp + 'college__view',

    controller: 'CollegeViewController',

  });

});


