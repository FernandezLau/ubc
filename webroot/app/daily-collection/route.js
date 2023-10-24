app.config(function($routeProvider) {

  $routeProvider

  .when('/daily-collection', {

    templateUrl: tmp + 'daily_collection__index',

    controller: 'DailyCollectionController',

  });

});


