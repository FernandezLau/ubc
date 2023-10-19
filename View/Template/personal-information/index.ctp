<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <h4 class="header-title">BASIC INFORMATION
            </h4>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <a href="#/personal-information/edit-basic" class="btn btn-primary btn-min modal-form"><i class="fa fa-pencil"></i> EDIT </a>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> ID NUMBER : </th>
                  <td class="italic">{{ data.Student.student_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> FAMILY NAME : </th>
                  <td class="italic">{{ data.Student.last_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> GIVEN NAME : </th>
                  <td class="italic">{{ data.Student.first_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MIDDLE NAME : </th>
                  <td class="italic">{{ data.Student.middle_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> GENDER : </th>
                  <td class="italic">{{ data.Student.gender }}</td>
                </tr>
                <tr>
                  <th class="text-right"> NATIONALITY : </th>
                  <td class="italic">{{ data.StudentProfile.nationality }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PERSONAL EMAIL : </th>
                  <td class="italic">{{ data.Student.email }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MOBILE NO : </th>
                  <td class="italic">{{ data.StudentProfile.contact_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> DATE OF BIRTH : </th>
                  <td class="italic">{{ data.Student.date_of_birth }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PLACE OF BIRTH : </th>
                  <td class="italic">{{ data.StudentProfile.place_of_birth }}</td>
                </tr>
              </table>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <h4 class="header-title">ADDRESS INFORMATION
            </h4>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <a href="#/personal-information/address-info" class="btn btn-primary btn-min modal-form"><i class="fa fa-pencil"></i> EDIT </a>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> HOUSE NO. : </th>
                  <td class="italic">{{ data.StudentProfile.house_no }}</td>
                </tr>
                <tr>
                  <th class="text-right"> BARANGAY : </th>
                  <td class="italic">{{ data.StudentProfile.barangay }}</td>
                </tr>
                <tr>
                  <th class="text-right"> TOWN/CITY : </th>
                  <td class="italic">{{ data.StudentProfile.town }}</td>
                </tr>
                <tr>
                  <th class="text-right"> PROVINCE : </th>
                  <td class="italic">{{ data.StudentProfile.province }}</td>
                </tr>
                <tr>
                  <th class="text-right"> ZIP CODE : </th>
                  <td class="italic">{{ data.StudentProfile.zip_code }}</td>
                </tr>
              </table>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card" style="margin-bottom: 20px;">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <h4 class="header-title">FATHER'S INFORMATION
            </h4>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <a href="#/personal-information/edit-father-info" class="btn btn-primary btn-min modal-form"><i class="fa fa-pencil"></i> EDIT </a>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> FATHER'S NAME : </th>
                  <td class="italic">{{ data.StudentProfile.fathers_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> OCCUPATION : </th>
                  <td class="italic">{{ data.StudentProfile.fathers_occupation }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MOBILE NO : </th>
                  <td class="italic">{{ data.StudentProfile.f_mobile_no }}</td>
                </tr>
              </table>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <h4 class="header-title">MOTHER'S INFORMATION
            </h4>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12 col-xs-12" style="margin-bottom: 2px;padding-left: 0px">
              <a href="#/personal-information/edit-mother-info" class="btn btn-primary btn-min modal-form"><i class="fa fa-pencil"></i> EDIT </a>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <tr>
                  <th class="text-right" style="width:15%"> MOTHER'S NAME : </th>
                  <td class="italic">{{ data.StudentProfile.mothers_name }}</td>
                </tr>
                <tr>
                  <th class="text-right"> OCCUPATION : </th>
                  <td class="italic">{{ data.StudentProfile.mothers_occupation }}</td>
                </tr>
                <tr>
                  <th class="text-right"> MOBILE NO : </th>
                  <td class="italic">{{ data.StudentProfile.m_mobile_no }}</td>
                </tr>
              </table>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  .warning2 {
    margin-bottom: 15px;
    padding: 4px 12px;
    background-color: #ffffcc;
    border-left: 6px solid #ffeb3b;
  }
</style>

