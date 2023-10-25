app.config(function($routeProvider) {

  $routeProvider

  .when('/register', {

    templateUrl: tmp + 'register__index',

    controller: 'RegisterController',

  })

  .when('/register/add', {

    templateUrl: tmp + 'register__add',

    controller: 'RegisterAddController',

  });

});


