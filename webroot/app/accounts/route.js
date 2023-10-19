app.config(function($routeProvider) {

  $routeProvider

  .when('/accounts', {

    templateUrl: tmp + 'accounts__index',

    controller: 'AccountController',

  });

});


