app.controller('CourseScheduleController', function($scope,$routeParams,Select,CourseSchedule) {

  $scope.curriculum_id = $routeParams.id;

  $scope.program_id = $routeParams.program_id;

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.search = {};

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.search.academic_term_id = e.data[0].id;

      $scope.filterData();

    }

  });

  Select.get({ code: '_get_curr_courses',curriculum_id : $scope.curriculum_id },function(e){

    $scope.courses = e.data;

  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    CourseSchedule.query(options, function(e) {

      if (e.ok) {

        $scope.datas = e.data;

        $scope.paginator = e.paginator;

        $scope.pages = paginator($scope.paginator, 5);

      }

    });

  }

  $scope.load();
  
  $scope.reload = function(options) {
  
    $scope.search = {};
 
    $scope.searchTxt = '';

    $scope.academic_term_id = null;

    $scope.course_id = null;

    $scope.load();

  }

  $scope.searchy = function(search) {

    search = typeof search !== 'undefined' ? search : '';

    if (search.length > 0){

      $scope.load({

        search: search,

        academic_term_id : $scope.academic_term_id,

        course_id : $scope.course_id

      });

    }else{

      $scope.load({

        academic_term_id : $scope.academic_term_id,

        course_id : $scope.course_id

      });
    
    }

  }

  $scope.filterData = function(){

    $scope.academic_term_id = null;

    $scope.course_id = null;

    if($scope.search.academic_term_id !== undefined && $scope.search.academic_term_id !== '' && $scope.search.academic_term_id !== null){

      $scope.academic_term_id = $scope.search.academic_term_id;

    }

    if($scope.search.course_id !== undefined && $scope.search.course_id !== '' && $scope.search.course_id !== null){

      $scope.course_id = $scope.search.course_id;

    }

    $scope.load({

      search : $scope.searchTxt,

      academic_term_id : $scope.academic_term_id,

      course_id : $scope.course_id

    });

    Select.get({ code : 'faculty-schedule',search : $scope.searchTxt,academic_term_id : $scope.academic_term_id, course_id : $scope.course_id }, function(e) {

      $scope.faculties = e.data;

    });

  }

  $scope.showSchedule = false;

  $scope.getFacultySchedule = function(course_schedule_id){

    Select.get({ code : 'get-faculty-schedule', course_schedule_id : course_schedule_id }, function(e) {

      $scope.facultySchedule = e.data;

      $scope.days = e.daysOfWeek;

    });

    //CODE FOR THE SCHEDULE CHART

      setTimeout(function(){

        jQuery(document).ready(function($){

          function formatTimestampToStandardTime(timestamp) {

            // Create a new Date object using the Unix timestamp
            const date = new Date(timestamp * 1000); // Multiply by 1000 to convert seconds to milliseconds

            // Get the components of the date (hours, minutes, AM/PM)
            const hours = date.getHours() % 12 || 12; // Get hours in 12-hour format

            const minutes = String(date.getMinutes()).padStart(2, '0'); // Ensure minutes have leading zeros

            const amPm = date.getHours() >= 12 ? 'PM' : 'AM';

            // Create a string in the desired format
            const formattedTime = `${hours}:${minutes} ${amPm}`;

            return formattedTime;

          }

          var transitionEnd = 'webkitTransitionEnd otransitionend oTransitionEnd msTransitionEnd transitionend';

          var transitionsSupported = ( $('.csstransitions').length > 0 );

          //if browser does not support transitions - use a different event to trigger them

          if( !transitionsSupported ) transitionEnd = 'noTransition';
          
          //should add a loding while the events are organized 

          function SchedulePlan( element ) {
     
            this.element = element;
     
            this.timeline = this.element.find('.timeline');
     
            this.timelineItems = this.timeline.find('li');
     
            this.timelineItemsNumber = this.timelineItems.length;
     
            this.timelineStart = getScheduleTimestamp(this.timelineItems.eq(0).text());
     
            //need to store delta (in our case half hour) timestamp
     
            this.timelineUnitDuration = getScheduleTimestamp(this.timelineItems.eq(1).text()) - getScheduleTimestamp(this.timelineItems.eq(0).text());

            this.eventsWrapper = this.element.find('.events');

            this.eventsGroup = this.eventsWrapper.find('.events-group');

            this.singleEvents = this.eventsGroup.find('.single-event');

            this.eventSlotHeight = this.eventsGroup.eq(0).children('.top-info').outerHeight();

            this.animating = false;

            this.initSchedule();

          }

          SchedulePlan.prototype.initSchedule = function() {
       
            this.scheduleReset();
       
            this.initEvents();
       
          };

          SchedulePlan.prototype.scheduleReset = function() {
      
            var mq = this.mq();
      
            if( mq == 'desktop' && !this.element.hasClass('js-full') ) {
      
              //in this case you are on a desktop version (first load or resize from mobile)
      
              this.eventSlotHeight = this.eventsGroup.eq(0).children('.top-info').outerHeight();
      
              this.element.addClass('js-full');
      
              this.placeEvents();
      
              this.element.hasClass('modal-is-open') && this.checkEventModal();
      
            } else if(  mq == 'mobile' && this.element.hasClass('js-full') ) {
      
              //in this case you are on a mobile version (first load or resize from desktop)
      
              this.element.removeClass('js-full loading');
      
              this.eventsGroup.children('ul').add(this.singleEvents).removeAttr('style');
      
              this.eventsWrapper.children('.grid-line').remove();
      
              this.element.hasClass('modal-is-open') && this.checkEventModal();
      
            } else if( mq == 'desktop' && this.element.hasClass('modal-is-open')){
      
              //on a mobile version with modal open - need to resize/move modal window
      
              this.checkEventModal('desktop');
      
              this.element.removeClass('loading');
      
            } else {
      
              this.element.removeClass('loading');
      
            }
      
          };

          SchedulePlan.prototype.initEvents = function() {
     
            var self = this;

            this.singleEvents.each(function(){

              var start = $(this).data('start'); // Assuming this is '13:45'

              var timeArray = start.split(':');
      
              var hours = parseInt(timeArray[0], 10);
      
              var minutes = timeArray[1];

              var period = hours >= 12 ? 'PM' : 'AM';

              if (hours > 12) {

                hours -= 12;

              }

              start = hours + ':' + minutes;

              var end = $(this).data('end');

              timeArray = end.split(':');

              hours = parseInt(timeArray[0], 10);

              minutes = timeArray[1];

              period = hours >= 12 ? 'PM' : 'AM';

              if (hours > 12) {
                  hours -= 12;
              }

              end = hours + ':' + minutes;

              var durationLabel = '<span class="event-date">'+start+' - '+end+'</span>';

            });

          };

          SchedulePlan.prototype.placeEvents = function() {
     
            var self = this;
     
            this.singleEvents.each(function(){
     
              //place each event in the grid -> need to set top position and height
     
              var start = getScheduleTimestamp($(this).attr('data-start')),duration = getScheduleTimestamp($(this).attr('data-end')) - start;

              var eventTop = self.eventSlotHeight*(start - self.timelineStart)/self.timelineUnitDuration,eventHeight = self.eventSlotHeight*duration/self.timelineUnitDuration;

              $(this).css({

                top: (eventTop -1) +'px',

                height: (eventHeight+1)+'px'

              });

            });

            this.element.removeClass('loading');

          };

          SchedulePlan.prototype.mq = function(){

            //get MQ value ('desktop' or 'mobile') 

            var self = this;

            return window.getComputedStyle(this.element.get(0), '::before').getPropertyValue('content').replace(/["']/g, '');

          };

          var schedules = $('.cd-schedule');

          var objSchedulesPlan = [],windowResize = false;
          
          if( schedules.length > 0 ) {

            schedules.each(function(){

              //create SchedulePlan objects

              objSchedulesPlan.push(new SchedulePlan($(this)));

            });

          }

          $(window).on('resize', function(){
         
            if( !windowResize ) {
         
              windowResize = true;
         
              (!window.requestAnimationFrame) ? setTimeout(checkResize) : window.requestAnimationFrame(checkResize);
         
            }
         
          });

          $(window).keyup(function(event) {
   
            if (event.keyCode == 27) {
   
              objSchedulesPlan.forEach(function(element){
   
                element.closeModal(element.eventsGroup.find('.selected-event'));
   
              });
   
            }
   
          });

          function checkResize(){
      
            objSchedulesPlan.forEach(function(element){
      
              element.scheduleReset();
      
            });
      
            windowResize = false;
      
          }

          function getScheduleTimestamp(time) {

            //accepts hh:mm format - convert hh:mm to timestamp
      
            time = time.replace(/ /g,'');
      
            var timeArray = time.split(':');
      
            var timeStamp = parseInt(timeArray[0])*60 + parseInt(timeArray[1]);

            return timeStamp;

          }

          function transformElement(element, value) {
     
            element.css({
     
              '-moz-transform': value,
     
              '-webkit-transform': value,
     
              '-ms-transform': value,
     
              '-o-transform': value,
     
              'transform': value
     
            });
     
          }
     
        });

      },350);

    //END 

    $scope.showSchedule = true;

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

});

app.controller('CourseScheduleAddController', function($scope,$routeParams, CourseSchedule, Select) {

  $scope.curriculum_id = $routeParams.id;

  $scope.program_id = $routeParams.program_id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    CourseSchedule : {

      curriculum_id : $scope.curriculum_id,

      program_id : $scope.program_id,

    }

  }

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.data.CourseSchedule.academic_term_id = e.data[0].id;

    }

  });

  Select.get({ code: '_get_curr_courses',curriculum_id : $scope.curriculum_id },function(e){

    $scope.courses = e.data;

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

    $scope.data.CourseSchedule.faculty_id = $scope.employee.id;

    $scope.data.CourseSchedule.faculty_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      CourseSchedule.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/course-schedule/' + $scope.program_id +'/' + $scope.curriculum_id;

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

app.controller('CourseScheduleEditController', function($scope, $routeParams, CourseSchedule, Select) {
  
  $scope.id = $routeParams.id;

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.program_id = $routeParams.program_id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.data.CourseSchedule.academic_term_id = e.data[0].id;

    }

  });

  Select.get({ code: '_get_curr_courses',curriculum_id : $scope.curriculum_id },function(e){

    $scope.courses = e.data;

  });

  // load 

  $scope.load = function() {

    CourseSchedule.get({ id: $scope.id }, function(e) {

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

    $scope.data.CourseSchedule.faculty_id = $scope.employee.id;

    $scope.data.CourseSchedule.faculty_name = $scope.employee.name;

  }

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      CourseSchedule.save({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/course-schedule/' + $scope.program_id +'/' + $scope.curriculum_id;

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

app.controller('CourseScheduleAddFacultyController', function($scope,$routeParams, CourseSchedule, Select) {

  $scope.faculty_id = $routeParams.id;

  $('#form').validationEngine('attach');

  $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    CourseSchedule : {}

  }

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.data.CourseSchedule.academic_term_id = e.data[0].id;

    }

  });

  Select.get({ code: '_get_curr_courses',faculty_id : $scope.faculty_id },function(e){

    $scope.courses = e.data;

  });

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');
    
    if (valid) {

      $scope.data.CourseSchedule.by_faculty = true;

      $scope.data.CourseSchedule.faculty_id = $scope.faculty_id;

      CourseSchedule.save($scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/schedule-courses/view-by-faculty-schedule/' + $scope.faculty_id;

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

app.controller('CourseScheduleViewFacultyController', function($scope, $routeParams, CourseSchedule,ClassSchedule) {
  
  $scope.id = $routeParams.id;

  $scope.faculty_id = $routeParams.faculty_id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    CourseSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.class_name +' ?', function(c) {

      if (c) {

        CourseSchedule.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/schedule-courses/view-by-faculty-schedule/' + $scope.faculty_id;

          }

        });

      }

    });

  } 

});

app.controller('CourseScheduleEditFacultyController', function($scope, $routeParams, CourseSchedule, Select) {
  
  $scope.id = $routeParams.id;

  $scope.faculty_id = $routeParams.faculty_id;

  $("#form").validationEngine('attach');

  $('.datepicker').datepicker({

    format:    'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  Select.get({ code: 'academic-term-list' },function(e){

    $scope.academic_terms = e.data;

    if($scope.academic_terms.length > 0){

      $scope.data.CourseSchedule.academic_term_id = e.data[0].id;

    }

  });

  Select.get({ code: '_get_curr_courses',faculty_id : $scope.faculty_id },function(e){

    $scope.courses = e.data;

  });

  // load 

  $scope.load = function() {

    CourseSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();

  $scope.save = function() {

    valid = $("#form").validationEngine('validate');

    if (valid) {

      $scope.data.CourseSchedule.by_faculty = true;

      $scope.data.CourseSchedule.faculty_id = $scope.faculty_id;

      CourseSchedule.save({id:$scope.id}, $scope.data, function(e) {

        if (e.ok) {

          $.gritter.add({

            title: 'Successful!',

            text:  e.msg,

          });

          window.location = '#/schedule-courses/view-by-faculty-schedule/' + $scope.faculty_id;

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

app.controller('CourseScheduleViewController', function($scope, $routeParams, CourseSchedule,ClassSchedule) {
  
  $scope.id = $routeParams.id;

  $scope.curriculum_id = $routeParams.curriculum_id;

  $scope.program_id = $routeParams.program_id;

  $scope.data = {};

  // load 
  $scope.load = function() {

    CourseSchedule.get({ id: $scope.id }, function(e) {

      $scope.data = e.data;

    });

  }

  $scope.load();  

  // remove 
  $scope.removeClass = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.class_event +' ?', function(c) {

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

  // remove 
  $scope.remove = function(data) {

    bootbox.confirm('Are you sure you want to remove '+ data.course_id +' ?', function(c) {

      if (c) {

        CourseSchedule.remove({ id: data.id }, function(e) {

          if (e.ok) {

            $.gritter.add({

              title: 'Successful!',

              text:  e.msg,

            });

            window.location = '#/course-schedule/' + $scope.curriculum_id;
            
          }

        });

      }

    });

  } 

});