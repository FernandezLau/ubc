app.factory("QceAdminCounter", function($resource) {

  return $resource( api + "qce_admin_counters/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
