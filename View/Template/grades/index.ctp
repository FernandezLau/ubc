<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">GRADES</h4>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              <button type="button" class="btn btn-danger btn-min" ng-click="print()"><i class="fa fa-print"></i> PRINT </button>
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <tbody ng-repeat="tmp in data.SubjectList">
                <tr class="bg-info">
                  <th colspan="4" class="text-left">SY {{ tmp.school_year }} - {{ tmp.semester }}</th>
                </tr>
                <tr class="bg-info">
                  <th class="text-center" style="width: 50px">#</th>
                  <th class="text-center" style="width: 15%">Course Code</th>
                  <th class="text-center">Title</th>
                  <th class="text-center" style="width: 15%">Final Grade</th>
                </tr>
                <tr>
                  <td class="text-center"></td>
                  <td class="text-left">{{ tmp.AcademicTerm.school_year }}</td>
                  <td class="text-center">{{ data.ordinal }}</td>
                  <td class="text-center">{{ data.active }}</td>
                </tr>
                <tr ng-repeat="subs in tmp.Sub">
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ subs.code }}</td>
                  <td class="text-left">{{ subs.title }}</td>
                  <td class="text-center">{{ subs.grade | number : 2 }}</td>
                </tr>
              </tbody>
              <tr ng-show="data.SubjectList == null || data.SubjectList == ''">
                <td colspan="6">
                  <div class="alert alert-success" role="alert">                  
                    Sorry but no grades are available for viewing for your accoount.
                  </div> 
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
