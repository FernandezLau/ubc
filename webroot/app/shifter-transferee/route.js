app.config(function($routeProvider) {

  $routeProvider

  .when('/shifter-transferee', {

    templateUrl: tmp + 'shifter_transferee__index',

    controller: 'ShifterTransfereeController',

  })

  .when('/shifter-transferee/view/:id', {

    templateUrl: tmp + 'shifter_transferee__view',

    controller: 'ShifterTransfereeViewController',

  })

  .when('/shifter-transferee/edit/:id', {

    templateUrl: tmp + 'shifter_transferee__edit',

    controller: 'ShifterTransfereeEditController',

  });

});


