<?php if (hasAccess('student advising management/add', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">ADD NEW STUDENT ADVISING </div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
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
                    <td style="{{ data.StudentAdvising.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="uppercase">{{ data.StudentAdvising.student_name }}</td>
                    <td style="{{ data.StudentAdvising.student_name == undefined ? 'padding:15px':'padding:5px !important'}}" class="w30px" ng-hide="data.StudentAdvising.student_name == undefined">
                      <button class="btn btn-xs btn-sm  btn-danger" ng-click="data.StudentAdvising.student_name = null; data.StudentAdvising.student_id = null;" ng-init="data.StudentAdvising.student_id = null"><i class="fa fa-times"></i></button>
                    </td>
                  </tr>  
                </table>  
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> CURRICULUM <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.StudentAdvising.curriculum_id" ng-options="opt.id as opt.value for opt in curriculum" ng-change="getCurriculum(data.StudentAdvising.curriculum_id)" 
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> ACADEMIC TERM <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.StudentAdvising.academic_term_id" ng-options="opt.id as opt.value for opt in academic_term" ng-change="getAcademicTerm(data.StudentAdvising.academic_term_id)" 
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> COURSE <i class="required">*</i></label>
                <select class="form-control"  ng-model="data.StudentAdvising.course_id" ng-options="opt.id as opt.value for opt in course" ng-change="getCourse(data.StudentAdvising.course_id)"
                data-validation-engine="validate[required]">
                  <option value=""></option>
                </select>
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
<?php echo $this->element('modals/search/searched-student-modal') ?>


          

