app.config(function($routeProvider) {

  $routeProvider

  .when('/grades', {

    templateUrl: tmp + 'grades__index',

    controller: 'GradeController',

  });

});


