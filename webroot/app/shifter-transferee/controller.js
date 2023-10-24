app.controller('ShifterTransfereeController', function($scope, ShifterTransferee,Select) {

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

    ShifterTransferee.query(options, function(e) {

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

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove ' + data.student_no +' ?', function(c) {

      if (c) {

        ShifterTransferee.remove({ id: data.id }, function(e) {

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

});

app.controller('ShifterTransfereeViewController', function($scope, $routeParams, ShifterTransferee, Student, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    ShifterTransferee.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove ' + data.student_no +' ?', function(c) {

      if (c) {

        ShifterTransferee.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/shifter-transferee';

          }

        });

      }

    });

  }

});

app.controller('ShifterTransfereeEditController', function($scope, $routeParams, ShifterTransferee, Select) {
  
  $scope.id = $routeParams.id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({ code: 'student-program-list'}, function (e){

    $scope.programs = e.data;

  });

  Select.get({ code: 'academic-term-list'}, function (e){

    $scope.academic_terms = e.data;

  });

  Select.get({ code: 'student-curriculum-list'}, function (e){

    $scope.curriculums = e.data;

  });

  // load 

  $scope.load = function() {

    ShifterTransferee.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.cancel = function(){ 

    bootbox.confirm('Are you sure you want to cancel this transaction ?', function(b){

      if(b) {
        
        window.location = '#/shifter-transferee'; 

      }

    });

  } 

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      ShifterTransferee.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/shifter-transferee';

        } else {

          $.gritter.add({

            title: 'Warning!',

            text:  e.msg,
            
          });

        }
        
      }); 

    }

  }

});