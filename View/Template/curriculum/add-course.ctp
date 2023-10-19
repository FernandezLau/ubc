<?php if (hasAccess('curriculum management/add course', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">CURRICULUM - ADD COURSE</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <button class="btn btn-warning btn-min btn-sm" ng-click="clear();"><i class="fa fa-undo"></i> RESET FORM </button>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CURRICULUM <i class="required">*</i></label>
                <input type="text" class="form-control" disabled="" ng-model="data.CurriculumCourse.curriculum_view" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> COURSE <i class="required">*</i></label>
                <select selectize ng-model="data.CurriculumCourse.course_id" ng-options="opt.id as opt.value for opt in courses" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="form-group">
                <label> YEAR AND TERM <i class="required">*</i></label>
                <select class="form-control" ng-model="data.CurriculumCourse.year_term_id" ng-options="opt.id as opt.value for opt in year_terms" ng-change = "getPrerequisites(data.CurriculumCourse.year_term_id)" data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div> 
            <div class="col-md-12">
              <div class="clearfix"></div><hr>
            </div>
            <div class="col-md-12">
              <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
                <li class="nav-item">
                  <a class="nav-link active" data-toggle="tab" data-target ="#tab1" role="tab"><i class="fa fa-graduation-cap"></i><b> REQUISITES AND EQUIVALENCIES </b></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-toggle="tab" data-target ="#tab2" role="tab"><i class="fa fa-money"></i><b> SPECIAL FEES </b></a>
                </li>
              </ul>
              <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="tab1">
                  <div class="clearfix"></div><hr>
                  <div class="col-md-12">
                    <div class="row">
                      <div class="col-md-4">
                        <button type="button" class="btn btn-min btn-sm btn-primary" ng-click="addPrerequisite()"><i class="fa fa-plus"></i>&nbsp;ADD PREREQUISITES</button>
                        <div class="single-table">
                          <div class="table-responsive">
                            <table class="table table-bordered text-center">
                              <thead>
                                <tr class="bg-info">
                                  <th style="width: 15px;">#</th>
                                  <th class="text-center"> COURSE </th>
                                <th style="width: 50px"></th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr ng-repeat="sub in data.CurriculumCoursePrerequisite">
                                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                                  <td class="text-left">
                                    <select selectize ng-model="sub.course_id" ng-options="opt.id as opt.value for opt in prerequisites">
                                      <option value=""></option>
                                    </select>
                                  </td>
                                  <td class="w90px text-center">
                                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removePrerequisite($index)"><i class="fa fa-trash"></i></a>
                                  </td>
                                </tr>
                                <tr ng-if="data.CurriculumCoursePrerequisite == ''">
                                  <td class="text-center" colspan="3">No data available.</td>
                                </tr>
                              </tbody>
                            </table>
                          </div> 
                        </div>  
                      </div>
                      <div class="col-md-4">
                        <button type="button" class="btn btn-min btn-sm btn-primary" ng-click="addCorequisite()"><i class="fa fa-plus"></i>&nbsp;ADD COREQUISITE</button>
                        <div class="single-table">
                          <div class="table-responsive">
                            <table class="table table-bordered text-center">
                              <thead>
                                <tr class="bg-info">
                                  <th style="width: 15px;">#</th>
                                  <th class="text-center"> COURSE </th>
                                <th style="width: 50px"></th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr ng-repeat="sub in data.CurriculumCourseCorequisite">
                                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                                  <td class="text-left">
                                    <select selectize ng-model="sub.course_id" ng-options="opt.id as opt.value for opt in corerequisites">
                                      <option value=""></option>
                                    </select>
                                  </td>
                                  <td class="w90px text-center">
                                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeCorequisite($index)"><i class="fa fa-trash"></i></a>
                                  </td>
                                </tr>
                                <tr ng-if="data.CurriculumCourseCorequisite == ''">
                                  <td class="text-center" colspan="3">No data available.</td>
                                </tr>
                              </tbody>
                            </table>
                          </div> 
                        </div>  
                      </div>
                      <div class="col-md-4">
                        <button type="button" class="btn btn-min btn-sm btn-primary" ng-click="addEquivalency()"><i class="fa fa-plus"></i>&nbsp;ADD EQUIVALENCY</button>
                        <div class="single-table">
                          <div class="table-responsive">
                            <table class="table table-bordered text-center">
                              <thead>
                                <tr class="bg-info">
                                  <th style="width: 15px;">#</th>
                                  <th class="text-center"> COURSE </th>
                                <th style="width: 50px"></th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr ng-repeat="sub in data.CurriculumCourseEquivalency">
                                  <td style="width: 15px;"> {{ $index + 1 }} </td>
                                  <td class="text-left">
                                    <select selectize ng-model="sub.course_id" ng-options="opt.id as opt.value for opt in courselist">
                                      <option value=""></option>
                                    </select>
                                  </td>
                                  <td class="w90px text-center">
                                    <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeEquivalency($index)"><i class="fa fa-trash"></i></a>
                                  </td>
                                </tr>
                                <tr ng-if="data.CurriculumCourseEquivalency == ''">
                                  <td class="text-center" colspan="3">No data available.</td>
                                </tr>
                              </tbody>
                            </table>
                          </div> 
                        </div> 
                      </div> 
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade show" id="tab2">
                  <div class="col-md-12">
                    <div class="clearfix"></div><hr>
                    <div class="col-md-12">
                      <button type="button" class="btn btn-min btn-sm btn-primary" ng-click="addFee()"><i class="fa fa-plus"></i>&nbsp;ADD SPECIAL FEE</button>
                      <div class="single-table">
                        <div class="table-responsive">
                          <table class="table table-bordered text-center">
                            <thead>
                              <tr class="bg-info">
                                <th style="width: 15px;">#</th>
                                <th class="text-center"> FEE </th>
                                <th class="text-center" style="width: 15%"> AMOUNT </th>
                              <th style="width: 50px"></th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr ng-repeat="sub in data.CurriculumCourseFee">
                                <td style="width: 15px;"> {{ $index + 1 }} </td>
                                <td class="text-left">
                                  <select selectize ng-model="sub.fee_id" ng-options="opt.id as opt.value for opt in fees">
                                    <option value=""></option>
                                  </select>
                                </td>
                                <td class="text-right">
                                  <input type="text" class="form-control text-right" ng-model="sub.amount" decimal ng-change = "compute()">
                                </td>
                                <td class="w90px text-center">
                                  <a href="javascript:void(0)" class="btn btn-xs btn-danger" ng-click="removeFee($index)"><i class="fa fa-trash"></i></a>
                                </td>
                              </tr>
                              <tr ng-if="data.CurriculumCourseFee == ''">
                                <td class="text-center" colspan="4">No data available.</td>
                              </tr>
                              <tr ng-if="data.CurriculumCourseFee != ''">
                                <th class="text-left" colspan="2">TOTAL</th>
                                <td class="text-right">{{ data.CurriculumCourse.total | number : 2 }}</td>
                                <td></td>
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

        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-danger btn-min btn-sm" ng-click="cancel();"><i class="fa fa-warning"></i> CANCEL </button>
              <button class="btn btn-primary btn-min btn-sm" id = "save" ng-click="save();"><i class="fa fa-save"></i> SAVE </button>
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


          

