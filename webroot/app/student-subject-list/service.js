 app.factory("StudentSubjectList", function($resource) {

  return $resource( api + "student_subject_lists/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});