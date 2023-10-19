 app.factory("StudentAssessment", function($resource) {

  return $resource( api + "student_assessments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
