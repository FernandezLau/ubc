app.config(function($routeProvider) {

  $routeProvider

  .when('/schedule-courses', {

    templateUrl: tmp + 'schedule_courses__index',

    controller: 'ScheduleCourseController',

  })

  .when('/schedule-courses/view-by-class', {

    templateUrl: tmp + 'schedule_courses__by_class',

    controller: 'ScheduleCourseByClassController',

  })

 .when('/schedule-courses/view-by-class-programs/:id', {

   templateUrl: tmp + 'schedule_courses__by_class_programs',

   controller: 'ScheduleCourseByClassProgramController',

  })

 .when('/schedule-courses/view-by-class-curriculums/:id', {

   templateUrl: tmp + 'schedule_courses__by_class_curriculums',

   controller: 'ScheduleCourseByClassCurriculumController',

  })

  .when('/schedule-courses/view-by-faculty', {

    templateUrl: tmp + 'schedule_courses__by_faculty',

    controller: 'ScheduleCourseByFacultyController',

  })

 .when('/schedule-courses/view-by-faculty-schedule/:id', {

   templateUrl: tmp + 'schedule_courses__by_faculty_schedule',

   controller: 'ScheduleCourseByFacultyScheduleController',

  })

  .when('/schedule-courses/view-by-room', {

    templateUrl: tmp + 'schedule_courses__by_room',

    controller: 'ScheduleCourseByRoomController',

  })

  .when('/schedule-courses/view-by-room-building/:id', {

    templateUrl: tmp + 'schedule_courses__by_room_building',

    controller: 'ScheduleCourseByRoomBuildingController',

  })

  .when('/schedule-courses/view-by-room-rooms/:college_id/:building_id', {

    templateUrl: tmp + 'schedule_courses__by_room_rooms',

    controller: 'ScheduleCourseByRoomRoomsController',

  })

  .when('/schedule-courses/view-by-room-utilization/:college_id/:building_id', {

    templateUrl: tmp + 'schedule_courses__by_room_utilization',

    controller: 'ScheduleCourseByRoomUtilizationController',

  })

  .when('/schedule-courses/view-by-room-schedule/:college_id/:building_id/:room_id', {

    templateUrl: tmp + 'schedule_courses__by_room_schedule',

    controller: 'ScheduleCourseByRoomScheduleController',

  })

  .when('/schedule-courses/view-by-student', {

    templateUrl: tmp + 'schedule_courses__by_student',

    controller: 'ScheduleCourseByStudentController',

  })

  .when('/schedule-courses/view-by-student-schedule/:id', {

    templateUrl: tmp + 'schedule_courses__by_student_schedule',

    controller: 'ScheduleCourseByStudentScheduleController',

  });

});


