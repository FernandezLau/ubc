app.config(function($routeProvider) {

  $routeProvider

  .when('/user-logs', {

    templateUrl: tmp + 'user_logs__index',

    controller: 'UserLogController',

  });
  
});