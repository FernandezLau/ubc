<?php if (hasAccess('degree management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW DEGREE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.Degree.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> NAME : </th>
                  <td class="italic">{{ data.Degree.name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> SHORT NAME : </th>
                  <td class="italic">{{ data.Degree.short_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DEFAULT FEES : </th>
                  <td class="italic">{{ data.TableOfFee.code }} :: {{ data.TableOfFee.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ADD/DROP/CHANGE FEES : </th>
                  <td class="italic">{{ data.TableOfFeeAdd.code }} :: {{ data.TableOfFeeAdd.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> CLOSE ? : </th>
                  <td class="italic">{{ data.Degree.close_view }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.Degree.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('degree management/edit', $currentUser)): ?>
                <a href="#/degree/edit/{{ data.Degree.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('degree management/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.Degree)"><i class="fa fa-trash"></i> DELETE </button>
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
