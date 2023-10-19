app.config(function($routeProvider) {

  $routeProvider

  .when('/referral-slip', {

    templateUrl: tmp + 'referral_slip__index',

    controller: 'ReferralSlipController',

  })

 .when('/referral-slip/add', {

   templateUrl: tmp + 'referral_slip__add',

  controller: 'ReferralSlipAddController',

 })

 .when('/referral-slip/edit/:id', {

   templateUrl: tmp + 'referral_slip__edit',

   controller: 'ReferralSlipEditController',

  })

 .when('/referral-slip/view/:id', {

    templateUrl: tmp + 'referral_slip__view',

    controller: 'ReferralSlipViewController',

  });

});

