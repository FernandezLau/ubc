app.factory("ScheduleCourseNewCollege", function($resource) {

  return $resource( api + 'schedule_course_news/colleges/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseNewProgram", function($resource) {

  return $resource( api + 'schedule_course_news/programs/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ScheduleCourseNewCurriculum", function($resource) {

  return $resource( api + 'schedule_course_news/curriculums/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

