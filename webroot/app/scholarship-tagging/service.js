 app.factory("ScholarshipTagging", function($resource) {

  return $resource( api + "scholarship_taggings/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});

app.factory("ScholarshipTaggingUntag", function($resource) {

  return $resource( api + "scholarship_taggings/untag/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
