 app.factory("ShifterTransferee", function($resource) {

  return $resource( api + "shifter_transferees/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});