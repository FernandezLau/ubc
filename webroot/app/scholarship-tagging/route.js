app.config(function($routeProvider) {

  $routeProvider

  .when('/scholarship-tagging', {

    templateUrl: tmp + 'scholarship_tagging__index',

    controller: 'ScholarshipTaggingController',

  })

 .when('/scholarship-tagging/add', {

   templateUrl: tmp + 'scholarship_tagging__add',

  controller: 'ScholarshipTaggingAddController',

 })

 .when('/scholarship-tagging/edit/:id', {

   templateUrl: tmp + 'scholarship_tagging__edit',

   controller: 'ScholarshipTaggingEditController',

  })

 .when('/scholarship-tagging/view/:id', {

    templateUrl: tmp + 'scholarship_tagging__view',

    controller: 'ScholarshipTaggingViewController',

  });

});

