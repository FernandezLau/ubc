<?php if (hasAccess('student admission management/index', $currentUser)): ?>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h4 class="header-title">Upload Student Information</h4>
        <div class="clearfix"></div><hr>
        <h6> Data should be separated by semi-colon. </h6>
      </div>
    </div>
    <div class="card" style="margin-bottom: 20px">
      <div class="card-body">
        <h5 class="header-title">Download Student Information Template</h5>
        <div class="clearfix"></div><hr>
        <h6> Please remove the header and sample content before making an upload. <button type="button" class="btn btn-warning btn-min" ng-click="ExportToExcel('csv')"><i class="fa fa-download"></i> Click here to download the template. </button> </h6>
        <div style="background-color: #337ab7;color: white;padding: 10px">

          <h6><b><i>College:</i></b></h6>
          <h6 ng-repeat="data in colleges"><b>{{ data.id }}</b> - {{ data.value }}</h6>

          <h6><b><i>Legend for monthly income:</i></b></h6>
          <h6><b>1</b> - P 11,000.00 - P 14,000.00</h6>
          <h6><b>2</b> - P 15,000.00 - P 20,000.00</h6>
          <h6><b>3</b> - P 21,000.00 - P 30,000.00</h6>
          <h6><b>4</b> - P 31,000.00 - P 49,000.00</h6>
          <h6><b>5</b> - Exceeding P 50,000.00 </h6>


          <h6><b><i>Student Degree:</i></b></h6>
          <h6 ng-repeat="data in degrees"><b>{{ data.id }}</b> - {{ data.value }}</h6>

          <h6><b><i>Gender:</i></b></h6>
          <h6><b>MALE</b> - MALE</h6>
          <h6><b>FEMALE</b> - FEMALE</h6>
          <br>
          <h6><b>NOTE : </b></h6>
          <h6>File format should be csv. Use spreadsheet application for opening the template. </h6>
          <h6>Date format for date of birth : yyyy-mm-dd</h6>

        </div>
      </div>
    </div>
    <div class="card" style="{{ show ? 'margin-bottom: 20px' : '';}}">
      <div class="card-body">
        <label>Select CSV File</label>
        <input type="file" ng-file-model="files" name="excel" id = "excel"/>
        <br/>
        <!-- <input type="submit" name="import" class="btn btn-info" value="Import" /> -->
        <div class="mt-3">
          <button type="button" ng-click = "upload(files)" class="btn btn-primary btn-min" name="import"><i class="fa fa-upload"></i> Upload </button>
          <button type="button" ng-click = "reset()" class="btn btn-warning btn-min" name="reset"><i class="fa fa-refresh"></i> Reset </button>
          <button type="button" ng-click = "showFiles()" class="btn btn-info btn-min" name="show"><i class="fa fa-eye"></i> Display File List </button>
        </div>
      </div>
    </div>

    <div class="card" ng-show = "show">
      <div class="card-body">
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-8 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <button type="button" class="btn btn-warning btn-min" ng-click="reload()"><i class="fa fa-refresh"></i> RELOAD </button>
            </div>
            <div class="col-md-4 col-xs-12 pull-right">
              <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-search"></i></span>
                <input type="text" class="form-control search" ng-enter="searchy(searchTxt)" placeholder="SEARCH HERE" ng-model="searchTxt">
              </div>
              <sup style="font-color:gray">Press Enter to search</sup> 
            </div>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr class="bg-info">
                  <th class="w10px" style="width: 50px">NO.</th>
                  <th>FILE NAME</th>
                  <th style="width: 150px">ACTION</th>
                </tr>
              </thead>
              <tbody>
                <tr ng-repeat="data in datas">
                  <td class="text-center">{{ (paginator.page - 1 ) * paginator.limit + $index + 1 }}</td>
                  <td class="text-left"><a href="{{ data.src }}">{{ data.file_name }}</a></td>
                  <td>
                    <div class="btn-group btn-group-xs">
                      <?php if (hasAccess('student admission management/check data', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="checkData(data)" class="btn btn-warning" title="CHECK DATA"><i class="fa fa-check-circle"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('student admission management/import data', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="importData(data)" class="btn btn-success" title="IMPORT DATA"><i class="fa fa-upload"></i></a>
                      <?php endif ?> 
                      <?php if (hasAccess('student admission management/delete', $currentUser)): ?>
                        <a href="javascript:void(0)" ng-click="remove(data)" class="btn btn-danger" title="DELETE FILE"><i class="fa fa-trash"></i></a>
                      <?php endif ?> 
                    </div>
                  </td> 
                </tr>
                <tr ng-show="datas == null || datas == ''">
                  <td colspan="3">No available data</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
          <div class="col-md-12">
            <ul class="pagination justify-content-center">
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })"><sub>&laquo;&laquo;</sub></a>
              </li>
              <li class="page-item prevPage {{ !paginator.prevPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page - 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">&laquo;</a>
              </li>
              <li ng-repeat="page in pages" class="page-item {{ paginator.page == page.number ? 'active':''}}" >
                <a class="page-link" href="javascript:void(0)" class="text-center" ng-click="load({ page: page.number, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">{{ page.number }}</a>
              </li>
              <li class="page-item nextPage {{ !paginator.nextPage? 'disabled':'' }}">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.page + 1, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })">&raquo;</a>
              </li>
              <li class="page-item">
                <a class="page-link" href="javascript:void(0)" ng-click="load({ page: paginator.pageCount, search: searchTxt,date : dateToday,startDate : startDate,endDate : endDate, college_id: college_id, degree_id: degree_id })"><sub>&raquo;&raquo;</sub> </a>
              </li>
            </ul>
            <div class="clearfix"></div>
            <div class="text-center" ng-show="paginator.pageCount > 0">
              <sup class="text-primary">Page {{ paginator.pageCount > 0 ? paginator.page : 0 }} out of {{ paginator.pageCount }}</sup>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<table class="table" bordered="1" id = "tbl_exporttable_to_xls" hidden="">
  <tr>
    <th class="text-center">#</th>
    <th class="text-center">STUDENT NO.</th>
    <th class="text-center">FIRST NAME</th>
    <th class="text-center">LAST NAME</th>
    <th class="text-center">MIDDLE NAME</th>
    <th class="text-center">COLLEGE ID</th>
    <th class="text-center">GENDER</th>
    <th class="text-center">DATE OF BIRTH</th>
    <th class="text-center">HOUSE NO.</th>
    <th class="text-center">BARANGAY</th>
    <th class="text-center">TOWN/CITY</th>
    <th class="text-center">ZIPCODE</th>
    <th class="text-center">PROVINCE</th>
    <th class="text-center">INCOME</th>
    <th class="text-center">DEGREE</th>
    <th class="text-center">EMAIL</th>
    <th class="text-center">CONTACT NO.</th>
  </tr>
  <tr>
    <th class="text-center">1</th>
    <th class="text-center">123456</th>
    <th class="text-center">JUAN</th>
    <th class="text-center">DELA CEUZ</th>
    <th class="text-center">DALISAY</th>
    <th class="text-center">1</th>
    <th class="text-center">MALE</th>
    <th class="text-center">1997-02-16</th>
    <th class="text-center">84</th>
    <th class="text-center">TONDO</th>
    <th class="text-center">MANILA</th>
    <th class="text-center">2300</th>
    <th class="text-center">MANILA</th>
    <th class="text-center">1</th>
    <th class="text-center">1</th>
    <th class="text-center">juandelacruz@gmail.com</th>
    <th class="text-center">09151449994</th>
  </tr>
</table>

<style type="text/css">
  .header-title {
    font-size: 1rem;
    font-weight: 0px !important;
    letter-spacing: 0;
    color: #333;
  }
</style>
<?php endif ?>

<?php echo $this->element('modals/advance-search/advance-search-admission') ?>
