app.factory("PrintAssessment", function($resource) {

  return $resource( api + "print_assessments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});