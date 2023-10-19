app.config(function($routeProvider) {

  $routeProvider

  .when('/room-type', {

    templateUrl: tmp + 'room_type__index',

    controller: 'RoomTypeController',

  })

 .when('/room-type/add', {

   templateUrl: tmp + 'room_type__add',

  controller: 'RoomTypeAddController',

 })

 .when('/room-type/edit/:id', {

   templateUrl: tmp + 'room_type__edit',

   controller: 'RoomTypeEditController',

  })

 .when('/room-type/view/:id', {

    templateUrl: tmp + 'room_type__view',

    controller: 'RoomTypeViewController',

  });

});


