 app.factory("BulkScholarshipTagging", function($resource) {

  return $resource( api + "scholarship_taggings/update_scholarship/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
