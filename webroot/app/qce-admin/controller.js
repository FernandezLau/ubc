app.controller('QceAdminController', function($scope, College) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    College.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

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

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search

      });

    }else{

      $scope.load();
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.description +' ?', function(c) {

      if (c) {

        AcademicTerm.remove({ id: data.id }, function(e) {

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

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/college?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/college?print=1');

    }

  }

});

app.controller('QceAdminViewController', function($scope, $routeParams,QceAdminFaculty, Select) {

  $scope.id = $routeParams.id;

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.id;

    QceAdminFaculty.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.college = e.college;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_admin_faculty?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/qce_admin_faculty?print=1');

    }

  }

});

app.controller('QceAdminViewFacultyController', function($scope, $routeParams,QceAdminFaculty,QceAdminFacultyEvaluation,QceAdminFacultyEvaluator,QceAdminFacultyTurnout,Select) {

  $scope.college_id = $routeParams.college_id;

  $scope.faculty_id = $routeParams.faculty_id;

  $scope.search = {};

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  $scope.results = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['faculty_id'] = $scope.faculty_id;

    QceAdminFacultyEvaluation.query(options, function(e) {

      if (e.ok) {

        $scope.evaluations = e.data;

        $scope.average = e.average;

        $scope.college = e.college;

        $scope.faculty = e.faculty;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.evaluator = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['faculty_id'] = $scope.faculty_id;

    QceAdminFacultyEvaluator.query(options, function(e) {

      if (e.ok) {

        $scope.evaluators = e.data;

        $scope.conditionsPrintEval = e.conditionsPrint;

        $scope.paginator_evaluator = e.paginator;

        $scope.pages_evaluator = paginator($scope.paginator_evaluator, 5);

      }

    });

  }

  $scope.turnout = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['faculty_id'] = $scope.faculty_id;

    QceAdminFacultyTurnout.query(options, function(e) {

      if (e.ok) {

        $scope.turnouts = e.data;

        $scope.conditionsPrintTo = e.conditionsPrint;

        $scope.paginator_turnout = e.paginator;

        $scope.pages_turnout = paginator($scope.paginator_turnout, 5);

      }

    });

  }
  
  $scope.load = function(options){

    $scope.results(options);

    $scope.evaluator(options);

    $scope.turnout(options);

  }

  $scope.reload = function(options) {
  
    $scope.search = {};

    $scope.course_id = null;

    $scope.academic_term_id = null;

    $scope.load();

    $scope.filterData();

  }

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id

    });

    Select.get({ code: 'qce-admin-course-list',college_id : $scope.college_id,faculty_id : $scope.faculty_id,academic_term_id : $scope.academic_term_id },function(e){

      $scope.courses = e.data;

    });

  }

  $scope.filterStudent = function(){

    $scope.course_id = null;

    if($scope.search.course_id !== undefined && $scope.search.course_id !== '' && $scope.search.course_id !== null){

      $scope.course_id = $scope.search.course_id;

    }

    $scope.evaluator({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id,

      course_id : $scope.course_id

    });

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

      if (c) {

        QceAdminFaculty.remove({ id: data.id }, function(e) {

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

  $scope.printResults = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_admin_faculty_results?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/qce_admin_faculty_results?print=1');

    }

  }

  $scope.printEvaluator = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_admin_faculty_evaluator?print=1' + $scope.conditionsPrintEval);

    }else{

      printTable(base + 'print/qce_admin_faculty_evaluator?print=1');

    }

  }

  $scope.printTurnout = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/qce_admin_faculty_turnout?print=1' + $scope.conditionsPrintEval);

    }else{

      printTable(base + 'print/qce_admin_faculty_turnout?print=1');

    }

  }

});