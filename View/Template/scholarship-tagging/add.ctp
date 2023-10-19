<?php if (hasAccess('scholarship tagging management/add', $currentUser)): ?>


        <div class="header-title"></div>
        <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
                <label> STUDENT ID <i class="required">*</i></label>
              <input type="text" class="form-control" ng-model="data.ScholarshipTagging.student_id" data-validation-engine="validate[required]">
              </div>
            </div>
        <!--  <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> YEAR LEVEL <i class="required">*</i></label>
              <select class="form-control" ng-model="search.year_level_id" ng-options="opt.id as opt.value for opt in year_level_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
         <div class="clearfix"></div>
          <div class="col-md-6">
           <div class="form-group">
             <label> OFFICIALLY ENROLLED <i class="required">*</i></label>
             <select class="form-control" ng-model="data.StudentRegistraion.isofficiallyenrolled" data-validation-engine="validate[required]">
               <option value=""></option>
               <option value="1">TRUE</option>
               <option value="0">FALSE</option>
             </select>
            </div>
          </div>
          <div class="clearfix"></div>
           <div class="col-md-6">
            <div class="form-group">
              <label> COLLEGE <i class="required">*</i></label>
              <select class="form-control" ng-model="search.college_id" ng-options="opt.id as opt.value for opt in colleges" ng-change = "getProgram(search.college_id)" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
          <div class="clearfix"></div>
           <div class="col-md-6">
             <div class="form-group">
               <label> PROGRAM <i class="required">*</i></label>
               <select class="form-control" ng-model="search.program_id" ng-options="opt.id as opt.value for opt in programs" ng-change = "getCourse(search.program_id)" data-validation-engine="validate[required]">
                 <option value=""></option>
               </select>
             </div>
           </div>  -->
        <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-primary btn-min" ng-click="save()"><i class="fa fa-check"></i> SAVE </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>