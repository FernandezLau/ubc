<?php if (hasAccess('table of fees/view', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">VIEW TABLE OF FEE INFORMATION</div>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> CODE : </th>
                  <td class="italic">{{ data.TableOfFee.code }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DESCRIPTION : </th>
                  <td class="italic">{{ data.TableOfFee.description }}</td>
                </tr>
                <tr>
                  <th class="text-right"> YEAR LEVEL : </th>
                  <td class="italic">{{ data.TableOfFee.year_level }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACADEMIC TERM : </th>
                  <td class="italic">{{ data.TableOfFee.academic_term }}</td>
                </tr>
                <tr>
                  <th class="text-right"> KEYWORD : </th>
                  <td class="italic">{{ data.TableOfFee.t_keyword }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DEPARTMENT PROGRAM : </th>
                  <td class="italic">{{ data.TableOfFee.department_program }}</td>
                </tr>
                <tr>
                  <th class="text-right"> REMARKS : </th>
                  <td class="italic">{{ data.TableOfFee.remarks }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ACTIVE ? : </th>
                  <td class="italic">{{ data.TableOfFee.active_view }}</td>
                </tr>
              </table>
            </div> 
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
            <h5 class="table-top-title mb-2"> LIST OF ACCOUNTS </h5>
          </div>
          <div class="col-md-12">
            <div class="single-table">
              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr class="bg-info">
                      <th style="width: 15px;">#</th>
                      <th class="text-center"> ACCOUNT CODE </th>
                      <th class="text-center" style="width: 15%"> AMOUNT </th>
                      <th class="text-center" style="width: 15%"> ACTIVE ? </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr ng-repeat="sub in data.TableOfFeeItem">
                      <td style="width: 15px;"> {{ $index + 1 }} </td>
                      <td class="text-left">{{ sub.code }}</td>
                      <td class="text-right">{{ sub.amount | number : 2 }}</td>
                      <td class="text-center">{{ sub.active_view }}</td>
                    </tr>
                    <tr ng-if="data.TableOfFeeItem == ''">
                      <td class="text-center" colspan="4">No data available.</td>
                    </tr>
                    <tr ng-if="data.TableOfFeeItem != ''">
                      <th class="text-left" colspan="2">TOTAL</th>
                      <td class="text-right">{{ data.TableOfFee.total | number : 2 }}</td>
                      <td></td>
                    </tr>
                  </tbody>
                </table>
              </div> 
            </div>  
          </div>
          <div class="col-md-12">
            <div class="clearfix"></div><hr>
          </div>
          <div class="col-md-12">
            <div class="pull-right">
              <?php if (hasAccess('table of fees/print', $currentUser)): ?> 
                <button class="btn btn-info btn-min" ng-click="print(data.TableOfFee.id)"><i class="fa fa-print"></i> PRINT </button>
              <?php endif ?>
              <?php if (hasAccess('table of fees/edit', $currentUser)): ?>
                <a href="#/table-of-fees/edit/{{ data.TableOfFee.id }}" class="btn btn-primary btn-min"><i class="fa fa-edit"></i> EDIT </a>
               <?php endif ?>
              <?php if (hasAccess('table of fees/delete', $currentUser)): ?> 
                <button class="btn btn-danger btn-min" ng-click="remove(data.TableOfFee)"><i class="fa fa-trash"></i> DELETE </button>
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
