<?php if (hasAccess('course type reference management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW COURSE TYPE REFERENCE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> COURSE TYPE REFERENCE : </th>
                  <td class="italic">{{ data.CourseTypeReference.type }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.CourseTypeReference.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('course type reference management/edit', $currentUser)): ?>
                <a href="#/course-type-reference/edit/{{ data.CourseTypeReference.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('course type reference management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.CourseTypeReference)"><i class="fa fa-trash"></i> DELETE </button>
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
