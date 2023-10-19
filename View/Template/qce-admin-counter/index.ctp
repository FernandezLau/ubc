<?php if (hasAccess('qce admin counter management/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">EVALUATOR COUNTER</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" data-target ="#tab1" role="tab"><i class="fa fa-university"></i><b> UNIVERSITY </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab2" role="tab"><i class="fa fa-graduation-cap"></i><b> COLLEGES </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab3" role="tab"><i class="fa fa-desktop"></i><b> PROGRAMS </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="tab1">
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-12">
                    <p><b>Completed evaluation</b> : {{ total.complete | number : 0 }} students</p>
                    <p><b>Partly completed evaluation</b> : {{ total.partial | number : 0 }} students</p>
                    <p><b>No evaluation</b> : {{ total.none | number : 0 }} students</p>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade show" id="tab2">
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> COLLEGE <i class="required">*</i></label>
                      <select class="form-control" ng-model="search.college_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in colleges" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div> 
                </div>
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-12">
                    <p><b>Completed evaluation</b> : {{ college.complete | number : 0 }} students</p>
                    <p><b>Partly completed evaluation</b> : {{ college.partial | number : 0 }} students</p>
                    <p><b>No evaluation</b> : {{ college.none | number : 0 }} students</p>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade show" id="tab3">
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label> PROGRAM <i class="required">*</i></label>
                      <select class="form-control" ng-model="search.program_id" ng-change = "filterData()" ng-options="opt.id as opt.value for opt in programs" data-validation-engine="validate[required]">
                        <option value=""></option>
                      </select>
                    </div>
                  </div> 
                </div>
                <div class="clearfix"></div><hr>
                <div class="row">
                  <div class="col-md-12">
                    <p><b>Completed evaluation</b> : {{ program.complete | number : 0 }} students</p>
                    <p><b>Partly completed evaluation</b> : {{ program.partial | number : 0 }} students</p>
                    <p><b>No evaluation</b> : {{ program.none | number : 0 }} students</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
