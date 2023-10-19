<?php if (hasAccess('organization information/index', $currentUser)): ?>
<div class="row">
	<div class="col-lg-12 mt-3">
	  <div class="card">
	    <div class="card-body">
	      <h4 class="header-title">ENROLLMENT SETTINGS</h4>
	      <div class="clearfix"></div><hr>
	      <div class="single-table mb-5">
	        <div class="table-responsive">
	          <table class="table table-bordered text-center">
	            <thead>
								<tr class="bg-info">
									<th style="width:300px">NAME</th>
									<th>VALUE</th>
									<th>REMARKS</th>
									<th style="width:30px"></th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat="setting in datas">
									<td class="text-left uppercase">{{ setting.EnrollmentSetting.name }}</td>
									<td class="text-left uppercase">
										<span ng-hide="editmode">{{ setting.EnrollmentSetting.value }}</span>
										<input type="text" class="form-control input-sm" ng-show="editmode" ng-model="setting.EnrollmentSetting.value" />
									</td>
									<td class="text-left uppercase">
										<span ng-hide="editmode">{{ setting.EnrollmentSetting.remarks }}</span>
										<input type="text" class="form-control input-sm" ng-show="editmode" ng-model="setting.EnrollmentSetting.remarks" />
									</td>
									<td>
										<div class="btn-group btn-group-xs">
											<span>
												<button type="submit" ng-hide="editmode" ng-click="editmode = true" class="btn btn-primary  btn-xs no-border-radius" title="EDIT VALUE"><i class="fa fa-pencil"></i></button>
											</span>
			                <span> 
			                	<button type="submit" ng-show="editmode" ng-click="editmode = false; updateValue(setting.EnrollmentSetting)" title="SAVE VALUE" class="btn btn-success no-border-radius btn-xs"><i class="fa fa-check"></i></button>
			                </span>	
										</div>
									</td>
								</tr>
							</tbody>
	          </table>
	        </div>
	      </div>
	    </div>
	  </div>
	</div>
</div>
<?php endif ?>

<?php echo $this->element('modals/advance-search/advance-search-date') ?>