app.factory("StudentLog", function($resource) {

  return $resource( api + "student_logs/:id", { id: '@id' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});