app.factory("QceAdminFaculty", function($resource) {

  return $resource( api + "qce_admin_faculties/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("QceAdminFacultyEvaluation", function($resource) {

  return $resource( api + "qce_admin_faculties/evaluations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("QceAdminFacultyEvaluator", function($resource) {

  return $resource( api + "qce_admin_faculties/evaluators/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("QceAdminFacultyTurnout", function($resource) {

  return $resource( api + "qce_admin_faculties/turnouts/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
