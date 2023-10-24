app.config(function($routeProvider) {

  $routeProvider

  .when('/reports', {

    templateUrl: tmp + 'report__index',

    controller: 'ReportController',

  });

});


