<?php if (hasAccess('scholarship management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT SCHOLARSHIP</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Scholarship.name" data-validation-engine="validate[required]">
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> PROVIDER <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Scholarship.provider_id" ng-options="opt.id as opt.value for opt in provider" ng-change="getProvider(data.Scholarship.provider_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CATEGORY <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Scholarship.category_id" ng-options="opt.id as opt.value for opt in categories" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="clearfix"></div><hr>
              <h5 class="table-top-title mb-2"> SUBTYPES </h5>
            </div>
            <div class="col-md-12" style="margin-bottom: 5px">
              <button type="button" class="btn btn-min btn-primary" ng-click="addScholarship()"><i class="fa fa-plus"></i>&nbsp;ADD SUBTYPES</button>
            </div>
            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> SUBTYPE CODE </th>
                      <th class="text-center"> SUBTYPE NAME </th>
                      <th class="text-center"> SELECT TRANSACTION TYPE OR BENEFIT </th>
                      <th class="text-center"> DESCRIPTION </th>
                      <th style="width: 100px"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.ScholarshipSub">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-center uppercase">{{ sub.subtype_code }}</td>
                      <td class="text-center uppercase">{{ sub.subtype_name }}</td>
                      <td class="text-center uppercase">{{ sub.benefit }}</td>
                      <td class="text-left uppercase">{{ sub.description }}</td>
                      <td class="w90px text-center">
                        <div class="btn-group btn-group-xs"></div>
                        <a href="javascript:void(0)" class="btn btn-xs btn-success" ng-click="editScholarship($index, sub)"><i class="fa fa-edit"></i></a>
                        <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeScholarship($index)"><i class="fa fa-trash"></i></a>
                      </td>
                    </tr>
                    <tr ng-if="data.ScholarshipSub == ''">
                      <td class="text-center" colspan="6">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button type="button" class="btn btn-primary btn-min" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>

<div class="modal fade" id="add-scholarship-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-plus"></i> ADD SUBTYPES </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="scholarship_form">  
          <div class="col-md-12">
              <div class="form-group">
                <label> SUBTYPE CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="scholarship.subtype_code" data-validation-engine="validate[required]">
              </div>
            </div>
          <form id="scholarship_form">  
          <div class="col-md-12">
              <div class="form-group">
                <label> SUBTYPE NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="scholarship.subtype_name" data-validation-engine="validate[required]">
              </div>
            </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> BENEFIT <i class="required">*</i></label>
              <select  class="form-control" ng-model="scholarship.benefit" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="TUITION FEE DISCOUNT 100%">TUITION FEE DISCOUNT 100%</option>
                  <option value="TUITION FEE DISCOUNT 75%">TUITION FEE DISCOUNT 75%</option>
                  <option value="TUITION FEE DISCOUNT 50%">TUITION FEE DISCOUNT 50%</option>
                  <option value="TUITION FEE DISCOUNT 25%">TUITION FEE DISCOUNT 25%</option>
                  <option value="TUITION AND OTHER ASSESED FEES: (for billing)">TUITION AND OTHER ASSESED FEES: (for billing)</option>
                  <option value="TUITION AND MATRICULATION 100%">TUITION AND MATRICULATION 100%</option>
                  <option value="FOR ACKNOWLEDGEMENT ONLY">FOR ACKNOWLEDGEMENT ONLY</option>
                </select>
              </div>
            </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="scholarship.description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="saveScholarship(scholarship)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="edit-scholarship-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content ">
      <div class="modal-header">
        <h5 class="modal-title uppercase"><i class="fa fa-edit"></i> EDIT SUBTYPE </h5>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
      </div>
      <div class="modal-body">
        <form id="edit_scholarship_form">  
          <div class="col-md-12">
              <div class="form-group">
                <label> SUBTYPE CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="scholarship.subtype_code" data-validation-engine="validate[required]">
              </div>
            </div>
          <div class="col-md-12">
              <div class="form-group">
                <label> SUBTYPE NAME <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="scholarship.subtype_name" data-validation-engine="validate[required]">
              </div>
            </div>
          <div class="col-md-12" >
            <div class="form-group">
              <label> BENEFIT <i class="required">*</i></label>
              <select  class="form-control" ng-model="scholarship.benefit" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="TUITION FEE DISCOUNT 100%">TUITION FEE DISCOUNT 100%</option>
                  <option value="TUITION FEE DISCOUNT 75%">TUITION FEE DISCOUNT 75%</option>
                  <option value="TUITION FEE DISCOUNT 50%">TUITION FEE DISCOUNT 50%</option>
                  <option value="TUITION FEE DISCOUNT 25%">TUITION FEE DISCOUNT 25%</option>
                  <option value="TUITION AND OTHER ASSESED FEES: (for billing)">TUITION AND OTHER ASSESED FEES: (for billing)</option>
                  <option value="TUITION AND MATRICULATION 100%">TUITION AND MATRICULATION 100%</option>
                  <option value="FOR ACKNOWLEDGEMENT ONLY">FOR ACKNOWLEDGEMENT ONLY</option>
                </select>
              </div>
            </div>
          <div class="col-md-12">
            <div class="form-group">
              <label> DESCRIPTION <i class="required">*</i></label>
              <textarea type="text" class="form-control" autocomplete="off" ng-model="scholarship.description" data-validation-engine="validate[required]"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <div class="pull-right">
          <button type="button" class="btn btn-danger btn-sm btn-min" data-dismiss="modal"><i class="fa fa-close"></i> CLOSE </button>
          <button type="button" class="btn btn-primary btn-sm btn-min" ng-click="updateScholarship(scholarship)"><i class="fa fa-save"></i> SAVE </button>
        </div> 
      </div>
    </div>
  </div>
</div>