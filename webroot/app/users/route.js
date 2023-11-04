app.config(function($routeProvider) {

  $routeProvider

  .when('/users', {

    templateUrl: tmp + 'users__index',

    controller: 'UsersController',

  })

  .when('/users/add', {

    templateUrl: tmp + 'users__add',

    controller: 'UsersAddController',

  })

  .when('/users/edit/:id', {

    templateUrl: tmp + 'users__edit',

    controller: 'UsersEditController',

  })

  .when('/users/view/:id', {

    templateUrl: tmp + 'users__view',

    controller: 'UsersViewController',

  })

  .when('/users/change-profile/:id', {

    templateUrl: tmp + 'users__change_profile',

    controller: 'UsersChangeProfileController',

  });

});


