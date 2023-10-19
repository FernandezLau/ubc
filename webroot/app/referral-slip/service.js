 app.factory("ReferralSlip", function($resource) {

  return $resource( api + "referral_slips/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
