<?php if (hasAccess('student details management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">NEW STUDENT DETAILS </div>
        <div class="clearfix"></div><hr>
        <form id="form">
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
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> COLLEGE <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.college_id" ng-options="opt.id as opt.value for opt in colleges" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div> 
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> STUDENT NO. <i class="required">*</i></label>
                      <div class="input-group mb-3" style="align-items: center;">
                        <input type="text" class="form-control" ng-model="data.Student.student_no" data-validation-engine="validate[required]">
                        <div class="input-group-append" style="margin-top: 5px;">
                          <button class="btn btn-success btn-min" ng-click="generateStudentNo()"><i class="fa fa-refresh"></i> Generate </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> FIRST NAME <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.Student.first_name" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> MIDDLE NAME <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.Student.middle_name" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> LAST NAME <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.Student.last_name" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> MONTHLY FAMILY INCOME <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.income_id" ng-options="opt.id as opt.value for opt in incomes" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div> 
                  <div class="col-md-12" >
                    <div class="form-group">
                      <label> SEX <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.gender" data-validation-engine="validate[required]">
                        <option value=""></option>
                        <option value="MALE">MALE</option>
                        <option value="FEMALE">FEMALE</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> DATE OF BIRTH <i>(mm/dd/yyyy)</i><i class="required">*</i></label>
                      <input type="text" class="form-control datepicker" autocomplete="off" ng-model="data.Student.date_of_birth" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> LRN <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.Student.lrn" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> PERSONAL EMAIL <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.Student.email" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> MOBILE NO. <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.contact_no" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="clearfix"></div><hr>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> FATHER'S NAME <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.father_name" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> MOTHER'S NAME <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.mother_name" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> FATHER'S OCCUPATION <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.father_occupation" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> MOTHER'S OCCUPATION <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.mother_occupation" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> FATHER'S MOBILE # <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.father_no" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> MOTHER'S MOBILE # <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.mother_no" data-validation-engine="validate[required]">
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade show" id="address">
                  <div class="clearfix"></div><hr>
                  <div class="col-md-12">
                    <div class="form-group">
                      <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="address_yes_change()" ng-model="data.StudentProfile.address_yes"><label>&nbsp;Check the box for the address not included in the list below.</label> 
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> HOUSE # AND STREET <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.house_no" data-validation-engine="validate[required]">
                    </div>
                  </div>
                  <div ng-show = "data.StudentProfile.address_yes">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> PROVINCE <i class="required">*</i></label>
                        <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.province" data-validation-engine="validate[required]">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> TOWN/CITY <i class="required">*</i></label>
                        <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.town" data-validation-engine="validate[required]">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> BARANGAY <i class="required">*</i></label>
                        <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.barangay" data-validation-engine="validate[required]">
                      </div>
                    </div>
                  </div>
                  <div ng-show = "!data.StudentProfile.address_yes">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> PROVINCE <i class="required">*</i></label>
                        <select selectize ng-model="data.StudentProfile.province_id" ng-options="opt.id as opt.value for opt in provinces" ng-change = "getTown(data.StudentProfile.province_id)" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> TOWN/CITY <i class="required">*</i></label>
                        <select selectize ng-model="data.StudentProfile.town_id" ng-options="opt.id as opt.value for opt in towns" ng-change = "getBarangay(data.StudentProfile.town_id)" data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label> BARANGAY <i class="required">*</i></label>
                        <select selectize ng-model="data.StudentProfile.barangay_id" ng-options="opt.id as opt.value for opt in barangays"  data-validation-engine="validate[required]">
                          <option value=""></option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> ZIP CODE <i class="required">*</i></label>
                      <input type="text" class="form-control" autocomplete="off" ng-model="data.StudentProfile.zip_code" data-validation-engine="validate[required]">
                    </div>
                  </div>                
                </div>
                <div class="tab-pane fade show" id="academic">
                  <div class="clearfix"></div><hr>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> ACADEMIC TERM <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.academic_term_id" ng-options="opt.id as opt.value for opt in terms"  data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> DEGREE <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.degree_id" ng-options="opt.id as opt.value for opt in degrees"  data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12" >
                    <div class="form-group">
                      <label> YEAR LEVEL <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.year_level" data-validation-engine="validate[required]" ng-change = "getData()">
                        <option value=""></option>
                        <option value="1">First Year</option>
                        <option value="2">Second Year</option>
                        <option value="3">Third Year</option>
                        <option value="4">Fourth Year</option>
                        <option value="5">Fifth Year</option>
                        <option value="6">Sixth Year</option>
                        <option value="7">Seventh Year</option>
                      </select>
                    </div>
                  </div> 
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> DEPARTMENT <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.department_id" ng-options="opt.id as opt.value for opt in departments"  data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> PROGRAM <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.program_id" ng-options="opt.id as opt.value for opt in programs"  data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label> CURRICULUM <i class="required">*</i></label>
                      <select class="form-control" ng-model="data.Student.curriculum_id" ng-options="opt.id as opt.value for opt in curriculums"  data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>&nbsp;Note: There is a new process for updating shifter's information.</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <input icheck type="checkbox" class="iCheck ng-pristine ng-valid" ng-change="address_yes_change()" ng-model="data.Student.regular_yes"><label>&nbsp;REGULAR</label> 
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>&nbsp; Check the box if the student is a regular student. </label> 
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


          

