app.config(function($routeProvider) {

  $routeProvider

  .when('/room', {

    templateUrl: tmp + 'room__index',

    controller: 'RoomController',

  })

 .when('/room/add', {

   templateUrl: tmp + 'room__add',

  controller: 'RoomAddController',

 })

 .when('/room/edit/:id', {

   templateUrl: tmp + 'room__edit',

   controller: 'RoomEditController',

  })

 .when('/room/view/:id', {

    templateUrl: tmp + 'room__view',

    controller: 'RoomViewController',

  });

});

