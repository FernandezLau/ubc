<?php if (hasAccess('table of fees/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT TABLE OF FEE</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.TableOfFee.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <textarea type="text" class="form-control" autocomplete="off" ng-model="data.TableOfFee.description" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> YEAR LEVEL <i class="required">*</i></label>
                <select class="form-control" ng-model="data.TableOfFee.year_level" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="First Year">First Year</option>
                  <option value="Second Year">Second Year</option>
                  <option value="Third Year">Third Year</option>
                  <option value="Fourth Year">Fourth Year</option>
                  <option value="Fifth Year">Fifth Year</option>
                  <option value="Sixth Year">Sixth Year</option>
                  <option value="Seventh Year">Seventh Year</option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> ACADEMIC TERM<i class="required">*</i></label>
                <select class="form-control" ng-model="data.TableOfFee.term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> KEYWORD <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.TableOfFee.t_keyword" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DEPARTMENT PROGRAM <i class="required">*</i></label>
                <select class="form-control" ng-model="data.TableOfFee.department_program_id" ng-options="opt.id as opt.value for opt in department_programs" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> REMARKS <i class="required">*</i></label>
                <input type="text" class="form-control" autocomplete="off" ng-model="data.TableOfFee.remarks" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.TableOfFee.active" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">TRUE</option>
                  <option value="0">FALSE</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="clearfix"></div><hr>
              <h5 class="table-top-title mb-2"> LIST OF ACCOUNTS </h5>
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
                        <th class="text-center" style="width: 15%"> ACTIVE ? </th>
                      <th style="width: 100px"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr ng-repeat="sub in data.TableOfFeeItem">
                        <td style="width: 15px;"> {{ $index + 1 }} </td>
                        <td class="text-left">{{ sub.code }}</td>
                        <td class="text-right">{{ sub.amount | number : 2 }}</td>
                        <td class="text-center">{{ sub.active_view }}</td>
                        <td class="w90px text-center">
                          <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editRecord($index,sub)"><i class="fa fa-edit"></i></a>
                          <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeRecord($index)"><i class="fa fa-trash"></i></a>
                        </td>
                      </tr>
                      <tr ng-if="data.TableOfFeeItem == ''">
                        <td class="text-center" colspan="5">No data available.</td>
                      </tr>
                      <tr ng-if="data.TableOfFeeItem != ''">
                        <th class="text-left" colspan="2">TOTAL</th>
                        <td class="text-right">{{ data.TableOfFee.total | number : 2 }}</td>
                        <td></td>
                        <td></td>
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
            <div class="form-group">
              <label> ACTIVE ? <i class="required">*</i></label>
              <select class="form-control" ng-model="record.active" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">TRUE</option>
                <option value="0">FALSE</option>
              </select>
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
            <div class="form-group">
              <label> ACTIVE ? <i class="required">*</i></label>
              <select class="form-control" ng-model="record.active" data-validation-engine="validate[required]">
                <option value=""></option>
                <option value="1">TRUE</option>
                <option value="0">FALSE</option>
              </select>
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

          

