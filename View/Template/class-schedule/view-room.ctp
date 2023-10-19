<?php if (hasAccess('class schedule/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title"> VIEW CLASS SCHEDULE INFORMATION </div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> EVENT : </th>
                  <td class="italic">{{ data.ClassEvent.class_event }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DAYS : </th>
                  <td class="italic">{{ data.ClassSchedule.day }}</td>
                </tr>
                <tr>
                  <th class="text-right"> START TIME : </th>
                  <td class="italic">{{ data.ClassSchedule.start_time  }}</td>
                </tr>
                <tr>
                  <th class="text-right"> END TIME : </th>
                  <td class="italic">{{ data.ClassSchedule.end_time }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ROOM : </th>
                  <td class="italic">{{ data.Room.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> BUILDING : </th>
                  <td class="italic">{{ data.ClassSchedule.building }}</td>
                </tr>
                <tr>
                  <th class="text-right"> FACULTY : </th>
                  <td class="italic">{{ data.ClassSchedule.faculty }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE : </th>
                  <td class="italic">{{ data.ClassSchedule.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('class schedule/edit', $currentUser)): ?>
                <a href="#/class-schedule/edit-room/{{ college_id }}/{{ building_id }}/{{ room_id }}/{{ data.ClassSchedule.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
              <?php endif ?>
              <?php if (hasAccess('class schedule/delete', $currentUser)): ?>
                <button class="btn btn-danger btn-min" ng-click="remove(data.ClassSchedule)"><i class="fa fa-trash"></i> DELETE </button>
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
