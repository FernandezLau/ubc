 app.factory("CertificateOfRegistration", function($resource) {

  return $resource( api + "certificate_of_registrations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
