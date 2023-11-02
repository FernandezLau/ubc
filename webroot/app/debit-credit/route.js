app.config(function($routeProvider) {

  $routeProvider

  .when('/debit-credit', {

    templateUrl: tmp + 'debit_credit__index',

    controller: 'DebitCreditController',

  })

 .when('/debit-credit/per-account/:id/:payment_id', {

   templateUrl: tmp + 'debit_credit__per_account',

  controller: 'DebitCreditPerAccountController',

 })

 .when('/debit-credit/edit/:id', {

   templateUrl: tmp + 'debit_credit__edit',

   controller: 'DebitCreditEditController',

  })

 .when('/debit-credit/view/:id', {

    templateUrl: tmp + 'debit_credit__view',

    controller: 'DebitCreditViewController',

  });

});


