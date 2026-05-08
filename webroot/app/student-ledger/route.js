app.config(function($routeProvider) {

  $routeProvider

  .when('/student-ledger', {

    templateUrl: tmp + 'student_ledger__index',

    controller: 'StudentLedgerController',

  })

  .when('/student-ledger/admin-view/:id', {

    templateUrl: tmp + 'student_ledger__admin_view',

    controller: 'StudentLedgerViewController',

  })

  .when('/student-ledger/view/:id', {

    templateUrl: tmp + 'student_ledger__view',

    controller: 'StudentLedgerViewController',

  });

});


