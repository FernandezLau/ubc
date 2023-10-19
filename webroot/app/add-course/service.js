 app.factory("AddCourse", function($resource) {

  return $resource( api + "add_courses/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});