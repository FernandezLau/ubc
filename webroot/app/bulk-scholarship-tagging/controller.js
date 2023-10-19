app.controller('BulkScholarshipTaggingController', function($scope,ScholarshipTagging,ScholarshipTaggingUntag,CourseSchedule,Select) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.schedule = {


  };

  $scope.data = {

    Student : {},

    Student : {}

  }

  $scope.search = {};

  Select.get({ code: 'edit-schedule-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

    }

  });

  Select.get({ code: 'year-term-list' },function(e){

    $scope.year_level_terms = e.data;

  });

  Select.get({ code: 'scholarship-sub-list' },function(e){

    $scope.scholarship_subs = e.data;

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

  $scope.getProgram = function(id){

    $scope.search.program_id = null;

    $scope.search.course_schedule_id = null;

    if(id !== undefined && id !== null && id !== ''){
  
      Select.get({ code: 'new-college-department-program-list',id : id },function(e){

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
     
       Select.get({ code: 'student-for-tagging' ,id : id,academic_term_id : $scope.search.academic_term_id },function(e){

        $scope.students = e.data;

      });


    }else{

      $scope.students = [];

    }

  }

  $scope.getSchedule = function(id){

    if(id !== undefined && id !== null && id !== ''){

      Select.get({ id : id,academic_term_id : $scope.search.academic_term_id }, function(e) {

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
      && $scope.search.program_id !== undefined && $scope.search.program_id !== null && $scope.search.program_id !== ''){

      $scope.show_class_list = true;

    }else{

      $.gritter.add({

        title: 'Warning!',

        text: 'All fields are required.',

      });

    }

  }

  $scope.save = function(){

    bootbox.confirm('Are you sure you want to tag scholarship ?', function(c) {

      if (c) {

          $scope.data.Student = $scope.students;

          $scope.data.Other = $scope.search;

          ScholarshipTagging.save($scope.data, function(e) {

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

      }

    });

  }

  $scope.remove = function(){

    bootbox.confirm('Are you sure you want to untag scholarship ?', function(c) {

      if (c) {

          $scope.data.Student = $scope.students;

          $scope.data.Other = $scope.search;

          ScholarshipTaggingUntag.save($scope.data, function(e) {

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

        }

    });

  }

});

