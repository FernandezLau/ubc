<?php if (hasAccess('payment management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW PAYMENT INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> STUDENT NO. : </th>
                  <td class="italic">{{ data.Student.student_no }}</td>
                </tr>
                <tr>
                  <th class="text-right" style="width:15%"> STUDENT NAME. : </th>
                  <td class="italic">{{ data.Student.last_name }}, {{ data.Student.first_name }} {{ data.Student.middle_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COLLEGE : </th>
                  <td class="italic">{{ data.Student.College.code }} - {{ data.Student.College.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PROGRAM : </th>
                  <td class="italic">{{ data.Student.CollegeProgram.name }}</td>
                </tr>
              </table>
            </div> 
          </div>
        <div class="col-md-12">
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <h5 class="table-top-title mb-2"> RECEIPTS </h5>

            <h6>{{data.AcademicTerm.school_year}} - {{data.AcademicTerm.semester}}  [{{data.TransactionType.description}}]</h6>
          </div>
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">OR #</th>
                    <th class="text-center"> TRANSACTION DATE </th>
                    <th class="text-center"> PAYMENT MODE </th>
                    <th class="text-center"> AMOUNT </th>
                    <th class="w90px"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="subs in payment">
                    <td class="text-center uppercase"> {{ subs.Payment.primary_refno }} </td>
                    <td class="text-center uppercase"> {{ subs.Payment.transaction_date }} </td>
                    <td class="text-center uppercase">{{ subs.PaymentMode.payment_mode}}</td>
                    <td class="text-left uppercase">{{ subs.Payment.cash_tentered - subs.Payment.change | number : 2 }}</td>
                    <td class="text-center">
                      <div class="btn-group btn-group-xs">
                        <?php if (hasAccess('department management/print', $currentUser)): ?>
                          <a ng-click="printOR()" class="btn btn-success" title="Print Official Receipt"><i class="fa fa-print"></i> </a>
                        <?php endif ?>
                        <?php if (hasAccess('department management/print', $currentUser)): ?>
                          <a ng-click="printDot()" class="btn btn-info" title="Print Official Receipt ( DOR MATRIX PRINTER )"><i class="fa fa-print"></i> </a>
                        <?php endif ?>
                    </div>
                    </td>
                  </tr>
                  <tr ng-if="payment == '' || payment == null">
                    <td class="text-center" colspan="12">No data available.</td>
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
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>


<div class="modal fade" id="full-payment">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">FULL PAYMENT</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="add_full_payment">

                  <div class="col-md-12">
                        <div class="form-group">
                            <label> Check Payment</label>
                            <input icheck type="checkbox" class="form-control" autocomplete="false" ng-model="adata.payment_mode">
                        </div>
                    </div>
                  
                  <div class="col-md-12">
                        <div class="form-group">
                            <label> OR # <i class="required">*</i></label>
                            <input type="text" class="form-control" autocomplete="off" ng-model="adata.primary_refno"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label> TRANSACTION TYPE <i class="required">*</i></label>
                        <select selectize ng-model="adata.transaction_type_id" ng-options="opt.id as opt.value for opt in transactions" data-validation-engine="validate[required]" ng-change="getTransaction(adata.transaction_type_id)">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> TRANSACTION DATE <i class="required">*</i></label>
                            <input type="text" class="form-control datepicker" autocomplete="off" ng-model="adata.transaction_date"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label> CASH RECEIVED <i class="required">*</i></label>
                            <input type="text" class="form-control" autocomplete="off" ng-change="calculate(adata.cash_received)" ng-model="adata.cash_received"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> TOTAL AMOUNT TO BE PAID </label>
                            <input type="text" class="form-control" autocomplete="off" number ng-model="adata.amount"
                                disabled>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> CHANGE </label>
                            <input type="text" class="form-control" autocomplete="off" ng-model="adata.change"
                              disabled>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label> PAYOR <i class="required">*</i></label>
                            <input type="text" class="form-control" autocomplete="off" ng-model="adata.payor_name"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label> REMARKS <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="adata.remarks"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-12" ng-if="adata.payment_mode">
                        <div class="form-group">
                            <label> CHECK NO. <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="adata.check_no"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>



                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
                <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveFullPayment(adata)">SAVE</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="partial-payment">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">PARTIAL PAYMENT</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="add_partial_payment">

                  <div class="col-md-12">
                        <div class="form-group">
                            <label> Check Payment</label>
                            <input icheck type="checkbox" class="form-control" autocomplete="false" ng-model="adata.payment_mode">
                        </div>
                    </div>
                  

                <table class="table table-striped">
                  <tr>
                    <th class="text-center" style="width:55%"> FIRST PAYMENT : </th>
                    <td class="italic text-left">{{ adata.first_payment | number : 2 }}</td>
                  </tr>
                  <tr>
                    <th class="text-center" style="width:55%"> SECOND PAYMENT : </th>
                    <td class="italic text-left">{{ adata.second_payment | number : 2}}</td>
                  </tr>
                  <tr>
                    <th class="text-center" style="width:55%"> THIRD PAYMENT : </th>
                    <td class="italic text-left">{{ adata.third_payment | number : 2}}</td>
                  </tr>
                </table>


                  <div class="col-md-12">
                        <div class="form-group">
                            <label> OR # <i class="required">*</i></label>
                            <input type="text" class="form-control" autocomplete="off" ng-model="adata.primary_refno"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label> TRANSACTION TYPE <i class="required">*</i></label>
                        <select selectize ng-model="adata.transaction_type_id" ng-options="opt.id as opt.value for opt in transactions" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> TRANSACTION DATE <i class="required">*</i></label>
                            <input type="text" class="form-control datepicker" autocomplete="off" ng-model="adata.transaction_date"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label> CASH RECEIVED <i class="required">*</i></label>
                            <input type="text" class="form-control" autocomplete="off" ng-change="calculate(adata.cash_received)" ng-model="adata.cash_received"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> TOTAL AMOUNT TO BE PAID </label>
                            <input type="text" class="form-control" autocomplete="off" number ng-model="adata.amount"
                                disabled>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label> CHANGE </label>
                            <input type="text" class="form-control" autocomplete="off" ng-model="adata.change"
                              disabled>
                        </div>
                    </div>

                    <div class="col-md-12" ng-if="adata.payment_mode">
                        <div class="form-group">
                            <label> CHECK NO. <i class="required">*</i></label>
                            <input type="text" class="form-control" ng-model="adata.check_no"
                                data-validation-engine="validate[required]">
                        </div>
                    </div>



                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal">CANCEL</button>
                <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="savePartialPayment(adata)">SAVE</button>
            </div>
        </div>
    </div>
</div>