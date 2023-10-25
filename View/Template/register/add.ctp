<?php if (hasAccess('academic term management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">NEW REGISTER</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label> SEARCH STUDENT </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchTxtStudent" ng-enter="searchStudent({ search: searchTxtStudent })">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label> STUDENT CODE <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.StudentRegistration.student_no == undefined ? 'padding:15px':'padding:10.5px !important'}}" class="uppercase">{{ data.StudentRegistration.student_no }}</td>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label> STUDENT <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.StudentRegistration.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.StudentRegistration.student_name }}</td>
                    <td style="{{ data.StudentRegistration.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.StudentRegistration.student_name == undefined">
                      <button type="button" class="btn btn-xs btn-sm  btn-danger" ng-click="data.StudentRegistration.student_name = null; data.StudentRegistration.student_id = null; data.StudentRegistration.student_no = null;" ng-init="data.StudentRegistration.student_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>

            <div class="col-md-12" ng-show="data.Register.student_name != undefined">
              <div class="clearfix"></div><hr>
              <div class="header-title">VIEW STUDENT DETAILS</div>
              <div class="clearfix"></div><hr>
              <div class="table-responsive">
                <table class="table table-striped">
                  <tr>
                    <th class="text-right" style="width:15%"> EMAIL : </th>
                    <td class="italic">{{ data.Register.email }}</td>
                  </tr>
                  <tr>
                    <th class="text-right"> COLLEGE : </th>
                    <td class="italic">{{ data.Register.college }}</td>
                  </tr>
                  <tr>
                    <th class="text-right"> COLLEGE PROGRAM : </th>
                    <td class="italic">{{ data.Register.program }}</td>
                  </tr>
                  <tr>
                    <th class="text-right"> YEAR LEVEL : </th>
                    <td class="italic">{{ data.Register.year_level }}</td>
                  </tr>
                </table>
              </div> 
            </div>

            <div class="col-md-6" ng-show="data.Register.student_name != undefined">
              <div class="form-group">
                <label> YEAR TERM </label>
                <select selectize ng-model="data.Register.academic_term_id" ng-options="opt.id as opt.value for opt in year_terms" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-6" ng-show="data.Register.student_name != undefined">
              <div class="form-group">
                <label> COURSE/SUBJECT <i class="required">*</i></label>
                <select id="college" class="form-control" ng-model="data.Register.college_id" ng-options="opt.id as opt.value for opt in colleges" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>

            <div class="col-md-6" ng-show="data.Register.student_name != undefined">
              <div class="form-group">
                <label> COURSE SCHEDULE <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Register.schedule_id" ng-options="opt.id as opt.value for opt in class_schedules" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
          </div>

          <div class="clearfix"></div><hr>
          <div ng-show="data.Register.student_name != undefined">
            <div class="col-md-12">
              <div>
                <button class="btn btn-primary btn-min" id="show" ng-click="showSubject();"><i class="fa fa-save"></i> SHOW SUBJECT </button>
              </div>
            </div>
          </div>
        </form>

        <div class="clearfix"></div><hr>
        <div class="single-table mb-5" id="table">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th class="w10px">NO.</th>
                  <th>COURSE CODE</th>
                  <th>COURSE TITLE</th>
                  <th>CREDIT UNITS</th>
                  <th>CLASS NAME</th>
                  <th>FACULTY</th>
                  <th>ACTIONS</th>
              </thead>
              <tbody>
                <tr ng-repeat="data in course">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ data.code }}</td>
                  <td class="text-left uppercase">{{ data.course }}</td>
                  <td class="text-left uppercase">{{ data.unit }}</td>
                  <td class="text-center">{{ data.class }}</td>
                  <td class="text-center">{{ data.faculty }}</td>
                  <td>
                    <a href="javascript:void(0)" ng-click="" class="btn btn-primary" title="DELETE"><i class="fa fa-plus"></i></a>
                  </td>
                <tr ng-show="course == null || course == ''">
                  <td colspan="9">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE </button>
            </div>
          </div>
        </div>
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
<script>
$('#form').validationEngine('attach');

const showTableButton = document.getElementById('show');
const tableContainer = document.getElementById('table');

// Add a click event listener to the button
showTableButton.addEventListener('click', function() {
    // Toggle the display of the table container
    if (tableContainer.style.display === 'none') {
        tableContainer.style.display = 'block';
    } else {
        tableContainer.style.display = 'none';
    }
});

</script>
<style>
  #table {
    display: none;
  }
</style>
