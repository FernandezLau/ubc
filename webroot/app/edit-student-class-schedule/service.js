 app.factory("EditStudentClassScedule", function($resource) {

  return $resource( api + "course_schedules/update_schedule/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
