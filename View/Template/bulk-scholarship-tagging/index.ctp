<?php if (hasAccess('bulk scholarship taggging/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">BULK SCHOLARSHIP TAGGING</h4><br>
        <h5> Module for bulk tagging of schlarship. </h5>
        <span style="color:red;">Note : To avoid slow response from the system the recommended number of students per transaction is 30 and below.</span>

      </div>
    </div>
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM <i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label> YEAR LEVEL <i class="required">*</i></label>
              <select class="form-control" data-validation-engine="validate[required]">
               <option value=""></option>
               <option value="FIRST YEAR">FIRST YEAR</option>
               <option value="SECOND YEAR">SECOND YEAR</option></option>
               <option value="THIRD YEAR">THIRD YEAR</option>
               <option value="FOURTH YEAR">FOURTH YEAR</option>
             </select>
            </div>
          </div> 
          <div class="clearfix"></div>
          <div class="col-md-6">
           <div class="form-group">
             <label> OFFICIALLY ENROLLED <i class="required">*</i></label>
             <select class="form-control" data-validation-engine="validate[required]">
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
             <div class="form-group" ng-show = "search.college_id !== undefined && search.college_id !== null && search.college_id !== ''">
               <label> PROGRAM <i class="required">*</i></label>
               <select class="form-control" ng-model="search.program_id" ng-options="opt.id as opt.value for opt in programs" ng-change = "getCourse(search.program_id)" data-validation-engine="validate[required]">
                 <option value=""></option>
               </select>
             </div>
           </div> 

          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-primary btn-min" ng-click="showlist()"><i class="glyphicon glyphicon-th-list"></i> GET STUDENT LIST </button>
            </div>
          </div>
        </div> 
      </div>
    </div>
      <div class="card" ng-show = "show_class_list" style="{{ !show_class_list ? 'margin-bottom: 20px' : '' }}">
        <div class="card-body">
          <h4><b> {{ search.code }} :: {{ search.name | uppercase }} </b></h4>
          <div class="clearfix"></div><hr>
          <div class="single-table">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <tbody>
                  <tr>
                    <th class="text-center" style="width: 50px"></th>
                    <th class="text-center">Student ID</th>
                    <th class="text-center">Student No</th>
                    <th class="text-center">Full Name</th>
                    <th class="text-center">Subjects</th>
                    <th class="text-center">Assessment</th>
                    <th class="text-center">Transaction Date</th>
                    <th class="text-center">Scholar</th>
                    <th class="text-center">Regular</th>
                  </tr>
                  <tr ng-repeat = "class in students">
                    <td class="text-center"><input icheck type="checkbox" ng-model="class.tag" class="iCheck ng-pristine ng-valid"></td>
                    <td class="text-center">{{ class.id }}</td>
                    <td class="text-center">{{ class.student_no }}</td>
                    <td class="text-left">{{ class.full_name }}</td>
                    <td class="text-center">
                      <div class="single-table">
                        <div class="table-responsive">
                           <table class="table table-bordered text-center">
                            <thead>
                             <tr>
                               <th class="text-center" colspan="2" style="width:60%"><small>Subject</small></th>
                               <th class="text-center" style="width:40%"><small>Class</small></th>
                             </tr>
                            </thead>
                             <tbody>
                              <tr ng-repeat = "sub in class.subject">
                                <th class="text-center">{{ sub.Course.code }}</th>
                                <td class="text-left">{{ sub.Course.title }}</td>
                                <td class="text-left"><small>{{ sub.CourseSchedule.class_name }}</small></td>
                              </tr>
                             </tbody>
                           </table>
                            <td class="text-center">{{ class.assess_fee }}</td>
                            <td class="text-center">{{ class.transaction_date }}</td>
                            <td class="text-center">
                              <span class="glyphicon glyphicon-remove" ng-if = "!class.student_id"></span>
                              <span class="glyphicon glyphicon-ok" ng-if = "class.student_id"></span>
                           </td>
                           <td class="text-center">
                             <span class="glyphicon glyphicon-remove" ng-if = "!class.academic_term_id"></span>
                             <span class="glyphicon glyphicon-ok" ng-if = "class.academic_term_id"></span>
                          </td>
                          <tr ng-show=" students != null && students != ''">
                            <th class="text-left" colspan="9">Total number of students : {{ students.length }} </th>
                          </tr>    
                          <tr ng-show=" students == null || students == ''">
                           <td colspan="9">No available data</td>
                          </tr>
                        </div>
                      </div>                    
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> SCHOLARSHIP <i class="required">*</i></label>
              <select class="form-control" ng-model="search.scholarship_subtype_id" ng-options="opt.id as opt.value for opt in scholarship_subs" data-validation-engine="validate[required]">
                <option value=""></option>
              </select>
            </div>
          </div> 
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-primary btn-min" ng-click="save()"><i class="fa fa-check"></i> TAG </button>
              <button type="button" class="btn btn-warning btn-min" ng-click="remove()"><i class="fa fa-times"></i> UNTAG </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>