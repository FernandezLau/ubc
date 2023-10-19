<style>

tbody tr{
  border: none;
}

table{
  border: 1px solid #ddd;padding: 8px;
}
  
</style>

<?php if (hasAccess('employee management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW EMPLOYEE PROFILE</div>
        <div class="clearfix"></div><hr>
        <div class="row" id="reg_form">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-target="#enroll" role="tab" data-toggle="tab"> ENROLLMENT INFORMATION </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-target="#student" role="tab" data-toggle="tab"> STUDENT INFORMATION </a>
              </li>
            </ul>
            <div class="tab-content">
              <div class="tab-pane active" id="enroll">
                <div class="col-md-12">
                  <div class="table-responsive mt-2">
                    <table class="table table-sm vcenter table-borderless">
                      <thead class="bg-info">
                        <tr>
                          <th scope="col" colspan="2">CURRENT ENROLLMENT INFORMATION</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th style="width: 15%" class="text-right"> ACADEMIC TERM : </th>
                          <td class="uppercase italic" style="width: 25%">{{ data.Student.academice_term != null ? data.Student.academice_term : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th class="text-right"> COLLEGE : </th>
                          <td class="uppercase italic">{{ data.Student.College.name != null ? data.Student.College.name : "(Not Set)" }}</td>
                        </tr>  
                        <tr>
                          <th class="text-right"> DEPARTMENT : </th>
                          <td class="uppercase italic">{{ data.Student.Department.name != null ? data.Student.Department.name : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th class="text-right"> PROGRAM : </th>
                          <td class="uppercase italic">{{ data.Student.CollegeProgram.name != null ? data.Student.CollegeProgram.name : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th class="text-right"> CURRICULUM : </th>
                          <td class="uppercase italic">{{ data.Student.Curriculum.description != null ? data.Student.Curriculum.description : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th class="text-right"> YEAR LEVEL : </th>
                          <td class="uppercase italic">{{ data.Student.year_level != null ? data.Student.year_level : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th class="text-right"> REGULAR STUDENT? : </th>
                          <td class="uppercase italic">{{ data.Student.regular_yes != null ? data.Student.regular_yes : "(Not Set)" }}</td>
                        </tr>
                      </tbody>
                    </table> 
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-sm vcenter table-borderless">
                       <thead class="bg-info">
                        <tr>
                          <th scope="col" colspan="2"> ACADEMIC LEDGER </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th style="width: 15%" class="text-right"> REFERRENCE NO : </th>
                          <td class="uppercase italic" style="width: 25%">{{ data.StudentLedger.StudentLedger.primary_refno != null ? data.StudentLedger.StudentLedger.primary_refno : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th style="width: 15%" class="text-right"> TRANSACTION CODE : </th>
                          <td class="uppercase italic" style="width: 25%">{{ data.StudentLedger.StudentLedger.transaction_code != null ? data.StudentLedger.StudentLedger.transaction_code : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th style="width: 15%" class="text-right"> DEBIT : </th>
                          <td class="uppercase italic" style="width: 25%">{{ data.StudentLedger.StudentLedger.debit != null ? data.StudentLedger.StudentLedger.debit : "(Not Set)" }}</td>
                        </tr>
                        <tr>
                          <th style="width: 15%" class="text-right"> BALANCE : </th>
                          <td class="uppercase italic" style="width: 25%">{{ data.StudentLedger.StudentLedger.balance != null ? data.StudentLedger.StudentLedger.balance : "(Not Set)" }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div class="tab-pane" id="student">
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-12 mb-2">        
                    <div id="accordion1" class="according">
                      <div class="card">
                        <div class="card-header">
                          <a class="card-link" data-toggle="collapse" data-target="#accordion4" style="cursor: pointer"><h5> BASIC INFORMATION </h5></a>
                        </div>
                        <div id="accordion4" class="collapse" data-parent="#accordion1">
                          <div class="panel-body mt-2">
                            <div class="row">
                              <div class="col-md-12">
                                <table class="table table-bordered table-striped table-hover">
                                  <tbody>
                                    <tr ng-repeat="sub in data.EmployeeService">
                                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                                      <td class="text-left">{{ sub.service }}</td>
                                      <td class="text-center">{{ sub.rating }}</td>
                                      <td class="text-center">{{ sub.date }}</td>
                                      <td class="text-center">{{ sub.place }}</td>
                                      <td class="text-left">{{ sub.license_number }}</td>
                                      <td class="text-center">{{ sub.date_validity }}</td>
                                    </tr>
                                    <tr ng-if="data.EmployeeService == ''">
                                      <td class="text-center" colspan="7">No data available.</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="clearfix"></div><hr>
                  </div>
                  <div class="col-md-12 mb-2">        
                    <div id="accordion1" class="according">
                      <div class="card">
                        <div class="card-header">
                          <a class="card-link" data-toggle="collapse" data-target="#accordion5" style="cursor: pointer"><h5>V. WORK EXPERIENCE<br>(Include private employment.  Start from your recent work) Description of duties should be indicated in the attached Work Experience sheet.</h5></a>
                        </div>
                        <div id="accordion5" class="collapse" data-parent="#accordion1">
                          <div class="panel-body mt-2">
                            <div class="col-md-12" style="width:100%; height:100%; overflow-y:auto;">
                              <table class="table table-bordered table-striped table-hover">
                                <thead>
                                  <tr class="bg-info">
                                    <th style="width: 15px;" rowspan="2">#</th>
                                    <th class="text-center" colspan="2"> 28. INCLUSIVE DATES<br>(mm/dd/yyyy) </th>
                                    <th class="text-center" rowspan="2"> POSITION TITLE<br>(Write in full/Do not abbreviate) </th>
                                    <th class="text-center" rowspan="2"> DEPARTMENT / AGENCY / OFFICE / COMPANY </th>
                                    <th class="text-center" rowspan="2"> MONTHLY SALARY </th>
                                    <th class="text-center" rowspan="2"> SALARY/ JOB/<br>PAY GRADE (if<br>applicable)&<br>STEP  (Format<br>"00-0")/<br>INCREMENT </th>
                                    <th class="text-center" rowspan="2"> STATUS OF<br>APPOINTMENT </th>
                                    <th class="text-center" rowspan="2"> GOV'T<br>SERVICE<br>(Y/ N)</th>
                                  </tr>
                                  <tr class="bg-info">
                                    <th class="text-center">From</th>
                                    <th class="text-center">To</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr ng-repeat="sub in data.EmployeePreviousEmployer">
                                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                                    <td class="text-center">{{ sub.start_date }}</td>
                                    <td class="text-center">{{ sub.end_date }}</td>
                                    <td class="text-left uppercase">{{ sub.name }}</td>
                                    <td class="text-left uppercase">{{ sub.department }}</td>
                                    <td class="text-right"> {{ sub.salary | number : 2 }} </td>
                                    <td class="text-left uppercase">{{ sub.grade }}</td>
                                    <td class="text-left uppercase">{{ sub.description }}</td>
                                    <td class="text-center">{{ sub.service }}</td>
                                  </tr>
                                  <tr ng-if="data.EmployeePreviousEmployer == ''">
                                    <td class="text-center" colspan="9">No data available.</td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>   
              </div>

            </div>
            <div class="clearfix"></div><hr>
            <div class="row">
              <div class="col-md-12">
                <div class="pull-right">
                  <?php if (hasAccess('employee management/edit', $currentUser)): ?>
                    <a href="#/employees/edit/{{ data.Student.id }}" class="btn btn-success btn-min btn-sm"><i class="fa fa-edit"></i> EDIT </a>
                  <?php endif ?>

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
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>