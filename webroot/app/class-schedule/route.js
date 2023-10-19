app.config(function($routeProvider) {

  $routeProvider

  .when('/class-schedule', {

    templateUrl: tmp + 'class_schedule__index',

    controller: 'ClassSchedulesController',

  })

 .when('/class-schedule/add/:curriculum_id/:id', {

   templateUrl: tmp + 'class_schedule__add',

  controller: 'ClassSchedulesAddController',

 })

 .when('/class-schedule/edit/:curriculum_id/:course_schedule_id/:id', {

   templateUrl: tmp + 'class_schedule__edit',

  controller: 'ClassSchedulesEditController',

 })

 .when('/class-schedule/view-faculty/:course_schedule_id/:id', {

   templateUrl: tmp + 'class_schedule__view_faculty',

  controller: 'ClassSchedulesViewFacultyController',

 })

 .when('/class-schedule/edit-faculty/:course_schedule_id/:id', {

   templateUrl: tmp + 'class_schedule__edit_faculty',

  controller: 'ClassSchedulesEditFacultyController',

 })

 .when('/class-schedule/view-room/:college_id/:building_id/:room_id/:id', {

   templateUrl: tmp + 'class_schedule__view_room',

  controller: 'ClassSchedulesViewRoomController',

 })

 .when('/class-schedule/edit-room/:college_id/:building_id/:room_id/:id', {

   templateUrl: tmp + 'class_schedule__edit_room',

  controller: 'ClassSchedulesEditRoomController',

 })

 .when('/class-schedule/view/:id', {

    templateUrl: tmp + 'class_schedule__view',

    controller: 'ClassSchedulesViewController',

  });

});


