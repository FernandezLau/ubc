app.config(function($routeProvider) {

  $routeProvider

  .when('/chart-of-account', {

    templateUrl: tmp + 'chart_of_account__index',

    controller: 'ChartOfAccountController',

  })

 .when('/chart-of-account/add', {

   templateUrl: tmp + 'chart_of_account__add',

  controller: 'ChartOfAccountAddController',

 })

 .when('/chart-of-account/edit/:id', {

   templateUrl: tmp + 'chart_of_account__edit',

   controller: 'ChartOfAccountEditController',

  })

 .when('/chart-of-account/view/:id', {

    templateUrl: tmp + 'chart_of_account__view',

    controller: 'ChartOfAccountViewController',

  });

});


