<?php if (hasAccess('student registration management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT DETAILS INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" data-target ="#information" role="tab"><i class="fa fa-info-circle"></i><b> BASIC INFORMATION </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#address" role="tab"><i class="fa fa-map-marker"></i><b> ADDRESS </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#academic" role="tab"><i class="fa fa-graduation-cap"></i><b> ACADEMIC INFORMATION </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="information">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width:15%"> COLLEGE : </th>
                      <td class="italic">{{ data.College.code }} - {{ data.College.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> STUDENT NO. : </th>
                      <td class="italic">{{ data.Student.student_no }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> FIRST NAME : </th>
                      <td class="italic">{{ data.Student.first_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MIDDLE NAME : </th>
                      <td class="italic">{{ data.Student.middle_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> LAST NAME : </th>
                      <td class="italic">{{ data.Student.last_name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MONTHLY FAMILY INCOME : </th>
                      <td class="italic">{{ data.StudentMonthlyFamilyIncome.monthly_income }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> SEX : </th>
                      <td class="italic">{{ data.Student.gender }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> DATE OF BIRTH : </th>
                      <td class="italic">{{ data.Student.date_of_birth }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> LRN : </th>
                      <td class="italic">{{ data.Student.lrn }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PERSONAL EMAIL : </th>
                      <td class="italic">{{ data.Student.email }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> MOBILE NO. : </th>
                      <td class="italic">{{ data.StudentProfile.contact_no }}</td>
                    </tr>
                  </table>
                </div> 
              </div>
              <div class="tab-pane fade show" id="address">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width: 15%"> HOUSE # AND STREET : </th>
                      <td class="italic">{{ data.StudentProfile.house_no }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PROVINCE : </th>
                      <td class="italic">{{ data.StudentProfile.province }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> TOWN/CITY : </th>
                      <td class="italic">{{ data.StudentProfile.town }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> BARANGAY : </th>
                      <td class="italic">{{ data.StudentProfile.barangay }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> ZIP CODE : </th>
                      <td class="italic">{{ data.StudentProfile.zip_code }}</td>
                    </tr>
                  </table>
                </div> 
              </div>
              <div class="tab-pane fade show" id="academic">
                <div class="clearfix"></div><hr>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <tr>
                      <th class="text-right" style="width: 15%"> DEGREE : </th>
                      <td class="italic">{{ data.Degree.code }} - {{ data.Degree.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> YEAR LEVEL : </th>
                      <td class="italic">{{ data.Student.year_level }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> DEPARTMENT : </th>
                      <td class="italic">{{ data.CollegeDepartmentProgram.CollegeDepartment.Department.code }} :: {{ data.CollegeDepartmentProgram.CollegeDepartment.Department.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> PROGRAM : </th>
                      <td class="italic">{{ data.CollegeProgram.code }} :: {{ data.CollegeProgram.name }}</td>
                    </tr>
                    <tr>
                      <th class="text-right"> CURRICULUM : </th>
                      <td class="italic">{{ data.CollegeProgram.code }} :: {{ data.Curriculum.description }} ({{ data.Curriculum.code }})</td>
                    </tr>
                  </table>
                </div> 
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" style="{{ showLedger || showAssessment ? 'margin-bottom: 20px' : '' }}">
      <div class="card-body">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('add course/print', $currentUser)): ?>
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
              <?php endif ?>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> RegID </th>
                      <th class="text-center"> Year and Term </th>
                      <th class="text-center"> Template of Fees </th>
                      <th class="text-center"> Academic Term </th>
                      <th class="text-center"> Ref. No. </th>
                      <th class="text-center"> Assess Fee </th>
                      <th class="text-center"> Actual<br>Payment </th>
                      <th class="text-center"> Outstanding<br>Balance </th>
                      <th class="text-center"> Scholarship </th>
                      <th class="text-center" style="width: 8%"> Actions </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.StudentRegistration">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ sub.id }}</td>
                      <td class="text-left">{{ sub.year_term }}</td>
                      <td class="text-left">{{ sub.template }}</td>
                      <td class="text-left">{{ sub.academic_term }}</td>
                      <td class="text-center">{{ sub.payment_refno }}</td>
                      <td class="text-right">{{ sub.assess_fee | number : 2 }}</td>
                      <td class="text-right">{{ sub.actual_payment | number : 2 }}</td>
                      <td class="text-right">{{ sub.balance | number : 2 }}</td>
                      <td class="text-left">{{ sub.scholar }}</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('student registration management/view ledger', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="showLedgerBtn(sub,$index)" class="btn btn-info" title="VIEW LEDGER"><i class="icon glyphicon glyphicon glyphicon-list"></i></a>
                          <?php endif ?> 
                          <?php if (hasAccess('student registration management/edit registration details', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="editAssessmentDetials(sub)" class="btn btn-success" title="EDIT REGISTRATION DETAILS"><i class="icon glyphicon glyphicon-cog"></i></a>
                          <?php endif ?> 
                          <?php if (hasAccess('student registration management/get assessment details', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="showAssessmentBtn()" class="btn btn-warning" title="GET ASSESSMENT DETAILS"><i class="icon glyphicon glyphicon-pencil"></i></a>
                          <?php endif ?> 
                        </div>
                      </td> 
                    </tr>
                    <tr ng-if="data.StudentRegistration == ''">
                      <td class="text-center" colspan="11">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" ng-show = "showLedger" style="{{ showLedgerDetails || showAssessment ? 'margin-bottom: 20px' : '' }}">
      <div class="card-body">
        <h4 class="header-title">LEDGER</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> REFERENCE NO. </th>
                      <th class="text-center"> TRANSACTION DATE </th>
                      <th class="text-center"> DEBIT </th>
                      <th class="text-center"> CREDIT </th>
                      <th class="text-center"> BALANCE </th>
                      <th class="text-center"> TRANSACTION </th>
                      <th class="text-center" style="width: 8%"> ACTIONS </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.StudentLedger">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ sub.StudentLedger.primary_refno }}</td>
                      <td class="text-center">{{ sub.StudentLedger.transaction_date }}</td>
                      <td class="text-right">{{ sub.StudentLedger.debit | number : 2 }}</td>
                      <td class="text-right">{{ sub.StudentLedger.credit | number : 2 }}</td>
                      <td class="text-right">{{ sub.StudentLedger.balance | number : 2 }}</td>
                      <td class="text-left">{{ sub.StudentLedger.remarks }} ({{ sub.StudentLedger.transaction_code }})</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('student registration management/view details', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="showLedgerDetailsBtn(sub)" class="btn btn-info" title="VIEW DETAILS"><i class="icon glyphicon glyphicon glyphicon-list"></i></a>
                          <?php endif ?> 
                          <?php if (hasAccess('student registration management/edit registration details', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="edigRegistrationDetails(sub,$index)" class="btn btn-success" title="EDIT REGISTRATION DETAILS"><i class="icon glyphicon glyphicon-cog"></i></a>
                          <?php endif ?> 
                        </div>
                      </td> 
                    </tr>
                    <tr ng-if="data.StudentLedger == ''">
                      <td class="text-center" colspan="11">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card" ng-show = "showLedgerDetails">
      <div class="card-body">
        <h4 class="header-title">LEDGER DETAILS</h4><br>
        <h4 class="header-title">REGISTRATION TRANSACTION :: REFERNCE NO. : {{ search.primary_refno }}</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> INDEX </th>
                      <th class="text-center"> ACCOUNT </th>
                      <th class="text-center"> AMOUNT </th>
                      <th class="text-center"> REMARKS </th>
                      <th class="text-center"> TANSACTION DATE </th>
                      <th class="text-center" style="width: 8%"> OPTION </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.PaymentDetail">
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td class="text-center">{{ sub.PaymentDetail.id }}</td>
                      <td class="text-left">{{ sub.AccountFee.account }}</td>
                      <td class="text-right">{{ sub.PaymentDetail.amount | number : 2 }}</td>
                      <td class="text-right">{{ sub.PaymentDetail.remarks }}</td>
                      <td class="text-center">{{ sub.PaymentDetail.transaction_date }}</td>
                      <td>
                        <div class="btn-group btn-group-xs">
                          <?php if (hasAccess('student registration management/delete', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="removeAccount(sub,$index)" class="btn btn-danger" title="DELETE"><i class="icon glyphicon glyphicon-trash"></i></a>
                          <?php endif ?> 
                          <?php if (hasAccess('student registration management/edit amount', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="editAccount(sub,$index)" ng-show = "sub.PaymentDetail.showBtn" class="btn btn-success" title="EDIT AMOUNT"><i class="icon glyphicon glyphicon-pencil"></i></a>
                          <?php endif ?> 
                          <?php if (hasAccess('student registration management/hide account', $currentUser)): ?>
                            <a href="javascript:void(0)" ng-click="hideAccount(sub,$index)" class="btn btn-warning" title="HIDE ACCOUNT"><i class="icon glyphicon glyphicon-remove"></i></a>
                          <?php endif ?> 
                        </div>
                      </td> 
                    </tr>
                    <tr ng-if="data.PaymentDetail == ''">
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
    <div class="card" ng-show = "showAssessment">
      <div class="card-body">
        assessment
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="edit-assessment-details-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-plus"></i> STUDENT ACCOUNT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="edit_assessment_details_form"> 
          <p>Reference No. : {{ assessment_tmp.id }}</p> 
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> ASSESSMENT <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="assessment_tmp.assess_fee" decimal data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> ACTUAL PAYMENT <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="assessment_tmp.actual_payment" decimal data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTSTANDING BALANCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="assessment_tmp.balance" decimal data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateAssessmentDetails(assessment_tmp)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-registration-details-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-plus"></i> STUDENT ACCOUNT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="edit_registration_details_form"> 
          <p>Reference No. : {{ account_tmp.primary_refno }}</p> 
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEBIT AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="account_tmp.debit" decimal data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> CREDIT AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="account_tmp.credit" decimal data-validation-engine="validate[required]">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> OUTSTANDING BALANCE <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="account_tmp.balance" decimal data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRegistrationDetails(account_tmp)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-account-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-plus"></i> STUDENT ACCOUNT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="edit_account_form"> 
          <p>Student Registration No. : {{ RegID }}</p> 
          <p>Payment Details ID: {{ account_tmp.payment_id }}</p> 
          <p>Account: {{ account_tmp.account }}</p> 
          <div class="clearfix"></div><hr>
          <div class="col-md-12">
            <div class="form-group">
              <label> DEBIT AMOUNT <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="account_tmp.amount" decimal data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateAccount(account_tmp)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
