<?php if (hasAccess('scholarship management/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW SCHOLARSHIP INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> NAME : </th>
                  <td class="italic">{{ data.Scholarship.name }}</td>
                </tr>
                  
                 <tr>
                  <th class="text-right"> PROVIDER : </th>
                  <td class="italic">{{ data.Scholarship.name }}</td>
                </tr>

                 <tr>
                  <th class="text-right"> CATEGORY : </th>
                  <td class="italic">{{ data.Scholarship.name }}</td>
                </tr>
              </table>           
            </div> 
            <div class="col-md-12">
              <div class="clearfix"></div><hr>
              <h5 class="table-top-title mb-2"> SUBTYPES </h5>
            </div>
            <div class="single-table mb-5">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> SUBTYPE CODE </th>
                      <th class="text-center"> SUBTYPE NAME </th>
                      <th class="text-center"> SELECT TRANSACTION TYPE OR BENEFIT </th>
                      <th class="text-center"> DESCRIPTION </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.ScholarshipSub">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-center uppercase">{{ sub.subtype_code }}</td>
                      <td class="text-center uppercase">{{ sub.subtype_name }}</td>
                      <td class="text-center uppercase">{{ sub.benefit }}</td>
                      <td class="text-left uppercase">{{ sub.description }}</td>
                    </tr>
                    <tr ng-if="data.ScholarshipSub == ''">
                      <td class="text-center" colspan="5">No data available.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="clearfix"></div><hr>
            <div class="col-md-12">
              <div class="pull-right">
                <?php if (hasAccess('scholarship/edit', $currentUser)): ?>
                  <a href="#/scholarship/edit/{{ data.Scholarship.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
                 <?php endif ?>
                 <?php if (hasAccess('scholarship/delete', $currentUser)): ?>
                  <button class="btn btn-danger btn-min" ng-click="remove(data.Scholarship)"><i class="fa fa-trash"></i> DELETE </button>
                <?php endif ?>
              </div>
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