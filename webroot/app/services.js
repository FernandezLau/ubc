app.factory("Select", function($resource) {

  return $resource( api + 'select', {}, { 

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });
  
});

app.factory("Register", function($resource) {

  return $resource( api + 'register', {}, { 

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("ForgotPassword", function($resource) {

  return $resource( api + 'forgot_password', {}, { 

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});

app.factory("RetrievePassword", function($resource) {

  return $resource( api + 'retrieve_password', {}, { 

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});
