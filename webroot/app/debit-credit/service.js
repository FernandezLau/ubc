 app.factory("DebitCredit", function($resource) {

  return $resource( api + "debit_credits/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
