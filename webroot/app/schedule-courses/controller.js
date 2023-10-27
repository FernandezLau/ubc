app.controller('ScheduleCourseController', function($scope,Select) {

});

app.controller('ScheduleCourseByClassController', function($scope,ScheduleCourseByClassCollege,Select) {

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

  $scope.printByClasses = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/by_classes_college?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/by_classes_college?print=1');

    }

  }

});

app.controller('ScheduleCourseByClassProgramController', function($scope,$routeParams,ScheduleCourseByClassProgram,Select) {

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

app.controller('ScheduleCourseByClassCurriculumController', function($scope,$routeParams,ScheduleCourseByClassCurriculum,Select) {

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

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/curriculums?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/curriculums?print=1');

    }

  }

});

app.controller('ScheduleCourseByFacultyController', function($scope,ScheduleCourseByFaculty,Select) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ScheduleCourseByFaculty.query(options, function(e) {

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

    $scope.academic_term_id = null;
 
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
    

      printTable(base + 'print/faculty?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/faculty?print=1');

    }

  }

  $scope.printByFaculty = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/by_faculty?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/by_faculty?print=1');

    }

  }

});

app.controller('ScheduleCourseByFacultyScheduleController', function($scope,$routeParams,ScheduleCourseByFacultySchedule,ScheduleCourseByFacultyClasses,ClassSchedule,CourseSchedule,Select) {

  $scope.id = $routeParams.id;

  $scope.search = {};

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  $scope.main = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['faculty_id'] = $scope.id;

    ScheduleCourseByFacultySchedule.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.search.faculty = e.faculty;

        $scope.paginator = e.paginator;

        $scope.conditionsPrint = e.conditionsPrint;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.class = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['faculty_id'] = $scope.id;

    ScheduleCourseByFacultyClasses.query(options, function(e) {

      if (e.ok) {

        $scope.classes = e.data;

        $scope.paginator_classes = e.paginator;

        $scope.conditionsPrintClasses = e.conditionsPrint;

        $scope.pages_classes = paginator($scope.paginator_classes, 5);

      }

    });

  }

  $scope.load = function(options){

    $scope.main(options);

    $scope.class(options);

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

    $scope.academic_term_id = null;
 
    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        academic_term_id : $scope.academic_term_id

      });

    }else{

      $scope.load({

        academic_term_id : $scope.academic_term_id

      });
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.class_name +' ?', function(c) {

      if (c) {

        CourseSchedule.remove({ id: data.id }, function(e) {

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

  // remove 
  $scope.removeClass = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.class_name +' ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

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

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/faculty_class?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/faculty_class?print=1');

    }

  }

  $scope.printClasses = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/faculty_class_taught?print=1' + $scope.conditionsPrintClasses);

    }else{

      printTable(base + 'print/faculty_class_taught?print=1');

    }

  }

});

app.controller('ScheduleCourseByRoomController', function($scope,ScheduleCourseByRoomCollege,Select) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ScheduleCourseByRoomCollege.query(options, function(e) {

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

  $scope.printByRoom = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/by_room_college?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/by_room_college?print=1');

    }

  }

});

app.controller('ScheduleCourseByRoomBuildingController', function($scope,$routeParams,ScheduleCourseByRoomBuilding,Select) {

  $scope.college_id = $routeParams.id;

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    ScheduleCourseByRoomBuilding.query(options, function(e) {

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
    

      printTable(base + 'print/buildings?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/buildings?print=1');

    }

  }

});

app.controller('ScheduleCourseByRoomRoomsController', function($scope,$routeParams,ScheduleCourseByRoomRoom,Select) {

  $scope.college_id = $routeParams.college_id;

  $scope.building_id = $routeParams.building_id;

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['building_id'] = $scope.building_id;

    ScheduleCourseByRoomRoom.query(options, function(e) {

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
    

      printTable(base + 'print/rooms?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/rooms?print=1');

    }

  }

});

app.controller('ScheduleCourseByRoomUtilizationController', function($scope,$routeParams,ScheduleCourseByRoomUtlization,Select) {

  $scope.college_id = $routeParams.college_id;

  $scope.building_id = $routeParams.building_id;

  $scope.search = {}

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['building_id'] = $scope.building_id;

    ScheduleCourseByRoomUtlization.query(options, function(e) {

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

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/rooms_utilization?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/rooms_utilization?print=1');

    }

  }

});

app.controller('ScheduleCourseByRoomScheduleController', function($scope,$routeParams,ScheduleCourseByRoomSchedule,ClassSchedule,Select) {

  $scope.college_id = $routeParams.college_id;

  $scope.building_id = $routeParams.building_id;

  $scope.room_id = $routeParams.room_id;

  $scope.search = {}

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['college_id'] = $scope.college_id;

    options['building_id'] = $scope.building_id;

    options['room_id'] = $scope.room_id;

    ScheduleCourseByRoomSchedule.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.search.room = e.room;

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

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.class_name +' ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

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

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/by_room_classes?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/by_room_classes?print=1');

    }

  }

});

app.controller('ScheduleCourseByStudentController', function($scope,ScheduleCourseByStudent,Select) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ScheduleCourseByStudent.query(options, function(e) {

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
    

      printTable(base + 'print/view_by_students?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/view_by_students?print=1');

    }

  }

});

app.controller('ScheduleCourseByStudentScheduleController', function($scope,$routeParams,ScheduleCourseByStudentSchedule,Select) {

  $scope.id = $routeParams.id;

  $scope.search = {};

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['student_id'] = $scope.id;

    ScheduleCourseByStudentSchedule.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.search.student = e.student;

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

    $scope.academic_term_id = null;
 
    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        academic_term_id : $scope.academic_term_id

      });

    }else{

      $scope.load({

        academic_term_id : $scope.academic_term_id

      });
    
    }

  }

  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to delete ' + data.class_name +' ?', function(c) {

      if (c) {

        CourseSchedule.remove({ id: data.id }, function(e) {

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

  // remove 
  $scope.removeClass = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.class_name +' ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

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

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id

    });

  }

  $scope.print = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/faculty_class?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/faculty_class?print=1');

    }

  }

  $scope.printClasses = function(){

    date = "";
    
    if ($scope.conditionsPrint !== '') {
    

      printTable(base + 'print/faculty_class_taught?print=1' + $scope.conditionsPrintClasses);

    }else{

      printTable(base + 'print/faculty_class_taught?print=1');

    }

  }

});