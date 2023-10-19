<?php if (hasAccess('schedule of courses management/view by faculty (view schedule)', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">SCHEDULING - VIEW BY FACULTY</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> FACULTY </label>
              <input type="text" disabled="" class="form-control" ng-model="search.faculty">
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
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
              <?php if (hasAccess('schedule of courses management/view by faculty (print)', $currentUser)): ?>
                <a href="#/course-schedule/add-faculty/{{ id }}" class="btn btn-primary btn-sm btn-min"><i class="fa fa-plus"></i> ADD COURSE SCHEDULE </a>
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
                <a class="nav-link" data-toggle="tab" data-target ="#tab2" role="tab"><i class="fa fa-folder"></i><b> CLASSES TAUGHT </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab3" role="tab"><i class="fa fa-area-chart"></i><b> GRAPHICAL INTERFACE </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="tab1">
                <div class="clearfix"></div><hr>
                <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                  <?php if (hasAccess('schedule of courses management/view by faculty (print)', $currentUser)): ?>
                    <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                  <?php endif ?> 
                </div>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w10px" style="width: 50px">#</th>
                          <th>COURSE </th>
                          <th>CLASS NAME</th>
                          <th class="w90px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in datas">
                          <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                          <td class="text-left">{{ data.code }}</td>
                          <td class="text-left uppercase">{{ data.class_name }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <?php if (hasAccess('course schedule management/view', $currentUser)): ?>
                                <a href="#/course-schedule/view-faculty/{{ id }}/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                              <?php endif ?> 
                              <?php if (hasAccess('course schedule management/edit', $currentUser)): ?>
                                <a href="#/course-schedule/edit-faculty/{{ id }}/{{ data.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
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
                <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                  <?php if (hasAccess('schedule of courses management/view by faculty (print)', $currentUser)): ?>
                    <a ng-click="printClasses()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                  <?php endif ?> 
                </div>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w10px" style="width: 50px">#</th>
                          <th>COURSE</th>
                          <th>CLASS NAME</th>
                          <th>EVENT</th>
                          <th>DAYS</th>
                          <th>START TIME</th>
                          <th>END TIME</th>
                          <th>BUILDING</th>
                          <th>ROOM</th>
                          <th class="w90px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="class in classes">
                          <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                          <td class="text-left">{{ class.course }}</td>
                          <td class="text-left uppercase">{{ class.class_name }}</td>
                          <td class="text-left">{{ class.class_event }}</td>
                          <td class="text-center">{{ class.day }}</td>
                          <td class="text-center">{{ class.start_time }}</td>
                          <td class="text-center">{{ class.end_time }}</td>
                          <td class="text-left">{{ class.building }}</td>
                          <td class="text-left">{{ class.code }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <?php if (hasAccess('course schedule management/view', $currentUser)): ?>
                                <a href="#/class-schedule/view-faculty/{{ class.course_schedule_id }}/{{ class.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a>
                              <?php endif ?> 
                              <?php if (hasAccess('course schedule management/edit', $currentUser)): ?>
                                <a href="#/class-schedule/edit-faculty/{{ class.course_schedule_id }}/{{ class.id }}" class="btn btn-primary" title="EDIT"><i class="fa fa-edit"></i></a>
                              <?php endif ?> 
                              <?php if (hasAccess('course schedule management/delete', $currentUser)): ?>
                              <a href="javascript:void(0)" ng-click="removeClass(class)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                              <?php endif ?> 
                            </div>
                          </td> 
                        </tr>
                        <tr ng-show="classes == null || classes == ''">
                          <td colspan="10">No available data</td>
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
              <div class="tab-pane fade show" id="tab3">
                <div class="clearfix"></div><hr>
                3
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
