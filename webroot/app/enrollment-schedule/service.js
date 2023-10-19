 app.factory("EnrollmentSchedule", function($resource) {

  return $resource( api + "enrollment_schedules/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

