<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <h4 class="header-title">STUDENT ACCOUNTABILITY CLEARANCE</h4><br>
        <h5><b> NAME : {{ data.Student.full_name | uppercase }} </b></h5>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12" ng-show = "status == 'CLEARED'">
            <h5 class="alert alert-success">Status: {{ status }} as of {{ date }}</h5></td>
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12" ng-show = "status == 'UNCLEARED'">
            <h5 class="alert alert-danger">Status: {{ status }} as of {{ date }}</h5></td>
            <div class="clearfix"></div><hr>
          </div>
        </div>
        <div ng-show = "status == 'UNCLEARED'">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
                <a ng-click="print()" class="btn btn-danger btn-sm btn-min"><i class="fa fa-print"></i> PRINT </a>
                <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
              </div>
            </div>
          </div>
          <div class="clearfix"></div><hr>
          <div class="single-table mb-5">
            <div class="table-responsive">
              <table class="table table-bordered text-center">
                <thead>
                  <tr class="bg-info">
                    <th class="w30x" style="width: 50px">#</th>
                    <th>ACCOUNTABILITY</th>
                    <th>DATE CREATED</th>
                    <th>STATUS</th>
                    <th>HELD BY</th>
                    <th>UNIT</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="data in datas">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-left">{{ data.remarks }}</td>
                    <td class="text-center">{{ data.created }}</td>
                    <td class="text-center">{{ data.status }}</td>
                    <td class="text-left">{{ data.user }}</td> 
                    <td class="text-left">{{ data.role }}</td>
                  </tr>
                  <tr ng-show="datas == null || datas == ''">
                    <td colspan="6">No available data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">DISCLAIMER</h4><br>
        <p><strong>This clearance does not apply to graduating, transfering and students seeking release of honorable dismissal. Accountability STATUS may change depending on available data provided by BU offices and personnel. </p>
      </div>
    </div>
  </div>
</div>
