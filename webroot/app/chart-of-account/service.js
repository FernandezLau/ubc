 app.factory("ChartOfAccount", function($resource) {

  return $resource( api + "chart_of_accounts/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
