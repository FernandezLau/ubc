app.config(function($routeProvider) {

  $routeProvider

  .when('/personal-information', {

    templateUrl: tmp + 'personal_information__index',

    controller: 'StudentsController',

  })

  .when('/personal-information/edit-basic', {

   templateUrl: tmp + 'personal_information__edit_basic',

   controller: 'StudentsEditController',

  })

  .when('/personal-information/edit-mother-info', {

   templateUrl: tmp + 'personal_information__edit_mother_info',

   controller: 'StudentsEditController',

  })

  .when('/personal-information/address-info', {

   templateUrl: tmp + 'personal_information__address_info',

   controller: 'StudentsEditController',

  })

  .when('/personal-information/edit-father-info', {

   templateUrl: tmp + 'personal_information__edit_father_info',

   controller: 'StudentsEditController',

  });

});



