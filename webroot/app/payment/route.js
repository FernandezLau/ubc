app.config(function($routeProvider) {

  $routeProvider

  .when('/payment', {

    templateUrl: tmp + 'payment__index',

    controller: 'PaymentController',

  })

  .when('/payment/view/:id', {

    templateUrl: tmp + 'payment__view',

    controller: 'PaymentViewController',

  });

});


