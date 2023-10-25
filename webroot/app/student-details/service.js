app.factory("Student", function($resource) {

  return $resource( api + "students/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

<<<<<<< HEAD
app.factory("StudentRegistration", function($resource) {

  return $resource( api + "student_registrations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("StudentBulkRegular", function($resource) {

=======
app.factory("StudentBulkRegular", function($resource) {
>>>>>>> 9dfc838b30557c119b6886c677cd4a57a4127e7e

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
