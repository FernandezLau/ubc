<?php if (hasAccess('faculty load/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">FACULTY LOAD</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="filter.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 

          <div class="col-md-6">
            <div class="form-group">
              <label> SEARCH FACULTY </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
              <input type="text" class="form-control search uppercase" placeholder="TYPE EMPLOYEE HERE" ng-model="searchTxt" ng-enter="searchEmployee({ search: searchTxt })">
            </div>
          </div>
          <div ng-show="showAll" style="overflow-y: auto; width: 100%;">
            <div class="col-md-12">
              <div class="clearfix"></div>
              <hr>
              <div class="row">
                  <div class="col-md-10">
                      <h3><b>{{ employee.name }}</b></h3>
                      <div class="row">
                          <div class="col-lg-12">
                              <h6>Employee Number: {{ employee.code }}</h6>
                          </div>
                      </div>
                  </div>
                  <div class="col-md-2">
<<<<<<< HEAD
                    <?php if (hasAccess('degree management/print', $currentUser)): ?>
                        <div class="d-flex align-items-center h-100"> <!-- Vertically center the button -->
                          <a ng-click="printSchedule()" class="btn btn-primary btn-sm btn-min">
                            <i class="fa fa-print"></i> PRINT FACULTY SCHEDULE
                          </a>
                        </div>
                    <?php endif ?>
=======
                      <?php if (hasAccess('degree management/print', $currentUser)): ?>
                          <div class="d-flex align-items-center h-100"> <!-- Vertically center the button -->
                              <a ng-click="printSchedule(filter.academic_term_id,employee.id)" class="btn btn-primary btn-sm btn-min">
                                  <i class="fa fa-print"></i> PRINT FACULTY SCHEDULE
                              </a>
                          </div>
                      <?php endif ?>
>>>>>>> 05395f3132ed3d7696d36329763a762526ec5d4e
                  </div>
              </div>
            </div>

            <div class="col-md-12">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th class="text-center"> COURSE TITLE </th>
                    <th class="text-center"> DESCRIPTIVE TITLE </th>
                    <th class="text-center"> LEC <br> HRS </th>
                    <th class="text-center"> LAB <br> HRS </th>
                    <th class="text-center"> CREDIT <br> UNIT </th>
                    <th class="text-center"> COURSE </th>
                    <th class="text-center"> CLASS NAME </th>
                    <th class="text-center"> NO. OF <br> STUDENTS </th>
                    <th class="text-center"> TIME </th>
                    <th class="text-center"> DAY </th>
                    <th class="text-center"> ROOM </th>
                    <th class="text-center"> COLLEGE </th>
                    <th class="text-center"> DATE POSTED <br> (GRADES) </th>
                    <th class="text-center" style="width: 8%"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ data.course_title }}</td>
                    <td class="text-center">{{ data.descriptive_title }}</td>
                    <td class="text-center">{{ data.lecture_hours }}</td>
                    <td class="text-center">{{ data.lab_hours }}</td>
                    <td class="text-center">{{ data.credit_unit }}</td>
                    <td class="text-center">{{ data.course }}</td>
                    <td class="text-center">{{ data.class_name }}</td>
                    <td class="text-center">{{ data.no_of_students }}</td>
                    <td class="text-center">
                      <div ng-repeat="sub in data.schedule">{{ sub.time }}</div>
                    </td>
                    <td class="text-center">
                      <div ng-repeat="sub in data.schedule">{{ sub.sched }}</div>
                    </td>
                    <td class="text-center">
                      <div ng-repeat="sub in data.schedule">{{ sub.room }}</div>
                    </td>
                    <td class="text-center">{{ data.college }}</td>
                    <td class="text-center">{{ data.date_posted }}</td>
                    <td>
                      <button class="btn btn-danger" ng-click="print(data.id)"><i class="fa fa-print"></i></button>
                    </td>
                  </tr>
                  <tr ng-if="datas == ''">
                    <td class="text-center" colspan="12">No data available.</td>
                  </tr>
                </tbody>
                <tfoot ng-if="datas != ''">
                  <tr>
                    <th class="text-left">Teaching Load</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center">{{ total_teaching_load }}</th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                  <tr>
                    <th class="text-left">Add'l Load (WEC):Research</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center"></th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                  <tr>
                    <th class="text-left">Extension</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center"></th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                  <tr>
                    <th class="text-left">Administration</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center"></th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                  <tr>
                    <th class="text-left">Total Load</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center">{{ total_load }}</th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                  <tr>
                    <th class="text-left">Overload</th>
                    <th class="text-center" colspan="3"></th>
                    <th class="text-center"></th>
                    <th class="text-center" colspan="9"></th>
                  </tr>
                </tfoot>
              </table>
            </div>

            
            
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="searched-employee-modal">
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
                  <th class="text-center">EMPLOYEE NO.</th>
                  <th class="text-center">NAME</th>
                  <th class="w30px"></th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="employee in employees">
                  <td>{{ (paginator.page - 1) * paginator.limit + $index + 1 }}</td>
                  <td class="uppercase text-center">{{ employee.code }}</td>
                  <td class="uppercase text-center">{{ employee.name }}</td>
                  <td>
                    <input icheck type="radio" ng-init="employee.selected = false" ng-model="employee.selected" name="iCheck" ng-selected="employee.selected = true" ng-change="selected(employee)">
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
                            <a class="page-link" href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})"><sub>&laquo;&laquo;</sub></a>
                          </li>
                          <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&laquo;</a>
                          </li>
                          <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                            <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">{{ page.number }}</a>
                          </li>
                          <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})">&raquo;</a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0)" ng-click="searchEmployee({ page: 1 ,search: searchTxt})"><sub>&raquo;&raquo;</sub> </a>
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
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="employeeData(employee.id)" data-dismiss="modal"><i class="fa fa-check"></i> OK</button>
        </div> 
        
      </div>
    </div>  
  </div><!-- /.modal-content -->
</div>

<style type="text/css">
  td {
    white-space: nowrap;
  }
</style>