<?php if (hasAccess('enrollment schedule management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW ENROLLMENT SCHEDULE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> ACADEMIC TERM : </th>
                  <td class="italic">{{ data.AcademicTerm.semester + ' - ' + data.AcademicTerm.school_year }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ENROLLMENT SCHEDULE : </th>
                  <td class="italic">{{ data.EnrollmentSchedule.enroll_sched_from  + ' - ' + data.EnrollmentSchedule.enroll_sched_to }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ADDING / CHANGING / DROPPING : </th>
                  <td class="italic">{{ data.EnrollmentSchedule.acd_sched_from + ' - ' + data.EnrollmentSchedule.acd_sched_to }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SELF ENROLLMENT SCHEDULE : </th>
                  <td class="italic">{{ data.EnrollmentSchedule.self_sched_from + ' - ' + data.EnrollmentSchedule.self_sched_to }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.EnrollmentSchedule.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('enrollment schedule management/edit', $currentUser)): ?>
                <a href="#/enrollment-schedule/edit/{{ data.EnrollmentSchedule.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('enrollment schedule management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.EnrollmentSchedule)"><i class="fa fa-trash"></i> DELETE </button>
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
