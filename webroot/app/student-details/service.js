app.factory("Student", function($resource) {

  return $resource( api + "students/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("StudentRegistration", function($resource) {

  return $resource( api + "student_registrations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("StudentBulkRegular", function($resource) {


  return $resource( api + "students/bulk_regular/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


 app.factory("StudentSingleRegular", function($resource) {

  return $resource( api + "students/single_regular/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});


  app.factory("StudentBulkPromote", function($resource) {

  return $resource( api + "students/bulk_promote/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

 app.factory("StudentShifterTransferee", function($resource) {

  return $resource( api + "students/shifter_transferees/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
