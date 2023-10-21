app.config(function($routeProvider) {

  $routeProvider

  .when('/schedule-course-new/view-by-class', {

    templateUrl: tmp + 'schedule_course_new__by_class',

    controller: 'ScheduleCourseNewByClassController',

  })

 .when('/schedule-course-new/view-by-class-programs/:id', {

   templateUrl: tmp + 'schedule_course_new__by_class_programs',

   controller: 'ScheduleCourseNewByClassProgramController',

  })

 .when('/schedule-course-new/view-by-class-curriculums/:id', {

   templateUrl: tmp + 'schedule_course_new__by_class_curriculums',

   controller: 'ScheduleCourseNewByClassCurriculumController',

  });

});


