<?php if (hasAccess('assessment billing/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT ASSESSMENT BILLING</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentBilling.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> SEARCH STUDENT </label><label style="font-size:10px;color:gray;" class="pull-right">Press Enter to search</label>
                <input type="text" class="form-control search uppercase" placeholder="TYPE STUDENT HERE" ng-model="searchTxt" ng-enter="searchStudent({ search: searchTxt })">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label> STUDENT <i class="required">*</i></label>
                <table class="table table-bordered">
                  <tr>
                    <td style="{{ data.StudentBilling.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.StudentBilling.student_name }}</td>
                    <td style="{{ data.StudentBilling.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.StudentBilling.student_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.StudentBilling.student_name = null; data.StudentBilling.student_id = null;" ng-init="data.StudentBilling.student_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DATE <i class="required">*</i></label>
                <input type="text" class="form-control datepicker"  autocomplete="off" ng-model="data.StudentBilling.date" data-validation-engine="validate[required]">
              </div>
            </div>

            <div class="col-md-12">
              <div class="clearfix"></div><hr>
              <h5 class="table-top-title mb-2"> LIST OF BILLINGS </h5>
            </div>
            <div class="col-md-12" style="margin-bottom: 5px">
              <button type="button" class="btn btn-min btn-primary" ng-click="addRecord()"><i class="fa fa-plus"></i>&nbsp;ADD RECORD</button>
            </div>
            <div class="col-md-12">
              <div class="single-table">
                <div class="table-responsive">
                  <table class="table table-bordered text-center">
                    <thead>
                      <tr class="bg-info">
                        <th style="width: 15px;">#</th>
                        <th class="text-center"> ACCOUNT CODE </th>
                        <th class="text-center" style="width: 15%"> AMOUNT </th>
                      <th style="width: 100px"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.StudentBillingSub">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-left">{{ sub.code }}</td>
                        <td class="text-center">{{ sub.amount | number : 2 }}</td>
                        <td class="w90px text-center">
                          <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></a>
                          <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                        </td>
                      </tr>
                      <tr ng-if="data.StudentBillingSub == ''">
                        <td class="text-center" colspan="12">No data available.</td>
                      </tr>
                      <tr ng-if="data.StudentBillingSub != ''">
                        <th class="text-left" colspan="2">TOTAL</th>
                        <td class="text-left" colspan="6">>{{ data.StudentBilling.total | number : 2 }}</td>
                      </tr> 
                    </tbody>
                  </table>
                </div> 
              </div>  
            </div>
          </div>
        </form>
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
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>

<div class="modal fade" id="add-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-plus"></i> ADD ACCOUNT </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> ACCOUNT <i class="required">*</i></label>
              <select class="form-control" ng-model="record.account_id" ng-options="opt.id as opt.value for opt in accounts" ng-change = "getRecordData(record.account_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
            <div class="col-md-12" >
<!--             <div class="form-group">
              <label> ACTIVE ? <i class="required">*</i></label>
              <select class="form-control" ng-model="record.active" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">TRUE</option>
                <option value="0">FALSE</option>
              </select>
            </div> -->
            <div class="form-group">
                <label> AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="record.amount" data-validation-engine="validate[required]">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-record-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-edit"></i> EDIT ACCOUNT </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="edit_record_form">  
          <div class="col-md-12">
            <div class="form-group">
              <label> ACCOUNT <i class="required">*</i></label>
              <select class="form-control" ng-model="record.account_id" ng-options="opt.id as opt.value for opt in accounts" ng-change = "getRecordData(record.account_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
            <div class="col-md-12" >
            <!-- <div class="form-group">
              <label> ACTIVE ? <i class="required">*</i></label>
              <select class="form-control" ng-model="record.active" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">TRUE</option>
                <option value="0">FALSE</option>
              </select>
            </div> -->

            <div class="form-group">
                <label> AMOUNT <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="record.amount" data-validation-engine="validate[required]">
            </div>

          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateRecord(record)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<?php echo $this->element('modals/search/searched-student-modal') ?>

