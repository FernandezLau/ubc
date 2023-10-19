 app.factory("CollegeProgram", function($resource) {

  return $resource( api + "college_programs/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
