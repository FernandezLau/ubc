<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">You are evaluating {{ data.CourseSchedule.Employee.proper_name1 }}, who taught you the course {{ data.CourseSchedule.Course.code }} — {{ data.CourseSchedule.Course.title }} during {{ data.AcademicTerm.school_year }} {{ data.AcademicTerm.semester }}.</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12 mx-0">
            <div id="msform">
              <!-- progressbar -->
              <ul id="progressbar">
                <li class="active" id="one"><strong> A. Commitment </strong></li>
                <li id="two"><strong> B. Knowledge of Subject </strong></li>
                <li id="three"><strong> C. Management for Independent Learning </strong></li>
                <li id="four"><strong> D. Management of Learning </strong></li>
                <li id="five"><strong> E. Comments </strong></li>
              </ul>

              <!-- fieldsets -->
              <fieldset ng-show="currentForm == 1">
						    <div class="card">
						      <div class="card-body">
		        				<form id="form1">
					            <div class="col-md-12">
					              <div class="form-group">
					                <input type="hidden" class="form-control" ng-model="tmp" data-validation-engine="validate[required]">
					              </div>
					            </div>
					            <div class="col-md-12 mb-2 mt-2" ng-repeat="a in a_list">
					              <div class="form-group text-left">
					                <label> {{ a.value }} <i class="required">*</i></label>
					                <select class="form-control" ng-model="a.rating" ng-options="opt.id as opt.value for opt in ratings" data-validation-engine="validate[required]">
					                  <option value="">{{ a.label }}</option>
					                </select>
					              </div>
					            </div>
		        				</form>
		        			</div>
		        		</div>
                <input type="button" ng-click="next()" name="next" class="btn btn-md btn-primary" value="Next"/>
              </fieldset>
              <fieldset ng-show="currentForm == 2">
						    <div class="card">
						      <div class="card-body">
		        				<form id="form2">
					            <div class="col-md-12">
					              <div class="form-group">
					                <input type="hidden" class="form-control" ng-model="tmp" data-validation-engine="validate[required]">
					              </div>
					            </div>
					            <div class="col-md-12 mb-2 mt-2" ng-repeat="b in b_list">
					              <div class="form-group text-left">
					                <label> {{ b.value }} <i class="required">*</i></label>
						                <select class="form-control" ng-model="b.rating" ng-options="opt.id as opt.value for opt in ratings" data-validation-engine="validate[required]">
						                  <option value="">{{ b.label }}</option>
						                </select>
					              </div>
					            </div>
		        				</form>
		        			</div>
		        		</div>
                <input type="button" ng-click="previous()" name="previous" class="btn btn-md btn-secondary" value="Previous"/>
                <input type="button" ng-click="next()" name="next" class="btn btn-md btn-primary" value="Next"/>
              </fieldset>
              <fieldset ng-show="currentForm == 3">
						    <div class="card">
						      <div class="card-body">
		        				<form id="form3">
					            <div class="col-md-12">
					              <div class="form-group">
					                <input type="hidden" class="form-control" ng-model="tmp" data-validation-engine="validate[required]">
					              </div>
					            </div>
					            <div class="col-md-12 mb-2 mt-2" ng-repeat="c in c_list">
					              <div class="form-group text-left">
					                <label> {{ c.value }} <i class="required">*</i></label>
						                <select class="form-control" ng-model="c.rating" ng-options="opt.id as opt.value for opt in ratings" data-validation-engine="validate[required]">
						                  <option value="">{{ c.label }}</option>
						                </select>
					              </div>
					            </div>
		        				</form>
		        			</div>
		        		</div>
                <input type="button" ng-click="previous()" name="previous" class="btn btn-md btn-secondary" value="Previous"/>
                <input type="button" ng-click="next()" name="next" class="btn btn-md btn-primary" value="Next"/>
              </fieldset>
              <fieldset ng-show="currentForm == 4">
						    <div class="card">
						      <div class="card-body">
		        				<form id="form4">
					            <div class="col-md-12">
					              <div class="form-group">
					                <input type="hidden" class="form-control" ng-model="tmp" data-validation-engine="validate[required]">
					              </div>
					            </div>
					            <div class="col-md-12 mb-2 mt-2" ng-repeat="d in d_list">
					              <div class="form-group text-left">
					                <label> {{ d.value }} <i class="required">*</i></label>
						                <select class="form-control" ng-model="d.rating" ng-options="opt.id as opt.value for opt in ratings" data-validation-engine="validate[required]">
						                  <option value="">{{ d.label }}</option>
						                </select>
					              </div>
					            </div>
		        				</form>
		        			</div>
		        		</div>
                <input type="button" ng-click="previous()" name="previous" class="btn btn-md btn-secondary" value="Previous"/>
                <input type="button" ng-click="next()" name="next" class="btn btn-md btn-primary" value="Next"/>
              </fieldset>
              <fieldset ng-show="currentForm == 5">
						    <div class="card">
						      <div class="card-body">
		        				<form id="form5">
					            <div class="col-md-12">
					              <div class="form-group text-left">
					                <textarea type="text" placeholder="Enter any comments, if you have them." class="form-control" ng-model="data.FacultyQce.comment" data-validation-engine="validate[required]"></textarea>
					              </div>
					            </div>
					          </form>
					        </div>
					      </div>
                <input type="button" ng-click="previous()" name="previous" class="btn btn-md btn-secondary" value="Previous"/>
                <input type="button" name="make_payment" class="btn btn-md btn-primary" ng-click = "save()" value="Finish"/>
              </fieldset>
            </div>
          </div>
		    </div>
      </div>
    </div>
  </div>
</div>
