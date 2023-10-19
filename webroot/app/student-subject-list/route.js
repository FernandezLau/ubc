app.config(function($routeProvider) {

  $routeProvider

  .when('/student-subject-list', {

    templateUrl: tmp + 'student_subject_list__index',

    controller: 'StudentSubjectListController',

  })

  .when('/student-subject-list/view/:id', {

    templateUrl: tmp + 'student_subject_list__view',

    controller: 'StudentSubjectListViewController',

  });

});


