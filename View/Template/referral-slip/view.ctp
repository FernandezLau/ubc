<?php if (hasAccess('referral slip management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">

                <tr>
                  <th class="text-right" style="width:15%"> CONTROL NUMBER : </th>
                  <td class="italic">{{ data.ReferralSlip.code }}</td>
                </tr>

                 <tr>
                  <th class="text-right" style="width:15%"> STUDENT NAME : </th>
                  <td class="italic">{{ data.Student.student_applicant_id }}</td>
                </tr>

                 <tr>
                  <th class="text-right"> COURSE : </th>
                  <td class="italic">{{ data.Course.code }}</td>
                </tr>

                <tr>
                  <th class="text-right"> YEAR : </th>
                  <td class="italic">{{ data.ReferralSlip.year }}</td>
                </tr>

                <tr>
                  <th class="text-right"> REASON : </th>
                  <td class="italic">{{ data.ReferralSlip.reason }}</td>
                </tr>

                <tr>
                  <th class="text-right"> REMARKS : </th>
                  <td class="italic">{{ data.ReferralSlip.remarks }}</td>
                </tr>

              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <table class="table table-bordered center">
            </table>

          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('referral slip management/edit', $currentUser)): ?>
                <a href="#/referral-slip/edit/{{ data.ReferralSlip.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('referral slip management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.ReferralSlip)"><i class="fa fa-trash"></i> DELETE </button>
              <?php endif ?>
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
