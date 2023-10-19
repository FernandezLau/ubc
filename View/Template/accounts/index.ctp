<div class="row">
  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-body">
        <h4 class="header-title">STUDENT ACCOUNTS</h4>
        <div class="clearfix"></div><hr>
        <div class="single-table">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr>
                  <th class="text-left" colspan="2">Internet Portal Accounts</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-left" style="width: 20%">Username : </td>
                  <th class="text-left">{{ data.Student.student_no }}</th>
                </tr>
                <tr>
                  <td class="text-left">Password : </td>
                  <th class="text-left">{{ data.Student.student_password }}</th>
                </tr>
                <tr>
                  <td class="text-left" colspan="2" style="color: red">* Applicable only for students with internet fee.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="clearfix"></div><hr>
        <div class="single-table mb-5">
          <div class="table-responsive">
            <table class="table table-bordered text-center">
              <thead>
                <tr>
                  <th class="text-left" colspan="2">University Email Address</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="text-left" colspan="2">1. You will login your university email at <a class="text-primary" href="http://www.gmail.com" target="_blank">www.gmail.com</a> or <a class="text-primary" href="http://mail.google.com" target="_blank">mail.google.com</a>.</th>
                </tr>
                <tr>
                  <th class="text-left" colspan="2">2. If you have enrollment in the univeristy starting 2014-2015 first semester up to 2018 summer email format will be:</th>
                </tr>
                <tr>
                  <td class="text-left" style="width: 20%">Email : </td>
                  <th class="text-left text-warning">firstname.lastname@bicol-u.edu.ph</th>
                </tr>
                <tr>
                  <td class="text-left">Password : </td>
                  <th class="text-left text-warning">BicolUni</th>
                </tr>
                <tr>
                  <th class="text-left text-danger" colspan="2">The above password is only applicable for those account that never been logged in.</th>
                </tr>
                <tr>
                  <th class="text-left" colspan="2">3. If your enrollment in the univeristy is from 2018-2019 first semester up to present email format will be:</th>
                </tr>
                <tr>
                  <td class="text-left" style="width: 20%">Email : </td>
                  <th class="text-left text-warning">firsnamemiddlename.lastname@bicol-u.edu.ph</th>
                </tr>
                <tr>
                  <td class="text-left">Password : </td>
                  <th class="text-left text-warning">{{ data.Student.emailpass }}</th>
                </tr>
                <tr>
                  <th class="text-left text-danger" colspan="2">If the password indicated is not working or does not appear, you can try using the password in your internet portal. If it still not working, please send an email to bu-icto@bicol-u.edu.ph. Thank you.</th>
                </tr>
                <tr>
                  <th class="text-left" colspan="2">4. If you cannot access your email account please visit BU-ICTO.</th>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
