app.factory("User", function($resource) {
  return $resource( api + "users/:id", { id: '@id' }, {
    query: { method: 'GET', isArray: false },
    update: {
      method: 'POST',
      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },
      transformRequest: function(data) {
        
        // $image = data.User.image;
        // delete data.User.image;
        $data = data;
        
        var formData = new FormData();
        formData.append('data', JSON.stringify($data));
        
        // if ($image != null)
        //   formData.append("file", $image.file);

        // attach file
        fileImage = document.getElementById('fileImage');
        if (fileImage != null && fileImage.files.length > 0)
          formData.append('file', fileImage.files[0]);      
        
        return formData;
      }
    },
    save: {
      method: 'POST',
      headers: { 'Content-Type': undefined, enctype: 'multipart/form-data' },
      transformRequest: function(data) {
        
        // $image = data.User.image;
        // delete data.User.image;
        $data = data;
        
        var formData = new FormData();
        formData.append('data', JSON.stringify($data));
        
        // if ($image != null)
        //   formData.append("file", $image.file);

        // attach file
        fileImage = document.getElementById('fileImage');
        if (fileImage != null && fileImage.files.length > 0)
          formData.append('file', fileImage.files[0]);     

        console.log(fileImage);     
        
        return formData;
      }
    }
  });
});



app.factory("UserPermission", function($resource) {

  return $resource( api + 'user_permissions/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});



app.factory("DeleteSelected", function($resource) {

  return $resource( api + 'user_permissions/deleteSelected/:id', {id:'@id'}, {

    query: { method: 'GET', isArray: false },

    update: { method: 'PUT' }

  });

});



