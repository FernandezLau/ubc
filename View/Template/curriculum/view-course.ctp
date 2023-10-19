<?php if (hasAccess('curriculum management/view course', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <div class="header-title">VIEW COURSE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CURICULLUM : </th>
                  <td class="italic">{{ data.CurriculumCourse.curriculum_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> COURSE : </th>
                  <td class="italic">{{ data.CurriculumCourse.course_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL AND TERM : </th>
                  <td class="italic">{{ data.YearLevelTerm.description }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
                <a href="#/curriculum/view/{{ data.Curriculum.id }}" class="btn btn-warning btn-min"><i class="fa fa-arrow-left"></i> BACK TO CURRICULUM </a>
              <?php if (hasAccess('curriculum management/edit', $currentUser)): ?>
                <a href="#/curriculum/edit-course/{{ data.CurriculumCourse.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('curriculum management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data)"><i class="fa fa-trash"></i> DELETE </button>
              <?php endif ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="header-title">REQUISITES, EQUIVALENCIES AND SPECIAL FEES</div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="header-title">PREREQUISITES</div>
          <div class="single-table">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">#</th>
                    <th class="text-center"> COURSE </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.CurriculumCoursePrerequisite">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left">{{ sub.Course.code }} - {{ sub.Course.title }}</td>
                  </tr>
                  <tr ng-if="data.CurriculumCoursePrerequisite == ''">
                    <td class="text-center" colspan="2">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div> 
          </div>  
        </div>
        <div class="col-md-12">
          <div class="header-title">COREQUISITES</div>
          <div class="single-table">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">#</th>
                    <th class="text-center"> COURSE </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.CurriculumCourseCorequisite">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left">{{ sub.Course.code }} - {{ sub.Course.title }}</td>
                  </tr>
                  <tr ng-if="data.CurriculumCourseCorequisite == ''">
                    <td class="text-center" colspan="2">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div> 
          </div>  
        </div>
        <div class="col-md-12">
          <div class="header-title">EQUIVALENCIES</div>
          <div class="single-table">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">#</th>
                    <th class="text-center"> COURSE </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.CurriculumCourseEquivalency">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left">{{ sub.Course.code }} - {{ sub.Course.title }}</td>
                  </tr>
                  <tr ng-if="data.CurriculumCourseEquivalency == ''">
                    <td class="text-center" colspan="2">No data available.</td>
                  </tr>
                </tbody>
              </table>
            </div> 
          </div>  
        </div>
        <div class="col-md-12">
          <div class="header-title">SPECIAL FEES</div>
          <div class="single-table">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th style="width: 15px;">#</th>
                    <th class="text-center"> FEE </th>
                    <th class="text-center" style="width: 15%"> AMOUNT </th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="sub in data.CurriculumCourseFee">
                    <td style="width: 15px;"> {{ $index + 1 }} </td>
                    <td class="text-left">{{ sub.AccountFee.ChartOfAccount.code }} - {{ sub.AccountFee.ChartOfAccount.name }}</td>
                    <td class="text-right">{{ sub.amount | number : 2 }}</td>
                  </tr>
                  <tr ng-if="data.CurriculumCourseFee == ''">
                    <td class="text-center" colspan="3">No data available.</td>
                  </tr>
                  <tr ng-if="data.CurriculumCourseFee != ''">
                    <th class="text-left" colspan="2">TOTAL</th>
                    <td class="text-right">{{ data.CurriculumCourse.total | number : 2 }}</td>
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
<?php endif ?>
<style type="text/css">
  th {
    white-space: nowrap;
  }
  td {
    white-space: nowrap;
  }
</style>
