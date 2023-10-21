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
                  <div class="col-md-12">        
                    <div id="accordion1" class="according">
                      <div class="card">
                        <div class="card-header">
                          <a class="card-link" data-toggle="collapse" data-target="#accordion2" style="cursor: pointer"><h5> BASIC INFORMATION </h5></a>
                        </div>
                        <div id="accordion2" class="collapse" data-parent="#accordion1">
                          <div class="panel-body mt-2">
                            <div class="row">
                              <div class="col-md-12">
                                <table class="table table-sm table-borderless table-hover  border-0">

                                    <tr>
                                      <th style="width: 15%" class="text-right"> SEX : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.Student.gender != null ? data.Student.gender : "(Not Set)" }}</td>
                                    </tr>
                                    <tr>
                                      <th class="text-right"> NATIONALITY : </th>
                                      <td class="uppercase italic">{{ data.Student.College.nationality != null ? data.Student.College.nationality : "(Not Set)" }}</td>
                                    </tr> 
                                     <tr>
                                      <th style="width: 15%" class="text-right"> DATE OF BIRTH : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.Student.date_of_birth != null ? data.Student.date_of_birth : "(Not Set)" }}</td>
                                    </tr>
                                    <tr>
                                      <th class="text-right"> PLACE OF BIRTH : </th>
                                      <td class="uppercase italic">{{ data.Student.birth_place != null ? data.Student.birth_place : "(Not Set)" }}</td>
                                    </tr>  
                                    <tr>
                                      <th class="text-right"> MOBILE # : </th>
                                      <td class="uppercase italic">{{ data.StudentProfile.contact_no != null ? data.StudentProfile.contact_no : "(Not Set)" }}</td>
                                    </tr>  
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- ADDRESS INFO -->

                  <div class="col-md-12">        
                    <div id="accordion1" class="according">
                      <div class="card">
                        <div class="card-header">
                          <a class="card-link" data-toggle="collapse" data-target="#accordion3" style="cursor: pointer"><h5> ADDRESS INFORMATION </h5></a>
                        </div>
                        <div id="accordion3" class="collapse" data-parent="#accordion1">
                          <div class="panel-body mt-2">
                            <div class="row">
                              <div class="col-md-12">
                                <table class="table table-sm table-borderless table-hover border-0">

                                    <tr>
                                      <th style="width: 15%" class="text-right"> HOUSE # & STREET : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.house_no != null ? data.StudentProfile.house_no : "(Not Set)" }}</td>
                                    </tr>
                                    <tr>
                                      <th class="text-right"> BARANGAY : </th>
                                      <td class="uppercase italic">{{ data.StudentProfile.barangay != null ? data.StudentProfile.barangay : "(Not Set)" }}</td>
                                    </tr> 
                                     <tr>
                                      <th style="width: 15%" class="text-right"> TOWN / CITY : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.town != null ? data.StudentProfile.town : "(Not Set)" }}</td>
                                    </tr>
                                    <tr>
                                      <th class="text-right"> ZIP CODE : </th>
                                      <td class="uppercase italic">{{ data.StudentProfile.zip_code != null ? data.StudentProfile.zip_code : "(Not Set)" }}</td>
                                    </tr>  
                                    <tr>
                                      <th class="text-right"> PROVINCE : </th>
                                      <td class="uppercase italic">{{ data.StudentProfile.province != null ? data.StudentProfile.province : "(Not Set)" }}</td>
                                    </tr>  
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>


                  <!-- PARENT'S INFO -->

                  <div class="col-md-12">        
                    <div id="accordion1" class="according">
                      <div class="card">
                        <div class="card-header">
                          <a class="card-link" data-toggle="collapse" data-target="#accordion4" style="cursor: pointer"><h5> PARENT'S INFORMATION </h5></a>
                        </div>
                        <div id="accordion4" class="collapse" data-parent="#accordion1">
                          <div class="panel-body mt-2">
                            <div class="row">
                              <div class="col-md-12">
                                <table class="table table-sm table-borderless table-hover border-0">

                                    <tr>
                                      <th style="width: 15%" class="text-right"> FATHER'S NAME : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.father_name != null ? data.StudentProfile.father_name : "(Not Set)" }}</td>
                                      <th style="width: 15%" class="text-right"> MOTHER'S NAME : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.mother_name != null ? data.StudentProfile.mother_name : "(Not Set)" }}</td>
                                    </tr>
                                    <tr>
                                      <th style="width: 15%" class="text-right"> FATHER'S OCCUPATION : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.father_occupation != null ? data.StudentProfile.father_occupation : "(Not Set)" }}</td>
                                      <th style="width: 15%" class="text-right"> MOTHER'S OCCUPATION : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.mother_occupation != null ? data.StudentProfile.mother_occupation : "(Not Set)" }}</td>
                                    </tr> 
                                     <tr>
                                      <th style="width: 15%" class="text-right"> FATHER'S MOBILE # : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.father_no != null ? data.StudentProfile.father_no : "(Not Set)" }}</td>
                                      <th style="width: 15%" class="text-right"> MOTHER'S MOBILE # : </th>
                                      <td class="uppercase italic" style="width: 25%">{{ data.StudentProfile.mother_no != null ? data.StudentProfile.mother_no : "(Not Set)" }}</td>
                                    </tr>  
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