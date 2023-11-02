app.config(function($routeProvider) {

  $routeProvider

  .when('/open-payment', {

    templateUrl: tmp + 'open_payment__index',

    controller: 'OpenPaymentController',

  })

  .when('/open_payment/view/:id', {

    templateUrl: tmp + 'open_payment__view',

    controller: 'OpenPaymentViewController',

  });

});


