app.config(function($routeProvider) {

  $routeProvider

  .when('/building', {

    templateUrl: tmp + 'building__index',

    controller: 'BuildingController',

  })

 .when('/building/add', {

   templateUrl: tmp + 'building__add',

  controller: 'BuildingAddController',

 })

 .when('/building/edit/:id', {

   templateUrl: tmp + 'building__edit',

   controller: 'BuildingEditController',

  })

 .when('/building/view/:id', {

    templateUrl: tmp + 'building__view',

    controller: 'BuildingViewController',

  });

});

