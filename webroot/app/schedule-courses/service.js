app.factory("ScheduleCourseByClassCollege", function($resource) {

  return $resource( api + 'schedule_course_by_classes/colleges/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByClassProgram", function($resource) {

  return $resource( api + 'schedule_course_by_classes/programs/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByClassCurriculum", function($resource) {

  return $resource( api + 'schedule_course_by_classes/curriculums/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByFaculty", function($resource) {

  return $resource( api + 'schedule_course_by_faculties/faculty/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByFacultySchedule", function($resource) {

  return $resource( api + 'schedule_course_by_faculties/schedules/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByFacultyClasses", function($resource) {

  return $resource( api + 'schedule_course_by_faculties/classes/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByRoomCollege", function($resource) {

  return $resource( api + 'schedule_course_by_rooms/colleges/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByRoomBuilding", function($resource) {

  return $resource( api + 'schedule_course_by_rooms/buildings/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByRoomRoom", function($resource) {

  return $resource( api + 'schedule_course_by_rooms/rooms/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByRoomUtlization", function($resource) {

  return $resource( api + 'schedule_course_by_rooms/utilizations/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByRoomSchedule", function($resource) {

  return $resource( api + 'schedule_course_by_rooms/schedules/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByStudent", function($resource) {

  return $resource( api + 'schedule_course_by_students/students/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseByStudentSchedule", function($resource) {

  return $resource( api + 'schedule_course_by_students/schedules/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});