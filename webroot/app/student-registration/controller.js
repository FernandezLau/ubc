app.controller('StudentRegistrationController', function($scope,AdminStudentRegistration,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  Select.get({ code: 'college-list'}, function (e){

    $scope.colleges = e.data;

  });

  Select.get({ code: 'degree-list'}, function (e){

    $scope.degrees = e.data;

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    AdminStudentRegistration.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.header = e.header;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;
 
    $scope.college_id = null;
 
    $scope.degree_id = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search      : search,

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        college_id  : $scope.college_id,

        degree_id   : $scope.degree_id

      });

    }else{

      $scope.load({

        date        : $scope.dateToday,

        startDate   : $scope.startDate,

        endDate     : $scope.endDate,

        college_id  : $scope.college_id,

        degree_id   : $scope.degree_id

      });
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.student_no +' ?', function(c) {

      if (c) {

        AddCourse.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.load();

          }

        });

      }

    });

  }

  $scope.advanceSearch = false;
  
  $scope.advance_search = function() {
  
    $scope.search = {};
 
    $scope.advanceSearch = false;
 
    $('.yearpicker').datepicker({

      format: 'yyyy', 

      autoclose: true, 

      minViewMode: 'years',

      maxViewMode:'years'

    }).on('show', function(e){
    
      if ( e.date ) {
      
        $(this).data('stickyDate', e.date);
      
      } else if($(this).val()){
      
        /**auto-populate existing selection*/
      
        $(this).data('stickyDate', new Date($(this).val()));
      
        $(this).datepicker('setDate', new Date($(this).val()));
      
      } else {
      
        $(this).data('stickyDate', null);
      
      }
    
    }).on('hide', function(e){
    
      var stickyDate = $(this).data('stickyDate');

      if ( !e.date && stickyDate ) {

        $(this).datepicker('setDate', stickyDate);

        $(this).data('stickyDate', null);

      }
    
    });
 
    $('.monthpicker').datepicker({

      format: 'MM', 

      autoclose: true, 

      minViewMode: 'months',

      maxViewMode:'months'

    }).on('show', function(e){
    
      if ( e.date ) {
      
        $(this).data('stickyDate', e.date);
      
      } else if($(this).val()){
      
        /**auto-populate existing selection*/
      
        $(this).data('stickyDate', new Date($(this).val()));
      
        $(this).datepicker('setDate', new Date($(this).val()));
      
      } else {
      
        $(this).data('stickyDate', null);
      
      }
    
    }).on('hide', function(e){
    
      var stickyDate = $(this).data('stickyDate');

      if ( !e.date && stickyDate ) {

        $(this).datepicker('setDate', stickyDate);

        $(this).data('stickyDate', null);

      }
    
    });

    $('.datepicker').datepicker({

      format:    'mm/dd/yyyy',

      autoclose: true,

      todayHighlight: true,

    }).on('show', function(e){
    
      if ( e.date ) {
      
        $(this).data('stickyDate', e.date);
      
      } else if($(this).val()){
      
        /**auto-populate existing selection*/
      
        $(this).data('stickyDate', new Date($(this).val()));
      
        $(this).datepicker('setDate', new Date($(this).val()));
      
      } else {
      
        $(this).data('stickyDate', null);
      
      }
    
    }).on('hide', function(e){
    
      var stickyDate = $(this).data('stickyDate');

      if ( !e.date && stickyDate ) {

        $(this).datepicker('setDate', stickyDate);

        $(this).data('stickyDate', null);

      }
    
    });
 
    $('.input-daterange').datepicker({
 
      format: 'mm/dd/yyyy'

    }).on('show', function(e){
    
      if ( e.date ) {
      
        $(this).data('stickyDate', e.date);
      
      } else if($(this).val()){
      
        /**auto-populate existing selection*/
      
        $(this).data('stickyDate', new Date($(this).val()));
      
        $(this).datepicker('setDate', new Date($(this).val()));
      
      } else {
      
        $(this).data('stickyDate', null);
      
      }
    
    }).on('hide', function(e){
    
      var stickyDate = $(this).data('stickyDate');

      if ( !e.date && stickyDate ) {

        $(this).datepicker('setDate', stickyDate);

        $(this).data('stickyDate', null);

      }
    
    });

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;
 
    $scope.college_id = null;
 
    $scope.degree_id = null;

    if (search.filterBy == 'today') {
     
      $scope.dateToday = Date.parse($scope.today).toString('yyyy-MM-dd');

    }else if (search.filterBy == 'date') {

      $scope.dateToday = Date.parse(search.date).toString('yyyy-MM-dd');
   
    }else if (search.filterBy == 'month') {
   
      date = $('.monthpicker').datepicker('getDate');
   
      year = date.getFullYear();
   
      month = date.getMonth() + 1;
   
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
    
    }else if (search.filterBy == 'this-month') {
      
      date = new Date();
      
      year = date.getFullYear();
      
      month = date.getMonth() + 1;
      
      lastDay = new Date(year, month, 0);

      if (month < 10) month = '0' + month;
      
      $scope.startDate = year + '-' + month + '-01';
      
      $scope.endDate = year + '-' + month + '-' + lastDay.getDate();
   
    }else if (search.filterBy == 'custom-range') {
    
      $scope.startDate = search.startDate;
    
      $scope.endDate = search.endDate;
    
    }else if (search.filterBy == 'year') {
   
      year = search.year;
      
      $scope.startDate = year + '-01-01';
      
      $scope.endDate = year + '-12-31';

    }

    if(search.college_id !== null && search.college_id !== '' && search.college_id !== undefined){

      $scope.college_id = search.college_id;

    }

    if(search.degree_id !== null && search.degree_id !== '' && search.degree_id !== undefined){

      $scope.degree_id = search.degree_id;

    }

    $scope.load({

      date        : $scope.dateToday,

      startDate   : $scope.startDate,

      endDate     : $scope.endDate,

      college_id  : $scope.college_id,

      degree_id   : $scope.degree_id

    });

    $('#advance-search-modal').modal('hide');
  
  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/admin_student_registrations?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/admin_student_registrations?print=1');

    }

  }

});

app.controller('StudentRegistrationViewController', function($scope, $routeParams,AdminStudentRegistration,AdminStudentRegistrationDeleteAccount,AdminStudentRegistrationUpdateAccount,AdminStudentRegistrationHideAccount,AdminStudentRegistrationUpdateTransactionDetail, AdminStudentRegistrationUpdateAssessmentDetail,Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.search = {};
  
  $scope.showLedger = false;

  $scope.showLedgerDetails = false;

  $scope.showAssessment = false;

  Select.get({ code: 'student-subject-list-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

  });

  // load 
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['id'] = $scope.id;

    AdminStudentRegistration.get(options, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.filteSubject = function(academic_term_id){

    $scope.load({

      academic_term_id : academic_term_id
      
    });

  }

  $scope.showLedgerBtn = function(sub,index){

    $scope.selected_index = index;
    
    $scope.data.StudentLedger = sub.StudentLedger;

    $scope.RegID = sub.id;

	  $scope.showLedger = true;

	  $scope.showAssessment = false;

  }

  $scope.showLedgerDetailsBtn = function(sub){
    
    $scope.data.PaymentDetail = sub.PaymentDetail;
    
	  $scope.showLedgerDetails = true;

	  $scope.search.primary_refno = sub.primary_refno;

  }

  $scope.showAssessmentBtn = function(){
  
	  $scope.showLedger = false;

	  $scope.showAssessment = true;

  }

  $scope.editAssessmentDetials = function(data,index) {

    $('#edit_assessment_details_form').validationEngine('attach');
  
    $scope.assessment_tmp = {

      id : data.id,

      assess_fee : data.assess_fee,

      actual_payment : data.actual_payment,

      balance : data.balance,

    };

    $('#edit-assessment-details-modal').modal('show');

  }

  $scope.updateAssessmentDetails = function(data) {

    valid = $("#edit_assessment_details_form").validationEngine('validate');

    if(valid){

      data.assess_fee = number_format(data.assess_fee, 2, '.', '');

      data.actual_payment = number_format(data.actual_payment, 2, '.', '');

      data.balance = number_format(data.balance, 2, '.', '');

      AdminStudentRegistrationUpdateAssessmentDetail.update({ id : data.payment_id }, data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          $('#edit-assessment-details-modal').modal('hide');

          $scope.load();

          $scope.showLedger = false;

          $scope.showAssessment = false;

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

  $scope.edigRegistrationDetails = function(data,index) {

    $('#edit_registration_details_form').validationEngine('attach');
  
    $scope.account_tmp = {

      id : data.StudentLedger.id,

      primary_refno : data.StudentLedger.primary_refno,

      debit : data.StudentLedger.debit,

      credit : data.StudentLedger.credit,

      balance : data.StudentLedger.balance,

    };

    $('#edit-registration-details-modal').modal('show');

  }

  $scope.updateRegistrationDetails = function(data) {

    valid = $("#edit_registration_details_form").validationEngine('validate');

    if(valid){

      data.debit = number_format(data.debit, 2, '.', '');

      data.credit = number_format(data.credit, 2, '.', '');

      data.balance = number_format(data.balance, 2, '.', '');

      AdminStudentRegistrationUpdateTransactionDetail.update({ id : data.payment_id }, data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          $('#edit-registration-details-modal').modal('hide');

          $scope.load();

          $scope.showLedger = false;

          $scope.showAssessment = false;

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }
  
  $scope.updateAccount = function(data) {

    valid = $("#edit_registration_details_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      AdminStudentRegistrationUpdateAccount.update({ id : data.payment_id }, data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          $scope.data.PaymentDetail[data.index]['PaymentDetail']['amount'] = data.amount;

          $('#edit-registration-details-modal').modal('hide');

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }


  $scope.removeAccount = function(data,index) {

    bootbox.confirm('Are you sure you want to delete this account?', function(c) {

      if (c) {

        AdminStudentRegistrationDeleteAccount.remove({ id: data.PaymentDetail.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.data.PaymentDetail.splice(index,1);

          }

        });

      }

    });

  }

  $scope.editAccount = function(data,index) {

    $('#edit_account_form').validationEngine('attach');
  
    $scope.account_tmp = {

      amount : data.PaymentDetail.amount,

      payment_id : data.PaymentDetail.id,

      account : data.AccountFee.account,

      index : index

    };

    $('#edit-account-modal').modal('show');

  }
  
  $scope.updateAccount = function(data) {

    valid = $("#edit_account_form").validationEngine('validate');

    if(valid){

      data.amount = number_format(data.amount, 2, '.', '');

      AdminStudentRegistrationUpdateAccount.update({ id : data.payment_id }, data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          $scope.data.PaymentDetail[data.index]['PaymentDetail']['amount'] = data.amount;

          $('#edit-account-modal').modal('hide');

        } else {

          $('#save').attr('disabled', false);

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,

          });

        }

      });

    }

  }

  $scope.hideAccount = function(data,index) {

    bootbox.confirm('Are you sure you want to hide this account?', function(c) {

      if (c) {

        AdminStudentRegistrationHideAccount.remove({ id: data.PaymentDetail.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            $scope.data.PaymentDetail.splice(index,1);

          }

        });

      }

    });

  }

  $scope.print = function(){

   	printTable(base + 'print/admin_student_registrations_view/' + $scope.id);

  }

});