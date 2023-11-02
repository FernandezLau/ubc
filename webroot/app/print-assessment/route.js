app.config(function($routeProvider) {

  $routeProvider

  .when('/print-assessment', {

    templateUrl: tmp + 'print_assessment__index',

    controller: 'PrintAssessmentController',

  })

  .when('/print-assessment/view/:id', {

    templateUrl: tmp + 'print_assessment__view',

    controller: 'PrintAssessmentViewController',

  });

});


