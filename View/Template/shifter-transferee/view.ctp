<?php if (hasAccess('shifter and transferee management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW STUDENT SHIFTER/TRANSFEREE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
      
          <div class="table-responsive">
            <table class="table table-striped">
              <tr>
                <th class="text-right" style="width:15%"> TYPE : </th>
                <td class="italic">{{ data.ShifterTransferee.type }}</td>
              </tr>
              <tr>
                <th class="text-right"> OLD STUDENT NO. : </th>
                <td class="italic">{{ data.ShifterTransferee.student_no }}</td>
              </tr>
              <tr>
                <th class="text-right"> OLD CURRICULUM : </th>
                <td class="italic">{{ data.Curriculum.code }} {{ data.Curriculum.description }}</td>
              </tr>
              <tr>
                <th class="text-right"> ACADEMIC TERM : </th>
                <td class="italic">{{ data.AcademicTerm.school_year }} {{ data.AcademicTerm.semester }}</td>
              </tr>
              <tr>
                <th class="text-right"> OLD DEPARTMENT(PROGRAM) : </th>
                <td class="italic">{{ data.CollegeProgram.name }}</td>
              </tr>
            </table>
          </div> 
       
        </div>
        <div class="col-md-12">
          <div class="clearfix"></div><hr>
        </div>
        <div class="col-md-12">
          <div class="pull-right">
            <?php if (hasAccess('shifter and transferee management/edit', $currentUser)): ?>
              <a href="#/shifter-transferee/edit/{{ data.ShifterTransferee.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
            <?php endif ?>
            <?php if (hasAccess('shifter and transferee management/edit', $currentUser)): ?>
              <a href="#/student-details/edit/{{ data.ShifterTransferee.student_id }}" class="btn btn-success btn-min"><i class="fa fa-edit"></i> UPDATE STUDENT INFORMATION </a>
            <?php endif ?>
            <?php if (hasAccess('shifter and transferee management/delete', $currentUser)): ?> 
              <button class="btn btn-danger btn-min" ng-click="remove(data.ShifterTransferee)"><i class="fa fa-trash"></i> DELETE </button>
            <?php endif ?>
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
