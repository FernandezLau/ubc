app.config(function($routeProvider) {

  $routeProvider

  .when('/receipt', {

    templateUrl: tmp + 'receipt__index',

    controller: 'ReceiptController',

  });

});


