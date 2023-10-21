app.controller('StudentStandingController', function($scope, Student,Select,StudentBulkRegular,StudentSingleRegular,StudentBulkPromote) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  Select.get({ code: 'college-list' }, function(e) {

    $scope.colleges = e.data;

  });

  Select.get({ code: 'student-academic-term-list'}, function (e){

    $scope.terms = e.data;

  });

  $scope.getCollegeProgram = function(id){

    $scope.college_id = id;

    Select.get({ code: 'college-program-list', college_id : id }, function(e) {

      $scope.programs = e.data;

    });

  }

  $scope.selectall = function() {

    if ($scope.selectAll) {

      bool = true;

    } else {

      bool = false;

    }

    for (i in $scope.datas) {

      $scope.datas[i].check = bool;

    }

  }
  $scope.regular = function(num){

    forRegular = [];

    question = '';

    text = '';

    if(num==1){

      question ='Are you sure you want to set all selected student as regular student?';

      text = 'Students Successfully set as regular.';

      if($scope.datas.length > 0){

        $.each($scope.datas,function(i,value){

          if(value.check){

            forRegular.push({

              student_id : value.id,

              regular_yes : 1

            });

          }

        });

      }
      // console.log(forRegular);

    }else if(num==0){

      question ='Are you sure you want to set all selected student as irregular student?';

      text = 'Students Successfully set as irregular.';

      if($scope.datas.length > 0){

        $.each($scope.datas,function(i,value){

          if(value.check){

            forRegular.push({

              student_id : value.id,

              regular_yes : 0

            });

          }

        });

      }
      // console.log(forRegular);
      
    }



    

    bootbox.confirm(question, function(b){

      if(b) {

        StudentBulkRegular.update(forRegular, function(e){

          if(e.ok){

            $.gritter.add({

              title: 'Successful!',

              text: text

            });

          }   

        });

      }

    });

  }

  $scope.singleRegular = function(num,id){

    forRegular = [];

    question = '';

    text = '';

    if(num==1){

      question ='Are you sure you want to set all selected student as regular student?';

      text = 'Student Successfully set as regular.';

      

    }else if(num==0){

      question ='Are you sure you want to set all selected student as irregular student?';

      text = 'Student Successfully set as irregular.';

      // console.log(forRegular);
      
    }

    bootbox.confirm(question, function(b){

      if(b) {

        StudentSingleRegular.update({id:id,regular_yes:num}, function(e){

          if(e.ok){

            $.gritter.add({

              title: 'Successful!',

              text: text

            });

          }   

        });

      }

    });

  }

  $scope.bulkPromote = function(promote){

    forPromote = [];

      if($scope.datas.length > 0){

        $.each($scope.datas,function(i,value){

          if(value.check){

            forPromote.push({

              student_id : value.id,

              promote : promote

            });

          }

        });

      }
      // console.log(forPromote);

    bootbox.confirm('Are you sure you want to promote all the selected student?', function(b){

      if(b) {

        StudentBulkPromote.update(forPromote, function(e){

          if(e.ok){

            $.gritter.add({

              title: 'Successful!',

              text: 'Students Successfully promoted.'

            });

          }   

        });

      }

    });

  }


  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Student.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.conditionsPrint = '';

  // $scope.load();

  $scope.getData = function(program_id){

    $scope.load({

      academic_term_id: $scope.academic_term_id,

      college_id: $scope.college_id,

      program_id: $scope.program_id,

      year_level: $scope.year_level,

    });

  }
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
   
    $scope.dateToday = null;
   
    $scope.startDate = null;
   
    $scope.endDate = null;

    $scope.college_id = null;

    $scope.program_id = null;

    $scope.academic_term_id = null;

    $scope.year_level = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search        : search,

        date          : $scope.dateToday,

        startDate     : $scope.startDate,

        endDate       : $scope.endDate,

        year_term_id  : $scope.year_term_id,

      });

    }else{

      $scope.load({

        date          : $scope.dateToday,

        startDate     : $scope.startDate,

        endDate       : $scope.endDate,

        year_term_id  : $scope.year_term_id,

      });
    
    }

  }

  $scope.advance_search = function() {

    $scope.search = {};

    $scope.advanceSearch = false;
 
    $scope.position_id = null;
 
    $scope.office_id = null;

    $('.monthpicker').datepicker({

      format: 'MM',

      autoclose: true,

      minViewMode: 'months',

      maxViewMode: 'months'

    });

    $('.input-daterange').datepicker({

      format: 'yyyy-mm-dd'

    });

    $('.datepicker').datepicker('setDate', '');

    $('.monthpicker').datepicker('setDate', '');

    $('.input-daterange').datepicker('setDate', '');

    $('#advance-search-modal').modal('show');

  }

  $scope.searchFilter = function(search) {

    $scope.filter = false;

    $scope.advanceSearch = true;

    $scope.searchTxt = '';

    $scope.dateToday = null;

    $scope.startDate = null;

    $scope.endDate = null;

    if (search.filterBy == 'today') {

      $scope.dateToday = Date.parse('today').toString('yyyy-MM-dd');

      $scope.today = Date.parse('today').toString('yyyy-MM-dd');

      $scope.dateToday = $scope.today;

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

    }else if (search.filterBy == 'custom') {

      $scope.startDate = Date.parse(search.startDate).toString('yyyy-MM-dd');

      $scope.endDate =  Date.parse(search.endDate).toString('yyyy-MM-dd');

    }

    $scope.load({

      date           : $scope.dateToday,

      startDate      : $scope.startDate,

      endDate        : $scope.endDate,

      year_term_id   : $scope.year_term_id,

    });

    $('#advance-search-modal').modal('hide');

  }

  $scope.print = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/prospectus?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/prospectus?print=1');

    }

  }

});

app.controller('StudentStandingViewController', function($scope, $routeParams, Student, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    Student.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

      $scope.prospectus = e.prospectus;

    });

  }

  $scope.load();  

  $scope.print = function (id) {
  
    printTable(base + "print/prospectus_form/" + id);
  
  };

});

