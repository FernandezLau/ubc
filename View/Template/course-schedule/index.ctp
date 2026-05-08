<?php if (hasAccess('course schedule management/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">COURSE SCHEDULE MANAGEMENT</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> COURSE <i class="required">*</i></label>
              <select class="form-control" ng-model="search.course_id" ng-change = "filterData()" ng-options="opt.id as opt.value group by opt.year_level_term for opt in courses" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
        </div> 
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('course schedule management/add', $currentUser)): ?>
                <a href="#/course-schedule/add/{{ program_id }}/{{ curriculum_id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD COURSE SCHEDULE </a>
              <?php endif ?> 
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" data-target ="#tab1" role="tab"><i class="fa fa-clock-o"></i><b> COURSE SCHEDULES </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab2" role="tab"><i class="fa fa-area-chart"></i><b> GRAPHICAL INTERFACE </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="tab1">
                <div class="clearfix"></div><hr>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w10px" style="width: 50px">#</th>
                          <th>FACULTY IN CHARGE</th>
                          <th>CLASS NAME</th>
                          <th class="w90px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in datas">
                          <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                          <td class="text-left">{{ data.faculty }}</td>
                          <td class="text-left uppercase">{{ data.class_name }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <?php if (hasAccess('course schedule management/view', $currentUser)): ?>
                                <a href="#/course-schedule/view/{{ program_id }}/{{ curriculum_id }}/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                              <?php endif ?> 
                              <?php if (hasAccess('course schedule management/edit', $currentUser)): ?>
                                <a href="#/course-schedule/edit/{{ program_id }}/{{ curriculum_id }}/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                              <?php endif ?> 
                              <?php if (hasAccess('course schedule management/delete', $currentUser)): ?>
                              <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                              <?php endif ?> 
                            </div>
                          </td> 
                        </tr>
                        <tr ng-show="datas == null || datas == ''">
                          <td colspan="4">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                  <div class="col-md-12">
                    <ul class="pagination justify-content-center">
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&laquo;&laquo;</sub></a>
                      </li>
                      <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                        <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">{{ page.number }}</a>
                      </li>
                      <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&raquo;</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&raquo;&raquo;</sub> </a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <div class="text-center" ng-show="paginator.pageCount > 0">
                      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                    </div>
                  </div>
                </div>

              </div>
              <div class="tab-pane fade show" id="tab2">
                <div class="clearfix"></div><hr>
                <div class="col-md-6">
                  <div class="form-group">
                    <label> FACULTY <i class="required">*</i></label>
                    <select class="form-control" ng-change="getFacultySchedule(search.course_schedule_id)" ng-model="search.course_schedule_id" ng-options="opt.id as opt.value for opt in faculties" data-validation-engine="validate[required]">
                      <option value=""></option>
                    </select>
                  </div>
                </div> 
                <div class="col-md-12" ng-show="showSchedule">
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
                        <li class="events-group" ng-repeat="data in facultySchedule">
                          <div class="top-info"><span>{{days[$index]}}</span></div>
                          <ul>
                            <div ng-repeat="sched in data">
                              <li class="single-event" data-start="{{sched.time_start}}" data-end="{{sched.time_end}}" style="background-color: {{sched.color}};">
                                <a href="#" style="pointer-events: none;">
                                  <em class="event-name">{{sched.course}}</em>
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
      </div>
    </div>
  </div>
</div>
<?php endif ?>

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