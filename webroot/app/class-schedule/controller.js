app.controller('ClassSchedulesController', function($scope, ClassSchedule) {

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    ClassSchedule.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();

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

    bootbox.confirm('Are you sure you want to delete ' + data.code +' ?', function(c) {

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

});

app.controller('ClassSchedulesAddController', function($scope,$routeParams,ClassSchedule, Select) {

  $('#form').validationEngine('attach');

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.course_schedule_id = $routeParams.id;

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  Select.get({code: 'class-event-list'}, function(e){

    $scope.class_events = e.data;

  });

  Select.get({code: 'room-list'}, function(e){

    $scope.rooms = e.data;

  });

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.ClassSchedule.faculty_id = $scope.employee.id;

    $scope.data.ClassSchedule.faculty_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.ClassSchedule.course_schedule_id = $scope.course_schedule_id = $routeParams.id;

      ClassSchedule.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          // window.location = '#/course-schedule/view/' + $scope.curriculum_id + '/' + $scope.course_schedule_id;

          history.back();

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

app.controller('ClassSchedulesViewController', function($scope, $routeParams, ClassSchedule, Select) {

  $scope.id = $routeParams.id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove schedule ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = "#/class-schedule";

          }

        });

      }

    });

  } 

});

app.controller('ClassSchedulesEditController', function($scope, $routeParams, ClassSchedule, Select) {

  $("#form").validationEngine('attach');
  
  $scope.id = $routeParams.id;

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.course_schedule_id = $routeParams.course_schedule_id;

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  Select.get({code: 'class-event-list'}, function(e){

    $scope.class_events = e.data;

  });

  Select.get({code: 'room-list'}, function(e){

    $scope.rooms = e.data;

  });

  // load 

  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.searchEmployee = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-employees';

    Select.query(options, function(e) {

      $scope.employees = e.data.result;

      $scope.employee = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-employee-modal").modal('show');

    });

  }

  $scope.selected = function(employee) { 

    $scope.employee = {

      id   : employee.id,

      code : employee.code,

      name : employee.name

    }; 

  }

  $scope.employeeData = function(id) {

    $scope.data.ClassSchedule.faculty_id = $scope.employee.id;

    $scope.data.ClassSchedule.faculty_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      ClassSchedule.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          // window.location = '#/course-schedule/view/' + $scope.curriculum_id + '/' + $scope.course_schedule_id;

          history.back();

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

app.controller('ClassSchedulesViewFacultyController', function($scope, $routeParams, ClassSchedule, Select) {

  $scope.id = $routeParams.id;

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.course_schedule_id = $routeParams.course_schedule_id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove schedule ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/schedule-courses/view-by-faculty-schedule/' + $scope.data.ClassSchedule.faculty_id;

          }

        });

      }

    });

  } 

});

app.controller('ClassSchedulesEditFacultyController', function($scope, $routeParams, ClassSchedule, Select) {

  $("#form").validationEngine('attach');
  
  $scope.id = $routeParams.id;

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.course_schedule_id = $routeParams.course_schedule_id;

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  Select.get({code: 'class-event-list'}, function(e){

    $scope.class_events = e.data;

  });

  Select.get({code: 'room-list'}, function(e){

    $scope.rooms = e.data;

  });

  // load 

  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      ClassSchedule.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/schedule-courses/view-by-faculty-schedule/' + $scope.data.ClassSchedule.faculty_id;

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

app.controller('ClassSchedulesViewRoomController', function($scope, $routeParams, ClassSchedule, Select) {

  $scope.id = $routeParams.id;

  $scope.college_id = $routeParams.college_id;

  $scope.building_id = $routeParams.building_id;

  $scope.room_id = $routeParams.room_id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove schedule ?', function(c) {

      if (c) {

        ClassSchedule.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/schedule-courses/view-by-room-schedule/' + $scope.college_id + '/' + $scope.building_id + '/' + $scope.room_id;

          }

        });

      }

    });

  } 

});

app.controller('ClassSchedulesEditRoomController', function($scope, $routeParams, ClassSchedule, Select) {

  $("#form").validationEngine('attach');

  $scope.id = $routeParams.id;

  $scope.college_id = $routeParams.college_id;

  $scope.building_id = $routeParams.building_id;

  $scope.room_id = $routeParams.room_id;

  $('.clockpicker').clockpicker({

    donetext: 'Done',

    twelvehour:  true,

    placement: 'bottom',

  });

  Select.get({code: 'class-event-list'}, function(e){

    $scope.class_events = e.data;

  });

  Select.get({code: 'room-list'}, function(e){

    $scope.rooms = e.data;

  });

  // load 

  $scope.load = function() {

    ClassSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      ClassSchedule.update({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/schedule-courses/view-by-room-schedule/' + $scope.college_id + '/' + $scope.building_id + '/' + $scope.room_id;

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