<?php if (hasAccess('academic term management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">NEW REGISTER</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">

            <div class="col-md-6">
              <div class="form-group">
                <label> ACADEMIC TERM<i class="required">*</i></label>
                <select class="form-control" ng-model="data.Student.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 

            <div class="col-md-6">
              <div class="form-group">
                <label> SEARCH STUDENT </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchTxtStudent" ng-enter="searchStudent({ search: searchTxtStudent })">
              </div>
            </div>

            <div ng-show="showAll">
              <div class="col-md-12">
                <div class="clearfix"></div><hr>
                <h3><b> {{ data.Student.student_no }} : {{ data.Student.full_name | uppercase }} </b></h3>
                
                <div class="row">
                  <div class="col-lg-12">
                    <h6> Campus : {{ data.College.Campus.name }} </h6>
                  </div>
                  <div class="col-lg-12">
                    <h6> College : {{ data.College.name }} </h6>
                  </div>
                  <div class="col-lg-12">
                    <h6> Program : {{ data.CollegeProgram.name }}</h6>
                  </div>
                  <div class="col-lg-12">
                    <h6> Year Level : {{ data.Student.year_level }}</h6>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label> YEAR AND TERM<i class="required">*</i></label>
                  <select selectize ng-change="getYearTerm(filter.year_term_id)" ng-model="filter.year_term_id" ng-options="opt.id as opt.value for opt in year_level_term" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
                </div>
              </div> 

              <div class="col-md-6">
                <div class="form-group">
                  <label> COURSE/SUBJECT <i class="required">*</i></label>
                  <select selectize ng-change="getCourse(filter.course_id)" ng-model="filter.course_id" ng-options="opt.id as opt.value for opt in courses" data-validation-engine="validate[required]">
                    <option value=""></option>
                  </select>
                </div>
              </div> 

              <div class="col-md-12">
                <div class="clearfix"></div><hr>
                <h4 class="header-title">SUBJECTS AND SCHEDULES</h4>
                <div class="single-table">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th style="width: 15px;">#</th>
                          <th class="text-center"> Subject ID </th>
                          <th class="text-center"> Course Code </th>
                          <th class="text-center"> Course Title </th>
                          <th class="text-center"> Credit Unit </th>
                          <th class="text-center"> Class Name </th>
                          <th class="text-center"> Schedule </th>
                          <th class="text-center"> Faculty </th>
                          <th class="text-center"> No. of Enrolled Students </th>
                          <th style="width: 10%"> </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="subject in schedule">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-center">{{ subject.id }}</td>
                          <td class="text-left">{{ subject.code }}</td>
                          <td class="text-center">{{ subject.course }}</td>
                          <td class="text-center">{{ subject.unit }}</td>
                          <td class="text-center">{{ subject.class }}</td>
                          <td class="text-left">
                            <div ng-repeat="data in subject.schedule">
                              {{ data.ClassSchedule.sched }} {{ data.ClassSchedule.time }}
                            </div> 
                          </td>
                          <td class="text-center"> {{ subject.faculty }}</td>
                          <td class="text-center"> {{ subject.enrolled_students }}</td>
                          <td>
                            <button class="btn btn-info btn-info" ng-click="addSubject(subject)"><i class="fa fa-plus"></i> ADD SUBJECT </button>
                          </td>
                        </tr>
                        <tr ng-if="schedule == '' || schedule == null">
                          <td class="text-center" colspan="10">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div> 
                </div> 
                <div class="clearfix"></div><hr>
                <button class="btn btn-success btn-min" ng-click="showSubject()"><i class="fa fa-eye"></i> SHOW SUBJECTS </button>
              </div>

              <div class="col-md-12">
                <div class="warning2" ng-show = "!regular && show_subject">
                  <br>   
                  <p><strong>Note for irregular students (undergrad)!</strong> If no subjects appear to your registration page, please contact your registrar for advising.</p>
                </div> 
              </div>

              <div class="col-md-12" ng-show = "show_subject" style="margin-bottom: 20px">
                <h4 class="header-title"> LIST OF SUBJECT(S) TO APPEAR IN THE CERTIFICATE OF REGISTRATION </h4>
                <div class="clearfix"></div><hr>
                <div class="single-table">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th style="width: 15px;">#</th>
                          <th class="text-center"> Sched-ID </th>
                          <th class="text-center"> Course Code </th>
                          <th class="text-center"> Course Title </th>
                          <th class="text-center"> Credit Units </th>
                          <th class="text-center"> Lec Units </th>
                          <th class="text-center"> Lab Units </th>
                          <th class="text-center"> Class Name </th>
                          <th class="text-center"> Schedule </th>
                          <th class="text-center"> Faculty </th>
                          <th class="text-center" style="width: 8%"> Actions </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="sub in data.PreregistrationSubject">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td class="text-center">{{ sub.course_schedule_id }}</td>
                          <td class="text-center">{{ sub.Course.code }}</td>
                          <td class="text-left">{{ sub.Course.title_tmp }}</td>
                          <td class="text-center">{{ sub.Course.credit_unit }}</td>
                          <td class="text-center">{{ sub.Course.lecture_unit }}</td>
                          <td class="text-center">{{ sub.Course.laboratory_unit }}</td>
                          <td class="text-left">{{ sub.CourseSchedule.class_name }}</td>
                          <td class="text-left">
                            <div ng-repeat="subs in sub.CourseSchedule.sub">{{ subs.schedule }}</div>
                          </td>
                          <td class="text-left">
                            <div ng-repeat="subs in sub.CourseSchedule.sub">{{ subs.faculty }}</div>
                          </td>
                          <td>
                            <button class="btn btn-danger" ng-click="deleteSubject(sub)"><i class="fa fa-trash"></i> DELETE SUBJECT </button>
                          </td>
                        </tr>
                        <tr ng-if="data.PreregistrationSubject == ''">
                          <td class="text-center" colspan="12">No data available.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div> 
                </div> 
                <h6> <b>Totals:</b>&nbsp;&nbsp;Subject(s) : {{ ffsemcount }} &nbsp;&nbsp;Credit Units = {{ cunits_total }}&nbsp; Lecture Units = {{ lecunits_total }} &nbsp; Laboratory Units = {{ labunits_total }}</h6>
              </div>

              <div class="col-md-12" ng-show = "show_subject">
                <div class="row">
                  <div class="col-md-5">
                    <h4 class="header-title"> ASSESSED FEE </h4>
                    <div class="clearfix"></div><hr>
                    <div class="single-table">
                      <div class="table-responsive">
                        <table class="table table-bordered text-center">
                          <thead>
                            <tr class="bg-info">
                              <th style="width: 15px;">#</th>
                              <th class="text-center"> ACCOUNT CODE</th>
                              <th class="text-center" style="width: 15%"> AMOUNT </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr ng-repeat="sub in data.StudentAssessment">
                              <td class="text-center">{{ $index + 1 }}</td>
                              <td class="text-left">{{ sub.code }}</td>
                              <td class="text-right">{{ sub.fee_amount | number : 2 }}</td>
                            </tr>
                            <tr ng-if="data.StudentAssessment != ''">
                              <th class="text-left" colspan="2">GRAND TOTAL</th>
                              <th class="text-right">{{ data.Student.assess_fee | number : 2 }}</th>
                            </tr>
                            <tr ng-if="data.StudentAssessment == ''">
                              <td class="text-center" colspan="3">No data available.</td>
                            </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
                    <div class="clearfix"></div><hr>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="pull-right">
                          <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE REGISTRATION </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-7">
                    <h4 class="header-title"> Class Schedule (Graphical View) </h4>
                    <div class="clearfix"></div><hr>
                    <div class="cd-schedule loading">
                      <div class="timeline">
                        <ul>
                          <li><span>06:00</span></li>
                          <li><span>06:30</span></li>
                          <li><span>07:00</span></li>
                          <li><span>07:30</span></li>
                          <li><span>8:00</span></li>
                          <li><span>8:30</span></li>
                          <li><span>09:00</span></li>
                          <li><span>09:30</span></li>
                          <li><span>10:00</span></li>
                          <li><span>10:30</span></li>
                          <li><span>11:00</span></li>
                          <li><span>11:30</span></li>
                          <li><span>12:00</span></li>
                          <li><span>12:30</span></li>
                          <li><span>1:00</span></li>
                          <li><span>1:30</span></li>
                          <li><span>2:00</span></li>
                          <li><span>2:30</span></li>
                          <li><span>3:00</span></li>
                          <li><span>3:30</span></li>
                          <li><span>4:00</span></li>
                          <li><span>4:30</span></li>
                          <li><span>5:00</span></li>
                          <li><span>5:30</span></li>
                          <li><span>6:00</span></li>
                          <li><span>6:30</span></li>
                          <li><span>7:00</span></li>
                          <li><span>7:30</span></li>
                          <li><span>8:00</span></li>
                          <li><span>8:30</span></li>
                        </ul>
                      </div> <!-- .timeline -->

                      <div class="events">
                        <ul class="wrap">
                          <li class="events-group" ng-repeat="data in studentSchedule">
                            <div class="top-info"><span>{{days[$index]}}</span></div>
                            <ul>
                              <div ng-repeat="sched in data">
                                <li class="single-event" data-start="{{sched.time_start}}" data-end="{{sched.time_end}}" style="background-color: {{sched.color}};">
                                  <a href="#" style="pointer-events: none;">
                                    <em class="event-name">{{sched.class_name}}</em>
                                    <span class="event-date">{{sched.faculty_name}}</span>
                                    <span class="event-date">{{sched.room}}</span>
                                  </a>
                                </li>
                              </div>
                              
                            </ul>
                          </li>

                        </ul>
                      </div>

                    </div> <!-- .cd-schedule -->
                  </div>
                </div>
              </div>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="searched-student-modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">ADVANCE SEARCH</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table table-bordered vcenter table-striped table-condensed">
              <thead>
                <tr>
                  <th class="w30px">#</th>
                  <th class="text-center">STUDENT NUMBER</th>
                  <th class="text-center">NAME</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="student in students">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ student.code }}</td>
                  <td class="uppercase text-center">{{ student.name }}</td>
                  <td>
                    <input icheck type="radio" ng-init="student.selected = false" ng-model="student.selected" name="iCheck" ng-selected="student.selected = true" ng-change="selectedStudent(student)">
                  </td>
                </tr>
              </tbody>
              <tfoot ng-show="paginator.pageCount > 0">
                <tr>
                  <td colspan="4" class="text-center">
                    <div class="clearfix"></div>
                    <div class="row">
                      <div class="col-md-12">
                        <ul class="pagination justify-content-center">
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchStudent({ page: 1 ,search: searchTxtStudent})"><sub>&laquo;&laquo;</sub></a>
                          </li>
                          <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchStudent({ page: 1 ,search: searchTxtStudent})">&laquo;</a>
                          </li>
                          <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                            <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="searchStudent({ page: 1 ,search: searchTxtStudent})">{{ page.number }}</a>
                          </li>
                          <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchStudent({ page: 1 ,search: searchTxtStudent})">&raquo;</a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchStudent({ page: 1 ,search: searchTxtStudent})"><sub>&raquo;&raquo;</sub> </a>
                          </li>
                        </ul>
                        <div class="clearfix"></div>
                        <div class="text-center" ng-show="paginator.pageCount > 0">
                          <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>  
      </div> 

      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE</button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="studentData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<?php endif ?>
<style type="text/css">
  .warning2 {
    margin-bottom: 15px;
    padding: 4px 12px;
    background-color: #ffffcc;
    border-left: 6px solid #ffeb3b;
  }
</style>
<?php echo $this->element('modals/loading/loading-modal') ?>
<?php echo $this->element('modals/loading/loading-modal-success') ?>
<?php echo $this->element('modals/loading/loading-modal-danger') ?>
<?php echo $this->element('modals/loading/loading-modal-warning') ?>

<style>
  .codyhouse {
    text-align: center;
    margin: 40px 0;
  }

  html, body, div, span, applet, object, iframe,
  h1, h2, h3, h4, h5, h6, p, blockquote, pre,
  a, abbr, acronym, address, big, cite, code,
  del, dfn, em, img, ins, kbd, q, s, samp,
  small, strike, strong, sub, sup, tt, var,
  b, u, i, center,
  dl, dt, dd, ol, ul, li,
  fieldset, form, label, legend,
  table, caption, tbody, tfoot, thead, tr, th, td,
  article, aside, canvas, details, embed, 
  figure, figcaption, , hgroup, 
   output, ruby, section, summary,
  time, mark, audio, video {
    margin: 0;
    padding: 0;
    border: 0;
    vertical-align: baseline;
  }
  /* HTML5 display-role reset for older browsers */
  article, aside, details, figcaption, figure, 
   hgroup, section, main {
    display: block;
  }
  body {
    line-height: 1;
  }
  ol, ul {
    list-style: none;
  }
  blockquote, q {
    quotes: none;
  }
  blockquote:before, blockquote:after,
  q:before, q:after {
    content: '';
    content: none;
  }
  table {
    border-collapse: collapse;
    border-spacing: 0;
  }

  /* style css */
  /* -------------------------------- 

  Primary style

  -------------------------------- */
  *, *::after, *::before {
    box-sizing: border-box;
  }

  body {
  /*    font-size: 1.6rem;*/
  /*    font-family: "Source Sans Pro", sans-serif;*/
    color: #222222;
    background-color: white;
  }

  a {
    color: #A2B9B2;
    text-decoration: none;
  }

  /* -------------------------------- 

  Main Components 

  -------------------------------- */
  .cd-schedule {
    position: relative;
  }

  .cd-schedule::before {
    /* never visible - this is used in js to check the current MQ */
    content: 'mobile';
    display: none;
  }

  @media only screen and (min-width: 800px) {
    .cd-schedule {
      width: 100%;
      margin: 20px 0px 0px 0px;
    }
    .cd-schedule::after {
      clear: both;
      content: "";
      display: block;
    }
    .cd-schedule::before {
      content: 'desktop';
    }
  }

  .cd-schedule .timeline {
    display: none;
  }

  @media only screen and (min-width: 800px) {
    .cd-schedule .timeline {
      display: block;
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      width: 100%;
      padding-top: 50px;
    }
    .cd-schedule .timeline li {
      position: relative;
      height: 50px;
    }
    .cd-schedule .timeline li::after {
      /* this is used to create the table horizontal lines */
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 1px;
      background: #EAEAEA;
    }
    .cd-schedule .timeline li:last-of-type::after {
      display: none;
    }
    .cd-schedule .timeline li span {
      display: none;
    }
  }

  @media only screen and (min-width: 1000px) {
    .cd-schedule .timeline li::after {
      width: calc(100% - 60px);
      left: 60px;
    }
    .cd-schedule .timeline li span {
      display: inline-block;
      -webkit-transform: translateY(-50%);
          -ms-transform: translateY(-50%);
              transform: translateY(-50%);
    }
    .cd-schedule .timeline li:nth-of-type(2n) span {
      display: none;
    }
  }

  .cd-schedule .events {
    position: relative;
    z-index: 1;
  }

  .cd-schedule .events .events-group {
    margin-bottom: 30px;
  }

  .cd-schedule .events .top-info {
    width: 100%;
    padding: 0 5%;
    background-color: #BDC4CB;
    color: #2A3F54;
  }

  .cd-schedule .events .top-info > span {
    display: inline-block;
    line-height: 1.2;
    margin-bottom: 10px;
    font-weight: bold;
  }

  .cd-schedule .events .events-group > ul {
    position: relative;
    padding: 0 5%;
    /* force its children to stay on one line */
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    overflow-x: scroll;
    -webkit-overflow-scrolling: touch;
  }

  .cd-schedule .events .events-group > ul::after {
    /* never visible - used to add a right padding to .events-group > ul */
    display: inline-block;
    content: '-';
    width: 1px;
    height: 100%;
    opacity: 0;
    color: transparent;
  }

  .cd-schedule .events .single-event {
    -ms-flex-negative: 0;
        flex-shrink: 0;
    float: left;
    width: 70%;
    max-width: 300px;
    box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.2);
    margin-right: 20px;
    -webkit-transition: opacity .2s, background .2s;
    transition: opacity .2s, background .2s;
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;

  }

  .cd-schedule .events .single-event:last-of-type {
    margin-right: 5%;
  }

  .cd-schedule .events .single-event a {

    height: 100%;
    padding: .8em;
    text-align: center; /* Center the content horizontally */
    height: 100%; /* Ensure the anchor takes the full height */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }

  @media only screen and (min-width: 550px) {
    .cd-schedule .events .single-event {
      width: 40%;
    }
  }

  @media only screen and (min-width: 800px) {
    .cd-schedule .events {
      float: left;
      width: 100%;
    }
    .cd-schedule .events .events-group {
      width: 14.2%;
      float: left;
      border: 1px solid #EAEAEA;
      /* reset style */
      margin-bottom: 0;
    }
    .cd-schedule .events .events-group:not(:first-of-type) {
      border-left-width: 0;
    }
    .cd-schedule .events .top-info {
      /* vertically center its content */
      display: table;
      height: 50px;
      border-bottom: 1px solid #EAEAEA;
      /* reset style */
      padding: 0;
    }
    .cd-schedule .events .top-info > span {
      /* vertically center inside its parent */
      display: table-cell;
      vertical-align: middle;
      padding: 0 .5em;
      text-align: center;
      /* reset style */
      font-weight: normal;
      margin-bottom: 0;
    }
    .cd-schedule .events .events-group > ul {
      height: 1450px;
      /* reset style */
      display: block;
      overflow: visible;
      padding: 0;
    }
    .cd-schedule .events .events-group > ul::after {
      clear: both;
      content: "";
      display: block;
    }
    .cd-schedule .events .events-group > ul::after {
      /* reset style */
      display: none;
    }
    .cd-schedule .events .single-event {
      position: absolute;
      z-index: 3;
      /* top position and height will be set using js */
      width: calc(100% + 2px);
      left: -1px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1), inset 0 -3px 0 rgba(0, 0, 0, 0.2);
      /* reset style */
      -ms-flex-negative: 1;
          flex-shrink: 1;
      height: auto;
      max-width: none;
      margin-right: 0;
    }
    .cd-schedule .events .single-event a {
      padding: 2em;
    }
    .cd-schedule .events .single-event:last-of-type {
      /* reset style */
      margin-right: 0;
    }
    .cd-schedule .events .single-event.selected-event {
      /* the .selected-event class is added when an user select the event */
      visibility: hidden;
    }
  }

  @media only screen and (min-width: 1000px) {
    .cd-schedule .events {
      /* 60px is the .timeline element width */
      width: calc(100% - 60px);
      margin-left: 60px;
    }
  }

  .cd-schedule.loading .events .single-event {
    /* the class .loading is added by default to the .cd-schedule element
       it is removed as soon as the single events are placed in the schedule plan (using javascript) */
    opacity: 0;
  }

  .cd-schedule .event-name,
  .cd-schedule .event-date {
    display: block;
    color: white;
    font-weight: bold;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
        color: #2A3F54 !important;
  }

  .cd-schedule .event-name {
    opacity: .9;
    margin-bottom: 1em;
    font-size: 13px;
    font-style: normal;
  }

  @media only screen and (min-width: 800px) {
    .cd-schedule .event-name {
  /*      font-size: 2rem;*/
    }
  }

  .cd-schedule .event-date {
    /* they are not included in the the HTML but added using JavScript */
  /*    font-size: 1.4rem;*/
    opacity: .7;
    font-size: 11px;
    font-weight: normal;
    margin-bottom: .2em;
    font-style: italic;
  }

</style>