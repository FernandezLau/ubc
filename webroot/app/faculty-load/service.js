app.factory("FacultyLoad", function($resource) {

  return $resource( api + "faculty_loads/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
