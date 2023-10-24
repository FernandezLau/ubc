app.config(function($routeProvider) {

  $routeProvider

  .when('/payment', {

    templateUrl: tmp + 'payment__index',

    controller: 'PaymentController',

  });

});


