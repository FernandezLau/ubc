app.config(function($routeProvider) {

  $routeProvider

  .when('/qce-admin-student', {

    templateUrl: tmp + 'qce_admin_student__index',

    controller: 'QceAdminStudentController',

  })

  .when('/qce-admin-student/view/:id', {

    templateUrl: tmp + 'qce_admin_student__view',

    controller: 'QceAdminStudentViewController',

  });

});


