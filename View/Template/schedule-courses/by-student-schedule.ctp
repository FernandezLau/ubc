<?php if (hasAccess('schedule of courses management/view by student (view schedule)', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">SCHEDULING - VIEW BY STUDENT</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> STUDENT </label>
              <input type="text" disabled="" class="form-control" ng-model="search.student">
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div>
        </div> 
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
        <div class="clearfix"></div><hr>
        Graphical Interface
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
