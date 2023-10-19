<?php if (hasAccess('class schedule/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT CLASS SCHEDULE</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> EVENT <i class="required">*</i></label>
                <select class="form-control" ng-model="data.ClassSchedule.class_event_id" ng-options="opt.id as opt.value for opt in class_events" data-validation-engine="validate[required]">
                <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DAYS&emsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.sunday_yes"> Sunday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.monday_yes"> Monday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.tuesday_yes"> Tuesday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.wednesday_yes"> Wednesday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.thursday_yes"> Thursday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.friday_yes"> Friday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> &emsp;&emsp;&emsp;&nbsp;&nbsp;
                  <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-model="data.ClassSchedule.saturday_yes"> Saturday
                </label>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> START TIME <i class="required">*</i></label>
                <input type="text" class="form-control clockpicker" ng-model="data.ClassSchedule.start_time" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> END TIME <i class="required">*</i></label>
                <input type="text" class="form-control clockpicker" ng-model="data.ClassSchedule.end_time" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ROOM <i class="required">*</i></label>
                <select class="form-control" ng-model="data.ClassSchedule.room_id" ng-options="opt.id as opt.value group by opt.building for opt in rooms" data-validation-engine="validate[required]">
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
            <div class="col-md-6">
              <div class="form-group">
                <label> FACULTY <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.ClassSchedule.faculty_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.ClassSchedule.faculty_name }}</td>
                    <td style="{{ data.ClassSchedule.faculty_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.ClassSchedule.faculty_name == undefined">
                      <button type="button" class="btn btn-xs btn-sm  btn-danger" ng-click="data.ClassSchedule.faculty_name = null; data.ClassSchedule.faculty_id = null;" ng-init="data.ClassSchedule.faculty_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>
          </div>
        </form>
        <div class="col-md-12">
          <div class="clearfix"></div><hr>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> UPDATE </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>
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
