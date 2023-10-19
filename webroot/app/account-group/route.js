app.config(function($routeProvider) {

  $routeProvider

  .when('/account-group', {

    templateUrl: tmp + 'account_group__index',

    controller: 'AccountGroupController',

  })

 .when('/account-group/add', {

   templateUrl: tmp + 'account_group__add',

  controller: 'AccountGroupAddController',

 })

 .when('/account-group/edit/:id', {

   templateUrl: tmp + 'account_group__edit',

   controller: 'AccountGroupEditController',

  })

 .when('/account-group/view/:id', {

    templateUrl: tmp + 'account_group__view',

    controller: 'AccountGroupViewController',

  });

});


