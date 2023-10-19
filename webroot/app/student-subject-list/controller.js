app.controller('StudentSubjectListController', function($scope,StudentSubjectList,Select) {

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

    StudentSubjectList.query(options, function(e) {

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
    

      printTable(base + 'print/student_subject_list?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/student_subject_list?print=1');

    }

  }

});


app.controller('StudentSubjectListViewController', function($scope, $routeParams, StudentSubjectList, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  $scope.search = {};
  
  Select.get({ code: 'student-subject-list-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

  });

  // load 
  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['id'] = $scope.id;

    StudentSubjectList.get(options, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  $scope.filteSubject = function(academic_term_id){

    $scope.load({

      academic_term_id : academic_term_id
      
    });

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.course_code +' ?', function(c) {

      if (c) {

        StudentSubjectList.remove({ id: data.id }, function(e) {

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

  $scope.print = function(){

  	if($scope.search.academic_term_id !== null && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== undefined){

   	  printTable(base + 'print/student_subject_list_view/' + $scope.id + '?academic_term_id = ' + $scope.search.academic_term_id);

  	}else{

   	  printTable(base + 'print/student_subject_list_view/' + $scope.id);

  	}

  }

});