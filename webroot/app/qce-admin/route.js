app.config(function($routeProvider) {

  $routeProvider

  .when('/qce-admin', {

    templateUrl: tmp + 'qce_admin__index',

    controller: 'QceAdminController',

  })

 .when('/academic-term/add', {

   templateUrl: tmp + 'academic_term__add',

  controller: 'AcademicTermAddController',

 })

 .when('/academic-term/edit/:id', {

   templateUrl: tmp + 'academic_term__edit',

   controller: 'AcademicTermEditController',

  })

 .when('/qce-admin/view/:id', {

    templateUrl: tmp + 'qce_admin__view',

    controller: 'QceAdminViewController',

  })

 .when('/qce-admin/view-faculty/:college_id/:faculty_id', {

    templateUrl: tmp + 'qce_admin__view_faculty',

    controller: 'QceAdminViewFacultyController',

  });

});


