app.factory("QceAdminStudent", function($resource) {

  return $resource( api + "qce_admin_students/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
