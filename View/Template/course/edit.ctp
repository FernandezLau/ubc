<?php if (hasAccess('course management/edit', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="header-title">EDIT COURSE</div>
        <div class="clearfix"></div><hr>
        <form id="form">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label> CODE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Course.code" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> TITLE <i class="required">*</i></label>
                <input type="text" class="form-control" ng-model="data.Course.title" data-validation-engine="validate[required]">
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label> DESCRIPTION <i class="required">*</i></label>
                <textarea type="text" class="form-control" ng-model="data.Course.description" data-validation-engine="validate[required]"></textarea>
              </div>
            </div>
            <div class="col-md-12" >
              <div class="form-group">
                <label> ACTIVE ? <i class="required">*</i></label>
                <select class="form-control" ng-model="data.Course.active" data-validation-engine="validate[required]">
                  <option value=""></option>
                  <option value="1">TRUE</option>
                  <option value="0">FALSE</option>
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="clearfix"></div><hr>
              <table class="table table-bordered center">
                <tr>
                  <th></th>
                  <th class="text-center" style="width: 10%"> HOURS </th>
                  <th class="text-center" style="width: 10%"> UNITS </th>
                </tr>
                <tr>
                  <th class="text-left"> CREDIT </th>
                  <td class="text-center">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.credit_hours">
                  </td>
                  <td class="text-right">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.credit_unit">
                  </td>
                </tr>
                <tr>
                  <th class="text-left"> LECTURE </th>
                  <td class="text-center">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.lecture_hours">
                  </td>
                  <td class="text-right">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.lecture_unit">
                  </td>
                </tr>
                <tr>
                  <th class="text-left"> LABORATORY </th>
                  <td class="text-center">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.laboratory_hours">
                  </td>
                  <td class="text-right">
                    <input type="text" class="form-control text-center" numberdecimal ng-model="data.Course.laboratory_unit">
                  </td>
                </tr>
              </table>
            </div>
          </div>  
        </form>
        <div class="clearfix"></div><hr>
        <div class="row">
          <div class="col-md-12">
            <div class="pull-right">
              <button class="btn btn-primary btn-min" id = "save" ng-click="update();"><i class="fa fa-save"></i> UPDATE </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif ?>
<script>
$('#form').validationEngine('attach');
</script>


          

