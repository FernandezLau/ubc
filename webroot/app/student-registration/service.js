app.factory("AdminStudentRegistration", function($resource) {

  return $resource( api + "admin_student_registrations/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AdminStudentRegistrationDeleteAccount", function($resource) {

  return $resource( api + "admin_student_registrations/delete_account/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AdminStudentRegistrationUpdateAccount", function($resource) {

  return $resource( api + "admin_student_registrations/update_account/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AdminStudentRegistrationHideAccount", function($resource) {

  return $resource( api + "admin_student_registrations/hide_account/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AdminStudentRegistrationUpdateAssessmentDetail", function($resource) {

  return $resource( api + "admin_student_registrations/update_assessment_details/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("AdminStudentRegistrationUpdateTransactionDetail", function($resource) {

  return $resource( api + "admin_student_registrations/update_transaction_details/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});