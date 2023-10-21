<?php if (hasAccess('student standing/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">STUDENT STANDING</h4>
        <div class="clearfix"></div><hr> 

        <div class="col-md-3">
          <div class="form-group">
            <label> ACADEMIC TERM </label>
            <select selectize ng-model="academic_term_id" ng-options="opt.id as opt.value for opt in terms" >
              <option value=""></option>
            </select>
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
            <label> COLLEGE </label>
            <select selectize ng-model="college_id" ng-options="opt.id as opt.value for opt in colleges" ng-change = "getCollegeProgram(college_id)">
              <option value=""></option>
            </select>
          </div>
        </div> 

        <div class="col-md-3">
          <div class="form-group">
            <label> PROGRAM </label>
            <select selectize ng-model="program_id" ng-options="opt.id as opt.value for opt in programs">
              <option value=""></option>
            </select>
          </div>
        </div>

        <div class="col-md-3" >
          <div class="form-group">
            <label> YEAR LEVEL <i class="required">*</i></label>
            <select class="form-control" ng-model="year_level" data-validation-engine="validate[required]" ng-change = "getData()">
              <option value=""></option>
              <option value="1">First Year</option>
              <option value="2">Second Year</option>
              <option value="3">Third Year</option>
              <option value="4">Fourth Year</option>
              <option value="5">Fifth Year</option>
              <option value="6">Sixth Year</option>
              <option value="7">Seventh Year</option>
            </select>
          </div>
        </div> 

        <div class="clearfix"></div><hr> 

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('student standing/regular', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-primary  btn-min" ng-click="regular(1)"><i class="fa fa-check-square-o"></i> SET TO REGULAR STUDENT</a>
              <?php endif ?>
              <?php if (hasAccess('student standing/irregular', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-success  btn-min" ng-click="regular(0)"><i class="fa fa-share-square-o"></i> SET TO IRREGULAR STUDENT</a>
              <?php endif ?>
              <button type="button" class="btn btn-warning  btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
            </div>
          </div>

          <div class="row">
            <div class="col-md-2">
              <div class="form-group d-flex align-items-center">
                <select class="form-control" ng-model="promote_level" data-validation-engine="validate[required]">
                   <option value="" disabled selected>YEAR LEVEL PROMOTION</option>
                  <option value="1">First Year</option>
                  <option value="2">Second Year</option>
                  <option value="3">Third Year</option>
                  <option value="4">Fourth Year</option>
                  <option value="5">Fifth Year</option>
                  <option value="6">Sixth Year</option>
                  <option value="7">Seventh Year</option>
                </select>
              </div>
            </div>
            <div class="col-md-3 d-flex align-items-center">
              <?php if (hasAccess('student standing/regular', $currentUser)): ?>
                <a href="javascript:void(0)" class="btn btn-info btn-min" ng-click="bulkPromote(promote_level)"><i class="fa fa-check-square-o"></i> Promote </a>
              <?php endif ?>
            </div>
          </div>

        </div>
        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thread>
                <tr class="bg-info">
                  <th class="w30px">
                    <input icheck type="checkbox" ng-init="selectAll = false" ng-model="selectAll" ng-change="selectall()">
                  </th>
                  <th class="text-center w30px">#</th>
                  <th class="text-center"> STUDENT NUMBER </th>
                  <th class="text-center"> STUDENT NAME </th>
                  <th class="text-center"> GWA </th>
                  <th class="text-center"> DEPARTMENT </th>
                  <th class="text-center"> YEAR LEVEL </th>
                  <th class="w90px"></th>
                </tr>
              </thread>
              <tbody>
                <tr ng-repeat="data in datas">
                  <td>
                    <input icheck type="checkbox" ng-model="data.check">
                  </td>
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-center">{{ data.student_no }}</td>
                  <td class="text-left">{{ data.last_name }}, {{ data.first_name }} {{ data.middle_name }}</td>
                  <td class="text-center">{{ data.gwa }}</td>
                  <td class="text-center">{{ data.department_name }}</td>
                  <td class="text-center">{{ data.year }}</td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student standing/view', $currentUser)): ?>
                        <a href="#/student-details/view/{{ data.id }}" class="btn btn-success" title="VIEW"><i class="fa fa-eye"></i></a> 
                      <?php endif ?>
                      <?php if (hasAccess('student standing/regular', $currentUser)): ?>
                        <a href="javascript:void(0)" class="btn btn-primary" ng-click="singleRegular(1,data.id)"><i class="fa fa-check-square-o"></i></a>
                      <?php endif ?>
                      <?php if (hasAccess('student standing/irregular', $currentUser)): ?>
                        <a href="javascript:void(0)" class="btn btn-success" ng-click="singleRegular(0,data.id)"><i class="fa fa-share-square-o"></i></a>
                      <?php endif ?>
                    </div>
                  </td>
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="8">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <ul class="pagination justify-content-center">
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, program_id : program_id, college_id : college_id, date : dateToday, startDate : startDate, endDate : endDate })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, program_id : program_id, college_id : college_id, date : dateToday, startDate : startDate, endDate : endDate })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, program_id : program_id, college_id : college_id, date : dateToday, startDate : startDate, endDate : endDate })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, program_id : program_id, college_id : college_id, date : dateToday, startDate : startDate, endDate : endDate })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, program_id : program_id, college_id : college_id, date : dateToday, startDate : startDate, endDate : endDate })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="text-center" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>
          </div>
        </div>
     
      </div>
    </div>
  </div>
</div>
<?php endif ?>
