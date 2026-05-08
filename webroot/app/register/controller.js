app.controller('RegisterController', function($scope, Register) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.load = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    Register.query(options, function(e) {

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

    bootbox.confirm('Are you sure you want to delete ' + data.term +' ?', function(c) {

      if (c) {

        Register.remove({ id: data.id }, function(e) {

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
    

      printTable(base + 'print/ProgramTerm?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/ProgramTerm?print=1');

    }

  }

});

app.controller('RegisterAddController', function($scope, StudentRegistration, Student, PreregistrationSubject, Select) {

 $('#form').validationEngine('attach');

 $('.datepicker').datepicker({

    format:'mm/dd/yyyy',

    autoclose: true,

    todayHighlight: true,

  });

  $scope.data = {

    Student : {},

    StudentRegistration : {},

    YearLevelTerm : []

  }

  $scope.showAll = false;

  $scope.searchStudent = function(options) {

    options = typeof options !== 'undefined' ?  options : {};

    options['code'] = 'search-student';

    Select.query(options, function(e) {

      $scope.students = e.data.result;

      $scope.student = {};
      
      // paginator

      $scope.paginator  = e.data.paginator;

      $scope.pages = paginator($scope.paginator, 10);

      $("#searched-student-modal").modal('show');

    });

  }

  $scope.selectedStudent = function(student) { 

    $scope.student = {

      id   : student.id,

      code : student.code,

      name : student.name,

      email : student.email,

      college : student.college,

      program : student.program,

      year_level : student.year_level,

      curriculum_id : student.curriculum_id,

    }; 

  }

  Select.get({ code: 'student-academic-term-list' },function(e){

    $scope.academic_terms = e.data;

  });

  $scope.getYearTerm = function(id){

    Select.get({ code : 'curriculum-course-list', year_term_id : id, curriculum_id : $scope.student.curriculum_id, academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

      $scope.courses = e.data;

    });

  }

  $scope.getCourse = function(id) {

    Select.get({ code : 'course-schedule-list-admin', academic_term_id : $scope.data.Student.academic_term_id, course_id : id }, function(e) {

      $scope.schedule = e.data;

    });

  }

  $scope.studentData = function(id) {

    Student.get({ id: $scope.student.id }, function(response) {

      $scope.data = response.data;

      $scope.check = response.check;

      $scope.regular = response.regular;

      $scope.show_subject = false;

      $scope.data.YearLevelTerm = [];

      if($scope.academic_terms.length > 0){

        $scope.data.Student.academic_term_id = $scope.academic_terms[0].id;
        
      }

      Select.get({ code : 'year-term-list' }, function(e) {

        $scope.year_level_term = e.data;

      });

      if(!$scope.check){

        Select.get({ code : 'close-student-curriculum-course-list',curriculum_id : $scope.data.Student.curriculum_id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

          $scope.data.YearLevelTerm = e.data;

        });

      }else{
        
        Select.get({ code : 'open-student-curriculum-course-list',curriculum_id : $scope.data.Student.curriculum_id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

          $scope.data.YearLevelTerm = e.data;

        });

      }

      Select.get({ code : 'get-student-prereg-schedule',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        $scope.studentSchedule = e.data;

        $scope.days = e.daysOfWeek;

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

      });

      Select.get({ code : 'get-total-list',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        $scope.ffsemcount = e.data.ffsemcount;

        $scope.cunits_total = e.data.cunits_total;

        $scope.lecunits_total = e.data.lecunits_total;

        $scope.labunits_total = e.data.labunits_total;

      });
        
      Select.get({ code : 'student-assessment-list',feesID : response.feesID,yeartermID : response.yeartermID,student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        $scope.data.StudentAssessment = e.data.TableOfFeeItem;

        $scope.data.Student.assess_fee = e.data.total;

      });

      $scope.data.Student.year_term_id = response.yeartermID != '' ? response.yeartermID : 1;

      $scope.data.Student.feesID = response.feesID;

    });

    $scope.showAll = true;

  }
  
  $scope.load = function(){

    Student.get({ id: $scope.data.Student.id }, function(response) {

      $scope.data = response.data;

      $scope.check = response.check;

      $scope.regular = response.regular;

      $scope.data.YearLevelTerm = [];

      if($scope.academic_terms.length > 0){

        $scope.data.Student.academic_term_id = $scope.academic_terms[0].id;
        
      }

      if(!$scope.check){

        Select.get({ code : 'close-student-curriculum-course-list',curriculum_id : $scope.data.Student.curriculum_id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

          $scope.data.YearLevelTerm = e.data;

        });

      }else{
        
        Select.get({ code : 'open-student-curriculum-course-list',curriculum_id : $scope.data.Student.curriculum_id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

          $scope.data.YearLevelTerm = e.data;

        });

      }

      Select.get({ code : 'get-total-list',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        $scope.ffsemcount = e.data.ffsemcount;

        $scope.cunits_total = e.data.cunits_total;

        $scope.lecunits_total = e.data.lecunits_total;

        $scope.labunits_total = e.data.labunits_total;

      });
        
      Select.get({ code : 'student-assessment-list',feesID : response.feesID,yeartermID : response.yeartermID,student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        $scope.data.StudentAssessment = e.data.TableOfFeeItem;

        $scope.data.Student.assess_fee = e.data.total;

      });

      $scope.data.Student.year_term_id = response.yeartermID != '' ? response.yeartermID : 1;

      $scope.data.Student.feesID = response.feesID;

    });

  }

  $scope.showSubject = function(){

    Select.get({ code : 'get-total-list',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

      $scope.ffsemcount = e.data.ffsemcount;

      $scope.cunits_total = e.data.cunits_total;

      $scope.lecunits_total = e.data.lecunits_total;

      $scope.labunits_total = e.data.labunits_total;

    });

    $(document).ready(function(){   

      $("#loading-modal").modal({backdrop: 'static', keyboard: false, show:true});

    });

    setTimeout(function() {  
   
      $('.alert').hide();
          
      $("#loading-modal").modal("hide");    

    },3000);

    $scope.show_subject = true;

  }
  
  $scope.addSubject = function(subject){

    bootbox.confirm('Are you sure you want to add subject ' + subject.course +' ?', function(c) {

      if (c) {

        Select.get({ code : 'validate-registration-admin',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

          holder = e.data;

          holder.course = subject.course_id;

          holder.coursesched = subject.course_schedule_id;

          if (e.data.ok) {

            if(holder.year_term_id != "" && holder.year_term_id != null && holder.year_term_id != undefined){
          
              if(holder.course != "" && holder.course != null && holder.course != undefined){
              
                if(holder.coursesched != "" && holder.coursesched != null && holder.coursesched != undefined){

                  Select.get({ code : 'validate-duplicate-course',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id,course_id : holder.course,year_term_id : holder.year_term_id }, function(respo) {

                    if (respo.data.ok) {
                        
                      var returnvalue = respo.data.value.split(";");

                      var string = returnvalue[1];

                      var substring = "Subject already taken last";

                      if(string.indexOf(substring) != -1){

                        Select.get({ code : 'validate-schedule',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id,course_schedule_id : holder.coursesched,year_term_id : holder.year_term_id }, function(resultset) {
                              
                          if (resultset.data.ok) {

                            var array = resultset.data.result.split(';');

                            if(array[0] == 'False'){

                              $.gritter.add({

                                title: 'Warning!',

                                text:  'Conflict schedule.' + '<br>' + array[1]

                              });

                            }else{

                              Select.get({ code : 'validate-course-size',course_schedule_id : holder.coursesched }, function(final) {
                              
                                if (final.data.ok) {

                                  $scope.entry = {

                                    student_id : $scope.data.Student.id,

                                    year_term_id : holder.year_term_id,
                                    
                                    academic_term_id : $scope.data.Student.academic_term_id,

                                    course_schedule_id : holder.coursesched,

                                    course_id : holder.course,

                                  }

                                  PreregistrationSubject.save($scope.entry, function(save) {

                                    if (save.ok) {

                                      $.gritter.add({

                                        title: 'Successful!',

                                        text: save.msg,

                                      });

                                      $scope.load();

                                    } else {

                                      $.gritter.add({

                                        title: 'Warning!',

                                        text:  save.msg,

                                      });

                                    }

                                  });
                                
                                }else{

                                  $.gritter.add({

                                    title: 'Warning!',

                                    text:  'This schedule this already full.'

                                  });

                                }

                              });

                            }

                          }

                        });                            

                      }else{

                        if(returnvalue[0] == "False"){

                          $.gritter.add({

                            title: 'Warning!',

                            text:  returnvalue[1]

                          });
                        
                        }else{

                          Select.get({ code : 'validate-schedule',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id,course_schedule_id : holder.coursesched,year_term_id : holder.year_term_id }, function(resultset) {

                            if (resultset.data.ok) {

                              var array = resultset.data.result.split(';');

                              if(array[0] == 'False'){

                                $.gritter.add({

                                  title: 'Warning!',

                                  text:  'Conflict schedule.' + '<br>' + array[1]

                                });

                              }else{

                                Select.get({ code : 'validate-course-size',course_schedule_id : holder.coursesched }, function(final) {
                                
                                  if (final.data.ok) {

                                    $scope.entry = {

                                      student_id : $scope.data.Student.id,

                                      year_term_id : holder.year_term_id,
                                      
                                      academic_term_id : $scope.data.Student.academic_term_id,

                                      course_schedule_id : holder.coursesched,

                                      course_id : holder.course,

                                    }

                                    PreregistrationSubject.save($scope.entry, function(save) {

                                      if (save.ok) {

                                        $.gritter.add({

                                          title: 'Successful!',

                                          text: save.msg,

                                        });

                                        $scope.load();

                                      } else {

                                        $.gritter.add({

                                          title: 'Warning!',

                                          text:  save.msg,

                                        });

                                      }

                                    });
                                  
                                  }else{

                                    $.gritter.add({

                                      title: 'Warning!',

                                      text:  'This schedule this already full.'

                                    });

                                  }

                                });

                              }

                            }

                          });    

                        }

                      }

                    }

                  });

                }else{

                  $.gritter.add({

                    title: 'Warning!',

                    text:  'Course schedule is empty.',

                  });

                }

              }else{

                $.gritter.add({

                  title: 'Warning!',

                  text:  'Course field is empty.',

                });

              }

            }else{

              $.gritter.add({

                title: 'Warning!',

                text:  'Year term field is empty.',

              });

            }

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  e.data.msg,

            });

          }

        });

        $(document).ready(function(){   

          $("#loading-modal-success").modal({backdrop: 'static', keyboard: false, show:true});

        });

        setTimeout(function() {  
       
          $('.alert').hide();
              
          $("#loading-modal-success").modal("hide");    

        },3000);

      }

    });

  }
  
  $scope.deleteSubject = function(subject){

    bootbox.confirm('Are you sure you want to delete subject ' + subject.Course.title_tmp +' ?', function(c) {

      if (c) {

        Select.get({ code : 'validate-delete-subject',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(respo) {

          if(respo.data.ok){

            PreregistrationSubject.remove({ id: subject.id }, function(e) {

              if (e.ok) {

                $.gritter.add({

                  title: 'Successful!',

                  text:  e.msg,

                });

                $scope.load();

              }else{

                $.gritter.add({

                  title: 'Warning!',

                  text:  e.msg,

                });

              }

            });

            $(document).ready(function(){   

              $("#loading-modal-danger").modal({backdrop: 'static', keyboard: false, show:true});

            });

            setTimeout(function() {  
           
              $('.alert').hide();
                  
              $("#loading-modal-danger").modal("hide");    

            },3000);

          }else{

            $.gritter.add({

              title: 'Warning!',

              text:  respo.data.msg

            });

          }

        });

      }

    });

  }

  $scope.save = function(){
    
    if (confirm("Are you sure you want to save this registration?") == true) {

      Select.get({ code : 'validate-registration',student_id : $scope.data.Student.id,academic_term_id : $scope.data.Student.academic_term_id }, function(e) {

        if (e.data.ok) {

          $(document).ready(function(){            

            $("#loading-modal-warning").modal({backdrop: 'static', keyboard: false, show:true});

          });

          setTimeout(function() {
       
            $('.alert').hide();
                
            $("#loading-modal-warning").modal("hide");  

          },6000);

          StudentRegistration.save($scope.data, function(e) {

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

            text:  'Already registered!',

          });

        }

      });

    }

  }

});