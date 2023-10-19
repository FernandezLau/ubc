<?php if (hasAccess('schedule of courses management/view by room (view rooms)', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">SCHEDULING - VIEW BY ROOM</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('schedule of courses management/view by room (print)', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH ROOM HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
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
        <div class="clearfix"></div>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th style="width: 20%" rowspan="2">ROOM</th>
                  <th class="text-left" colspan="8">UTITILIZATION (hrs/day)</th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center">SUNDAY</th>
                  <th class="text-center">MONDAY</th>
                  <th class="text-center">TUESDAY</th>
                  <th class="text-center">WEDNESDAY</th>
                  <th class="text-center">THURSDAY</th>
                  <th class="text-center">FRIDAY</th>
                  <th class="text-center">SATURDAY</th>
                  <th class="text-center">TOTAL</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in datas">
                  <td class="text-left">{{ data.name }}</td>
                  <td class="text-center">{{ data.sunday }}</td>
                  <td class="text-center">{{ data.monday }}</td>
                  <td class="text-center">{{ data.tuesday }}</td>
                  <td class="text-center">{{ data.wednesday }}</td>
                  <td class="text-center">{{ data.thursday }}</td>
                  <td class="text-center">{{ data.friday }}</td>
                  <td class="text-center">{{ data.saturday }}</td>
                  <td class="text-center">{{ data.total }}</td>
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="9">No available data</td>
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
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt, academic_term_id: academic_term_id, room_id: room_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt, academic_term_id: academic_term_id, room_id: room_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt, academic_term_id: academic_term_id, room_id: room_id })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt, academic_term_id: academic_term_id, room_id: room_id })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt, academic_term_id: academic_term_id, room_id: room_id })"><sub>&raquo;&raquo;</sub> </a>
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