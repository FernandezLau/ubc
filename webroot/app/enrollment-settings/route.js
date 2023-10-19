app.config(function($routeProvider) {

  $routeProvider

  .when('/enrollment-settings', {

    templateUrl: tmp + 'enrollment_settings__index',

    controller: 'EnrollmentSettingsController',

  })

 .when('/enrollment-settings/add', {

   templateUrl: tmp + 'enrollment_settings__add',

  controller: 'EnrollmentSettingsAddController',

 })

 .when('/enrollment-settings/edit/:id', {

   templateUrl: tmp + 'enrollment_settings__edit',

   controller: 'EnrollmentSettingsEditController',

  });

});


