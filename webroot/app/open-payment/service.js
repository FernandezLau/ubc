 app.factory("OpenPayment", function($resource) {

  return $resource( api + "open_payments/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
