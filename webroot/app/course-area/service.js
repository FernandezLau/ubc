 app.factory("CourseArea", function($resource) {

  return $resource( api + "course_areas/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
