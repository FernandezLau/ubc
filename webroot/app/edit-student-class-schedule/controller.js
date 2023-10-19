app.controller('EditStudentCLassScheduleController', function($scope,EditStudentClassScedule,CourseSchedule,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.schedule = {


  };

  $scope.search = {};

  Select.get({ code: 'edit-schedule-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

    }

  });
  
  Select.get({ code: 'college-list' },function(e){

    $scope.colleges = e.data;

  });

  $scope.load = function(){

    $scope.show_class_list = false;

    $scope.search.college_id = null;

    $scope.search.department_id = null;

    $scope.search.program_id = null;

    $scope.search.course_schedule_id = null;

    $scope.search.year_term_id = null;

    $scope.search.curriculum_course_id = null;

  }

  $scope.getDepartment = function(id){

    $scope.search.department_id = null;

    $scope.search.program_id = null;

    $scope.search.course_schedule_id = null;

    if(id !== undefined && id !== null && id !== ''){
  
      Select.get({ code: 'college-department-list',id : id },function(e){

        $scope.departments = e.data;

      });

    }else{

      $scope.departments = [];

    }

  }

  $scope.getProgram = function(id){

    $scope.search.program_id = null;

    $scope.search.course_schedule_id = null;

    if(id !== undefined && id !== null && id !== ''){
  
      Select.get({ code: 'edit-student-college-department-program-list',id : id },function(e){

        $scope.programs = e.data;

      });

    }else{

      $scope.programs = [];

    }

  }

  $scope.getCourse = function(id){

    $scope.search.course_schedule_id = null;

    if(id !== undefined && id !== null && id !== ''){
      
      if($scope.programs.length > 0){

        $.each($scope.programs,function(i,value){

          if(id == value.id){

            $scope.search.code = value.code;

            $scope.search.name = value.name;

            $scope.search.curriculum_id = value.curriculum_id;

          }

        });

      }

      Select.get({ code: 'edit-student-course-schedule-list',id : id,academic_term_id : $scope.search.academic_term_id },function(e){

        $scope.course_schedules = e.data;

      });

      Select.get({ code: 'edit-student-year-term-list',curriculum_id : $scope.search.curriculum_id },function(e){

        $scope.terms = e.data;

      });

    }else{

      $scope.course_schedules = [];

      $scope.terms = [];

    }

  }

  $scope.getSchedule = function(id){

    if(id !== undefined && id !== null && id !== ''){

      CourseSchedule.get({ id : id,academic_term_id : $scope.search.academic_term_id }, function(e) {

        $scope.schedule = e.data;

      });

    }

  }

  $scope.getCurriculumCourse = function(id){

    if(id !== undefined && id !== null && id !== ''){
  
      Select.get({ code: 'edit-student-curriculum-course-list',year_term_id : $scope.search.year_term_id,curriculum_id : $scope.search.curriculum_id },function(e){

        $scope.curriculum_courses = e.data;

      });

    }else{

      $scope.curriculum_courses = [];

    }

  }

  $scope.showlist = function(){

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== null && $scope.search.academic_term_id !== '' 
      && $scope.search.college_id !== undefined && $scope.search.college_id !== null && $scope.search.college_id !== ''
      && $scope.search.department_id !== undefined && $scope.search.department_id !== null && $scope.search.department_id !== ''
      && $scope.search.program_id !== undefined && $scope.search.program_id !== null && $scope.search.program_id !== ''
      && $scope.search.course_schedule_id !== undefined && $scope.search.course_schedule_id !== null && $scope.search.course_schedule_id !== ''){

      $scope.show_class_list = true;

    } else {

      $.gritter.add({

        title: 'Warning!',

        text: 'All fields are required.',

      });

    }

  }

  $scope.save = function(){

    bootbox.confirm('Are you sure you want to change class schedule ?', function(c) {

      if (c) {

        if($scope.search.curriculum_course_id !== undefined && $scope.search.curriculum_course_id !== null && $scope.search.curriculum_course_id !== ''){

          $scope.schedule.Search = $scope.search;

          EditStudentClassScedule.save($scope.schedule, function(e) {

            if (e.ok) {

              $.gritter.add({

                title: 'Successful!',

                text:  e.msg,

              });

              $scope.load();

            } else {

              $.gritter.add({

                title: 'Warning!',

                text:  e.msg,

              });

            }

          });

        }else{

          $.gritter.add({

            title: 'Warning!',

            text: 'Please select new course schedule!',

          });

        }

      }

    });

  }

});