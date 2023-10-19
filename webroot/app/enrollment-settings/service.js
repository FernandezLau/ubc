app.factory("EnrollmentSetting", function($resource) {

  return $resource( api + 'enrollment_settings/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

})
