app.controller('ScheduleCourseNewByClassController', function($scope,ScheduleCourseByClassCollege,Select) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ScheduleCourseByClassCollege.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
 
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

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/college?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/college?print=1');

    }

  }

});

app.controller('ScheduleCourseNewByClassProgramController', function($scope,$routeParams,ScheduleCourseByClassProgram,Select) {

  $scope.id = $routeParams.id;

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.id;

    ScheduleCourseByClassProgram.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
 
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

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/college_programs?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/college_programs?print=1');

    }

  }

});

app.controller('ScheduleCourseNewByClassCurriculumController', function($scope,$routeParams,ScheduleCourseByClassCurriculum,Select) {

  $scope.id = $routeParams.id;

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['program_id'] = $scope.id;

    ScheduleCourseByClassCurriculum.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';
 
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

  Select.get({code: 'year-term-list'}, function(e) {

    $scope.year_level_term = e.data;

  });

  $scope.searchFilter = function(search) {
   
    $scope.searchTxt = '';

    $scope.year = null;

    if($scope.selectedFilter == 'semester'){

      $scope.semester = search.semester;

    }

    $scope.load({

      semester : $scope.semester

    });
  
  } 

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/curriculums?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/curriculums?print=1');

    }

  }

});

