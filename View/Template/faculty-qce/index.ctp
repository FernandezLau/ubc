<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">FACULTY EVALUATION</h4>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label> ACADEMIC TERM<i class="required">*</i></label>
              <select class="form-control" ng-model="search.academic_term_id" ng-options="opt.id as opt.value for opt in academic_terms" ng-change = "filterData(search.academic_term_id)" data-validation-engine="validate[required]">
                <option value="">Select an academic term to view subjects to evaluate</option>
              </select>
            </div>
          </div> 
        </div> 
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="single-table mb-5">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th class="w10px" style="width: 50px">#</th>
                      <th> SUBJECT </th>
                      <th style="width: 10%">STATUS</th>
                      <th style="width: 10%">ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="data in datas">
                      <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                      <td class="text-left"><span style="margin-bottom: 10px"><b><i>{{ data.code }}</i>&mdash;{{ data.title }}</b><br></span>{{ data.full_name }}</td>
                      <td class="text-center">
                        <span ng-if="data.status == 0" class="badge badge-warning"> PENDING </span>
                        <span ng-if="data.status == 1" class="badge badge-success"> EVALUATED </span>                        
                      </td>
                      <td>
                        <div class="btn-group btn-group-xs"></div>
                        <a href="javascript:void(0)" ng-click="showInfo(data)" class="btn btn-xs btn-success" title="SHOW INFORMATION"><i class="glyphicon glyphicon-info-sign"></i></a>
                        <a href="#/faculty-qce/evaluate-faculty/{{ data.id }}" ng-show = "data.status == 0" class="btn btn-xs btn-primary" title="EVALUATE"><i class="fa fa-edit"></i></a>
                      </td> 
                    </tr>
                    <tr ng-show="datas == null || datas == ''">
                      <td colspan="4">No available data</td>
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

<div class="modal fade" id="info-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"><b>Notice</b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Evaluation shall be done personally by the students. No student shall be allowed, under any circumstance, to authorize a fellow student to do the evaluation at his/her behalf.<br><br>
        Authorizing a fellow student or allowing himself to be authorized by a fellow student to do the evaluation shall constitute an administrative offense and shall be subjected to appropriate disciplinary action.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">I UNDERSTAND</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="show-info-modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle"><b>Information</b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p> <b>Course</b> : {{ info.code }}&mdash;{{ info.title }}</p>
        <p> <b>Instructor</b> : {{ info.faculty }} </p>
        <p> <b>Status</b> : {{ info.status }} </p><br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Okay</button>
      </div>
    </div>
  </div>
</div>


