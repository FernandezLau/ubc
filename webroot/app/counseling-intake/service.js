 app.factory("CounselingIntake", function($resource) {

  return $resource( api + "counseling_intakes/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
