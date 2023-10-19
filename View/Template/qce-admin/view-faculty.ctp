<?php if (hasAccess('qce admin management/view faculty', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">{{ faculty }}</h4>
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
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <?php if (hasAccess('qce admin management/view faculty', $currentUser)): ?>
                <button type="button" class="btn btn-info btn-min" ng-click="export()"><i class="fa fa-file-excel-o"></i> EXPORT AS .XLSX </button>
              <?php endif ?> 
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="cursor: pointer;">
              <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" data-target ="#tab1" role="tab"><b> REULTS </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab2" role="tab"><b> EVALUATORS </b></a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" data-target ="#tab3" role="tab"><b> TURNOUT </b></a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="tab1">
                <div class="clearfix"></div><hr>
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                      <?php if (hasAccess('qce admin management/print', $currentUser)): ?>
                        <a ng-click="printResults()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                      <?php endif ?>
                    </div>
                  </div>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12">
                  <div class="form-group">
                    <label>OVERALL RATING : {{ average.total }} ({{ paginator.count }} RESULTS)</label>
                  </div>
                </div>
                <div class="clearfix"></div><hr>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr>
                          <th class="text-center" style="width: 50px" rowspan="2">#</th>
                          <th class="text-center" colspan="5">A</th>
                          <th class="text-center" colspan="5">B</th>
                          <th class="text-center" colspan="5">C</th>
                          <th class="text-center" colspan="5">D</th>
                          <th class="text-center" rowspan="2" style="width: 30%">COMMENT</th>
                          <th class="text-center" style="width: 10%" rowspan="2">EVALUATED ON</th>
                        </tr>
                        <tr>
                          <th class="text-center">Q1</th>
                          <th class="text-center">Q2</th>
                          <th class="text-center">Q3</th>
                          <th class="text-center">Q4</th>
                          <th class="text-center">Q5</th>
                          <th class="text-center">Q1</th>
                          <th class="text-center">Q2</th>
                          <th class="text-center">Q3</th>
                          <th class="text-center">Q4</th>
                          <th class="text-center">Q5</th>
                          <th class="text-center">Q1</th>
                          <th class="text-center">Q2</th>
                          <th class="text-center">Q3</th>
                          <th class="text-center">Q4</th>
                          <th class="text-center">Q5</th>
                          <th class="text-center">Q1</th>
                          <th class="text-center">Q2</th>
                          <th class="text-center">Q3</th>
                          <th class="text-center">Q4</th>
                          <th class="text-center">Q5</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="data in evaluations">
                          <th class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</th>
                          <td class="text-center">{{ data.a1 }}</td>
                          <td class="text-center">{{ data.a2 }}</td>
                          <td class="text-center">{{ data.a3 }}</td>
                          <td class="text-center">{{ data.a4 }}</td>
                          <td class="text-center">{{ data.a5 }}</td>
                          <td class="text-center">{{ data.b1 }}</td>
                          <td class="text-center">{{ data.b2 }}</td>
                          <td class="text-center">{{ data.b3 }}</td>
                          <td class="text-center">{{ data.b4 }}</td>
                          <td class="text-center">{{ data.b5 }}</td>
                          <td class="text-center">{{ data.c1 }}</td>
                          <td class="text-center">{{ data.c2 }}</td>
                          <td class="text-center">{{ data.c3 }}</td>
                          <td class="text-center">{{ data.c4 }}</td>
                          <td class="text-center">{{ data.c5 }}</td>
                          <td class="text-center">{{ data.d1 }}</td>
                          <td class="text-center">{{ data.d2 }}</td>
                          <td class="text-center">{{ data.d3 }}</td>
                          <td class="text-center">{{ data.d4 }}</td>
                          <td class="text-center">{{ data.d5 }}</td>
                          <td class="text-left">{{ data.comment }}</td>
                          <td class="text-center">{{ data.created }}</td>
                        </tr>
                        <tr ng-show="evaluations != null && evaluations != ''">
                          <th class="text-center">Avg</th>
                          <td class="text-center"><i>{{ average.a1 }}</i></td>
                          <td class="text-center"><i>{{ average.a2 }}</i></td>
                          <td class="text-center"><i>{{ average.a3 }}</i></td>
                          <td class="text-center"><i>{{ average.a4 }}</i></td>
                          <td class="text-center"><i>{{ average.a5 }}</i></td>
                          <td class="text-center"><i>{{ average.b1 }}</i></td>
                          <td class="text-center"><i>{{ average.b2 }}</i></td>
                          <td class="text-center"><i>{{ average.b3 }}</i></td>
                          <td class="text-center"><i>{{ average.b4 }}</i></td>
                          <td class="text-center"><i>{{ average.b5 }}</i></td>
                          <td class="text-center"><i>{{ average.c1 }}</i></td>
                          <td class="text-center"><i>{{ average.c2 }}</i></td>
                          <td class="text-center"><i>{{ average.c3 }}</i></td>
                          <td class="text-center"><i>{{ average.c4 }}</i></td>
                          <td class="text-center"><i>{{ average.c5 }}</i></td>
                          <td class="text-center"><i>{{ average.d1 }}</i></td>
                          <td class="text-center"><i>{{ average.d2 }}</i></td>
                          <td class="text-center"><i>{{ average.d3 }}</i></td>
                          <td class="text-center"><i>{{ average.d4 }}</i></td>
                          <td class="text-center"><i>{{ average.d5 }}</i></td>
                          <td class="text-left"></td>
                          <td class="text-left"></td>
                        </tr>
                        <tr ng-show="evaluations != null && evaluations != ''">
                          <th class="text-center"></th>
                          <th class="text-center" colspan="5"><i>{{ average.a }}</i></th>
                          <th class="text-center" colspan="5"><i>{{ average.b }}</i></th>
                          <th class="text-center" colspan="5"><i>{{ average.c }}</i></th>
                          <th class="text-center" colspan="5"><i>{{ average.d }}</i></th>
                          <td class="text-left"></td>
                          <td class="text-left"></td>
                        </tr>
                        <tr ng-show="evaluations == null || evaluations == ''">
                          <td colspan="23">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                  <div class="col-md-12">
                    <ul class="pagination justify-content-center">
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="results({ page: 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&laquo;&laquo;</sub></a>
                      </li>
                      <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="results({ page: paginator.page - 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                        <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="results({ page: page.number, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">{{ page.number }}</a>
                      </li>
                      <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="results({ page: paginator.page + 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&raquo;</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="results({ page: paginator.pageCount, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&raquo;&raquo;</sub> </a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <div class="text-center" ng-show="paginator.pageCount > 0">
                      <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade show" id="tab2">
                <div class="clearfix"></div><hr>
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                      <?php if (hasAccess('qce admin management/print', $currentUser)): ?>
                        <a ng-click="printEvaluator()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                      <?php endif ?>
                    </div>
                  </div>
                </div>
                <div class="clearfix"></div><hr>
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                      <div class="col-md-7">
                        <div class="form-group">
                          <select class="form-control" ng-model="search.course_id" ng-change = "filterStudent()" ng-options="opt.id as opt.value for opt in courses" data-validation-engine="validate[required]">
                            <option value="">Select a course to view evaluators. Courses that do not have any evaluators yet might not appear here.</option>
                          </select>
                        </div>
                      </div>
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
                <div class="col-md-12">
                  <div class="form-group">
                    <label>NUMBER OF EVALUATORS : {{ paginator_evaluator.count }}</label>
                  </div>
                </div>
                <div class="clearfix"></div><hr>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w10px" style="width: 50px">#</th>
                          <th style="width: 15%">ID NUMBER</th>
                          <th>NAME</th>
                          <th class="w90px"></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="eval in evaluators">
                          <td class="text-center">{{ (paginator_evaluator.page - 1 ) * paginator_evaluator.limit + $index + 1 }}</td>
                          <td class="text-center">{{ eval.code }}</td>
                          <td class="text-left">{{ eval.full_name }}</td>
                          <td>
                            <div class="btn-group btn-group-xs">
                              <?php if (hasAccess('qce admin management/delete evaluator', $currentUser)): ?>
                              <a href="javascript:void(0)" ng-click="remove(eval)" class="btn btn-danger" title="DELETE"><i class="fa fa-trash"></i></a>
                              <?php endif ?> 
                            </div>
                          </td> 
                        </tr>
                        <tr ng-show="evaluators == null || evaluators == ''">
                          <td colspan="4">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                  <div class="col-md-12">
                    <ul class="pagination justify-content-center">
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&laquo;&laquo;</sub></a>
                      </li>
                      <li class="page-item prevPage {{ !paginator_evaluator.prevPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.page - 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages_evaluator" class="page-item {{ paginator_evaluator.page == page.number ? 'active':''}}" >
                        <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="evaluator({ page: page.number, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">{{ page.number }}</a>
                      </li>
                      <li class="page-item nextPage {{ !paginator_evaluator.nextPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.page + 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&raquo;</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.pageCount, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&raquo;&raquo;</sub> </a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <div class="text-center" ng-show="paginator_evaluator.pageCount > 0">
                      <sup class="text-primary">Page {{ paginator_evaluator.pageCount > 0 ? paginator_evaluator.page : 0 }} out of {{ paginator_evaluator.pageCount }}</sup>
                    </div>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade show" id="tab3">
                <div class="clearfix"></div><hr>
                <div class="col-md-12">
                  <div class="row">
                    <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                      <?php if (hasAccess('qce admin management/print', $currentUser)): ?>
                        <a ng-click="printTurnout()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                      <?php endif ?>
                    </div>
                  </div>
                </div>
                <div class="clearfix"></div><hr>
                <div class="single-table mb-5">
                  <div class="table-responsive">
                    <table class="table table-bordered text-center">
                      <thead>
                        <tr class="bg-info">
                          <th class="w10px" style="width: 50px">#</th>
                          <th>COURSE</th>
                          <th style="width: 15%">TOTAL NO.OF ENROLLEES</th>
                          <th style="width: 15%">NO. OF EVALUATORS</th>
                          <th style="width: 15%">PERCENTAGE TURNOUT</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr ng-repeat="to in turnouts">
                          <td class="text-center">{{ (paginator_evaluator.page - 1 ) * paginator_evaluator.limit + $index + 1 }}</td>
                          <td class="text-left">{{ to.course }}</td>
                          <td class="text-center">{{ to.no_enrollees }}</td>
                          <td class="text-center">{{ to.no_evaluator }}</td>
                          <td class="text-center">{{ to.percent | number : 2 }} %</td>
                        </tr>
                        <tr ng-show="turnouts == null || turnouts == ''">
                          <td colspan="6">No available data</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                  <div class="col-md-12">
                    <ul class="pagination justify-content-center">
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&laquo;&laquo;</sub></a>
                      </li>
                      <li class="page-item prevPage {{ !paginator_evaluator.prevPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.page - 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&laquo;</a>
                      </li>
                      <li ng-repeat="page in pages_evaluator" class="page-item {{ paginator_evaluator.page == page.number ? 'active':''}}" >
                        <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="evaluator({ page: page.number, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">{{ page.number }}</a>
                      </li>
                      <li class="page-item nextPage {{ !paginator_evaluator.nextPage? 'disabled':'' }}">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.page + 1, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })">&raquo;</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="javascript:void(0)" ng-click="evaluator({ page: paginator_evaluator.pageCount, search: searchTxt, academic_term_id: academic_term_id, course_id: course_id })"><sub>&raquo;&raquo;</sub> </a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                    <div class="text-center" ng-show="paginator_evaluator.pageCount > 0">
                      <sup class="text-primary">Page {{ paginator_evaluator.pageCount > 0 ? paginator_evaluator.page : 0 }} out of {{ paginator_evaluator.pageCount }}</sup>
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
</div>
<?php endif ?>