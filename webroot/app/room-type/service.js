 app.factory("RoomType", function($resource) {

  return $resource( api + "room_types/:id", { id: '@id', search: '@search' }, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' },

    search: { method: 'GET' },

  });

});
