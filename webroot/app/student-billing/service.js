 app.factory("StudentBilling", function($resource) {

  return $resource( api + "student_billings/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
