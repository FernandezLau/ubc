<?php

class PrintController extends AppController {

   public $uses = array(

    'Course',

    'Campus',

    'College',

    'CourseSchedule',

    'ClassSchedule',
    
    'Department',

    'CollegeDepartment',

    'CollegeProgram',

    'CollegeBlock',

    'ChartOfAccount',

    'TableOfFee',

    'Curriculum',

    'YearLevelTerm',

    'ProgramMajor',

    'Employee',

    'Payment',

    'StudentApplicant',

    'Student',

    'Degree',

    'AcademicTerm',

    'SubjectList',

    'QuestionnaireEvaluated',

    'Evaluation',

    'Building',

    'Room',

    'StudentAssessment',

    'StudentRegistration',

    'Account',

    'ScholarshipTagging',

    'UserLog',

    'StudentLog',

    'CounselingIntake',

    'CollegeDepartmentProgram',

    'AccountClassification',

    'AccountCategory',

    'AccountSet',

    'AccountFee'

  );

  //gerang's print

    public function curriculum(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->Curriculum->query($this->Curriculum->getAllCurriculum($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Curriculum Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(50,5,'Code',1,0,'C',1);
      $pdf->Cell(150,5,'Description',1,0,'C',1);
      $pdf->Cell(65,5,'Locked ?',1,0,'C',1);
      $pdf->Cell(65,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,50,150,65,65));
      $pdf->SetAligns(array('C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['Curriculum'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          if($tmp['locked']){

            $locked  = 'True';

          }else{

            $locked  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            $tmp['description'],

            $locked,

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function degree_management(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->Degree->query($this->Degree->getAllDegree($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Degree Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(50,5,'Code',1,0,'C',1);
      $pdf->Cell(130,5,'Name',1,0,'C',1);
      $pdf->Cell(100,5,'Short Name',1,0,'C',1);
      $pdf->Cell(50,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,50,130,100,50));
      $pdf->SetAligns(array('C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['Degree'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            $tmp['name'],

            $tmp['short_name'],

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function college_department_program(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->CollegeDepartmentProgram->query($this->CollegeDepartmentProgram->getAllCollegeDepartmentProgram($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'College Department Program Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(110,5,'Department',1,0,'C',1);
      $pdf->Cell(110,5,'Curriculum',1,0,'C',1);
      $pdf->Cell(110,5,'Program',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,110,110,110));
      $pdf->SetAligns(array('C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['CollegeDepartmentProgram'];

          $pdf->RowLegal(array(

            $key + 1,

            $data['CollegeDepartment']['department'],

            $data['Curriculum']['curriculum'],

            $data['CollegeProgram']['program']

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function by_classes_college(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->College->query($this->College->getAllCollege($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'SCHEDULING - VIEW BY CLASSES',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(75,5,'College Code',1,0,'C',1);
      $pdf->Cell(250,5,'College Name',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,75,250));
      $pdf->SetAligns(array('C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['College'];

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['name']),

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function by_faculty(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->Employee->query($this->Employee->getAllEmployee($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'SCHEDULING - VIEW BY FACULTY',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(75,5,'Faculty No.',1,0,'C',1);
      $pdf->Cell(250,5,'Faculty Name',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,75,250));
      $pdf->SetAligns(array('C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['Employee'];

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['full_name']),

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function by_room_college(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->College->query($this->College->getAllCollege($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'SCHEDULING - VIEW BY ROOM',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(75,5,'College Code',1,0,'C',1);
      $pdf->Cell(250,5,'SCHEDULING - VIEW BY ROOM',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,75,250));
      $pdf->SetAligns(array('C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['College'];

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['name']),

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function view_by_students(){

      $conditions = array();

      $header = '';

      $conditions['search'] = '';

      $conditions['view_by_student'] = true;

      // search conditions

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $conditions['search'] = strtolower($search);

      }

      $conditions['date'] = '';

      if (isset($this->request->query['date'])) {

        $search_date = $this->request->query['date'];

        $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      }  

      //advance search

      if (isset($this->request->query['startDate'])) {

        $start = $this->request->query['startDate']; 

        $end = $this->request->query['endDate'];

        $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      }

      $conditions['college_id'] = '';

      if (isset($this->request->query['college_id'])) {

        $college_id = $this->request->query['college_id'];

        $conditions['college_id'] = "AND Student.college_id = $college_id";

        $collegeData = $this->College->findById($college_id);

      }

      $conditions['degree_id'] = '';

      if (isset($this->request->query['degree_id'])) {

        $degree_id = $this->request->query['degree_id'];

        $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

        $degreeData = $this->Degree->findById($degree_id);

      }

      $tmpData = $this->Student->query($this->Student->getAllStudent($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'SCHEDULING - VIEW BY STUDENT',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'I', 10);
      $pdf->Cell(0,5,$header,0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(55,5,'Student No.',1,0,'C',1);
      $pdf->Cell(275,5,"Student's Name",1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,55,275));
      $pdf->SetAligns(array('C','C','L'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['Student'];

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['student_no'],

            $data['Student']['full_name'],

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function account_group(){

      $conditions = array();

      $header = '';

      $conditions['search'] = '';

      // search conditions

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $conditions['search'] = strtolower($search);

      }

      $this->loadModel('AccountGroup');
      
      $tmpData = $this->AccountGroup->query($this->AccountGroup->getAllAccountGroup($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Account Group Management',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'I', 10);
      $pdf->Cell(0,5,$header,0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(75,5,'Code',1,0,'C',1);
      $pdf->Cell(145,5,"Name",1,0,'C',1);
      $pdf->Cell(55,5,"Short Name",1,0,'C',1);
      $pdf->Cell(55,5,"Active ?",1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,75,145,55,55,55));
      $pdf->SetAligns(array('C','C','L','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['AccountGroup'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            $data['AccountGroup']['name'],

            $data['AccountGroup']['short_name'],

            $status

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function account_classification(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->AccountClassification->query($this->AccountClassification->getAllAccountClassification($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Account Classification Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(40,5,'Code',1,0,'C',1);
      $pdf->Cell(135,5,'Name',1,0,'C',1);
      $pdf->Cell(125,5,'Short Name',1,0,'C',1);
      $pdf->Cell(30,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,135,125,30));
      $pdf->SetAligns(array('C','C','L','L','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['AccountClassification'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['name']),

            strtoupper($tmp['short_name']),

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function account_category(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->AccountCategory->query($this->AccountCategory->getAllAccountCategory($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Account Category Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(40,5,'Code',1,0,'C',1);
      $pdf->Cell(135,5,'Name',1,0,'C',1);
      $pdf->Cell(125,5,'Short Name',1,0,'C',1);
      $pdf->Cell(30,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,135,125,30));
      $pdf->SetAligns(array('C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['AccountCategory'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['name']),

            strtoupper($tmp['short_name']),

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function account_set(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->AccountSet->query($this->AccountSet->getAllAccountSet($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Account Set Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(40,5,'Code',1,0,'C',1);
      $pdf->Cell(135,5,'Name',1,0,'C',1);
      $pdf->Cell(125,5,'Short Name',1,0,'C',1);
      $pdf->Cell(30,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,135,125,30));
      $pdf->SetAligns(array('C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['AccountSet'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            strtoupper($tmp['name']),

            strtoupper($tmp['short_name']),

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function account_fee (){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->AccountFee->query($this->AccountFee->getAllAccountFee($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Account Fee Management',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(135,5,'Account Code',1,0,'C',1);
      $pdf->Cell(65,5,'Amount',1,0,'C',1);
      $pdf->Cell(65,5,'Effective Date',1,0,'C',1);
      $pdf->Cell(65,5,'Active?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,135,65,65,65));
      $pdf->SetAligns(array('C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['AccountFee'];

          if($tmp['active']){

            $status  = 'True';

          }else{

            $status  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $data[0]['code'],

            strtoupper($tmp['amount']),

            date('M d, Y', strtotime($tmp['date'])),

            $status,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function table_of_fees(){

      $conditions = array();

      $conditions['search'] = '';

      if(isset($this->request->query['search'])){

        $search = $this->request->query['search'];

        $search = strtolower($search);

        $conditions['search'] = $search;

      }

      $tmpData = $this->TableOfFee->query($this->TableOfFee->getAllTableOfFee($conditions));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
      $pdf->SetFont("Times", 'B', 12);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Times", '', 12);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'Table of Fees',0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C',1);
      $pdf->Cell(40,5,'Code',1,0,'C',1);
      $pdf->Cell(55,5,'Description',1,0,'C',1);
      $pdf->Cell(50,5,'Year Level',1,0,'C',1);
      $pdf->Cell(40,5,'Academic Term',1,0,'C',1);
      $pdf->Cell(55,5,'Remarks',1,0,'C',1);
      $pdf->Cell(60,5,'Department Program',1,0,'C',1);
      $pdf->Cell(30,5,'Active ?',1,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,55,50,40,55,60,30));
      $pdf->SetAligns(array('C','C','L','C','L','L','L','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $tmp = $data['TableOfFee'];

          if($tmp['active']){

            $active  = 'True';

          }else{

            $active  = 'False';

          }

          $pdf->RowLegal(array(

            $key + 1,

            $tmp['code'],

            $tmp['description'],

            $tmp['year_level'],

            $data['AcademicTerm']['academic_term'],

            $tmp['remarks'],

            $data['CollegeDepartmentProgram']['department_program'],

            $active,

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

  //end gerang's print

  public function course(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->Course->query($this->Course->getAllCourse($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Course Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(30,5,'Course Code',1,0,'C',1);
    $pdf->Cell(30,5,'Old Course Code',1,0,'C',1);
    $pdf->Cell(70,5,'Course Title',1,0,'C',1);
    $pdf->Cell(70,5,'Course Description',1,0,'C',1);
    $pdf->Cell(25,5,'Credit Units',1,0,'C',1);
    $pdf->Cell(25,5,'Lecture Units',1,0,'C',1);
    $pdf->Cell(25,5,'Laboratory Units',1,0,'C',1);
    $pdf->Cell(25,5,'Active?',1,0,'C',1);
    $pdf->Cell(30,5,'Created Date',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,30,30,70,70,25,25,25,25,30));
    $pdf->SetAligns(array('C','C','C','L','L','C','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Course'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['code_old'],

          $tmp['title'],

          $tmp['description'],

          fnumber($tmp['credit_unit'],2),

          fnumber($tmp['lecture_unit'],2),

          fnumber($tmp['laboratory_unit'],2),

          $status,

          fdate($tmp['created'],'m/d/Y H:i:s')

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function campus(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->Campus->query($this->Campus->getAllCampus($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Campus Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(40,5,'Campus Code',1,0,'C',1);
    $pdf->Cell(90,5,'Campus Name',1,0,'C',1);
    $pdf->Cell(85,5,'Short Name',1,0,'C',1);
    $pdf->Cell(85,5,'Address',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,40,90,85,85,30));
    $pdf->SetAligns(array('C','C','L','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Campus'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          strtoupper($tmp['name']),

          strtoupper($tmp['short_name']),

          strtoupper($tmp['address']),

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function college(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->College->query($this->College->getAllCollege($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'College Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(30,5,'College Code',1,0,'C',1);
    $pdf->Cell(50,5,'College Name',1,0,'C',1);
    $pdf->Cell(50,5,'Short Name',1,0,'C',1);
    $pdf->Cell(40,5,'Year Founded',1,0,'C',1);
    $pdf->Cell(50,5,'Campus',1,0,'C',1);
    $pdf->Cell(40,5,'Allow Registrar to Enroll',1,0,'C',1);
    $pdf->Cell(40,5,'Allow Self Enroll',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,30,50,50,40,50,40,40,30));
    $pdf->SetAligns(array('C','C','L','L','C','L','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['College'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        if($tmp['registrar']){

          $registrar  = 'True';

        }else{

          $registrar  = 'False';

        }

        if($tmp['self_enroll']){

          $self_enroll  = 'True';

        }else{

          $self_enroll  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          strtoupper($tmp['name']),

          strtoupper($tmp['short_name']),

          $tmp['year_established'],

          strtoupper($tmp['campus_name']),

          $registrar,

          $self_enroll,

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function buildings(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Building.college_id = $college_id";

    }

    $tmpData = $this->Building->query($this->Building->getAllBuilding($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Building Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(100,5,'Building Code',1,0,'C',1);
    $pdf->Cell(230,5,'Building Name',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,100,230));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Building'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          strtoupper($tmp['name'])

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function rooms(){
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Building.college_id = $college_id";

    }

    $conditions['building_id'] = '';

    if(isset($this->request->query['building_id'])){

      $building_id = $this->request->query['building_id'];

      $conditions['building_id'] = "AND Room.building_id = $building_id";

    }

    $tmpData = $this->Room->query($this->Room->getAllRoom($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Room Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(100,5,'Room Code',1,0,'C',1);
    $pdf->Cell(230,5,'Room Name',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,100,230));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Room'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          strtoupper($tmp['name'])

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function rooms_utilization(){
    
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['building_id'] = '';

    $building = '';

    if(isset($this->request->query['building_id'])){

      $building_id = $this->request->query['building_id'];

      $buildingData = $this->Building->findById($building_id);

      $building = $buildingData['Building']['code'].' - '.$buildingData['Building']['name'];
      
      $conditions['building_id'] = "AND Room.building_id = $building_id";

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

    }

    $this->loadModel('ScheduleCourseRoomUtilization');

    $tmpData = $this->ScheduleCourseRoomUtilization->query($this->ScheduleCourseRoomUtilization->getAllUtilization($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Room Utilization',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(65,10,'ROOM',1,0,'C',1);
    $pdf->Cell(280,5,'UTITILIZATION (hrs/day)',1,0,'L',1);
    $pdf->Ln();
    $pdf->Cell(65,5,'',0,0,'C',);
    $pdf->Cell(35,5,'SUNDAY',1,0,'C',1);
    $pdf->Cell(35,5,'MONDAY',1,0,'C',1);
    $pdf->Cell(35,5,'TUESDAY',1,0,'C',1);
    $pdf->Cell(35,5,'WEDNESDAY',1,0,'C',1);
    $pdf->Cell(35,5,'THURSDAY',1,0,'C',1);
    $pdf->Cell(35,5,'FRIDAY',1,0,'C',1);
    $pdf->Cell(35,5,'SATURDAY',1,0,'C',1);
    $pdf->Cell(35,5,'TOTAL',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(65,35,35,35,35,35,35,35,35));
    $pdf->SetAligns(array('L','C','C','C','C','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $tmp = $datas['Room'];

        $subData = explode(",",$datas['ClassSchedule']['subData']);

        $sunday = 0;

        $monday = 0;

        $tuesday = 0;

        $wednesday = 0;

        $thursday = 0;

        $friday = 0;

        $saturday = 0;

        $total = 0;

        if(!empty($subData)){

          foreach ($subData as $k => $v) {

            $time = explode("$",$v);

            $startTime = @$time[0];

            $endTime = @$time[1];

            $day = @$time[2];

            $startHours = floatval(@$time[0]) / 100;

            $endHours = floatval(@$time[1]) / 100;
            
            $difference = $endHours - $startHours;

            if($startTime != '' && $startTime !== ''){

              if ($startTime % 100 == 30 && $endTime % 100 == 0){
                
                $difference -= 0.5;
              
              }else if ($startTime % 100 == 0 && $endTime % 100 == 30){

                $difference += 0.5;

              }

              if($day == 1){

                $sunday += $difference;

              } else if($day == 2){

                $monday += $difference;

              } else if($day == 3){

                $tuesday += $difference;

              } else if($day == 4){

                $wednesday += $difference;

              } else if($day == 5){

                $thursday += $difference;

              } else if($day == 6){

                $friday += $difference;

              } else if($day == 7){

                $saturday += $difference;

              }

            }

          }

          $total = (floatval($sunday) + floatval($monday) + floatval($tuesday) + floatval($wednesday) + floatval($thursday) + floatval($friday)  + floatval($saturday));

        }

        $pdf->RowLegal(array(

          $datas['Room']['code'].' - '.$datas['Room']['name'],

          $sunday,

          $monday,

          $tuesday,

          $wednesday,

          $thursday,

          $friday,

          $saturday,

          $total

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function department(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->Department->query($this->Department->getAllDepartment($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Department Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(40,5,'Department Code',1,0,'C',1);
    $pdf->Cell(135,5,'Department Name',1,0,'C',1);
    $pdf->Cell(125,5,'Short Name',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,40,135,125,30));
    $pdf->SetAligns(array('C','C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Department'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          strtoupper($tmp['name']),

          strtoupper($tmp['short_name']),

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  // Start Registration Reports

    public function permanent_record_individual(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',20,5,20,20);
      $pdf->Rect(325,$pdf->getY()+1,25,25);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');

      $pdf->Ln(10);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'POLANGUI CAMPUS',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,"COLLEGIATE STUDENT'S PERMANENT RECORD",0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(15,5,"Name: ",0,0,'L');
      $pdf->Cell(230,5,"",0,0,'L');
      $pdf->Line(20,$pdf->getY()+5,250,$pdf->getY()+5);
      $pdf->Cell(25,5,"Date of Birth: ",0,0,'L');
      $pdf->Line(275,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Cell(50,5,"",0,0,'L');
      $pdf->Ln(6);
      $pdf->Cell(15,5,"ID No.: ",0,0,'L');
      $pdf->Cell(100,5,"",0,0,'L');
      $pdf->Line(20,$pdf->getY()+4,120,$pdf->getY()+4);
      $pdf->Cell(15,5,"LRN: ",0,0,'L');
      $pdf->Cell(115,5,"",0,0,'L');
      $pdf->Line(130,$pdf->getY()+4,250,$pdf->getY()+4);
      $pdf->Cell(25,5,"Place of Birth: ",0,0,'L');
      $pdf->Line(275,$pdf->getY()+4,350,$pdf->getY()+4);
      $pdf->Cell(50,5,"",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(45,5,"Complete Mailing Address: ",0,0,'L');
      $pdf->Cell(220,5,"",0,0,'L');
      $pdf->Line(50,$pdf->getY()+5,270,$pdf->getY()+5);
      $pdf->Cell(15,5,"Zipcode: ",0,0,'L');
      $pdf->Line(285,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Cell(50,5,"",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(35,5,"Degree/Title Course: ",0,0,'L');
      $pdf->Cell(130,5,"",0,0,'L');
      $pdf->Line(40,$pdf->getY()+5,170,$pdf->getY()+5);
      $pdf->Cell(35,5,"Major/Specialization: ",0,0,'L');
      $pdf->Line(205,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Cell(50,5,"",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(50,5,"Date Graduated/Last Attended: ",0,0,'L');
      $pdf->Cell(115,5,"",0,0,'L');
      $pdf->Line(55,$pdf->getY()+5,170,$pdf->getY()+5);
      $pdf->Cell(35,5,"High School/College: ",0,0,'L');
      $pdf->Line(205,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Cell(50,5,"",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(17,5,"Category: ",0,0,'L');
      $pdf->Cell(130,5,"",0,0,'L');
      $pdf->Line(22,$pdf->getY()+5,150,$pdf->getY()+5);
      $pdf->Cell(42,5,"Date/Semester Admitted: ",0,0,'L');
      $pdf->Line(193,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Cell(50,5,"",0,0,'L');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'Curriculum Year II',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'1st Semester, 2022-2023',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(45,10,'COURSE TITLE & NUMBER',1,0,'C');
      $pdf->Cell(130,10,'DESCRIPTIVE TITLE',1,0,'C');
      $pdf->Cell(60,5,"PERIODIC RATINGS",1,0,'C');
      $pdf->Cell(30,10,"REMOVAL RATING",1,0,'C');
      $pdf->Cell(30,10,"CREDITS EARNED",1,0,'C');
      $pdf->Cell(50,10,"REMARKS",1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(175,5,'',0,0,'C');
      $pdf->Cell(30,5,'MIDTERM','LBR',0,'C');
      $pdf->Cell(30,5,'FINAL','LBR',0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(45,130,30,30,30,30,50));
      $pdf->SetAligns(array('C','C','L','L','L','L','L'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->Ln(1);
      $pdf->Cell(30,5,"To be classified as ",0,0,'L');
      $pdf->Cell(35,5,"",0,0,'L');
      $pdf->Line(35,$pdf->getY()+4,70,$pdf->getY()+4);
      $pdf->Cell(27,5,"No. Credits Earned ",0,0,'L');
      $pdf->Line(97,$pdf->getY()+4,120,$pdf->getY()+4);
      $pdf->Cell(27,5,"",0,0,'L');
      $pdf->Cell(20,5,"Prepared by ",0,0,'L');
      $pdf->Line(143,$pdf->getY()+4,190,$pdf->getY()+4);
      $pdf->Cell(50,5,"",0,0,'L');

      $pdf->Ln(10);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'CERTIFICATE OF ISSUANCE OF TRANSCRIPT ',0,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(25,5,"Degree or Title: ",0,0,'L');
      $pdf->Cell(95,5,"",0,0,'L');
      $pdf->Line(30,$pdf->getY()+4,120,$pdf->getY()+4);
      $pdf->Cell(25,5,"Graduated on: ",0,0,'L');
      $pdf->Line(150,$pdf->getY()+4,350,$pdf->getY()+4);
      $pdf->Cell(50,5,"",0,0,'L');

      $pdf->Ln(5);
      $pdf->Cell(50,5,"BOR Resolution / Referendum No.: ",0,0,'L');
      $pdf->Cell(105,5,"",0,0,'L');
      $pdf->Line(55,$pdf->getY()+4,160,$pdf->getY()+4);
      $pdf->Cell(5,5,",s ",0,0,'L');
      $pdf->Cell(35,5,"",0,0,'L');
      $pdf->Line(165,$pdf->getY()+4,200,$pdf->getY()+4);
      $pdf->Cell(30,5,"Honors Received:",0,0,'L');
      $pdf->Line(230,$pdf->getY()+4,350,$pdf->getY()+4);
      $pdf->Cell(35,5,"",0,0,'L');
      $pdf->Line(210,$pdf->getY()+10,350,$pdf->getY()+10);

      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(30,5,"BU-F-UREG-51",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(330,5,"Effectivity Date: Mar. 9, 2011",0,0,'L');
      $pdf->Cell(40,5,"Revision: 1",0,0,'L');

      $pdf->output();
      exit();
    
    }

    public function individual_evaluation(){


      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      // $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',20,5,20,20);
      // $pdf->Rect(325,$pdf->getY()+1,25,25);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'POLANGUI CAMPUS',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'CURRICULUM FOR BACHELOR OF ELEMENTARY EDUCATION',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,'( COURSE )',0,0,'C');
      $pdf->Ln(7);
      $pdf->Cell(15,5,"{STUDENT NAME}",0,0,'L');
      
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 5);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,10,'COURSE','LTR',0,'C');
      $pdf->Cell(10,10,'CODE','LTR',0,'C');
      $pdf->Cell(93,10,'DESCRIPTION','LTR',0,'C');
      $pdf->Cell(10,10,"LEC",'LTR',0,'C');
      $pdf->Cell(10,10,"LAB",'LTR',0,'C');
      $pdf->Cell(10,10,"TOTAL",'LTR',0,'C');
      $pdf->Cell(10,10,"GRADE",'LTR',0,'C');
      $pdf->Cell(10,10,"REM./",'LTR',0,'C');

      $pdf->Cell(10,10,"",0,0,'C');

      $pdf->Cell(15,10,'COURSE','LTR',0,'C');
      $pdf->Cell(10,10,'CODE','LTR',0,'C');
      $pdf->Cell(93,10,'DESCRIPTION','LTR',0,'C');
      $pdf->Cell(10,10,"LEC",'LTR',0,'C');
      $pdf->Cell(10,10,"LAB",'LTR',0,'C');
      $pdf->Cell(10,10,"TOTAL",'LTR',0,'C');
      $pdf->Cell(10,10,"GRADE",'LTR',0,'C');
      $pdf->Cell(10,10,"REM./",'LTR',0,'C');

      $pdf->Ln(5);
      $pdf->Cell(15,5,'','LR',0,'C');
      $pdf->Cell(10,5,'','LR',0,'C');
      $pdf->Cell(93,5,'','LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"",'LR',0,'C');
      $pdf->Cell(10,5,"RETAKEN",'LR',0,'C');

      $pdf->Cell(10,10,"",0,0,'C');

      $pdf->Cell(15,5,'','LR',0,'C');
      $pdf->Cell(10,5,'','LR',0,'C');
      $pdf->Cell(93,5,'','LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"UNITS",'LR',0,'C');
      $pdf->Cell(10,5,"",'LR',0,'C');
      $pdf->Cell(10,5,"RETAKEN",'LR',0,'C');

      $pdf->Ln(4);
      $pdf->Cell(15,3,'','LR',0,'C');
      $pdf->Cell(10,3,'','LR',0,'C');
      $pdf->Cell(93,3,'','LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"RATING",'LR',0,'C');

      $pdf->Cell(10,10,"",0,0,'C');

      $pdf->Cell(15,3,'','LR',0,'C');
      $pdf->Cell(10,3,'','LR',0,'C');
      $pdf->Cell(93,3,'','LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"",'LR',0,'C');
      $pdf->Cell(10,3,"RATING",'LR',0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,10,93,10,10,10,10,10));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L'));

      $setY = $pdf->getY();
      if(!empty($tmpData)){
        $pdf->Cell(168,5,'First Year - First Semester',1,1,'C');
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }
        $pdf->SetFont("Arial", 'I', 8);
        $pdf->Cell(105,5,'Total Units',0,0,'R');
        $pdf->Cell(30,5,'20',0,0,'R');

      }else{

        $pdf->Cell(168,5,'No data available.',1,0,'C');

      }

      $pdf->Cell(10,10,"",0,0,'C');
      if(!empty($tmpData)){
      $pdf->setXY(183,$setY);
        $pdf->Cell(168,5,'First Year - First Semester',1,1,'C');
        foreach ($tmpData as $key => $data){
          $pdf->Cell(178,10,"",0,0,'C');
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }
        $pdf->Cell(178,10,"",0,0,'C');
        $pdf->SetFont("Arial", 'I', 8);
        $pdf->Cell(105,5,'Total Units',0,0,'R');
        $pdf->Cell(30,5,'20',0,1,'R');

      }else{

        $pdf->Cell(168,5,'No data available.',1,1,'C');

      } 

      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(330,5,"TOTAL NUMBER OF UNITS 187",0,0,'R');

      $pdf->Ln(10);
      $pdf->Cell(30,5,"BU-F-UREG-38",0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(330,5,"Effectivity Date: Mar. 9, 2011",0,0,'L');
      $pdf->Cell(40,5,"Revision: 1",0,0,'L');

      $pdf->output();
      exit();
    
    }
    public function He2(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 6);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->Cell(10,25,'#',1,0,'C');
      $pdf->MultiCell(15,8.35,"5-digit Control Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(25,25,'',0,0,'C');
      $pdf->Cell(18,25,'Student Number',1,0,'C');
      $pdf->MultiCell(15,8.35,"Learner's Reference Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(58,25,'',0,0,'C');
      $pdf->Cell(18,25,'Lastname',1,0,'C');
      $pdf->Cell(18,25,'Firstname',1,0,'C');
      $pdf->Cell(15,25,'Middle Initial',1,0,'C');
      $pdf->MultiCell(15,12.5,"Sex at Birth (M/F)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(124,25,'',0,0,'C');
      $pdf->MultiCell(18,12.5,"Birthdate (mm/dd/yyyy)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(142,25,'',0,0,'C');
      $pdf->MultiCell(13,12.5,"Degree Program",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(155,25,'',0,0,'C');
      $pdf->Cell(15,25,'Year Level',1,0,'C');
      $pdf->Cell(10,25,'Zipcode',1,0,'C');
      $pdf->Cell(45,25,'Email',1,0,'C');
      $pdf->Cell(30,25,'Phone Number',1,0,'C');
      $pdf->MultiCell(18,6.25,"Academic Units Enrolled(credit and non-credit courses)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(273,25,'',0,0,'C');
      $pdf->MultiCell(18,3.57,"Tuition Fees based on enrolled academic units(credit nad non-credit courses)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(291,25,'',0,0,'C');
      $pdf->MultiCell(18,5,"Type of StuFAP availed apart from Free Tuition Fee(if any)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(309,25,'',0,0,'C');
      $pdf->MultiCell(18,8.35,"Amount of StuFAP Availment",1,'C',0);
      $pdf->setY($y);
      $pdf->setY($y);
      $pdf->Cell(327,25,'',0,0,'C');
      $pdf->MultiCell(18,25,"Remarks",1,'C',0);


      // $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,15,18,15,18,18,15,15,18,13,15,10,45,30,18,18,18,18,18));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','L','L','L','L','L','L','L','L','L'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }
      }else{

        $pdf->Cell(345,5,'No data available.',1,0,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function He2a(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 6);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->Cell(10,15,'#',1,0,'C');
      $pdf->MultiCell(15,5,"5-digit Control Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(25,15,'',0,0,'C');
      $pdf->Cell(18,15,'Student Number',1,0,'C');
      $pdf->MultiCell(15,5,"Learner's Reference Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(58,15,'',0,0,'C');
      $pdf->Cell(18,15,'Lastname',1,0,'C');
      $pdf->Cell(23,15,'Firstname',1,0,'C');
      $pdf->Cell(15,15,'Middle Initial',1,0,'C');
      $pdf->MultiCell(13,7.5,"Degree Program",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(127,15,'',0,0,'C');
      $pdf->Cell(15,15,'Year Level',1,0,'C');
      $pdf->Cell(15,15,'Athletic Fee',1,0,'C');
      $pdf->Cell(15,15,'Energy Fee',1,0,'C');
      $pdf->Cell(15,15,'Guidance Fee',1,0,'C');
      $pdf->Cell(15,15,'Internet Fee',1,0,'C');
      $pdf->Cell(15,15,'Library Fee',1,0,'C');
      
      $pdf->setY($y);
      $pdf->Cell(217,15,'',0,0,'C');
      $pdf->MultiCell(17,7.5,"Matriculation Fee",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(234,15,'',0,0,'C');
      $pdf->MultiCell(15,7.5,"Medical and Dental Fee",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(249,15,'',0,0,'C');
      $pdf->MultiCell(17,5,"Physical Development Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(266,15,'',0,0,'C');
      $pdf->Cell(15,15,'SCUAA Fee',1,0,'C');
      $pdf->Cell(15,15,'Tuition Fee',1,0,'C');
      $pdf->MultiCell(17,7.5,"Universitarian Fee",1,'C',0); 
      $pdf->setY($y);
      $pdf->Cell(313,15,'',0,0,'C');
      $pdf->MultiCell(15,5,"TOTAL OSF per student (A)",1,'C',0);  
      $pdf->setY($y);
      $pdf->Cell(328,15,'',0,0,'C');
      $pdf->MultiCell(17,7.5,"TOTAL OSF (A)",1,'C',0);

      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,15,18,15,18,23,15,13,15,15,15,15,15,15,17,15,17,15,15,17,15,17));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','L','L','L','L','L','L','L','L','L','L','L','L'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            ''

          ));

        }
      }else{

        $pdf->Cell(345,5,'No data available.',1,0,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function He2b(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 6);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->Cell(10,10,'#',1,0,'C');
      $pdf->MultiCell(18,5,"5-digit Control Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(28,10,'',0,0,'C');
      $pdf->Cell(20,10,'Student Number',1,0,'C');
      $pdf->MultiCell(25,5,"Learner's Reference Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(73,10,'',0,0,'C');
      $pdf->Cell(18,10,'Lastname',1,0,'C');
      $pdf->Cell(18,10,'Firstname',1,0,'C');
      $pdf->Cell(18,10,'Middle Initial',1,0,'C');
      $pdf->MultiCell(15,5,"Sex at Birth (M/F)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(142,10,'',0,0,'C');
      $pdf->MultiCell(18,5,"Birthdate (mm/dd/yyyy)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(160,10,'',0,0,'C');
      $pdf->Cell(25,10,'Degree Program',1,0,'C');
      $pdf->Cell(15,10,'Year Level',1,0,'C');
      $pdf->Cell(15,10,'Zipcode',1,0,'C');
      $pdf->Cell(45,10,'Email',1,0,'C');
      $pdf->Cell(30,10,'Phone Number',1,0,'C');
      $pdf->MultiCell(18,10,"Admission Fee",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(308,10,'',0,0,'C');
      $pdf->MultiCell(18,10,"Entrance Fee",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(326,10,'',0,0,'C');
      $pdf->MultiCell(19,10,"TOTAL OSF (B)",1,'C',0);

      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,18,20,25,18,18,18,15,18,25,15,15,45,30,18,18,19));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','L','L','L','L','L','L','L'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }
      }else{

        $pdf->Cell(345,5,'No data available.',1,0,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function cor_data_elements(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 6);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->Cell(10,15,'#',1,0,'C');
      $pdf->Cell(15,15,'Student No.',1,0,'C');
      $pdf->MultiCell(15,5,"Learner's Reference Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(40,15,'',0,0,'C');
      $pdf->Cell(18,15,'Lastname',1,0,'C');
      $pdf->Cell(23,15,'Firstname',1,0,'C');
      $pdf->Cell(15,15,'Middle Initial',1,0,'C');
      $pdf->Cell(10,15,'Program',1,0,'C');
      $pdf->MultiCell(8,7.5,"Year Level",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(114,15,'',1,0,'C');
      $pdf->MultiCell(10,7.5,"Subject  Code",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(124,15,'',1,0,'C');
      $pdf->Cell(18,15,'Subject Name',1,0,'C');
      $pdf->MultiCell(10,7.5,"Number of Units",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(152,15,'',1,0,'C');
      $pdf->MultiCell(10,5,"Subject Cost per Unit",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(162,15,'',1,0,'C');
      $pdf->MultiCell(10,3.75,"Tuition Cost per Subject",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(172,15,'',1,0,'C');
      $pdf->MultiCell(10,7.5,"Athletic Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(182,15,'',1,0,'C');
      $pdf->MultiCell(10,7.5,"Energy Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(192,15,'',1,0,'C');
      $pdf->MultiCell(12,7.5,"Guidance Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(204,15,'',1,0,'C');
      $pdf->MultiCell(10,7.5,"Internet Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(214,15,'',1,0,'C');
      $pdf->MultiCell(10,7.5,"Library Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(224,15,'',1,0,'C');
      $pdf->MultiCell(16,7.5,"Matriculation Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(240,15,'',0,0,'C');
      $pdf->MultiCell(10,3.75,"Medical and Dental Fee",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(250,15,'',0,0,'C');
      $pdf->MultiCell(16,5,"Physical Development Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(266,15,'',0,0,'C');
      $pdf->MultiCell(10,7.5,"SCUAA Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(276,15,'',0,0,'C');
      $pdf->MultiCell(10,7.5,"Tuition Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(286,15,'',1,0,'C');
      $pdf->MultiCell(17,7.5,"Universitarian Fee",1,'C',0); 
      $pdf->setY($y);
      $pdf->Cell(303,15,'',0,0,'C');
      $pdf->MultiCell(15,3.75,"Total Tuition and Other School Fees (TOSF 1)",1,'C',0);  
      $pdf->setY($y);
      $pdf->Cell(318,15,'',0,0,'C');
      $pdf->MultiCell(12,3.75,"All Other School Fees (AOSF)",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(330,15,'',0,0,'C');
      $pdf->MultiCell(15,3,"Total Amount of Fees (TOSF 2 = TOSF 1 + AOSF)",1,'C',0);

      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,15,15,18,23,15,10,8,10,18,10,10,10,10,10,12,10,10,16,10,16,10,10,17,15,12,15));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            ''

          ));

        }
      }else{

        $pdf->Cell(345,5,'No data available.',1,0,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function free_He(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 6);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->MultiCell(12,9,"Sequence Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(12,18,'',1,0,'C');
      $pdf->Cell(15,18,'Student No.',1,0,'C');
      $pdf->Cell(18,18,'Lastname',1,0,'C');
      $pdf->Cell(20,18,'Firstname',1,0,'C');
      $pdf->Cell(15,18,'Middle Initial',1,0,'C');
      $pdf->MultiCell(11,9,"Degree Program",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(91,18,'',1,0,'C');
      $pdf->MultiCell(8,9,"Year Level",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(99,18,'',1,0,'C');
      $pdf->MultiCell(8,6,"Sex at Birth",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(107,18,'',1,0,'C');
      $pdf->Cell(25,18,'Email',1,0,'C');
      $pdf->MultiCell(15,9,"Phone Number",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(147,18,'',1,0,'C');
      $pdf->MultiCell(15,6,"Laboratory Units / subject",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(162,18,'',1,0,'C');
      $pdf->MultiCell(12,4.5,"Computer Lab Units/ Subject",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(174,18,'',1,0,'C');
      $pdf->MultiCell(12,2.55,"Academic Units Enrolled (credit and non- credit courses)",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(186,18,'',1,0,'C');
      $pdf->MultiCell(12,2.25,"Academic Units of NSTP Enrolled (credit and non- credit courses)",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(198,18,'',1,0,'C');
      $pdf->MultiCell(17,9,"Universitarian Fee",1,'C',0); 
      $pdf->setY($y); 
      $pdf->Cell(215,18,'',1,0,'C');
      $pdf->MultiCell(10,9,"Tuition Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(225,18,'',1,0,'C');
      $pdf->MultiCell(12,9,"Athletic Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(237,18,'',1,0,'C');
      $pdf->MultiCell(10,9,"Library Fee ",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(247,18,'',1,0,'C');
      $pdf->MultiCell(12,4.5,"Medical and Dental Fee",1,'C',0);
      $pdf->setY($y); 
      $pdf->Cell(259,18,'',0,0,'C');
      $pdf->MultiCell(16,9,"Matriculation Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(275,18,'',0,0,'C');
      $pdf->MultiCell(12,9,"Guidance Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(287,18,'',0,0,'C');
      $pdf->MultiCell(16,6,"Physical Development Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(303,18,'',0,0,'C');
      $pdf->MultiCell(10,9,"Internet Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(313,18,'',1,0,'C');
      $pdf->MultiCell(10,9,"SCUAA Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(323,18,'',1,0,'C');
      $pdf->MultiCell(10,9,"Energy Fee ",1,'C',0);
      $pdf->setY($y);
      $pdf->Cell(333,18,'',0,0,'C');
      $pdf->MultiCell(12,3,"Total Tuition and Other School Fees (TOSF)",1,'C',0);

      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(12,15,18,20,15,11,8,8,25,15,15,12,12,12,17,10,12,10,12,16,12,16,10,10,10,12));
      $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L','L'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){
          
          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',
            
            '',

            ''

          ));

        }
      }else{

        $pdf->Cell(345,5,'No data available.',1,0,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function enrollment_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"REPORT OF ENROLLMENT",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(13,15,'PROG ID',1,0,'C');
      $pdf->Cell(30,15,'PROGRAM',1,0,'C');
      $pdf->Cell(302,5,"Enrollment, Mid Year 2022 Summer",1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'1ST YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'2ND YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'3RD YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'4TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'5TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'6TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'7TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'TOTAL',1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(13,30,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C',));

      if(!empty($tmpData)){
      $pdf->Cell(345,5,'{COLLEGE NAME}',1,1,'L');
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

        $pdf->Cell(43,5,'Sub-totals:',1,0,'R');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Ln(5);
        $pdf->Cell(43,5,'Grand total: ',1,0,'L');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      


      $pdf->output();
      exit();
    
    }

    public function list_enrolled(){


      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF ENROLLED STUDENTS",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C');
      $pdf->Cell(40,5,'Student No.',1,0,'C');
      $pdf->Cell(70,5,"Lastname",1,0,'C');
      $pdf->Cell(70,5,"FIrstname",1,0,'C');
      $pdf->Cell(70,5,"Middlename",1,0,'C');
      $pdf->Cell(40,5,"No. of Units",1,0,'C');
      $pdf->Cell(40,5,"Year Level",1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,70,70,70,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function enrolled_student_report(){


      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF ENROLLED STUDENTS",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',1,0,'C');
      $pdf->Cell(30,5,'Student No.',1,0,'C');
      $pdf->Cell(60,5,"Lastname",1,0,'C');
      $pdf->Cell(60,5,"Firstname",1,0,'C');
      $pdf->Cell(60,5,"Middlename",1,0,'C');
      $pdf->Cell(60,5,"Address",1,0,'C');
      $pdf->Cell(10,5,"Age",1,0,'C');
      $pdf->Cell(20,5,"No. of Units",1,0,'C');
      $pdf->Cell(30,5,"Year Level",1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,30,60,60,60,60,10,20,30));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function summary_enrollment_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"REPORT OF ENROLLMENT",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(43,15,'CAMPUS/COLLEGS/UNITS',1,0,'C');
      $pdf->Cell(302,5,"Enrollment, Mid Year 2022 Summer",1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'1ST YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'2ND YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'3RD YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'4TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'5TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'6TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'7TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'TOTAL',1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(13,30,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C',));

      if(!empty($tmpData)){
      $pdf->Cell(345,5,'{CAMPUS NAME}',1,1,'L');
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

          $pdf->Cell(43,5,'Sub-totals:',1,0,'R');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');


        }

        $pdf->Ln(5);
        $pdf->Cell(43,5,'Grand total: ',1,0,'L');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function summary_registration_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"REPORT OF REGISTRATION",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(43,15,'CAMPUS/COLLEGS/UNITS',1,0,'C');
      $pdf->Cell(302,5,"Enrollment, Mid Year 2022 Summer",1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'1ST YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'2ND YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'3RD YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'4TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'5TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'6TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'7TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'TOTAL',1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(13,30,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C',));

      if(!empty($tmpData)){
      $pdf->Cell(345,5,'{CAMPUS NAME}',1,1,'L');
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

          $pdf->Cell(43,5,'Sub-totals:',1,0,'R');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');


        }

        $pdf->Ln(5);
        $pdf->Cell(43,5,'Grand total: ',1,0,'L');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function report_on_enrollment(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"REPORT ON ENROLMENT BY COLLEGE/CAMPUS",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(43,15,'CAMPUS/COLLEGS/UNITS',1,0,'C');
      $pdf->Cell(302,5,"Enrollment, Mid Year 2022 Summer",1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'1ST YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'2ND YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'3RD YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'4TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'5TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'6TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'7TH YEAR',1,0,'C');
      $pdf->Cell(37.75,5,'TOTAL',1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');
      $pdf->Cell(37.75,5,'(ACTUAL)',1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(13,30,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C',));

      if(!empty($tmpData)){
      $pdf->Cell(345,5,'{CAMPUS NAME}',1,1,'L');
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

          $pdf->Cell(43,5,'Sub-totals:',1,0,'R');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');


        }

        $pdf->Ln(5);
        $pdf->Cell(43,5,'Grand total: ',1,0,'L');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function geographical_dist_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"GEOGRAPHICAL DISTRIBUTION OF ENROLMENT",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(43,15,'CAMPUS/COLLEGS/UNITS',1,0,'C');
      $pdf->Cell(302,5,"Enrollment, Mid Year 2022 Summer",1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(37.75,5,'ALBAY',1,0,'C');
      $pdf->Cell(37.75,5,'CAMARINES SUR',1,0,'C');
      $pdf->Cell(37.75,5,'CAMARINES NORTE',1,0,'C');
      $pdf->Cell(37.75,5,'SORSOGON',1,0,'C');
      $pdf->Cell(37.75,5,'MASBATE',1,0,'C');
      $pdf->Cell(37.75,5,'CATANDUANES',1,0,'C');
      $pdf->Cell(37.75,5,'OTHERS',1,0,'C');
      $pdf->Cell(37.75,5,'TOTAL',1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(43,5,'',0,0,'C');
      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Cell(12.58,5,'M',1,0,'C');
      $pdf->Cell(12.58,5,'F',1,0,'C');
      $pdf->Cell(12.58,5,'T',1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(43,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58,12.58));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C',));

      if(!empty($tmpData)){
      $pdf->Cell(345,5,'{CAMPUS NAME}',1,1,'L');
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            'YEAR',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

          $pdf->Cell(43,5,'TOTAL:',1,0,'R');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');

          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');
          $pdf->Cell(12.58,5,'',1,0,'C');


        }

        $pdf->Ln(5);
        $y = $pdf->getY();
        $pdf->MultiCell(43,5,"Percentage (Formula: Prov. Total/GT=%)  : ",1,'R');
        $pdf->setY($y);
        $pdf->Cell(43,5,'',0,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');

        $pdf->Ln(10);
        $pdf->Cell(43,5,'Rank (1st, 2nd...)  :',1,0,'R');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'',1,0,'C');
        $pdf->Cell(37.75,5,'',1,0,'C');

        $pdf->Ln(5);
        $pdf->Cell(43,5,'GRAND TOTAL:',1,0,'L');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');
        $pdf->Cell(12.58,5,'',1,0,'C');

        $pdf->Ln(5);
        $y = $pdf->getY();
        $pdf->MultiCell(43,5,"Percentage (Formula: Prov. Total/GT=%)  : ",1,'R');
        $pdf->setY($y);
        $pdf->Cell(43,5,'',0,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');
        $pdf->Cell(37.75,10,'',1,0,'C');

        $pdf->Ln(10);
        $pdf->Cell(43,5,'Rank (1st, 2nd...)  :',1,0,'R');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'RANK *',1,0,'C');
        $pdf->Cell(37.75,5,'',1,0,'C');
        $pdf->Cell(37.75,5,'',1,0,'C');


      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function student_directory(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,"Student Directory",0,0,'C');
      
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(10,10,'No.',1,0,'C');
      $pdf->Cell(30,10,'STUDENT NUMBER',1,0,'C');
      $pdf->Cell(70,5,"NAME",1,0,'C');
      $pdf->Cell(10,5,"SEX",1,0,'C');
      $pdf->Cell(15,10,"BIRTHDATE",1,0,'C');
      $pdf->Cell(10,10,"AGE",1,0,'C');
      $pdf->Cell(80,5,"PERMANENT ADDRESS",1,0,'C');
      $y = $pdf->getY();
      $pdf->Cell(18,10,"COURSE",1,0,'C');
      $pdf->MultiCell(10,5,"Year Level",1,'C');
      $pdf->setY($y);
      $pdf->Cell(253,10,'',1,0,'C');
      $pdf->MultiCell(12,3.35,"Father's Full Name",1,'C');
      $pdf->setY($y);
      $pdf->Cell(265,10,'',1,0,'C');
      $pdf->MultiCell(12,3.35,"Father's Contact Info",1,'C');
      $pdf->setY($y);
      $pdf->Cell(277,10,'',1,0,'C');
      $pdf->MultiCell(13,3.35,"Mother's Full Name",1,'C');
      $pdf->setY($y);
      $pdf->Cell(290,10,'',1,0,'C');
      $pdf->MultiCell(13,3.35,"Mother's Contact Info",1,'C');
      $pdf->setY($y); 
      $pdf->Cell(303,10,'',1,0,'C');
      $pdf->MultiCell(14,3.35,"Student's Contact Info",1,'C');
      $pdf->setY($y);
      $pdf->Cell(317,10,'',1,0,'C');
      $pdf->MultiCell(14,3.35,"Student's Email Address",1,'C');
      $pdf->setY($y);
      $pdf->Cell(331,10,'',1,0,'C');
      $pdf->MultiCell(16,5,"Enrollment Date",1,'C');
      $pdf->setY($y);
      $pdf->Ln(5);
      $pdf->Cell(40,5,'',0,0,'C');
      $pdf->Cell(20,5,'LASTNAME','LBR',0,'C');
      $pdf->Cell(30,5,'FIRSTNAME','LBR',0,'C');
      $pdf->Cell(20,5,'MIDDLENAME','LBR',0,'C');
      $pdf->Cell(10,5,'F OR M','LBR',0,'C');
      $pdf->Cell(25,5,'',0,0,'C');
      $pdf->Cell(30,5,'BRGY/STREET','LBR',0,'C');
      $pdf->Cell(25,5,'TOWN/CITY','LBR',0,'C');
      $pdf->Cell(25,5,'PROVINCE','LBR',0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,30,20,30,20,10,15,10,30,25,25,18,10,12,12,13,13,14,14,16));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(347,5,'No data available.',1,1,'C');

      }

      

      $pdf->output();
      exit();
    
    }

    public function admission_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $y = $pdf->getY();
      $pdf->MultiCell(20,3.33,"5-DIGIT CONTROL NUMBER",1,'C');
      $pdf->setY($y);
      $pdf->Cell(20,10,"",0,0,'C');
      $pdf->MultiCell(45,5,"LEARNER'S REFERENCE NUMBER / SUC STUDENT NUMBER",1,'C');
      $pdf->setY($y);
      $pdf->Cell(65,10,"",0,0,'C');
      $pdf->Cell(40,10,"LASTNAME",1,0,'C');
      $pdf->Cell(40,10,"FIRSTNAME",1,0,'C');
      $pdf->Cell(40,10,"MIDDLENAME",1,0,'C');
      $pdf->Cell(10,10,"SEX",1,0,'C');
      $pdf->Cell(45,10,"DEGREE PROGRAM APPLIED FOR",1,0,'C');
      $pdf->Cell(35,10,"ADMISSION FEE",1,0,'C');
      $pdf->Cell(35,10,"ENTRANCE FEE)",1,0,'C');
      $pdf->Cell(35,10,"TOTAL OSF (Segment C)",1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(20,45,40,40,40,10,45,35,35,35));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

     

      $pdf->output();
      exit();
    
    }

    public function list_of_officially_dropped(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF OFFICIALLY DROPPED",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',0,0,'C');
      $pdf->Cell(40,5,'Student No.',0,0,'C');
      $pdf->Cell(70,5,"Lastname",0,0,'C');
      $pdf->Cell(70,5,"FIrstname",0,0,'C');
      $pdf->Cell(70,5,"Middlename",0,0,'C');
      $pdf->Cell(40,5,"Subject",0,0,'C');
      $pdf->Cell(40,5,"Program",0,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,70,70,70,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,10,'No data available.',0,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function list_of_changing_transaction(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF CHANGING TRANSACTION",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',0,0,'C');
      $pdf->Cell(40,5,'Student No.',0,0,'C');
      $pdf->Cell(70,5,"Lastname",0,0,'C');
      $pdf->Cell(70,5,"FIrstname",0,0,'C');
      $pdf->Cell(70,5,"Middlename",0,0,'C');
      $pdf->Cell(40,5,"Subject",0,0,'C');
      $pdf->Cell(40,5,"Program",0,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,70,70,70,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,10,'No data available.',0,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function list_of_adding_transaction(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF ADDING TRANSACTION",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',0,0,'C');
      $pdf->Cell(40,5,'Student No.',0,0,'C');
      $pdf->Cell(70,5,"Lastname",0,0,'C');
      $pdf->Cell(70,5,"FIrstname",0,0,'C');
      $pdf->Cell(70,5,"Middlename",0,0,'C');
      $pdf->Cell(40,5,"Subject",0,0,'C');
      $pdf->Cell(40,5,"Program",0,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,70,70,70,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,10,'No data available.',0,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function weighted_enrolled_units(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"WEIGHTED ENROLLED UNITS",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(75,15,'',0,0,'C');
      $pdf->Cell(45,15,'PROGRAM/COURSE MAJOR',1,0,'C');
      $pdf->Cell(150,5,'Enrolment, Mid Year 2022 Summer',1,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(120,5,'',0,0,'C');
      $pdf->Cell(75,5,"No. of Students",1,0,'C');
      $pdf->Cell(75,5,"Total No. of Units",1,0,'C');
      $pdf->Ln(5);
      $pdf->Cell(120,5,'',0,0,'C');
      $pdf->Cell(25,5,"M",1,0,'C');
      $pdf->Cell(25,5,"F",1,0,'C');
      $pdf->Cell(25,5,"T",1,0,'C');
      $pdf->Cell(25,5,"LEC UNITS",1,0,'C');
      $pdf->Cell(25,5,"LAB UNITS",1,0,'C');
      $pdf->Cell(25,5,"CREDIT UNITS",1,0,'C');

      $pdf->Ln();
      $pdf->Cell(75,5,'',0,0,'C');
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(45,25,25,25,25,25,25));
      $pdf->SetAligns(array('L','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        $pdf->Cell(195,5,'{CAMPUS NAME}',1,1,'L');

        foreach ($tmpData as $key => $data){

          $pdf->Cell(75,5,'',0,0,'C');

          $pdf->RowLegal(array(

            'YEAR',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(195,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function unofficially_enrolled_students(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"LIST OF UNOFFICIALLY ENROLLED STUDENTS",0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'College of Law',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,5,'No.',0,0,'C');
      $pdf->Cell(40,5,'Student No.',0,0,'C');
      $pdf->Cell(70,5,"Lastname",0,0,'C');
      $pdf->Cell(70,5,"FIrstname",0,0,'C');
      $pdf->Cell(70,5,"Middlename",0,0,'C');
      $pdf->Cell(40,5,"No. of Units",0,0,'C');
      $pdf->Cell(40,5,"Year Level",0,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,40,70,70,70,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,10,'No data available.',0,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function scholars_list(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(7);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"{NAME OF SCHOLARSHIP}",0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,'{College name} {College Code}',0,0,'L');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,7,'No.',1,0,'C');
      $pdf->Cell(30,7,'Student No.',1,0,'C');
      $pdf->Cell(55,7,"Lastname",1,0,'C');
      $pdf->Cell(55,7,"FIrstname",1,0,'C');
      $pdf->Cell(55,7,"Middlename",1,0,'C');
      $pdf->Cell(30,7,"Gender",1,0,'C');
      $pdf->Cell(35,7,"Program",1,0,'C');
      $pdf->Cell(30,7,"Year Level",1,0,'C');
      $pdf->Cell(40,7,"Total Assessment",1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(15,30,55,55,55,30,35,30,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function freetuition_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',6);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 6);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(7);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"FREE TUITION SUMMARY REPORT",0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer',0,0,'C');
      $pdf->Ln(3);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'{College name} {College Code}',0,0,'L');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(10,7,'No.',1,0,'C');
      $pdf->Cell(30,7,'Student No.',1,0,'C');
      $pdf->Cell(55,7,"Learner's Reference Number",1,0,'C');
      $pdf->Cell(30,7,"Lastname",1,0,'C');
      $pdf->Cell(30,7,"FIrstname",1,0,'C');
      $pdf->Cell(30,7,"Middlename",1,0,'C');
      $pdf->Cell(20,7,"Gender",1,0,'C');
      $pdf->Cell(20,7,"Program",1,0,'C');
      $pdf->Cell(25,7,"Year Level",1,0,'C');
      $pdf->Cell(40,7,"Total Assessment",1,0,'C');
      $pdf->Cell(25,7,"Subjects",1,0,'C');
      $pdf->Cell(30,7,"Other Fees",1,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,30,55,30,30,30,20,20,25,40,25,30));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function tes_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(0,5,0);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,7,strtoupper($this->Global->Settings('lgu_name')),'TB',0,'C');
      $pdf->Ln(7);
      $pdf->Cell(0,7,"MASTERLIST OF POSSIBLE TERTIARY EDUCATION SUBSIDY (TES) BENEFICIARY",'TB',0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'School Year : Mid Year 2022 Summer','TB',0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(10,10,'No.',1,0,'C');
      $y = $pdf->getY();
      $pdf->MultiCell(15,5,"Student Number",1,'C');
      $pdf->setY($y);
      $pdf->Cell(25,10,'',0,0,'C');
      $pdf->Cell(10,10,'LRN',1,0,'C');

      $pdf->Cell(45,5,'Name',1,0,'C');
      $pdf->Cell(10,5,'Sex',1,0,'C');
      $pdf->Cell(15,10,'Birthdate',1,0,'C');
      $pdf->Cell(10,10,'Age',1,0,'C');
      $pdf->Cell(70,5,'Permanent Address',1,0,'C');
      $pdf->MultiCell(10,5,"Dist. Cong",1,'C');
      $pdf->setY($y);
      $pdf->Cell(195,5,'',0,0,'C');
      $pdf->Cell(16,10,'College/Unit',1,0,'C');
      $pdf->Cell(15,10,'Course',1,0,'C');
      $pdf->MultiCell(10,5,"Year Level",1,'C');
      $pdf->setY($y);
      $pdf->Cell(236,10,'',0,0,'C');
      $pdf->Cell(25,10,"Father's Full Name",1,0,'C');
      $pdf->Cell(25,10,"Mother's Full Name",1,0,'C');
      $pdf->MultiCell(12,5,"Contact Info",1,'C');
      $pdf->setY($y);
      $pdf->Cell(298,10,"",0,0,'C');
      $pdf->MultiCell(12,5,"Email Address",1,'C');
      $pdf->setY($y);
      $pdf->Cell(310,10,"",0,0,'C');
      $pdf->MultiCell(14,2.5,"Year of Last school attended",1,'C');
      $pdf->setY($y);
      $pdf->Cell(324,10,"",0,0,'C');
      $pdf->MultiCell(14,3.35,"General Weighted Average",1,'C');
      $pdf->setY($y);
      $pdf->Cell(338,5,'',0,0,'C');
      $pdf->Cell(17.5,10,'Remarks',1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(35,5,'',0,0,'C');
      $pdf->Cell(15,5,'Lastname',1,0,'C');
      $pdf->Cell(15,5,'Firstname',1,0,'C');
      $pdf->Cell(15,5,'Middlename',1,0,'C');

      $pdf->Cell(10,5,'F or M',1,0,'C');
      
      $pdf->Cell(15,5,'',0,0,'C');
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(20,5,'Brgy/Street',1,0,'C');
      $pdf->Cell(20,5,'Town/City',1,0,'C');
      $pdf->Cell(15,5,'Province',1,0,'C');
      $pdf->Cell(15,5,'Zipcode',1,0,'C');
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(16,5,'',0,0,'C');
      $pdf->Cell(15,5,'',0,0,'C');
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(25,5,'',0,0,'C');
      $pdf->Cell(25,5,'',0,0,'C');
      $pdf->Cell(12,5,'',0,0,'C');
      $pdf->Cell(12,5,'',0,0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,15,10,15,15,15,10,15,10,20,20,15,15,10,16,15,10,25,25,12,12,14,14,17.5));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
      
        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',
            
            '',

            '',

            '',
            
            '',

            '',

            '',

            '',

            ''

          ));

        }

        

      }else{

        $pdf->Cell(0,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function incoming_student_report(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);

      $pdf->SetFont("Arial", 'B', 15);
      $pdf->Cell(0,5,'{Campus name}',0,0,'L');

      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(45,7,'No.',1,0,'C');
      $pdf->Cell(150,7,'Student No.',1,0,'C');
      $pdf->Cell(150,7,"Student Name",1,0,'C');
      

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(45,150,150));
      $pdf->SetAligns(array('C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->Cell(0,5,"{COURSE NAME}",1,1,'C');

          $pdf->RowLegal(array(

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function gwa_ranking(){

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);

      $pdf->SetFont("Arial", 'B', 15);
      $pdf->Cell(0,5,'{Course code} :: {Course name}',0,0,'L');

      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(45,20,'Student No.',1,0,'C');
      $y = $pdf->getY();
      $pdf->Cell(55,20,"Fullname",1,0,'C');
      $pdf->MultiCell(50,6.65,"Field Study 1 - Observation of Teaching Learning in Actual School  Environment",'LTR','C',0);
      $pdf->setY($y);
      $pdf->Cell(150,20,'',1,0,'C');
      $pdf->MultiCell(50,6.65,"Field Study 2 - Observation of Teaching Learning in Actual School  Environment",'LTR','C',0);
      $pdf->setY($y);
      $pdf->Cell(200,20,'',0,0,'C');
      $pdf->Cell(50,20,'Foreign Language',1,0,'C');
      $pdf->Cell(50,20,'Learning Integration',1,0,'C');
      $pdf->Cell(45,20,'GWA',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(45,55,50,50,50,50,45));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function official_enrolled_students($id = null){

      $term = $this->request->query['term_id'];

      $col = $this->request->query['college'];

      $dep = $this->request->query['department'];

      $prog = $this->request->query['program'];

      $sched = $this->request->query['schedule'];

      $data = $this->CourseSchedule->find('first', array(

        'contain' => array(

          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),

          'Employee' => array(

            'conditions' => array(

              'Employee.visible' => true

            ),

          ),

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

        ),

        'conditions' => array(

          'CourseSchedule.visible' => true ,

          'CourseSchedule.id'      => $sched,

        )

      ));

      $data['CourseSchedule']['active_view'] = $data['CourseSchedule']['active'] ? 'Yes' : 'No';

      $data['CourseSchedule']['min_size'] = intval($data['CourseSchedule']['min_size']);

      $data['CourseSchedule']['max_size'] = intval($data['CourseSchedule']['max_size']);

      $data['CourseSchedule']['term'] = $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'];

      $data['CourseSchedule']['cl_name'] = (is_null($data['CourseSchedule']['class_name']) || $data['CourseSchedule']['class_name'] == '') ? 'CL'.$data['CourseSchedule']['id'].'-'.$data['Course']['code'] : $data['CourseSchedule']['class_name'];

      $schedule = $this->ClassSchedule->query("

        SELECT  

          ClassSchedule.*,

          ClassEvent.class_event,

          Building.code as building_code,

          Building.name as building_name,

          Room.code as room_code,

          Room.name,

          Employee.code as employee_code,

          CONCAT(Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name,

          GROUP_CONCAT((CASE WHEN ClassSchedule.day = '1' THEN 'Sunday'  WHEN ClassSchedule.day = '2' THEN 'Monday' WHEN ClassSchedule.day = '3' THEN 'Tuesday' WHEN ClassSchedule.day = '4' THEN 'Wednesday' WHEN ClassSchedule.day = '5' THEN 'Thursday' WHEN ClassSchedule.day = '6' THEN 'Friday' WHEN ClassSchedule.day = '7' THEN 'Saturday' ELSE 'Unknown day' END)) as day,

          (CASE WHEN ClassSchedule.day = '1' THEN 'Sun'  WHEN ClassSchedule.day = '2' THEN 'Mon' WHEN ClassSchedule.day = '3' THEN 'Tue' WHEN ClassSchedule.day = '4' THEN 'Wed' WHEN ClassSchedule.day = '5' THEN 'Thu' WHEN ClassSchedule.day = '6' THEN 'Fri' WHEN ClassSchedule.day = '7' THEN 'Sat' ELSE 'Unknown day' END) as day2,

          CONCAT(ClassEvent.id,' - ',ClassSchedule.start_time,' - ',ClassSchedule.end_time,' - ',Room.id,' - ',Employee.id) as groupings

        FROM

          class_schedules as ClassSchedule LEFT JOIN

          class_events as ClassEvent ON ClassEvent.id = ClassSchedule.class_event_id LEFT JOIN

          rooms as Room ON Room.id = ClassSchedule.room_id LEFT JOIN

          buildings as Building ON Building.id = Room.building_id LEFT JOIN

          employees as Employee ON Employee.id = ClassSchedule.faculty_id

        WHERE 

          ClassEvent.visible = true AND

          ClassSchedule.visible = true AND

          Room.visible = true AND

          Building.visible = true AND

          Employee.visible = true AND

          ClassSchedule.course_schedule_id = $sched

        GROUP BY

          groupings

        ORDER BY

          ClassSchedule.class_event_id ASC,

          ClassSchedule.start_time ASC,

          ClassSchedule.end_time ASC,

          Building.code ASC,

          Room.code ASC,

          Employee.family_name ASC,

          Employee.given_name ASC,

          Employee.middle_name ASC,

          ClassSchedule.day ASC

      ");
      
      if(!empty($schedule)){

        foreach ($schedule as $key => $value) {
          $day=[];
          if($value['ClassSchedule']['sunday_yes']){
            $day[]='Sunday';
          }

          if($value['ClassSchedule']['monday_yes']){
            $day[]='Monday';
          }

          if($value['ClassSchedule']['tuesday_yes']){
            $day[]='Tuesday';
          }

          if($value['ClassSchedule']['wednesday_yes']){
            $day[]='Wednesday';
          }

          if($value['ClassSchedule']['thursday_yes']){
            $day[]='Thursday';
          }

          if($value['ClassSchedule']['friday_yes']){
            $day[]='Friday';
          }

          if($value['ClassSchedule']['saturday_yes']){
            $day[]='Saturday';
          }

          $day = implode(', ', $day);

          $schedule[$key]['ClassSchedule']['day'] = $day;

          $schedule[$key]['ClassSchedule']['class_event'] = $value['ClassEvent']['class_event'];

          $schedule[$key]['ClassSchedule']['building'] = @$value['Building']['building_code'].' - '.@$value['Building']['building_name'];

          $schedule[$key]['ClassSchedule']['room'] = @$value['Room']['room_code'];

          $schedule[$key]['ClassSchedule']['faculty'] = (!is_null($value['Employee']['employee_code']) ? $value['Employee']['employee_code'] : '   (No employee number)').' - '.$value[0]['full_name'];

          $schedule[$key]['ClassSchedule']['faculty_no_id'] = $value[0]['full_name'];

          $timestring1 = $value['ClassSchedule']['start_time'];

          $count1 = strlen($timestring1);

          if($count1 == 3){

            $hour1 = '0'.substr($timestring1,0,1);

            $minute1 = substr($timestring1,1,3);

          }else{

            $hour1 = substr($timestring1,0,2);

            $minute1 = substr($timestring1,2,4);

          }

          $timestring2 = $value['ClassSchedule']['end_time'];

          $count2 = strlen($timestring2);

          if($count2 == 3){

            $hour2 = '0'.substr($timestring2,0,1);

            $minute2 = substr($timestring2,1,3);

          } else {

            $hour2 = substr($timestring2,0,2);

            $minute2 = substr($timestring2,2,4);

          }

          $start = $hour1.':'.$minute1;      

          $end = $hour2.':'.$minute2;

          $d1 = fdate($start,'h:i A');

          $d2 = fdate($end,'h:i A');

          $schedule[$key]['ClassSchedule']['start_time_tmp'] = $d1;

          $schedule[$key]['ClassSchedule']['end_time_tmp'] = $d2;

          $schedule[$key]['ClassSchedule']['schedule'] = @$value[0]['day2'].' '.$d1.' - '.$d2.' '.$value['Room']['name'];

        }

      }

      $data['ClassSchedule'] = !empty($schedule) ? Set::extract('{}.ClassSchedule',$schedule) : array();

      // getting class list

      $academic_term = '';

      $academic_term_scho = '';

      if(isset($this->request->query['term_id'])){

        $academic_term_id = $this->request->query['term_id'];

        $academic_term = "AND SubjectList.academic_term_id = $academic_term_id";

        $academic_term_scho = "AND ScholarshipTagging.academic_term_id = $academic_term_id";

      }

      $list = $this->SubjectList->query("SELECT * FROM (

        SELECT 

          SubjectList.id,

          SubjectList.student_id,

          Student.student_no,

          Student.regular_yes,

          Student.gender,

          CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

          CONCAT('[',CollegeProgram.id,']::',CollegeProgram.code) as program_name

        FROM

          subject_lists as SubjectList LEFT JOIN

          students as Student ON Student.id = SubjectList.student_id LEFT JOIN

          college_programs as CollegeProgram ON CollegeProgram.id = Student.program_id

        WHERE 

          SubjectList.visible = true AND

          Student.visible = true AND

          CollegeProgram.visible = true AND

          SubjectList.course_schedule_id = $sched $academic_term

      ) as ClassList");

      if(!empty($list)){

        foreach ($list as $key => $value) {

          $student_id = $value['ClassList']['student_id'];

          $list[$key]['ClassList']['isofficiallyenrolled'] = false;

          $list[$key]['ClassList']['scholar'] = false;

          $registration = $this->StudentRegistration->query("

            SELECT 

              StudentRegistration.id,

              StudentRegistration.isofficiallyenrolled

            FROM

              student_registrations as StudentRegistration 

            WHERE

              StudentRegistration.visible = true AND

              StudentRegistration.student_id = $student_id

            ORDER BY

              StudentRegistration.id DESC

          ");

          if(!empty($registration)){

            $list[$key]['ClassList']['isofficiallyenrolled'] = $registration[0]['StudentRegistration']['isofficiallyenrolled'] == 0 ? false : true;

          }

          $scholarship = $this->ScholarshipTagging->query("

            SELECT 

              ScholarshipTagging.id

            FROM

              scholarship_taggings as ScholarshipTagging 

            WHERE

              ScholarshipTagging.visible = true AND

              ScholarshipTagging.student_id = $student_id $academic_term_scho

          ");

          if(!empty($scholarship)){

            $list[$key]['ClassList']['scholar'] = true;

          }

        }

      }

      $data['ClassList'] = !empty($list) ? Set::extract('{}.ClassList',$list) : array();

      // debug($data);

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(true);
      // $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial",'',9);
      $pdf->Cell(0,4,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial",'B',9);
      $pdf->Cell(0,4,'Bicol University',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 9);
      $pdf->Cell(0,4,'Legazpi City',0,0,'C');
      $pdf->Ln(8);
      $pdf->SetFont("Arial", 'B', 9);
      $pdf->Cell(0,5,' OFFICIAL LIST OF ENROLLED STUDENTS',0,0,'C');

      $pdf->Ln(8);
      $pdf->Cell(0,5,$data['Course']['code']. " :: ". $data['Course']['title'],0,0,'L');

      $pdf->Ln(10);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,'Subject Code',1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(115,5,$data['Course']['code'],1,0,'L');
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,"Subject Title",1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(128,5,$data['Course']['title'],1,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,'Class Section',1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(115,5,$data['CourseSchedule']['cl_name'],1,0,'L');
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,"Academic Units",1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(45,5,$data['Course']['lecture_unit'],1,0,'L');
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,"Laboratory Units",1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(33,5,$data['Course']['laboratory_unit'],1,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(165,5,'Schedules',1,0,'L');
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,"Facluty-in-charge",1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(45,5,$data['Employee']['full_name'],1,0,'L');
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,"Credit Units",1,0,'R');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(33,5,$data['Course']['credit_unit'],1,0,'L');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(70,5,'Days','LT',0,'L');
      $pdf->Cell(30,5,'Time','T',0,'C');
      $pdf->Cell(65,5,'Room','TR',0,'L');

      $pdf->Cell(95,5,'Faculty:','LTR',0,'L');
      $pdf->Cell(83,5,'','LTR',0,'L');


      $y=$pdf->getY();
      foreach ($data['ClassSchedule'] as $key => $value) {
        $pdf->Ln(5);
        $pdf->SetFont("Arial", '', 8);
        $pdf->Cell(70,5,$value['day'],'L',0,'L');
        $pdf->Cell(30,5,$value['start_time_tmp'].' - '.$value['end_time_tmp'],0,0,'C');
        $pdf->Cell(65,5,$value['room'],'R',0,'L');
        $pdf->Cell(95,5,$value['faculty_name'],'LR',0,'L');
        
      }
      $num = (count($data['ClassSchedule'])*5);
      $pdf->setY($y+5);
      $pdf->Cell(260,5,'','LR',0,'L');
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(83,$num,$data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'],'LR',0,'L');

      $pdf->setY($y+$num);
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(13,5,'No.',1,0,'C');
      $pdf->Cell(40,5,'Student No',1,0,'C');
      $pdf->Cell(95,5,"Full Name",1,0,'C');
      $pdf->Cell(30,5,"Gender",1,0,'C');
      $pdf->Cell(95,5,"Program",1,0,'C');
      $pdf->Cell(30,5,"Officially Enrolled?",1,0,'C');
      $pdf->Cell(40,5,"Remarks",1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(13,40,95,30,95,30,40));
      $pdf->SetAligns(array('C','C','L','L','L','C','L'));

      $total_students = 0;

      if(!empty($data)){

        foreach ($data['ClassList'] as $key => $data){

          $total_students += 1;

          $pdf->RowLegal(array(

            $key+1,

            $data['student_no'],

            $data['full_name'],

            $data['gender'],

            $data['program_name'],

            $data['isofficiallyenrolled'] ? 'YES' : 'NO',

            $data['scholar']?'Scholar':'',

          ));

        }

      }else{

        $pdf->Cell(343,5,'No data available.',1,1,'C');

      }

      $pdf->Cell(35,5,'Total number of students : ',0,0,'L');
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(343,5,fnumber($total_students,0),0,1,'L');

      $pdf->output();
      exit();
    
    }

  // End Registration Reports


  // Accounting

    public function assessment_billings($id=null){

       $data = $this->StudentRegistration->find('first', array(

        'contain' => array(

          'Student' => array(

            'conditions' => array(

              'Student.visible' => true

            ),

            'CollegeProgram',

            'College',

            'Curriculum'

          ),

          'AcademicTerm',


          'YearLevelTerm'

        ),

        'conditions' => array(

          'StudentRegistration.visible' => true,

          'StudentRegistration.student_id'      => $id,

        )

      ));

      $student_id = $data['Student']['id'];

      $acad_id = $data['Student']['academic_term_id'];    
      

      $subjects = $this->SubjectList->find('all', array(

        'contain' => array(

          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true

            ),

            'Course'

          ),

        ),

        'conditions' => array(

          'SubjectList.visible' => true,

          'SubjectList.student_id'  => $student_id,

          'SubjectList.academic_term_id'  => $acad_id,

        )

      ));

      $assess = $this->StudentAssessment->find('all', array(

        'contain' => array(

          'AccountFee' => array(

            'conditions' => array(

              'AccountFee.visible' => true

            ),

            'Account'

          ),

        ),

        'conditions' => array(

          'StudentAssessment.visible' => true,

          'StudentAssessment.student_id'  => $student_id,

          'StudentAssessment.term_id'  => $acad_id,

        )

      ));

      $payments = $this->Payment->find('all', array(

        'contain' => array(

          'PaymentDetail' => array(

            'conditions' => array(

              'PaymentDetail.visible' => true

            ),

          ),

          'PaymentMode'

        ),

        'conditions' => array(

          'Payment.visible' => true,

          'Payment.student_id'  => $student_id,

          'Payment.term_id'  => $acad_id,

        )

      ));

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',20,5,20,20);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');

      $pdf->Ln(7);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,'STATEMENT OF ACCOUNT',0,0,'C');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(0,5,"As of ".date("F d, Y"),0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(15,5,"Reg.#: 20221207328 ",0,0,'L');
      $pdf->Cell(230,5,"",0,0,'L');

      $pdf->Ln(10);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(50,5,'Student No.','TB',0,'C');
      $pdf->Cell(145,5,"Student Name",'TB',0,'C');
      $pdf->Cell(50,5,"Program",'TB',0,'C');
      $pdf->Cell(50,5,"Year Level",'TB',0,'C');
      $pdf->Cell(50,5,"Academic Yr. & Term",'TB',0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(50,5,$data['Student']['student_no'],'TB',0,'C');
      $pdf->Cell(145,5,$data['Student']['full_name'],'TB',0,'C');
      $pdf->Cell(50,5,$data['Student']['CollegeProgram']['name'],'TB',0,'C');
      $pdf->Cell(50,5,$data['YearLevelTerm']['description'],'TB',0,'C');
      $pdf->Cell(50,5,$data['AcademicTerm']['school_year']. " - ".$data['AcademicTerm']['semester'],'TB',0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(145.5,15,'ENROLLED COURSES',0,0,'C');
      $pdf->Cell(200,15,"ASSESSMENT",0,0,'C');

      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 7);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(15,10,'CODE',1,0,'C');
      $pdf->Cell(90,10,'DESCRIPTIVE TITLE',1,0,'C');
      $pdf->Cell(40,5,"UNIT",1,0,'C');
      $pdf->Cell(5,10,"",0,0,'C');

      $pdf->Cell(85,10,'',1,0,'C');
      $pdf->Cell(20,10,'ASSESSED',1,0,'C');
      $pdf->Cell(25,10,'FINANCIAL AID',1,0,'C');
      $pdf->Cell(25,10,'NET ASSESSED',1,0,'C');
      $pdf->Cell(20,10,'PAYMENT',1,0,'C');
      $pdf->Cell(20,10,'BALANCE',1,0,'C');

      $pdf->Ln(5);
      $pdf->Cell(105,5,'',0,0,'C');
      $pdf->Cell(20,5,'LAB','LBR',0,'C');
      $pdf->Cell(20,5,'LEC','LBR',0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $y = $pdf->getY();
      $pdf->SetWidths(array(15,90,20,20));
      $pdf->SetAligns(array('C','L','L','L'));

      if(!empty($subjects)){

        foreach ($subjects as $key => $item){

          $pdf->RowLegalNoBorder(array(

            $item['CourseSchedule']['Course']['code'],

            $item['CourseSchedule']['Course']['title'],

            $item['CourseSchedule']['Course']['laboratory_unit'],

            $item['CourseSchedule']['Course']['lecture_unit']

          ));

        }

      }else{

        $pdf->Cell(145,5,'No data available.','LBR',1,'C');

      }

      $pdf->setY($y);
      $pdf->SetWidths(array(150,85,20,25,25,20,20));
      $pdf->SetAligns(array('L','C','C','C','C','C','C'));
      $pdf->SetFont("Arial", 'UB', 7);
      $pdf->Cell(150,5,'',0,0,'L');
      $pdf->Cell(15,5,'Enrollment',0,1,'L');
      $pdf->SetFont("Arial", '', 7);

      $asse = 0.00;
      $net = 0.00;
      $pay = 0.00;
      if(!empty($assess)){

        foreach ($assess as $key => $item){

          $asse += $item['StudentAssessment']['fee_amount'];
          $net += $item['StudentAssessment']['fee_amount'];
          $pay += $item['StudentAssessment']['fee_amount'];

          $pdf->RowLegalNoBorder(array(
            '',

            $item['AccountFee']['Account']['code']." - ". $item['AccountFee']['Account']['name'],

            $item['StudentAssessment']['fee_amount'],

            '-',

            $item['StudentAssessment']['fee_amount'],

            $item['StudentAssessment']['fee_amount'],

            '-'

          ));

        }
        $pdf->Ln(5);
        $pdf->Cell(215,5,'',0,0,'C');
        $pdf->SetFont("Arial", 'BI', 8);
        $pdf->Cell(20,5,'SUB TOTAL: ',0,0,'C');
        $pdf->Cell(20,5,fnumber($asse,2),'TB',0,'C');
        $pdf->Cell(25,5,'-','TB',0,'C');
        $pdf->Cell(25,5,fnumber($net,2),'TB',0,'C');
        $pdf->Cell(20,5,fnumber($pay,2),'TB',0,'C');
        $pdf->Cell(20,5,'-','TB',0,'C');
        $pdf->Ln(5);
        $pdf->Cell(215,5,'',0,0,'C');
        $pdf->SetFont("Arial", 'BI', 8);
        $pdf->Cell(20,5,'TOTAL: ',0,0,'C');
        $pdf->Cell(20,5,fnumber($asse,2),'TB',0,'C');
        $pdf->Cell(25,5,'-','TB',0,'C');
        $pdf->Cell(25,5,fnumber($net,2),'TB',0,'C');
        $pdf->Cell(20,5,fnumber($pay,2),'TB',0,'C');
        $pdf->Cell(20,5,'-','TB',0,'C');

        $pdf->Ln(10);
        $pdf->Cell(255,5,'',0,0,'C');
        $pdf->SetFont("Arial", 'B', 8);
        $pdf->Cell(20,5,'SCHOLARSHIP: { NAME OF SCHOLARSHIP }',0,0,'C');

      }else{

        $pdf->Cell(195,5,'No data available.','LBR',1,'C');
        
      }

      $pdf->AddPage("L","Legal", 0);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"PAYMENTS INFORMATION",0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(65,5,'OR No.','TB',0,'C');
      $pdf->Cell(55,5,"Date of Payment",'TB',0,'C');
      $pdf->Cell(55,5,"Amount",'TB',0,'C');
      $pdf->Cell(55,5,"Mode",'TB',0,'C');
      $pdf->Cell(55,5,"Check #",'TB',0,'C');
      $pdf->Cell(60,5,"Bank Branch",'TB',0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(65,55,55,55,55,60));
      $pdf->SetAligns(array('C','C','C','C','C','C'));

      $total = 0.00;

      if(!empty($payments)){

        foreach ($payments[0]['PaymentDetail'] as $key => $item){

          $total += $item['actual_payment'];

          $pdf->RowLegalNoBorder(array(

            $item['primary_refno'],

            fdate($item['transaction_date'], 'm/d/Y'),

            $item['actual_payment'],

            $payments[0]['PaymentMode']['payment_mode'],

            $payments[0]['Payment']['check_no'],

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.','TB',1,'C');

      }

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(86.25,5,'Total Assessment : ',0,0,'R');
      $pdf->Cell(86.25,5,fnumber($total,2),0,0,'L');
      $pdf->Cell(86.25,5,"Total Payment : ",0,0,'R');
      $pdf->Cell(86.25,5,fnumber($payments[0]['Payment']['cash_tentered'],2),0,0,'L');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(86.25,5,'Total Scholarship Provider : ',0,0,'R');
      $pdf->Cell(86.25,5,"",0,0,'L');
      $pdf->Line(92,$pdf->getY()+4,120,$pdf->getY()+4);
      $pdf->Cell(86.25,5,"Total Discount : ",0,0,'R');
      $pdf->Cell(86.25,5,"",0,0,'L');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(86.25,5,'Net Assessed : ',0,0,'R');
      $pdf->Cell(86.25,5,fnumber($total,2),0,0,'L'); //change the total for the value of net assessed
      $pdf->Line(92,$pdf->getY()+4,120,$pdf->getY()+4);
      $pdf->Line(92,$pdf->getY()+5,120,$pdf->getY()+5);
      $pdf->Cell(86.25,5,"Total Non-Ledger Account : ",0,0,'R');
      $pdf->Cell(86.25,5,"",0,0,'L');
      $pdf->Line(265,$pdf->getY()+4,290,$pdf->getY()+4);
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(172.5,5,"",0,0,'L');
      $pdf->Cell(86.25,5,'Outstanding Balance : ',0,0,'R');
      $pdf->Cell(86.25,5,fnumber($data['StudentRegistration']['outstanding_balance'],2),0,0,'L');
      $pdf->Line(265,$pdf->getY()+4,290,$pdf->getY()+4);
      $pdf->Line(265,$pdf->getY()+5,290,$pdf->getY()+5);

      $pdf->Line(5,$pdf->getY()+5,350,$pdf->getY()+5);
      $pdf->Line(5,$pdf->getY()+6,350,$pdf->getY()+6);

      $pdf->Ln(10);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(50,5,'',0,0,'C');
      $pdf->Cell(120,5,"Prepared By : ",0,0,'L');
      $pdf->Line(70,$pdf->getY()+20,120,$pdf->getY()+20);
      $pdf->Cell(30,5,"",0,0,'L');
      $pdf->Cell(25,5,"Certified True and Correct : ",0,0,'L');
      $pdf->Line(240,$pdf->getY()+20,300,$pdf->getY()+20);
      $pdf->Ln(10);
      $pdf->Cell(75,5,'',0,0,'C');
      $pdf->Cell(95,5,$full_name,0,0,'L');
      $pdf->Cell(90,5,'',0,0,'C');
      $pdf->Cell(50,5,"",0,0,'L');

      $pdf->Ln(25);
      $date = date("F j, Y");
      $time = date("h:i A");
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(30,5,$date . " ". $time,0,0,'L');

      $pdf->output();
      exit();
    
    }

  // End Accounting


  // Cashiering

    public function html_receipt($id = null){

      $tmpData = $this->Student->find('first', array(

        'conditions' => array(

            'Student.id' => $id,

            'Student.visible' => true

        ),

        'contain' => array(

          'Payment' => array(

              'conditions' => array(

                  'Payment.visible' => true,

                  'Payment.active' => true

              ),

              'PaymentDetail' => array(

                'conditions' => array(

                  'PaymentDetail.visible' => true

                ),

                'Account' => array(

                  'conditions' => array(

                    'Account.visible' => true

                  ),

                  'AccountFee' => array(

                    'conditions' =>array(

                      'AccountFee.visible' => true

                    )

                  )

                )

              )
          ),

        )

      ));

      // debug($tmpData);

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(25,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("P", "legal", 0);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(0,5,$tmpData['Payment'][0]['primary_refno'],0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(110,5,$tmpData['Payment'][0]['transaction_date'],0,0,'R');
      $pdf->Ln(5);
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(100,5,'Bicol University',0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(100,5,$tmpData['Student']['last_name']. ', '.$tmpData['Student']['first_name']. ' '.$tmpData['Student']['middle_name'] .' ( '.$tmpData['Student']['student_no'].' )',0,0,'L');
      
      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(40,40,30));
      $pdf->SetAligns(array('C','C','C'));

      $total = 0.0;

      if(!empty($tmpData['Payment'][0]['PaymentDetail'])){

        foreach ($tmpData['Payment'][0]['PaymentDetail'] as $key => $data){

          $total+=$data['Account']['AccountFee'][0]['amount'];

          $pdf->Ln(-5);

          $pdf->RowLegalNoBorder(array(

            strtoupper($data['Account']['name']),

            strtoupper($data['Account']['code']),

            $data['Account']['AccountFee'][0]['amount']

          ));

        }

      }else{

        $pdf->Cell(110,5,'No data available.',0,1,'C');

      }
      $pdf->Ln(5);
      $pdf->Cell(100,5,fnumber($total,2),0,0,'R');
      $pdf->Ln(5);
      $text = $total > 0 ? strtoupper(convert_decimal($total)) : 'ZERO PESOS ONLY';

      $pdf->Cell(95,5,$pdf->Write(5,$text),0,0, 'L');

      $pdf->Ln(25);
      $pdf->Cell(110,5,$full_name,0,0,'C');

      $pdf->output();
      exit();
    
    }

    public function print_payment($id = null){

      $tmpData = $this->Student->find('first', array(

        'conditions' => array(

            'Student.id' => $id,

            'Student.visible' => true

        ),

        'contain' => array(

          'Payment' => array(

              'conditions' => array(

                  'Payment.visible' => true,

                  'Payment.active' => true

              ),

              'PaymentDetail' => array(

                'conditions' => array(

                  'PaymentDetail.visible' => true

                ),

                'Account' => array(

                  'conditions' => array(

                    'Account.visible' => true

                  ),

                  'AccountFee' => array(

                    'conditions' =>array(

                      'AccountFee.visible' => true

                    )

                  )

                )

              )
          ),

        )

      ));

      // debug($tmpData);

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("P",array(110,190), 0);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(0,5,$tmpData['Payment'][0]['primary_refno'],0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(100,5,$tmpData['Payment'][0]['transaction_date'],0,0,'R');
      $pdf->Ln(5);
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(90,5,'Bicol University',0,0,'L');
      $pdf->Ln(5);
      $pdf->Cell(10,5,'',0,0,'C');
      $pdf->Cell(90,5,$tmpData['Student']['last_name']. ', '.$tmpData['Student']['first_name']. ' '.$tmpData['Student']['middle_name'] .' ( '.$tmpData['Student']['student_no'].' )',0,0,'L');
      
      $pdf->Ln(15);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(40,35,35));
      $pdf->SetAligns(array('C','C','C'));

      $total = 0.0;

      if(!empty($tmpData['Payment'][0]['PaymentDetail'])){

        foreach ($tmpData['Payment'][0]['PaymentDetail'] as $key => $data){

          $total+=$data['Account']['AccountFee'][0]['amount'];

          $pdf->Ln(-5);

          $pdf->RowLegalNoBorder(array(

            strtoupper($data['Account']['name']),

            strtoupper($data['Account']['code']),

            $data['Account']['AccountFee'][0]['amount']

          ));

        }

      }else{

        $pdf->Cell(100,5,'No data available.',0,1,'C');

      }
      $pdf->Ln(5);
      $pdf->Cell(100,5,fnumber($total,2),0,0,'R');
      $pdf->Ln(5);
      $text = $total > 0 ? strtoupper(convert_decimal($total)) : 'ZERO PESOS ONLY';

      $pdf->Cell(95,5,$pdf->Write(5,$text),0,0, 'L');

      $pdf->Ln(25);
      $pdf->Cell(100,5,$full_name,0,0,'C');

      $pdf->output();
      exit();
    
    }

    public function show_cash_count(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,5,5);
      $pdf->SetFooter(false);
      $pdf->footerSystem = false;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "Legal", 0);
      $pdf->SetFont("Arial", '',8);
      $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      $pdf->Ln(4);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      $pdf->Ln(4);
      $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      $pdf->Ln(7);
      $pdf->SetFont("Arial", 'B', 10);
      $pdf->Cell(0,5,"DAILY COLLECTION REPORT",0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'College of Law(BUCL) ',0,0,'C');

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(10,7,'No.','TB',0,'C');
      $pdf->Cell(40,7,'Date','TB',0,'C');
      $pdf->Cell(65,7,"OR Number",'TB',0,'C');
      $pdf->Cell(100,7,"Payor",'TB',0,'C');
      $pdf->Cell(50,7,"Particulars",'TB',0,'C');
      $pdf->Cell(40,7,"Total per OR",'TB',0,'C');
      $pdf->Cell(40,7,"Remarks",'TB',0,'C');

      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(10,40,65,100,50,40,40));
      $pdf->SetAligns(array('C','C','C','C','C','C','C'));

      if(!empty($tmpData)){
        foreach ($tmpData as $key => $data){

          $pdf->RowLegalNoBorder(array(

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.','TB',1,'C');

      }

      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(0,5,'TOTAL COLLECTIONS :',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(173,5,'',0,0,'L');
      $pdf->Cell(172,5,'Collecting Officer: ',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(173,5,'',0,0,'L');
      $pdf->Cell(172,5,'',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(173,5,'',0,0,'L');
      $pdf->Cell(172,5,'Cashier: ',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(173,5,'',0,0,'L');
      $pdf->Cell(172,5,'',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,'Date Printed : '. date("m/d/Y H:i:s") .' [ '. $full_name.' ] ',0,0,'L');

      $pdf->output();
      exit();
    
    }


  // End Cashiering

  // Faculty

    public function print_by_college(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      // $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
      // $pdf->SetFont("Times", 'B', 12);
      // $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
      // $pdf->Ln(5);
      // $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
      // $pdf->Ln(5);
      // $pdf->SetFont("Times", '', 12);
      // $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
      // $pdf->Ln(5);
      // $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
      // $pdf->Ln(5);
      // $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
      // $pdf->Ln(10);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,' School Year : Mid Year 2022, Summer ',0,0,'L');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(40,5,'Proffesor',1,0,'C');
      $pdf->Cell(77,5,'Course Title',1,0,'C');
      $pdf->Cell(76,5,'Descriptive Title',1,0,'C');
      $pdf->Cell(76,5,'Course',1,0,'C');
      $pdf->Cell(76,5,'College',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(40,77,76,76,76));
      $pdf->SetAligns(array('C','C','C','C','C',));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function print_all_facultyload(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
       $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'School Year : Mid Year 2022, Summer ',0,0,'L');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(35,5,'Proffesor',1,0,'C');
      $pdf->Cell(40,5,'Course Title',1,0,'C');
      $pdf->Cell(40,5,'Descriptive Title',1,0,'C');
      $pdf->Cell(15,5,'Lec Hrs',1,0,'C');
      $pdf->Cell(15,5,'Lab Hrs',1,0,'C');
      $pdf->Cell(20,5,'Credit Units',1,0,'C');
      $pdf->Cell(35,5,'Course',1,0,'C');
      $pdf->Cell(30,5,'Class Name',1,0,'C');
      $pdf->Cell(20,5,'# of Students',1,0,'C');
      $pdf->Cell(15,5,'Time',1,0,'C');
      $pdf->Cell(15,5,'Day',1,0,'C');
      $pdf->Cell(15,5,'Room',1,0,'C');
      $pdf->Cell(30,5,'College',1,0,'C');
      $pdf->Cell(20,5,'Date Posted',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(35,40,40,15,15,20,35,30,20,15,15,15,30,20));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function print_facultyloading(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
       $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'School Year : Mid Year 2022, Summer ',0,0,'L');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(31,5,'Name',1,0,'C');
      $pdf->Cell(30,5,'Academic Rank',1,0,'C');
      $pdf->Cell(20,5,'Home College',1,0,'C');
      $pdf->Cell(8,5,'CAL',1,0,'C');
      $pdf->Cell(6,5,'CE',1,0,'C');
      $pdf->Cell(6,5,'CN',1,0,'C');
      $pdf->Cell(6,5,'CS',1,0,'C');
      $pdf->Cell(6,5,'GS',1,0,'C');
      $pdf->Cell(6,5,'CM',1,0,'C');
      $pdf->Cell(10,5,'IPESR',1,0,'C');
      $pdf->Cell(6,5,'CL',1,0,'C');
      $pdf->Cell(6,5,'OU',1,0,'C');
      $pdf->Cell(15,5,'PostGrad',1,0,'C');
      $pdf->Cell(13,5,'JMRIGD',1,0,'C');
      $pdf->Cell(13,5,'CENG',1,0,'C');
      $pdf->Cell(8,5,'CIT',1,0,'C');
      $pdf->Cell(6,5,'IA',1,0,'C');
      $pdf->Cell(8,5,'SAF',1,0,'C');
      $pdf->Cell(6,5,'TC',1,0,'C');
      $pdf->Cell(6,5,'PC',1,0,'C');
      $pdf->Cell(13,5,'CBEM',1,0,'C');
      $pdf->Cell(13,5,'CSSP',1,0,'C');
      $pdf->Cell(6,5,'GC',1,0,'C');
      $pdf->Cell(8,5,'RSH',1,0,'C');
      $pdf->Cell(8,5,'EXT',1,0,'C');
      $pdf->Cell(13,5,'ADMIN',1,0,'C');
      $pdf->Cell(8,5,'RLE',1,0,'C');
      $pdf->Cell(20,5,'Designation',1,0,'C');
      $pdf->Cell(25,5,'Total Workload',1,0,'C');
      $pdf->Cell(15,5,'Overload',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(31,30,20,8,6,6,6,6,6,10,6,6,15,13,13,8,6,8,6,6,13,13,6,8,8,13,8,20,25,15));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function print_facultyloading_bycollege(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
       $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'School Year : Mid Year 2022, Summer ',0,0,'L');
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(31,5,'Name',1,0,'C');
      $pdf->Cell(30,5,'Academic Rank',1,0,'C');
      $pdf->Cell(20,5,'Home College',1,0,'C');
      $pdf->Cell(8,5,'CAL',1,0,'C');
      $pdf->Cell(6,5,'CE',1,0,'C');
      $pdf->Cell(6,5,'CN',1,0,'C');
      $pdf->Cell(6,5,'CS',1,0,'C');
      $pdf->Cell(6,5,'GS',1,0,'C');
      $pdf->Cell(6,5,'CM',1,0,'C');
      $pdf->Cell(10,5,'IPESR',1,0,'C');
      $pdf->Cell(6,5,'CL',1,0,'C');
      $pdf->Cell(6,5,'OU',1,0,'C');
      $pdf->Cell(15,5,'PostGrad',1,0,'C');
      $pdf->Cell(13,5,'JMRIGD',1,0,'C');
      $pdf->Cell(13,5,'CENG',1,0,'C');
      $pdf->Cell(8,5,'CIT',1,0,'C');
      $pdf->Cell(6,5,'IA',1,0,'C');
      $pdf->Cell(8,5,'CAF',1,0,'C');
      $pdf->Cell(6,5,'TC',1,0,'C');
      $pdf->Cell(6,5,'PC',1,0,'C');
      $pdf->Cell(13,5,'CBEM',1,0,'C');
      $pdf->Cell(13,5,'CSSP',1,0,'C');
      $pdf->Cell(6,5,'GC',1,0,'C');
      $pdf->Cell(8,5,'RSH',1,0,'C');
      $pdf->Cell(8,5,'EXT',1,0,'C');
      $pdf->Cell(13,5,'ADMIN',1,0,'C');
      $pdf->Cell(8,5,'RLE',1,0,'C');
      $pdf->Cell(20,5,'Designation',1,0,'C');
      $pdf->Cell(25,5,'Total Workload',1,0,'C');
      $pdf->Cell(15,5,'Overload',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(31,30,20,8,6,6,6,6,6,10,6,6,15,13,13,8,6,8,6,6,13,13,6,8,8,13,8,20,25,15));
      $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }

    public function print_facultydesignation_bycollege(){

      $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 10);
      $pdf->Cell(0,5,'School Year : Mid Year 2022, Summer ',0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,'SUMMARIZED FACULTY DESIGNATIONS (RESEARCH)',0,0,'L');
      
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(145,5,'Proffesor',1,0,'C');
      $pdf->Cell(120,5,'Designation',1,0,'C');
      $pdf->Cell(80,5,'WEC',1,0,'C');
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      $pdf->SetWidths(array(145,120,80));
      $pdf->SetAligns(array('C','C','C'));

      if(!empty($tmpData)){

        foreach ($tmpData as $key => $data){

          $pdf->RowLegal(array(

            '',

            '',

            ''

          ));

        }

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();
    
    }
    

    public function faculty_class_schedule($term=null,$id = null){

      $tmpData = $this->CourseSchedule->find('all', array(

          'contain' => array(

            'ClassSchedule' => array(

              'conditions' => array(

                'ClassSchedule.visible' => true

              ),

            ),
            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'AcademicTerm' => array(

              'conditions' => array(

                'AcademicTerm.visible' => true

              ),

            ),

            'Employee' => array(

              'conditions' => array(

                'Employee.visible' => true

              ),

            ),



          ),

          'conditions' => array(

            'CourseSchedule.visible' => true ,

            'CourseSchedule.faculty_id'      => $id,

            'CourseSchedule.academic_term_id'      => $term,

          )

        ));

      $tmp = array();
      if(!empty($tmpData)){

        foreach ($tmpData as $key => $value) {

          // debug($value);
          
          if(!empty($value['ClassSchedule'])){

            foreach ($value['ClassSchedule'] as $keys => $values) {

              $day = [];

              if($values['sunday_yes']){

                $day[] = 'Sunday';

              }

              if($values['monday_yes']){

                $day[] = 'Monday';

              }

              if($values['tuesday_yes']){

                $day[] = 'Tuesday';

              }

              if($values['wednesday_yes']){

                $day[] = 'Wednesday';

              }

              if($values['thursday_yes']){

                $day[] = 'Thursday';

              }

              if($values['friday_yes']){

                $day[] = 'Friday';

              }

              if($values['saturday_yes']){

                $day[] = 'Saturday';

              }

              // debug($day);

              $room = $this->Room->findById($values['room_id']);
              
              $tmp[] = array(

                'day' => $day,

                'faculty_name' => $values['faculty_name'],

                'time_start' => $values['start_time'],

                'time_end' => $values['end_time'],

                'course' => $value['CourseSchedule']['class_name'],

                'room' => $room['Room']['name'],

              );

            }

          }

        }

      }

      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,$tmpData[0]['Employee']['family_name'].', '.$tmpData[0]['Employee']['given_name'].' '.$tmpData[0]['Employee']['middle_name'],0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$tmpData[0]['AcademicTerm']['school_year'].' :: '.$tmpData[0]['AcademicTerm']['semester'],0,0,'L');
      
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(20,7,'',0,0,'C',1);
      $pdf->Cell(46.42,7,'Monday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Tuesday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Wednesday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Thursday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Friday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Saturday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Sunday',0,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      
      if(!empty($tmpData)){

          $time = array();
          $start = strtotime('06:00:00');

          $end = strtotime('20:30:00');

          while ($start <= $end) {
              $time[] = date('h:i', $start);
              $start += 1800;
          }
          $y = $pdf->getY();
        foreach ($time as $key => $data){

          $pdf->Cell(20,5,$data,0,0,'C',1);
          
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C'); 

          $pdf->Ln(5);

        }
        $pdf->setY($y);
        foreach($tmp as $key => $val){

          $span = 0;

          $tmp[$key]['time_start'] = date("H:i", strtotime($val['time_start']));

          $tmp[$key]['time_end'] = date("H:i", strtotime($val['time_end']));

          $start = strtotime($tmp[$key]['time_start'] );
          $end = strtotime($tmp[$key]['time_end'] );

          $diff = $end - $start;

          $hours = floor($diff / 3600);
          $minutes = ($diff % 3600) / 60;

          $span = ($hours*10)+ (($minutes/30)*5);

          foreach($val['day'] as $d){

            $red = rand(150, 255);
            $green = rand(150, 255);
            $blue = rand(150, 255);

            $pdf->SetFillColor($red, $green, $blue);

            if($d=='Monday'){

              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(20,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'],1,'C',1);

            }
            else if($d=='Tuesday'){

              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(66.42,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Wednesday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(112.84,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Thursday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(159.26,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Friday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(205.68,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Saturday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(252.1,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Sunday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(298.52,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }

          }


        }
        

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();

    }

    public function class_list_schedule($id = null){

      $term = $this->request->query['term_id'];

      $col = $this->request->query['college'];

      $dep = $this->request->query['department'];

      $prog = $this->request->query['program'];

      $sched = $this->request->query['schedule'];

      $tmpData = $this->CollegeBlock->find('first', array(

          'contain' => array(

            'CourseSchedule' => array(

              'conditions' => array(

                'CourseSchedule.visible' => true

              ),

              'ClassSchedule',

              'Employee',

              'Course'

            ),
            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

            'AcademicTerm' => array(

              'conditions' => array(

                'AcademicTerm.visible' => true

              ),

            ),

            'CollegeProgram' => array(

              'conditions' => array(

                'CollegeProgram.visible' => true

              ),

            ),

            'Department' => array(

              'conditions' => array(

                'Department.visible' => true

              ),

            ),

          ),

          'conditions' => array(

            'CollegeBlock.visible' => true ,

            'CollegeBlock.term_id'      => $term,

            'CollegeBlock.college_id'      => $col,

            'CollegeBlock.department_id'      => $dep,

            'CollegeBlock.program_id'      => $prog,

            'CollegeBlock.course_schedule_id'      => $sched,

          )

        ));

      // debug($tmpData);

      $tmp = array();
          
      if(!empty($tmpData['CourseSchedule']['ClassSchedule'])){

        foreach ($tmpData['CourseSchedule']['ClassSchedule'] as $keys => $values) {

          // debug($values);

          $day = [];

          if($values['sunday_yes']){

            $day[] = 'Sunday';

          }

          if($values['monday_yes']){

            $day[] = 'Monday';

          }

          if($values['tuesday_yes']){

            $day[] = 'Tuesday';

          }

          if($values['wednesday_yes']){

            $day[] = 'Wednesday';

          }

          if($values['thursday_yes']){

            $day[] = 'Thursday';

          }

          if($values['friday_yes']){

            $day[] = 'Friday';

          }

          if($values['saturday_yes']){

            $day[] = 'Saturday';

          }

          // debug($day);

          $room = $this->Room->findById($values['room_id']);
          
          $tmp[] = array(

            'day' => $day,

            'faculty_name' => $values['faculty_name'],

            'time_start' => $values['start_time'],

            'time_end' => $values['end_time'],

            'course' => $tmpData['CourseSchedule']['class_name'],

            'room' => $room['Room']['name'],

          );

        }

      }

      // debug($tmp);


      require("wordwrap.php");
      $pdf = new ConductPDF();
      $pdf->SetMargins(5,10,5);
      $pdf->SetFooter(true);
      $pdf->footerSystem = true;
      $pdf->AliasNbPages();
      $pdf->AddPage("L", "legal", 0);
      $pdf->SetFont("Arial", 'B', 12);
      $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 12);
      $pdf->Cell(0,5,$tmpData['CourseSchedule']['Employee']['family_name'].', '.$tmpData['CourseSchedule']['Employee']['given_name'].' '.$tmpData['CourseSchedule']['Employee']['middle_name'],0,0,'L');
      $pdf->Ln(5);
      $pdf->SetFont("Arial", '', 8);
      $pdf->Cell(0,5,$tmpData['AcademicTerm']['school_year'].' :: '.$tmpData['AcademicTerm']['semester'],0,0,'L');
      
      $pdf->Ln(10);
      $pdf->SetFont("Arial", 'B', 8);
      $pdf->SetFillColor(217,237,247);
      $pdf->Cell(20,7,'',0,0,'C',1);
      $pdf->Cell(46.42,7,'Monday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Tuesday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Wednesday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Thursday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Friday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Saturday',0,0,'C',1);
      $pdf->Cell(46.42,7,'Sunday',0,0,'C',1);
      $pdf->Ln();
      $pdf->SetFont("Arial", '', 8);
      
      if(!empty($tmpData)){

          $time = array();
          $start = strtotime('06:00:00');

          $end = strtotime('20:30:00');

          while ($start <= $end) {
              $time[] = date('h:i', $start);
              $start += 1800;
          }
          $y = $pdf->getY();
        foreach ($time as $key => $data){

          $pdf->Cell(20,5,$data,0,0,'C',1);
          
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C');
          $pdf->Cell(46.42,5,'',1,0,'C'); 

          $pdf->Ln(5);

        }
        $pdf->setY($y);
        foreach($tmp as $key => $val){

          $span = 0;

          $tmp[$key]['time_start'] = date("H:i", strtotime($val['time_start']));

          $tmp[$key]['time_end'] = date("H:i", strtotime($val['time_end']));

          $start = strtotime($tmp[$key]['time_start'] );
          $end = strtotime($tmp[$key]['time_end'] );

          $diff = $end - $start;

          $hours = floor($diff / 3600);
          $minutes = ($diff % 3600) / 60;

          $span = ($hours*10)+ (($minutes/30)*5);

          foreach($val['day'] as $d){

            $red = rand(150, 255);
            $green = rand(150, 255);
            $blue = rand(150, 255);

            $pdf->SetFillColor($red, $green, $blue);

            if($d=='Monday'){

              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(20,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'],1,'C',1);

            }
            else if($d=='Tuesday'){

              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(66.42,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Wednesday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(112.84,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Thursday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(159.26,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Friday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(205.68,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Saturday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(252.1,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }else if($d=='Sunday'){
              $pdf->GetTimeStart($val['time_start'],$y);

              $pdf->Cell(298.52,5,'',0,0,'C');
              $pdf->MultiCell(46.42,$span,$val['course']." : ".$val['room'] ,1,'C',1);

            }

          }


        }
        

      }else{

        $pdf->Cell(345,5,'No data available.',1,1,'C');

      }

      $pdf->output();
      exit();

    }


  // end Faculty

  public function class_schedule($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'PreregistrationSubject' => array(
        
          'CourseSchedule' => array(

            'ClassSchedule' => array(

              'conditions' => array(

                'ClassSchedule.visible' => true,

                'ClassSchedule.active' => true

              ),

            ),

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => array(

            'PreregistrationSubject.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => 7,

      )

    ));

    $tmp = array();

    if(!empty($data['PreregistrationSubject'])){

      foreach ($data['PreregistrationSubject'] as $key => $value) {
        
        if(!empty($value['CourseSchedule']['ClassSchedule'])){

          foreach ($value['CourseSchedule']['ClassSchedule'] as $keys => $values) {

            $day = '';

            if($values['sunday_yes']){

              $day = 'Sunday';

            }

            if($values['monday_yes']){

              $day = 'Monday';

            }

            if($values['tuesday_yes']){

              $day = 'Tuesday';

            }

            if($values['wednesday_yes']){

              $day = 'Wednesday';

            }

            if($values['thursday_yes']){

              $day = 'Thursday';

            }

            if($values['friday_yes']){

              $day = 'Friday';

            }

            if($values['saturday_yes']){

              $day = 'Saturday';

            }

            $room = $this->Room->findById($values['room_id']);
            
            $tmp[] = array(

              'day' => $day,

              'faculty_name' => $values['faculty_name'],

              'time_start' => $values['start_time'],

              'time_end' => $values['end_time'],

              'course' => $value['CourseSchedule']['class_name'],

              'room' => $room['Room']['name'],

            );

          }

        }

      }

    }

    debug($tmp);

    $daysOfWeek = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday');

    $datas = [];

    foreach ($daysOfWeek as $key => $value) {

      $colors = array("#FAEDCB","#C9E4DE","#C6DEF1","#DBCDF0","#F2C6DE","#F7D9C4");

      $perDay = [];
      shuffle($colors);

      foreach ($tmp as $data) {

        if($value==$data['day']){

            $start = date("H:i", strtotime($data['time_start']));

            $end = date("H:i", strtotime($data['time_end']));

            $randomIndex = array_rand($colors);

            // Use the random index to access the randomly selected color
            $randomColor = $colors[$randomIndex];

            $perDay[] = array(

            // 'id'            => $data['id'],

            // 'code'     => $data['code'],

            'faculty_name'   => $data['faculty_name'],

            'day'   => $data['day'],

            'course'        => $data['course'],

            'room'        => $data['room'],

            'time_start'        => $start,

            'time_end'        => $end,

            'color' => $randomColor

          );

            $indexToRemove = array_search($randomColor, $colors);

            if ($indexToRemove !== false) {
                // Unset the element with the found index
                unset($colors[$indexToRemove]);
            }
        }

      }

      $datas[] = $perDay;
      
    }

    // debug($datas);

    $this->set(compact('datas', 'daysOfWeek'));

  }

  public function college_department(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->CollegeDepartment->query($this->CollegeDepartment->getAllCollegeDepartment($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'College Department Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(150,5,'College Name',1,0,'C',1);
    $pdf->Cell(150,5,'Department Name',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,150,150,30));
    $pdf->SetAligns(array('C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CollegeDepartment'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          strtoupper($tmp['college_name']),

          strtoupper($tmp['department_name']),

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function college_programs(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND College.id = $college_id";

    }

    $tmpData = $this->CollegeProgram->query($this->CollegeProgram->getAllCollegeProgram($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Program Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(150,5,'Program',1,0,'C',1);
    $pdf->Cell(150,5,'Term',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,150,150,30));
    $pdf->SetAligns(array('C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CollegeProgram'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          strtoupper($tmp['name']),

          strtoupper($tmp['term']),

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function curriculums(){

    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['program_id'] = '';

    if(isset($this->request->query['program_id'])){

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND CollegeProgram.id = $program_id";

    }

    $this->loadModel('ScheduleCourseCurriculum');

    $tmpData = $this->ScheduleCourseCurriculum->query($this->ScheduleCourseCurriculum->getAllCurriculum($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Curriculum Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(165,5,'Curriculum Code',1,0,'C',1);
    $pdf->Cell(165,5,'Curriculum Description',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,165,165));
    $pdf->SetAligns(array('C','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Curriculum'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          strtoupper($tmp['code']),

          strtoupper($tmp['description']),

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function faculty_class(){
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if(isset($this->request->query['faculty_id'])){

      $faculty_id = $this->request->query['faculty_id'];

      $facultyData = $this->Employee->findById($faculty_id);

      $faculty = (is_null($facultyData['Employee']['code']) ? '(No employee number)' : $facultyData['Employee']['code']).' - '.$facultyData['Employee']['proper_name1'];
      
      $conditions['faculty_id'] = "AND CourseSchedule.faculty_id = $faculty_id";

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

    }

    $this->loadModel('ScheduleCourseSchedule');

    $tmpData = $this->ScheduleCourseSchedule->query($this->ScheduleCourseSchedule->getAllCurriculum($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Faculty Schedule - '.$faculty,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(165,5,'Course',1,0,'C',1);
    $pdf->Cell(165,5,'Class Name',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,165,165));
    $pdf->SetAligns(array('C','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CourseSchedule'];

        $pdf->RowLegal(array(

          $key + 1,

          $data['Course']['code'].' - '.$data['Course']['title'],

          strtoupper($data['CourseSchedule']['class_name']),

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function faculty_class_taught(){
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if(isset($this->request->query['faculty_id'])){

      $faculty_id = $this->request->query['faculty_id'];

      $facultyData = $this->Employee->findById($faculty_id);

      $faculty = (is_null($facultyData['Employee']['code']) ? '(No employee number)' : $facultyData['Employee']['code']).' - '.$facultyData['Employee']['proper_name1'];
      
      $conditions['faculty_id'] = "AND CourseSchedule.faculty_id = $faculty_id";

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

    }

    $this->loadModel('ScheduleCourseClass');

    $tmpData = $this->ScheduleCourseClass->query($this->ScheduleCourseClass->getAllCurriculum($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Faculty Class Taught - '.$faculty,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(10,5,'No.',1,0,'C',1);
    $pdf->Cell(50,5,'Course',1,0,'C',1);
    $pdf->Cell(50,5,'Class Name',1,0,'C',1);
    $pdf->Cell(45,5,'Event',1,0,'C',1);
    $pdf->Cell(30,5,'Days',1,0,'C',1);
    $pdf->Cell(30,5,'Start Time',1,0,'C',1);
    $pdf->Cell(30,5,'End Time',1,0,'C',1);
    $pdf->Cell(60,5,'Building',1,0,'C',1);
    $pdf->Cell(40,5,'Room',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(10,50,50,45,30,30,30,60,40));
    $pdf->SetAligns(array('C','L','L','L','C','C','C','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $timestring1 = $data['ClassSchedule']['start_time'];

        $count1 = strlen($timestring1);

        if($count1 == 3){

          $hour1 = '0'.substr($timestring1,0,1);

          $minute1 = substr($timestring1,1,3);

        }else{

          $hour1 = substr($timestring1,0,2);

          $minute1 = substr($timestring1,2,4);

        }

        $timestring2 = $data['ClassSchedule']['end_time'];

        $count2 = strlen($timestring2);

        if($count2 == 3){

          $hour2 = '0'.substr($timestring2,0,1);

          $minute2 = substr($timestring2,1,3);

        } else {

          $hour2 = substr($timestring2,0,2);

          $minute2 = substr($timestring2,2,4);

        }

        $start = $hour1.':'.$minute1;      

        $end = $hour2.':'.$minute2;

        $d1 = fdate($start,'h:i A');

        $d2 = fdate($end,'h:i A');

        $pdf->RowLegal(array(

          $key + 1,

          $data['Course']['code'].' - '.$data['Course']['title'],

          strtoupper($data['CourseSchedule']['class_name']),

          $data['ClassEvent']['class_event'],

          $data[0]['day'],

          $d1,

          $d2,

          $data['Building']['code'].' - '.$data['Building']['name'],

          $data['Room']['code'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function by_room_classes(){
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['room_id'] = '';

    $room = '';

    if(isset($this->request->query['room_id'])){

      $room_id = $this->request->query['room_id'];

      $roomData = $this->Room->findById($room_id);

      $room = $roomData['Room']['code'];
      
      $conditions['room_id'] = "AND Room.id = $room_id";

    }

    $conditions['academic_term_id'] = '';

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

    }

    $this->loadModel('ScheduleCourseRoomSchedule');

    $tmpData = $this->ScheduleCourseRoomSchedule->query($this->ScheduleCourseRoomSchedule->getAllCurriculum($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Classes - '.$room,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(10,5,'No.',1,0,'C',1);
    $pdf->Cell(70,5,'Course',1,0,'C',1);
    $pdf->Cell(50,5,'Event',1,0,'C',1);
    $pdf->Cell(50,5,'Days',1,0,'C',1);
    $pdf->Cell(35,5,'Start Time',1,0,'C',1);
    $pdf->Cell(35,5,'End Time',1,0,'C',1);
    $pdf->Cell(95,5,'Instructor',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(10,70,50,50,35,35,95));
    $pdf->SetAligns(array('C','L','L','C','C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $timestring1 = $data['ClassSchedule']['start_time'];

        $count1 = strlen($timestring1);

        if($count1 == 3){

          $hour1 = '0'.substr($timestring1,0,1);

          $minute1 = substr($timestring1,1,3);

        }else{

          $hour1 = substr($timestring1,0,2);

          $minute1 = substr($timestring1,2,4);

        }

        $timestring2 = $data['ClassSchedule']['end_time'];

        $count2 = strlen($timestring2);

        if($count2 == 3){

          $hour2 = '0'.substr($timestring2,0,1);

          $minute2 = substr($timestring2,1,3);

        } else {

          $hour2 = substr($timestring2,0,2);

          $minute2 = substr($timestring2,2,4);

        }

        $start = $hour1.':'.$minute1;      

        $end = $hour2.':'.$minute2;

        $d1 = fdate($start,'h:i A');

        $d2 = fdate($end,'h:i A');

        $pdf->RowLegal(array(

          $key + 1,

          $data['Course']['code'].' - '.$data['Course']['title'],

          $data['ClassEvent']['class_event'],

          $data[0]['day'],

          $d1,

          $d2,

          $data[0]['full_name'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function college_blocks(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['term_id'] = '';

    if (isset($this->request->query['term_id'])) {

      $term_id = $this->request->query['term_id'];

      $conditions['term_id'] = "AND CollegeBlock.term_id = $term_id";

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND CollegeBlock.college_id = $college_id";

    }

    $conditions['department_id'] = '';

    if (isset($this->request->query['department_id'])) {

      $department_id = $this->request->query['department_id'];

      $conditions['department_id'] = "AND CollegeBlock.term_id = $department_id";

    }

    $conditions['program_id'] = '';

    if (isset($this->request->query['program_id'])) {

      $program_id = $this->request->query['program_id'];

      $conditions['program_id'] = "AND CollegeBlock.program_id = $program_id";

    }

    $tmpData = $this->CollegeBlock->query($this->CollegeBlock->getAllCollegeBlock($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'College Block Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(55,5,'Code',1,0,'C',1);
    $pdf->Cell(95,5,'Year Level',1,0,'C',1);
    $pdf->Cell(95,5,'Block Type',1,0,'C',1);
    $pdf->Cell(85,5,'Term',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,55,95,95,85));
    $pdf->SetAligns(array('C','C','L','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CollegeBlock'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['year_level'],

          $tmp['type'],

          $tmp['term'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function chart_of_accounts(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->ChartOfAccount->query($this->ChartOfAccount->getAllChartOfAccount($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Chart of Account Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(30,5,'Code',1,0,'C',1);
    $pdf->Cell(55,5,'Account Name',1,0,'C',1);
    $pdf->Cell(50,5,'Short Name',1,0,'C',1);
    $pdf->Cell(30,5,'Fixed Amount ?',1,0,'C',1);
    $pdf->Cell(45,5,'Account Group',1,0,'C',1);
    $pdf->Cell(45,5,'Account Classification',1,0,'C',1);
    $pdf->Cell(45,5,'Account Set',1,0,'C',1);
    $pdf->Cell(30,5,'Active ?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,30,55,50,30,45,45,45,30));
    $pdf->SetAligns(array('C','C','L','L','C','L','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['ChartOfAccount'];

        if($tmp['fixed_amount']){

          $fixed_amount  = 'True';

        }else{

          $fixed_amount  = 'False';

        }

        if($tmp['active']){

          $active  = 'True';

        }else{

          $active  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['name'],

          $tmp['short_name'],

          $fixed_amount,

          $tmp['group_name'],

          $tmp['classification_name'],

          $tmp['account_set'],

          $active,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }
  
  public function table_of_fees_view($id = null){

    $data = $this->TableOfFee->find('first', array(

      'contain' => array(
        
        'TableOfFeeItem' => array(

          'conditions' => array(

            'TableOfFeeItem.visible' => true

          ),

        ),
        
        'AcademicTerm' => array(

          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ),
        
        'CollegeDepartmentProgram' => array(

          'CollegeProgram' => array(

            'conditions' => array(

              'CollegeProgram.visible' => true

            ),

          ),
        
          'CollegeDepartment' => array(

            'College' => array(

              'conditions' => array(

                'College.visible' => true

              ),

            ),

            'Department' => array(

              'conditions' => array(

                'Department.visible' => true

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'TableOfFee.visible' => true ,

        'TableOfFee.id'      => $id,

      )

    ));

    $data['TableOfFee']['active_view'] = $data['TableOfFee']['active'] ? 'True' : 'False';

    $data['TableOfFee']['academic_term'] = $data['AcademicTerm']['school_year'].' - '.$data['AcademicTerm']['semester'];

    $data['TableOfFee']['department_program'] = @$data['CollegeDepartmentProgram']['CollegeDepartment']['College']['code'].'::'.@$data['CollegeDepartmentProgram']['CollegeDepartment']['Department']['short_name'].'::'.@$data['CollegeDepartmentProgram']['CollegeProgram']['name'];

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->AddPage("P", "A4", 0);
    $pdf->SetFont("Arial", 'B',12);
    $pdf->Cell(0,5,'Selected Template : '.$data['TableOfFee']['code'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Description : '.$data['TableOfFee']['description'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'College : '.@$data['CollegeDepartmentProgram']['CollegeDepartment']['College']['code'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Program : '.@$data['CollegeDepartmentProgram']['CollegeProgram']['code'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Year Level : '.$data['TableOfFee']['year_level'],0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", '',8);
    $pdf->Cell(0,5,count($data['TableOfFeeItem']).' record(s) found.',0,0,'L');
    $pdf->Ln(7);
    $pdf->SetFont("Arial", 'B',8);
    $pdf->Cell(100,5,'Account',0,0,'C');
    $pdf->Cell(20,5,'Amount',0,0,'C');
    $pdf->Ln(5);

    if(!empty($data['TableOfFeeItem'])){

      foreach ($data['TableOfFeeItem'] as $key => $value) {

        $pdf->SetFont("Arial", '',8);
        $pdf->CellFitScale(100,5,$value['code'],0,0,'L');
        $pdf->CellFitScale(20,5,fnumber($value['amount'],2),0,0,'R');
        $pdf->Ln(5);

      }

    }
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Total : Php '.fnumber($data['TableOfFee']['total'],2),0,0,'L');
    $pdf->Ln(10);

    $pdf->Ln(5);
    $pdf->output();
    exit();

  }

  public function curriculum_requisites($id = null){

    $data = $this->Curriculum->find('first', array(

      'contain' => array(

        'CurriculumCourse' => array(

          'CurriculumCoursePrerequisite' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCoursePrerequisite.visible' => true,

              'CurriculumCoursePrerequisite.active' => true,

            ),

          ),

          'CurriculumCourseCorequisite' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCourseCorequisite.visible' => true,

              'CurriculumCourseCorequisite.active' => true,

            ),

          ),

          'CurriculumCourseEquivalency' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCourseEquivalency.visible' => true,

              'CurriculumCourseEquivalency.active' => true,

            ),

          ),

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCourse.active' => true,

            'CurriculumCourse.visible' => true

          ),

        ),

      ),
      
      'conditions' => array(

        'Curriculum.visible' => true ,

        'Curriculum.id'      => $id,

      )

    ));

    $data['Curriculum']['active_view'] = $data['Curriculum']['active'] ? 'True' : 'False';

    $data['Curriculum']['locked_view'] = $data['Curriculum']['locked'] ? 'True' : 'False';

    $data['Curriculum']['curriculum_view'] = $data['Curriculum']['code'].' - '.$data['Curriculum']['description'];

    $year_term = $this->YearLevelTerm->find('all', array(

      'conditions' => array(
          
        'YearLevelTerm.visible' => true,

        'YearLevelTerm.educational_level' => $data['Curriculum']['educational_level']

      ),

      'order' => array(

        'CAST(YearLevelTerm.chronological_order AS DECIMAL)' => 'ASC',

      )

    ));
    
    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->Cell(0,5,$data['Curriculum']['description'],0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(40,10,'SUBJECT CODE',0,0,'C');
    $pdf->Cell(80,10,'DESCRIPTIVE TITLE',0,0,'C');
    $pdf->Cell(30,5,'HOUR',0,0,'C');
    $pdf->Cell(45,5,'UNIT',0,0,'C');
    $pdf->Cell(50,10,'PRE-REQUISITE',0,0,'C');
    $pdf->Cell(50,10,'CO-REQUISITE',0,0,'C');
    $pdf->Cell(50,10,'EQUIVALENCY',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(40,5,'',0,0,'C');
    $pdf->Cell(80,5,'',0,0,'C');
    $pdf->Cell(15,5,'LAB',0,0,'C');
    $pdf->Cell(15,5,'LEC',0,0,'C');
    $pdf->Cell(15,5,'LAB',0,0,'C');
    $pdf->Cell(15,5,'LEC',0,0,'C');
    $pdf->Cell(15,5,'CREDIT',0,0,'C');
    $pdf->Ln(5);

    if(!empty($year_term)){

      foreach ($year_term as $key => $value) {

        $pdf->SetFont("Times", 'BU', 10);
        $pdf->Cell(0,5,$value['YearLevelTerm']['description'],0,0,'L');
        $pdf->Ln(5);

        if(!empty($data['CurriculumCourse'])){

          foreach ($data['CurriculumCourse'] as $keys => $values) {

            if($value['YearLevelTerm']['id'] == $values['year_term_id']){

              $pdf->SetFont("Times", '', 10);
              $pdf->CellFitScale(40,5,$values['Course']['code'],0,0,'L');
              $pdf->CellFitScale(80,5,$values['Course']['title'],0,0,'L');
              $pdf->CellFitScale(15,5,$values['Course']['laboratory_hours'] > 0 ? fnumber($values['Course']['laboratory_hours'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['lecture_hours'] > 0 ? fnumber($values['Course']['lecture_hours'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['laboratory_unit'] > 0 ? fnumber($values['Course']['laboratory_unit'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['lecture_unit'] > 0 ? fnumber($values['Course']['lecture_unit'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['credit_unit'] > 0 ? fnumber($values['Course']['credit_unit'],2) : '0.00',0,0,'C');

              $prerequisite = ' ';

              if(!empty($values['CurriculumCoursePrerequisite'])){

                foreach ($values['CurriculumCoursePrerequisite'] as $k => $pre) {
                  
                  $prerequisite .= $pre['Course']['code'] . ',';

                }

                $prerequisite = trim($prerequisite, ',');

              }

              $pdf->CellFitScale(50,5,$prerequisite,0,0,'C');

              $corerequisite = ' ';

              if(!empty($values['CurriculumCourseCorequisite'])){

                foreach ($values['CurriculumCourseCorequisite'] as $k => $pre) {
                  
                  $corerequisite .= $pre['Course']['code'] . ',';

                }

                $corerequisite = trim($corerequisite, ',');
                
              }

              $pdf->CellFitScale(50,5,$corerequisite,0,0,'C');

              $equivalency = ' ';

              if(!empty($values['CurriculumCourseEquivalency'])){

                foreach ($values['CurriculumCourseEquivalency'] as $k => $pre) {
                  
                  $equivalency .= $pre['Course']['code'] . ',';

                }

                $equivalency = trim($equivalency, ',');
                
              }

              $pdf->CellFitScale(50,5,$equivalency,0,0,'C');
              $pdf->Ln(5);

            }

          }

        }

      }

    }

    $pdf->Ln(5);
    $pdf->output();
    exit();

  }

  public function curriculum_fees($id = null){

    $data = $this->Curriculum->find('first', array(

      'contain' => array(

        'CurriculumCourse' => array(

          'CurriculumCoursePrerequisite' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCoursePrerequisite.visible' => true,

              'CurriculumCoursePrerequisite.active' => true,

            ),

          ),

          'CurriculumCourseCorequisite' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCourseCorequisite.visible' => true,

              'CurriculumCourseCorequisite.active' => true,

            ),

          ),

          'CurriculumCourseEquivalency' => array(

            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCourseEquivalency.visible' => true,

              'CurriculumCourseEquivalency.active' => true,

            ),

          ),

          'CurriculumCourseFee' => array(

            'AccountFee' => array(

              'ChartOfAccount' => array(

                'conditions' => array(

                  'ChartOfAccount.visible' => true

                ),

              ),

              'conditions' => array(

                'AccountFee.visible' => true

              ),

            ),

            'conditions' => array(

              'CurriculumCourseFee.visible' => true,

              'CurriculumCourseFee.active' => true,

            ),

          ),

          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),

          'conditions' => array(

            'CurriculumCourse.active' => true,

            'CurriculumCourse.visible' => true

          ),

        ),

      ),
      
      'conditions' => array(

        'Curriculum.visible' => true ,

        'Curriculum.id'      => $id,

      )

    ));

    $data['Curriculum']['active_view'] = $data['Curriculum']['active'] ? 'True' : 'False';

    $data['Curriculum']['locked_view'] = $data['Curriculum']['locked'] ? 'True' : 'False';

    $data['Curriculum']['curriculum_view'] = $data['Curriculum']['code'].' - '.$data['Curriculum']['description'];

    $year_term = $this->YearLevelTerm->find('all', array(

      'conditions' => array(
          
        'YearLevelTerm.visible' => true,

        'YearLevelTerm.educational_level' => $data['Curriculum']['educational_level']

      ),

      'order' => array(

        'CAST(YearLevelTerm.chronological_order AS DECIMAL)' => 'ASC',

      )

    ));
    
    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->Cell(0,5,$data['Curriculum']['description'],0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(40,10,'SUBJECT CODE',0,0,'C');
    $pdf->Cell(80,10,'DESCRIPTIVE TITLE',0,0,'C');
    $pdf->Cell(30,5,'HOUR',0,0,'C');
    $pdf->Cell(45,5,'UNIT',0,0,'C');
    $pdf->Cell(150,10,'SPECIAL FEE',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(40,5,'',0,0,'C');
    $pdf->Cell(80,5,'',0,0,'C');
    $pdf->Cell(15,5,'LAB',0,0,'C');
    $pdf->Cell(15,5,'LEC',0,0,'C');
    $pdf->Cell(15,5,'LAB',0,0,'C');
    $pdf->Cell(15,5,'LEC',0,0,'C');
    $pdf->Cell(15,5,'CREDIT',0,0,'C');
    $pdf->Ln(5);

    if(!empty($year_term)){

      foreach ($year_term as $key => $value) {

        $pdf->SetFont("Times", 'BU', 10);
        $pdf->Cell(0,5,$value['YearLevelTerm']['description'],0,0,'L');
        $pdf->Ln(5);

        if(!empty($data['CurriculumCourse'])){

          foreach ($data['CurriculumCourse'] as $keys => $values) {

            if($value['YearLevelTerm']['id'] == $values['year_term_id']){

              $pdf->SetFont("Times", '', 10);
              $pdf->CellFitScale(40,5,$values['Course']['code'],0,0,'L');
              $pdf->CellFitScale(80,5,$values['Course']['title'],0,0,'L');
              $pdf->CellFitScale(15,5,$values['Course']['laboratory_hours'] > 0 ? fnumber($values['Course']['laboratory_hours'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['lecture_hours'] > 0 ? fnumber($values['Course']['lecture_hours'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['laboratory_unit'] > 0 ? fnumber($values['Course']['laboratory_unit'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(15,5,$values['Course']['lecture_unit'] > 0 ? fnumber($values['Course']['lecture_unit'],2) : '0.00',0,0,'C');
              $pdf->CellFitScale(20,5,$values['Course']['credit_unit'] > 0 ? fnumber($values['Course']['credit_unit'],2) : '0.00',0,0,'C');

              $fee = ' ';

              if(!empty($values['CurriculumCourseFee'])){

                foreach ($values['CurriculumCourseFee'] as $k => $pre) {
                  
                  $fee .= $pre['AccountFee']['ChartOfAccount']['code'].' : '.$pre['AccountFee']['ChartOfAccount']['name'].' ('.fnumber($pre['amount'],2).'), ';

                }

                $fee = trim($fee, ',');
                
              }
              $pdf->MultiCell(145,4,$fee,0,1);

            }

          }

        }

      }

    }

    $pdf->Ln(5);
    $pdf->output();
    exit();

  }

  public function program_major(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->ProgramMajor->query($this->ProgramMajor->getAllProgramMajor($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Program Major Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(80,5,'Program',1,0,'C',1);
    $pdf->Cell(50,5,'Code',1,0,'C',1);
    $pdf->Cell(50,5,'Short Name',1,0,'C',1);
    $pdf->Cell(60,5,'Discipline',1,0,'C',1);
    $pdf->Cell(60,5,'Description',1,0,'C',1);
    $pdf->Cell(30,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,80,50,50,60,60,30));
    $pdf->SetAligns(array('C','L','C','C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['ProgramMajor'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['name'],

          $tmp['code'],

          $tmp['short_name'],

          $tmp['discipline'],

          $tmp['description'],

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function faculty(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->Employee->query($this->Employee->getAllEmployee($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Faculty Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(40,5,'Employee No.',1,0,'C',1);
    $pdf->Cell(40,5,'Family Name',1,0,'C',1);
    $pdf->Cell(40,5,'Given Name',1,0,'C',1);
    $pdf->Cell(30,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(30,5,'Gender',1,0,'C',1);
    $pdf->Cell(40,5,'Academic Rank',1,0,'C',1);
    $pdf->Cell(55,5,'College',1,0,'C',1);
    $pdf->Cell(30,5,'# Class Load',1,0,'C',1);
    $pdf->Cell(25,5,'Active?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,40,40,40,30,30,40,55,30,25));
    $pdf->SetAligns(array('C','C','L','L','L','C','L','L','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Employee'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['family_name'],

          $tmp['given_name'],

          $tmp['middle_name'],

          $tmp['gender_tmp'],

          $tmp['academic_rank'],

          $tmp['college'],

          '',

          $status,

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function print_faculty_accounts(){

    $conditions['college_id'] = '';

    if(isset($this->request->query['college_id'])){

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Employee.college_id = $college_id";

    }

    $tmpData = $this->Employee->query($this->Employee->getAllFaculty($conditions));

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'FACULTY CENTER ACCOUNTS',0,0,'C');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B', 10);
    $pdf->Cell(125,5,'ACCOUNT DETAILS',1,0,'L');
    $pdf->Cell(20,5,'NO.',1,0,'L');
    $pdf->Cell(70,5,'LAST NAME',1,0,'L');
    $pdf->Cell(70,5,'FIRST NAME',1,0,'L');
    $pdf->Cell(60,5,'SIGNATURE',1,0,'L');
    $pdf->Ln(5);

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $value) {

        $y = $pdf->getY();

        $pdf->SetFont("Arial", 'B', 10);
        $pdf->Cell(125,5,'ORS GRADE ENCODING',1,0,'C');
        $pdf->Ln(5);
        $pdf->SetFont("Arial", '', 10);
        $pdf->Cell(50,5,'Username : ',1,0,'L');
        $pdf->Cell(75,5,$value['Employee']['email'],1,0,'L');
        $pdf->Ln(5);
        $pdf->SetFont("Arial", '', 10);
        $pdf->Cell(50,5,'Password : ',1,0,'L');
        $pdf->Cell(75,5,$value['Employee']['password_tmp'],1,0,'L');
        $pdf->Ln(5);
        $pdf->SetFont("Arial", '', 10);
        $pdf->Cell(50,5,'Grade Encoding Link : ',1,0,'L');
        $pdf->SetFont("Arial", 'B', 10);
        $pdf->Cell(75,5,'fc.bicol-u.edu.ph',1,0,'L');
        $pdf->setXY(130,$y);
        $pdf->SetFont("Arial", '', 10);
        $pdf->Cell(20,20,($key + 1),1,0,'L');
        $pdf->Cell(70,20,utf8_decode(properCase($value['Employee']['family_name'])),1,0,'L');
        $pdf->Cell(70,20,utf8_decode(properCase($value['Employee']['given_name'])),1,0,'L');
        $pdf->Cell(60,20,'',1,0,'L');
        $pdf->Ln(20);

      }
    }

    $pdf->output();
    exit();
 
  }

  public function student_admission(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(StudentApplicant.date) = '$search_date'"; 

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(StudentApplicant.date) >= '$start' AND DATE(StudentApplicant.date) <= '$end'";

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND StudentApplicant.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND StudentApplicant.degree_id = $degree_id";

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $tmpData = $this->StudentApplicant->query($this->StudentApplicant->getAllStudentApplicant($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Student Admission Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(45,5,'Application No.',1,0,'C',1);
    $pdf->Cell(70,5,'Last Name',1,0,'C',1);
    $pdf->Cell(70,5,'First Name',1,0,'C',1);
    $pdf->Cell(70,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(75,5,'College',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,45,70,70,70,75));
    $pdf->SetAligns(array('C','C','L','L','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['StudentApplicant'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['last_name'],

          $tmp['first_name'],

          $tmp['middle_name'],

          $tmp['c_name']

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function import_student(){

    $datas = array();
    
    $this->set(compact('datas'));

  }

  public function students(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $tmpData = $this->Student->query($this->Student->getAllStudent($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Student Details Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(25,5,'Student No.',1,0,'C',1);
    $pdf->Cell(25,5,'Last Name',1,0,'C',1);
    $pdf->Cell(30,5,'First Name',1,0,'C',1);
    $pdf->Cell(25,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(35,5,'College',1,0,'C',1);
    $pdf->Cell(35,5,'Program',1,0,'C',1);
    $pdf->Cell(35,5,'Department',1,0,'C',1);
    $pdf->Cell(30,5,'Year Level',1,0,'C',1);
    $pdf->Cell(30,5,'# of Registration',1,0,'C',1);
    $pdf->Cell(30,5,'Regular',1,0,'C',1);
    $pdf->Cell(30,5,'Active',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,25,30,25,35,35,35,30,30,30,30));
    $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Student'];

        if($tmp['regular_yes']){

          $regular  = 'True';

        }else{

          $regular  = 'False';

        }

        if($tmp['active']){

          $active  = 'True';

        }else{

          $active  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $tmp['last_name'],

          $tmp['first_name'],

          $tmp['middle_name'],

          $tmp['c_name'],

          $tmp['program_name'],

          $tmp['department_name'],

          $tmp['year_level'],

          $tmp['no_registration'],

          $regular,

          $active

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function qce_student(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

    }

    $this->loadModel('QceAdminStudent');
    
    $tmpData = $this->QceAdminStudent->query($this->QceAdminStudent->getAllStudent($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Faculty Evaluation Admin',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(55,5,'Student No.',1,0,'C',1);
    $pdf->Cell(275,5,"Student's Name",1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,55,275));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Student'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $data['Student']['full_name'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function grades($id = null){

    $student_id = $id;
    
    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),
        
        'SubjectList' => array(
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(
        
            'Course' => array(

              'conditions' => array(

                'Course.visible' => true

              ),

            ),

            'conditions' => array(

              'CourseSchedule.visible' => true

            ),

          ),

          'conditions' => array(

            'SubjectList.visible' => true

          ),

        ),
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'PreregistrationSubject' => array(
        
          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => array(

            'PreregistrationSubject.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    $newlist = array();

    if(!empty($data['SubjectList'])){

      $prev = "";

      $curr = "";

      $counter = -1;

      foreach ($data['SubjectList'] as $key => $value) {

        $prev = $curr;

        $curr = $value['academic_term_id'];

        $all_semesters = $this->AcademicTerm->find('all',array(
            
          'conditions' => array(

            'AcademicTerm.visible' => true

          ),

        ));  

        $sem = array();

        if(!empty($all_semesters)){

          foreach ($all_semesters as $k => $v) {

            $schedules = $this->SubjectList->query("

              SELECT 

                SubjectList.id,

                CourseSchedule.course_id

              FROM

                subject_lists as SubjectList LEFT JOIN

                course_schedules as CourseSchedule ON CourseSchedule.id =  SubjectList.course_schedule_id LEFT JOIN

                class_schedules as ClassSchedule ON ClassSchedule.course_schedule_id =  CourseSchedule.id

              WHERE

                SubjectList.visible = true AND

                CourseSchedule.visible = true AND

                ClassSchedule.visible = true AND

                CourseSchedule.active = true AND

                ClassSchedule.active = true AND

                SubjectList.student_id = $student_id AND

                SubjectList.academic_term_id = $curr

            ");

            if(!empty($schedules)){

              foreach ($schedules as $s => $sched) {

                $academic_term_id = $v['AcademicTerm']['id'];

                $course_id = $sched['CourseSchedule']['course_id'];

                $qe = $this->QuestionnaireEvaluated->query("

                  SELECT 

                    QuestionnaireEvaluated.id

                  FROM

                    questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

                    class_schedules as ClassSchedule ON ClassSchedule.faculty_id =  QuestionnaireEvaluated.faculty_id

                  WHERE

                    QuestionnaireEvaluated.visible = true AND

                    ClassSchedule.visible = true AND

                    QuestionnaireEvaluated.academic_term_id = $academic_term_id AND

                    QuestionnaireEvaluated.course_id = $course_id AND

                    QuestionnaireEvaluated.student_id = $student_id

                ");

                if(!empty($qe)){

                  $sem[] = $v;

                }

              }

            }

          }

        }

        $x = false;

        if(!empty($sem)){

          foreach ($sem as $i => $sems) {

            if($value['academic_term_id'] == $sems['AcademicTerm']['id']){

              $x = true;

            }

          }

        }

        if($x){

          if($value['remarks'] == 'INCOMPLETE'){

            $course_id = $value['CourseSchedule']['course_id'];

            $evaluation = $this->Evaluation->query("

              SELECT 

                Evaluation.id,

                Evaluation.grade

              FROM

                evaluations as Evaluation 

              WHERE 

                Evaluation.visible = true AND

                Evaluation.student_id = $student_id AND

                Evaluation.course_id = $course_id AND

                (

                  Evaluation.remarks = 'IPASS' OR

                  Evaluation.remarks = 'PASS' OR

                  Evaluation.remarks = 'PASSED' OR

                  Evaluation.remarks = 'FAIL'

                )

            "); 

            if(!empty($evaluation)){

              $grade = $evaluation[0]['Evaluation']['grade'];

            }else{

              $grade = $value['final_grade'];

            }

          }else{

            $grade = $value['final_grade'];

          }

        }else{

          $grade = 'Please evaluate all subjects in this semester '.$value['AcademicTerm']['school_year'].' '.$value['AcademicTerm']['semester'];

        }

        if ($prev != $curr){

          $counter ++;

          $newlist[$counter] = array(

            'school_year' => $value['AcademicTerm']['school_year'],

            'semester'    => $value['AcademicTerm']['semester']

          );

          $newlist[$counter]['Sub'][] = array(

            'code'  => $value['CourseSchedule']['Course']['code'],

            'title' => $value['CourseSchedule']['Course']['title'],

            'grade' => $grade,

          );

        }else{

          $newlist[$counter]['Sub'][] = array(

            'code'  => $value['CourseSchedule']['Course']['code'],

            'title' => $value['CourseSchedule']['Course']['title'],

            'grade' => $grade,

          );

        }
      
      }

    }

    $data['SubjectList'] = $newlist;

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'ACADEMIC GRADES',0,0,'C');
    $pdf->Ln(10);

    if(!empty($data['SubjectList'])){

      foreach ($data['SubjectList'] as $key => $value) {

        $pdf->SetFont("Times", 'B', 12);
        $pdf->Cell(345,5,'SY '.$value['school_year'].' - '.$value['semester'],1,0,'L');
        $pdf->Ln(5);
        $pdf->Cell(15,5,'#',1,0,'C');
        $pdf->Cell(70,5,'Course Code',1,0,'C');
        $pdf->Cell(170,5,'Title',1,0,'C');
        $pdf->Cell(90,5,'Final Grade',1,0,'C');
        $pdf->Ln(5);

        if(!empty($value['Sub'])){

          foreach ($value['Sub'] as $keys => $valuex) {

            $pdf->SetFont("Times", '', 12);
            $pdf->Cell(15,5,$keys + 1,1,0,'C');
            $pdf->Cell(70,5,$valuex['code'],1,0,'C');
            $pdf->CellFitScale(170,5,properCase($valuex['title']),1,0,'L');
            $pdf->CellFitScale(90,5,$valuex['grade'] > 0 ? fnumber($valuex['grade'],2) : $valuex['grade'],1,0,'C');
            $pdf->Ln(5);

          }

        }

      }
    }


    $pdf->output();
    exit();
  
  }

  public function student_ledgers($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),
        
        'StudentRegistration' => array(
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),

          'conditions' => array(

            'StudentRegistration.visible' => true

          ),

          'order' => array(

            'StudentRegistration.id' => 'ASC'

          ),

        ),
        
        'StudentLedger' => array(

          'conditions' => array(

            'StudentLedger.visible' => true,

            'StudentLedger.is_active' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $value) {

        $data['StudentRegistration'][$key]['title'] = $value['AcademicTerm']['school_year'].' '.$value['AcademicTerm']['semester'];

        if(!empty($data['StudentLedger'])){

          foreach ($data['StudentLedger'] as $keys => $values) {

            if($value['academic_term_id'] == $values['term_id']){

              $values['transaction_date'] = !is_null($values['transaction_date']) ? fdate($values['transaction_date']) : null;

              $values['remarks_tmp'] = $values['remarks'].' ('.$values['transaction_code'].')';

              if($values['balance'] >= 0){

                $values['balance'] = fnumber($values['balance'],2);

              }else{

                $values['balance'] = '('.fnumber(($values['balance'] * -1),2).')';

              }

              $data['StudentRegistration'][$key]['StudentLedger'][] = $values;

            }

          }

        }

      }

    }

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'STUDENT LEDGER',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(15,5,'#',1,0,'C');
    $pdf->Cell(55,5,'REFERENCE NO.',1,0,'C');
    $pdf->Cell(50,5,'TRANSACTION DATE',1,0,'C');
    $pdf->Cell(50,5,'DEBIT',1,0,'C');
    $pdf->Cell(50,5,'CREDIT',1,0,'C');
    $pdf->Cell(50,5,'BALANCE',1,0,'C');
    $pdf->Cell(75,5,'TRANSACTION',1,0,'C');
    $pdf->Ln(5);

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $value) {

        $pdf->SetFont("Times", 'B', 10);
        $pdf->Cell(345,5,$value['title'],1,0,'C');
        $pdf->Ln(5);

        if(!empty($value['StudentLedger'])){

          foreach ($value['StudentLedger'] as $keys => $valuex) {

            $pdf->SetFont("Times", '', 10);
            $pdf->Cell(15,5,$keys + 1,1,0,'C');
            $pdf->Cell(55,5,$valuex['primary_refno'],1,0,'C');
            $pdf->Cell(50,5,$valuex['transaction_date'],1,0,'C');
            $pdf->Cell(50,5,fnumber($valuex['debit'],2),1,0,'R');
            $pdf->Cell(50,5,fnumber($valuex['credit'],2),1,0,'R');
            $pdf->Cell(50,5,$valuex['balance'],1,0,'R');
            $pdf->CellFitScale(75,5,$valuex['remarks_tmp'].' ',1,0,'L');
            $pdf->Ln(5);

          }

        }

      }

    }else{

      $pdf->SetFont("Times", '', 10);
      $pdf->Cell(345,5,'No data available.',1,0,'C');
      $pdf->Ln(5);

    }

    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(15,5,'#',1,0,'C');
    $pdf->Cell(55,5,'REFERENCE NO.',1,0,'C');
    $pdf->Cell(50,5,'TRANSACTION DATE',1,0,'C');
    $pdf->Cell(50,5,'DEBIT',1,0,'C');
    $pdf->Cell(50,5,'CREDIT',1,0,'C');
    $pdf->Cell(50,5,'BALANCE',1,0,'C');
    $pdf->Cell(75,5,'TRANSACTION',1,0,'C');
    $pdf->Ln(5);


    $pdf->output();
    exit();
  
  }

  public function qce_admin_faculty(){
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    $college = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Employee.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $college = $collegeData['College']['name'];

    }

    $this->loadModel('QceAdminFaculty');

    $tmpData = $this->QceAdminFaculty->query($this->QceAdminFaculty->getAllEmployee($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Faculy Management - '.$college,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(55,5,'Employee No.',1,0,'C',1);
    $pdf->Cell(275,5,'Employee Name',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,55,275));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $pdf->RowLegal(array(

          $key + 1,

          $data['Employee']['employee_no'],

          $data['Employee']['full_name'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function qce_admin_faculty_results(){

    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

    }

    $conditions['faculty_id'] = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

    }

    $this->loadModel('QceAdminFacultyEvaluation');

    $tmpData = $this->QceAdminFacultyEvaluation->query($this->QceAdminFacultyEvaluation->getAllEvaluation($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');



    $average = array(

      'a1'           => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a2'           => round(Set::extract('0.0.a2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a3'           => round(Set::extract('0.0.a3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a4'           => round(Set::extract('0.0.a4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a5'           => round(Set::extract('0.0.a5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b1'           => round(Set::extract('0.0.b1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b2'           => round(Set::extract('0.0.b2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b3'           => round(Set::extract('0.0.b3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b4'           => round(Set::extract('0.0.b4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b5'           => round(Set::extract('0.0.b5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c1'           => round(Set::extract('0.0.c1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c2'           => round(Set::extract('0.0.c2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c3'           => round(Set::extract('0.0.c3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c4'           => round(Set::extract('0.0.c4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c5'           => round(Set::extract('0.0.c5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd1'           => round(Set::extract('0.0.d1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd2'           => round(Set::extract('0.0.d2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd3'           => round(Set::extract('0.0.d3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd4'           => round(Set::extract('0.0.d4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd5'           => round(Set::extract('0.0.d5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'a'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'b'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'c'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

      'd'            => round(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)),2),

    );

    $average['a'] = (floatval(Set::extract('0.0.a1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.a5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['b'] = (floatval(Set::extract('0.0.b1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.b5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['c'] = (floatval(Set::extract('0.0.c1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.c5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['d'] = (floatval(Set::extract('0.0.d1',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d2',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d3',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d4',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions))) + floatval(Set::extract('0.0.d5',$this->QceAdminFacultyEvaluation->getAllEvaluationAverage($conditions)))) / 5;

    $average['total'] = round((floatval($average['a']) + floatval($average['b']) + floatval($average['c']) + floatval($average['d'])) / 4,2);

    $average['a'] = round($average['a'],2);

    $average['b'] = round($average['b'],2);

    $average['c'] = round($average['c'],2);

    $average['d'] = round($average['d'],2);

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'QCE ADMIN - '.$faculty,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 10);
    $pdf->Cell(0,5,'OVERALL RATING : '.$average['total'].' ('.count($tmpData).') RESULTS',0,0,'L');
    $pdf->Ln(7);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(10,10,'#',1,0,'C');
    $pdf->Cell(50,5,'A',1,0,'C');
    $pdf->Cell(50,5,'B',1,0,'C');
    $pdf->Cell(50,5,'C',1,0,'C');
    $pdf->Cell(50,5,'D',1,0,'C');
    $pdf->Cell(90,10,'COMMENT',1,0,'C');
    $pdf->Cell(45,10,'EVALUATED ON',1,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(10,5,'',0,0,'C');
    $pdf->Cell(10,5,'Q1',1,0,'C');
    $pdf->Cell(10,5,'Q2',1,0,'C');
    $pdf->Cell(10,5,'Q3',1,0,'C');
    $pdf->Cell(10,5,'Q4',1,0,'C');
    $pdf->Cell(10,5,'Q5',1,0,'C');
    $pdf->Cell(10,5,'Q1',1,0,'C');
    $pdf->Cell(10,5,'Q2',1,0,'C');
    $pdf->Cell(10,5,'Q3',1,0,'C');
    $pdf->Cell(10,5,'Q4',1,0,'C');
    $pdf->Cell(10,5,'Q5',1,0,'C');
    $pdf->Cell(10,5,'Q1',1,0,'C');
    $pdf->Cell(10,5,'Q2',1,0,'C');
    $pdf->Cell(10,5,'Q3',1,0,'C');
    $pdf->Cell(10,5,'Q4',1,0,'C');
    $pdf->Cell(10,5,'Q5',1,0,'C');
    $pdf->Cell(10,5,'Q1',1,0,'C');
    $pdf->Cell(10,5,'Q2',1,0,'C');
    $pdf->Cell(10,5,'Q3',1,0,'C');
    $pdf->Cell(10,5,'Q4',1,0,'C');
    $pdf->Cell(10,5,'Q5',1,0,'C');
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,10,90,45));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','C','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $results = explode(",",$datas['QuestionnaireEvaluated']['results']);

        $a1 = 0;$a2 = 0;$a3 = 0;$a4 = 0;$a5 = 0;

        $b1 = 0;$b2 = 0;$b3 = 0;$b4 = 0;$b5 = 0;

        $c1 = 0;$c2 = 0;$c3 = 0;$c4 = 0;$c5 = 0;

        $d1 = 0;$d2 = 0;$d3 = 0;$d4 = 0;$d5 = 0;

        if(!empty($results)){

          foreach ($results as $k => $v) {

            $eval = explode("$",$v);

            $question  = @$eval[0];

            $rating = @$eval[1];

            $type = @$eval[2];

            if($type == 'A'){

              if($question == '1'){

                $a1 = floatval($rating);

              }

              if($question == '2'){

                $a2 = floatval($rating);

              }

              if($question == '3'){

                $a3 = floatval($rating);

              }

              if($question == '4'){

                $a4 = floatval($rating);

              }

              if($question == '5'){

                $a5 = floatval($rating);

              }

            }else if($type == 'B'){

              if($question == '1'){

                $b1 = floatval($rating);

              }

              if($question == '2'){

                $b2 = floatval($rating);

              }

              if($question == '3'){

                $b3 = floatval($rating);

              }

              if($question == '4'){

                $b4 = floatval($rating);

              }

              if($question == '5'){

                $b5 = floatval($rating);

              }

            }else if($type == 'C'){

              if($question == '1'){

                $c1 = floatval($rating);

              }

              if($question == '2'){

                $c2 = floatval($rating);

              }

              if($question == '3'){

                $c3 = floatval($rating);

              }

              if($question == '4'){

                $c4 = floatval($rating);

              }

              if($question == '5'){

                $c5 = floatval($rating);

              }

            }else if($type == 'D'){

              if($question == '1'){

                $d1 = floatval($rating);

              }

              if($question == '2'){

                $d2 = floatval($rating);

              }

              if($question == '3'){

                $d3 = floatval($rating);

              }

              if($question == '4'){

                $d4 = floatval($rating);

              }

              if($question == '5'){

                $d5 = floatval($rating);

              }

            }

          }

        }

        $pdf->RowLegal(array(

          $key + 1,

          $a1,

          $a2,

          $a3,

          $a4,

          $a5,

          $b1,

          $b2,

          $b3,

          $b4,

          $b5,

          $c1,

          $c2,

          $c3,

          $c4,

          $c5,

          $d1,

          $d2,

          $d3,

          $d4,

          $d5,

          $datas['QuestionnaireEvaluated']['comment'],

          fdate($datas['QuestionnaireEvaluated']['created'],'m/d/Y h:i A')

        ));

      }

      $pdf->SetFont("Arial", 'B', 8);
      $pdf->Cell(10,5,'Avg',1,0,'C');
      $pdf->SetFont("Arial", 'I', 8);
      $pdf->Cell(10,5,$average['a1'],1,0,'C');
      $pdf->Cell(10,5,$average['a2'],1,0,'C');
      $pdf->Cell(10,5,$average['a3'],1,0,'C');
      $pdf->Cell(10,5,$average['a4'],1,0,'C');
      $pdf->Cell(10,5,$average['a5'],1,0,'C');
      $pdf->Cell(10,5,$average['b1'],1,0,'C');
      $pdf->Cell(10,5,$average['b2'],1,0,'C');
      $pdf->Cell(10,5,$average['b3'],1,0,'C');
      $pdf->Cell(10,5,$average['b4'],1,0,'C');
      $pdf->Cell(10,5,$average['b5'],1,0,'C');
      $pdf->Cell(10,5,$average['c1'],1,0,'C');
      $pdf->Cell(10,5,$average['c2'],1,0,'C');
      $pdf->Cell(10,5,$average['c3'],1,0,'C');
      $pdf->Cell(10,5,$average['c4'],1,0,'C');
      $pdf->Cell(10,5,$average['c5'],1,0,'C');
      $pdf->Cell(10,5,$average['d1'],1,0,'C');
      $pdf->Cell(10,5,$average['d2'],1,0,'C');
      $pdf->Cell(10,5,$average['d3'],1,0,'C');
      $pdf->Cell(10,5,$average['d4'],1,0,'C');
      $pdf->Cell(10,5,$average['d5'],1,0,'C');
      $pdf->Cell(90,5,'',1,0,'C');
      $pdf->Cell(45,5,'',1,0,'C');
      $pdf->Ln();
      $pdf->Cell(10,5,'',1,0,'C');
      $pdf->SetFont("Arial", 'BI', 8);
      $pdf->Cell(50,5,$average['a'],1,0,'C');
      $pdf->Cell(50,5,$average['b'],1,0,'C');
      $pdf->Cell(50,5,$average['c'],1,0,'C');
      $pdf->Cell(50,5,$average['d'],1,0,'C');
      $pdf->Cell(90,5,'',1,0,'C');
      $pdf->Cell(45,5,'',1,0,'C');
      $pdf->Ln();

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();

  }

  public function qce_admin_faculty_evaluator(){
    
    // default conditions

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

    }

    $conditions['faculty_id'] = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

    }

    $conditions['academic_term_id'] = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

    }

    $conditions['course_id'] = '';

    if (isset($this->request->query['course_id'])) {

      $course_id = $this->request->query['course_id'];

      $conditions['course_id'] = "AND QuestionnaireEvaluated.course_id = $course_id";

    }

    $this->loadModel('QceAdminFacultyEvaluator');

    $tmpData = $this->QceAdminFacultyEvaluator->query($this->QceAdminFacultyEvaluator->getAllEvaluator($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'QCE ADMIN - EVALUATORS',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(55,5,'ID NUMBER',1,0,'C',1);
    $pdf->Cell(275,5,'NAME',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,55,275));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $tmp = $datas['QceAdminFacultyEvaluator'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $tmp['full_name'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function qce_admin_faculty_turnout(){
    
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;
    
    // default conditions

    $conditions = array();

    $conditionsPrint = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

      $conditionsPrint .= '&search='.$search;

    }

    $conditions['college_id'] = '';

    $college = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $conditionsPrint .= '&college_id='.$college_id;

      $collegeData = $this->College->findById($college_id);

      $college = $collegeData['College']['name'];

    }

    $conditions['faculty_id'] = '';

    $no_enrollees = '';

    $faculty = '';

    if (isset($this->request->query['faculty_id'])) {

      $faculty_id = $this->request->query['faculty_id'];

      $conditions['faculty_id'] = "AND QuestionnaireEvaluated.faculty_id = $faculty_id";

      $conditions['no_enrollees'] = "AND ClassSchedule.faculty_id = $faculty_id";

      $conditionsPrint .= '&faculty_id='.$faculty_id;

      $employeeData = $this->Employee->findById($faculty_id);

      $faculty = $employeeData['Employee']['full_name'];

    }

    $conditions['academic_term_id'] = '';

    $acad_no_enrollees = '';

    if (isset($this->request->query['academic_term_id'])) {

      $academic_term_id = $this->request->query['academic_term_id'];

      $conditions['academic_term_id'] = "AND QuestionnaireEvaluated.academic_term_id = $academic_term_id";

      $conditions['acad_no_enrollees'] = "AND CourseSchedule.academic_term_id = $academic_term_id";

      $conditionsPrint .= '&academic_term_id='.$academic_term_id;

    }

    $conditions['course_id'] = '';

    if (isset($this->request->query['course_id'])) {

      $course_id = $this->request->query['course_id'];

      $conditions['course_id'] = "AND QuestionnaireEvaluated.course_id = $course_id";

      $conditionsPrint .= '&course_id='.$course_id;

    }

    $this->loadModel('QceAdminFacultyTurnout');

    $tmpData = $this->QceAdminFacultyTurnout->query($this->QceAdminFacultyTurnout->getAllEvaluator($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'QCE ADMIN - TURNOUT',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'#',1,0,'C',1);
    $pdf->Cell(135,5,'COURSE',1,0,'C',1);
    $pdf->Cell(65,5,'TOTAL NO.OF ENROLLEES',1,0,'C',1);
    $pdf->Cell(65,5,'NO. OF EVALUATORS',1,0,'C',1);
    $pdf->Cell(65,5,'PERCENTAGE TURNOUT',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,135,65,65,65));
    $pdf->SetAligns(array('C','L','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $course_id = $datas['QceAdminFacultyTurnout']['course_id'];

        $enrolees = Set::extract('0.0.no_enrollees',$this->QceAdminFacultyTurnout->query("

          SELECT 

            count(*) as no_enrollees

          FROM 

            subject_lists as SubjectList LEFT JOIN

            course_schedules as CourseSchedule ON SubjectList.course_schedule_id = CourseSchedule.id

          WHERE

            SubjectList.visible = true $no_enrollees $acad_no_enrollees AND

            CourseSchedule.visible = true AND

            SubjectList.active = true AND

            CourseSchedule.course_id = $course_id

        "));

        $academic_term_id = @$conditions['academic_term_id'];

        $college_id = @$conditions['college_id'];

        $faculty_id = @$conditions['faculty_id'];

        $evaluator = Set::extract('0.0.no_evaluator',$this->QceAdminFacultyTurnout->query("

          SELECT

            count(*) as no_evaluator

          FROM

            questionnaire_evaluateds as QuestionnaireEvaluated LEFT JOIN

            students as Student ON Student.id = QuestionnaireEvaluated.student_id LEFT JOIN

            courses as Course on Course.id = QuestionnaireEvaluated.course_id

          WHERE

            QuestionnaireEvaluated.visible = true $college_id $academic_term_id $faculty_id AND

            Student.visible = true AND

            Course.visible = true AND

            Course.id = $course_id

        "));

        $pdf->RowLegal(array(

          $key + 1,

          $datas['QceAdminFacultyTurnout']['course'],

          $enrolees,

          $evaluator,

          round(($evaluator / ($enrolees > 0 ? $enrolees : 1)) * 100,2)

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function student_assessments(){

    $conditions = array();
    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->StudentAssessment->query($this->StudentAssessment->getAllStudentAssessment($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'STUDENT ASSESSMENT',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(20,10,'NO.',1,0,'C',1);
    $pdf->Cell(90,10,'YEAR AND TERM',1,0,'C',1);
    $pdf->Cell(90,10,'TEMPLATE OF FEES',1,0,'C',1);
    $pdf->Cell(70,10,'ACADEMIC TERM',1,0,'C',1);
    $pdf->Cell(70,10,'ASSESS FEE',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(20,90,90,70,70));
    $pdf->SetAligns(array('C','L','L','L','R'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $pdf->RowLegal(array(

          $key + 1,

          $datas['StudentAssessment']['description'],

          $datas['StudentAssessment']['code'],

          $datas['StudentAssessment']['term'],

          fnumber($datas['StudentAssessment']['assess_fee'],2)

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();

  }

  public function print_assessment($id = null){

    $data = $this->StudentRegistration->find('first',array(

      'contain' => array(

        'TableOfFee' => array(

          'TableOfFeeItem' => array(

            'conditions' => array(

              'TableOfFeeItem.visible' => true

            ),

          ),

          'conditions' => array(

            'TableOfFee.visible' => true

          ),

        ),

        'Student' => array(

          'conditions' => array(

            'Student.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'StudentRegistration.visible' => true,

        'StudentRegistration.id' => $id

      ),

    ));
  

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(2,2,2);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "A4", 0);
    $pdf->SetFont("Arial",'',9);
    $pdf->Cell(0,4,'Republic of the Philippines',0,0,'L');
    $pdf->Ln(4);
    $pdf->SetFont("Arial",'B',9);
    $pdf->Cell(0,4,'Bicol University',0,0,'L');
    $pdf->Ln(4);
    $pdf->SetFont("Arial", '', 9);
    $pdf->Cell(0,4,'Legazpi City',0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B', 9);
    $pdf->Cell(0,5,utf8_decode('S T U D E N T  A S S E S S M E N T'),0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", '', 9);
    $pdf->Cell(0,4,'Registration No. : ',0,0,'L');
    $pdf->Ln(4);
    $pdf->Rect(2,$pdf->getY() + 2,205,10);
    $pdf->Cell(3,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(56,5,'STUDENT GENERAL INFORMATION',0,0,'L',1);
    $pdf->Ln(50);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(72,5,'STUDENT GENERAL INFORMATION',0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(100,5,'Student No. :'.$data['Student']['student_no'],0,0,'L');
    $pdf->Cell(100,5,'College :',0,0,'L');
    $pdf->Cell(100,5,'School Year :',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(100,5,'Name :',0,0,'L');
    $pdf->Cell(100,5,'Program :',0,0,'L');
    $pdf->Cell(100,5,'Curriculum :',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(100,5,'Gender :',0,0,'L');
    $pdf->Cell(100,5,'Major :',0,0,'L');
    $pdf->Cell(100,5,'Scholarship :',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(100,5,'Age :',0,0,'L');
    $pdf->Cell(100,5,'Year Level :',0,0,'L');
    $pdf->Ln(10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(72,5,'SUBJECT(S)',0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'C');
    $pdf->Cell(40,5,'Course Code',0,0,'C');
    $pdf->Cell(55,5,'Course Title ',0,0,'C');
    $pdf->Cell(25,5,'Credits Units ',0,0,'C');
    $pdf->Cell(25,5,'Lec Units ',0,0,'C');
    $pdf->Cell(25,5,'Lab Units ',0,0,'C');
    $pdf->Cell(60,5,'Schedule ',0,0,'C');
    $pdf->Cell(60,5,'Faculty ',0,0,'C');
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(30,40,55,25,25,25,60,60,));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(40,5,'TOTALS :',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(72,5,'Assessed Fee',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(72,5,'REGISTRATION ASSESSED FEES',0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(130,5,'Account Code ',0,0,'C');
    $pdf->Cell(130,5,'Amount',0,0,'C');
    $pdf->SetWidths(array(43,130,130));
    $pdf->SetAligns(array('C','C','C'));
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Ln();
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total Payment :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(130,5,'Outstanding Balance :',0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(345,5,'Account Code ',1,0,'C');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(115,5,'First Payment :',1,0,'L');
    $pdf->Cell(115,5,'Second Payment :',1,0,'L');
    $pdf->Cell(115,5,'Third Payment :',1,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(27,5,date('F d, Y'),0,0,'R');
    $pdf->Ln();

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['no_registration'],

          $tmp['student_no'],

          $tmp['student_name'],

          $tmp['college'],

          $tmp['program_name'],

          $tmp['department_name'],

          $tmp['year_level'],

        ));

      }

    }

    $pdf->output();
    exit();
  
  }

  public function assessment_form($id = null){


    $data = $this->StudentRegistration->find('first', array(

      'contain' => array(

        'Student' => array(

          'conditions' => array(

            'Student.visible' => true

          ),

          'CollegeProgram',

          'College',

          'Curriculum'

        ),

        'AcademicTerm',


        'YearLevelTerm'

      ),

      'conditions' => array(

        'StudentRegistration.visible' => true,

        'StudentRegistration.id'      => $id,

      )

    ));

    $student_id = $data['Student']['id'];

    $acad_id = $data['Student']['academic_term_id'];    
    

    $subjects = $this->SubjectList->find('all', array(

      'contain' => array(

        'CourseSchedule' => array(

          'conditions' => array(

            'CourseSchedule.visible' => true

          ),

          'Course'

        ),

      ),

      'conditions' => array(

        'SubjectList.visible' => true,

        'SubjectList.student_id'  => $student_id,

        'SubjectList.academic_term_id'  => $acad_id,

      )

    ));

    $assess = $this->StudentAssessment->find('all', array(

      'contain' => array(

        'AccountFee' => array(

          'conditions' => array(

            'AccountFee.visible' => true

          ),

          'Account'

        ),

      ),

      'conditions' => array(

        'StudentAssessment.visible' => true,

        'StudentAssessment.student_id'  => $student_id,

        'StudentAssessment.term_id'  => $acad_id,

      )

    ));


    $payments = $this->Payment->find('all', array(

      'contain' => array(

        'PaymentDetail' => array(

          'conditions' => array(

            'PaymentDetail.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Payment.visible' => true,

        'Payment.student_id'  => $student_id,

        'Payment.term_id'  => $acad_id,

      )

    ));

    // debug($data);

    // debug($subjects);

    // debug($assess);

    // debug($payments);

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,5,5);
    $pdf->SetFooter(true);
    // $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "Legal", 0);
    $pdf->SetFont("Arial",'',9);
    $pdf->Cell(0,4,'Republic of the Philippines',0,0,'L');
    $pdf->Ln(4);
    $pdf->SetFont("Arial",'B',9);
    $pdf->Cell(0,4,'Bicol University',0,0,'L');
    $pdf->Ln(4);
    $pdf->SetFont("Arial", '', 9);
    $pdf->Cell(0,4,'Legazpi City',0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B', 9);
    $pdf->Cell(0,5,utf8_decode('S T U D E N T  A S S E S S M E N T'),0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", '', 9);
    $pdf->Cell(0,4,'Registration No. : ',0,0,'L');
    $pdf->Ln(4);
    $pdf->Rect(6,$pdf->getY() + 2,343,30);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(56,5,'STUDENT GENERAL INFORMATION',0,0,'L',1);
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Student No. : '. $data['Student']['student_no'],0,0,'L');
    $pdf->Cell(100,5,'College : '. $data['Student']['College']['name'],0,0,'L');
    $pdf->Cell(100,5,'School Year : '. $data['YearLevelTerm']['description'],0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Name : '. $data['Student']['full_name'] ,0,0,'L');
    $pdf->Cell(100,5,'Program : '.$data['Student']['CollegeProgram']['name'],0,0,'L');
    $pdf->Cell(100,5,'Curriculum : '. $data['Student']['Curriculum']['code'],0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Gender : '. $data['Student']['gender'],0,0,'L');
    $pdf->Cell(100,5,'Major :',0,0,'L');
    $pdf->Cell(100,5,'Scholarship :',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $age = date_diff(date_create($data['Student']['date_of_birth']), date_create('today'))->y;
    $pdf->Cell(100,5,'Age : '. $age,0,0,'L');
    $pdf->Cell(100,5,'Year Level : '. $data['YearLevelTerm']['description'],0,0,'L');



    $pdf->Ln(10);
    $pdf->Rect(6,$pdf->getY() + 2,343,30+(count($subjects)*5)+10); // change value of 30, must base on count of subjects
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(21,5,'SUBJECT(S)',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'C');
    $pdf->Cell(40,5,'Course Code',0,0,'C');
    $pdf->Cell(55,5,'Course Title ',0,0,'C');
    $pdf->Cell(25,5,'Credits Units ',0,0,'C');
    $pdf->Cell(25,5,'Lec Units ',0,0,'C');
    $pdf->Cell(25,5,'Lab Units ',0,0,'C');
    $pdf->Cell(60,5,'Schedule ',0,0,'C');
    $pdf->Cell(60,5,'Faculty ',0,0,'C');

    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(30,40,55,25,25,25,60,60,));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
    $cred = 0;
    $lec = 0;
    $lab = 0;
    if(!empty($subjects)){

      foreach ($subjects as $key => $item){

        $pdf->RowLegalNoBorder  (array(

          '',

          $item['CourseSchedule']['Course']['code'],

          $item['CourseSchedule']['Course']['title'],

          $item['CourseSchedule']['Course']['credit_unit'],

          $item['CourseSchedule']['Course']['lecture_unit'],

          $item['CourseSchedule']['Course']['laboratory_unit'],

          '',

          $item['CourseSchedule']['faculty_name'],

        ));

        $cred += $item['CourseSchedule']['Course']['credit_unit'];
        $lec += $item['CourseSchedule']['Course']['lecture_unit'];
        $lab += $item['CourseSchedule']['Course']['laboratory_unit'];

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(20,5,'TOTALS :',0,0,'C');
    $pdf->SetFont("Arial", 'B', 10);
    $pdf->Cell(25,5,'SUBJECTS: ' .(count($subjects)),0,0,'L');
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(35,5,'CREDIT UNITS: '.$cred,0,0,'L');
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(40,5,'LECTURE UNITS: '.$lec,0,0,'L');
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(30,5,'LABORATORY UNITS: '.$lab,0,0,'L');
    
    // $pdf->Ln(20);
    $pdf->AddPage("L", "Legal", 0);
    $pdf->Rect(6,$pdf->getY() + 2,343,90); // change value of 90, must base on count of assessed fees
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(56,5,'REGISTRATION ASSESSED FEES',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(72,5,'Assessed Fee',0,0,'L');
    $pdf->Ln();
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(130,5,'Account Code ',0,0,'C');
    $pdf->Cell(130,5,'Amount',0,0,'C');
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(43,130,130));
    $pdf->SetAligns(array('C','C','C'));

    $total = 0.00;

     if(!empty($assess)){

      foreach ($assess as $key => $item){

        $pdf->RowLegalNoBorder  (array(

          '',

          $item['AccountFee']['Account']['code'].' : '.$item['AccountFee']['Account']['name'],

          $item['AccountFee']['amount'],

        ));

        $total+=$item['AccountFee']['amount'];

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }
    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 10);
    $pdf->Ln();
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(20,5,'Total :',0,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(110,5,fnumber($total,2),0,0,'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(30,5,'Total Payment :',0,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(100,5,fnumber($data['StudentRegistration']['actual_payment'],2),0,0,'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(43,5,'',0,0,'L');
    $pdf->Cell(40,5,'Outstanding Balance :',0,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(90,5,fnumber($data['StudentRegistration']['outstanding_balance'],2),0,0,'L');
    $pdf->Ln(10);

    $pdf->Cell(5,5,'',0,0,'L');

    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(334.5,5,'Partial Payment Breakdown',1,0,'C');
    $pdf->Ln();

    $fir = 0.00;
    $sec = 0.00;
    $thi = 0.00;


    if(!empty($payments)){

      foreach ($payments as $key => $item){

        foreach ($item['PaymentDetail'] as $k => $p){

          $fir += $p['first_payment'];
          $sec += $p['second_payment'];
          $thi += $p['third_payment'];


        }

      }

    }

    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(25,5,'First Payment :',1,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(86.5,5,fnumber($fir,2),1,0,'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30,5,'Second Payment :',1,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(81.5,5,fnumber($sec,2),1,0,'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30,5,'Third Payment :',1,0,'L');
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(81.5,5,fnumber($thi,2),1,0,'L');

    $pdf->Ln();

   

    $pdf->output();
    exit();
  
  }

  public function report_of_grade($id = null){

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,5,5);
    $pdf->SetFooter(true);
    // $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "Legal", 0);
    $pdf->SetFont("Arial",'',9);
    $pdf->Cell(0,4,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(4);
    $pdf->SetFont("Arial",'B',9);
    $pdf->Cell(0,4,'Bicol University',0,0,'C');
    $pdf->Ln(4);
    $pdf->SetFont("Arial", '', 9);
    $pdf->Cell(0,4,'Legazpi City',0,0,'C');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'BU', 9);
    $pdf->Cell(0,5,'REPORT OF GRADES',0,0,'C');
    $pdf->Ln(8);

    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'Name',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'Student No.',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');

    $pdf->Ln(5);

    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'Gender',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'School Year',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');

    $pdf->Ln(5);

    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'College',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'Year Level',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');

    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'Program',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(200,5,'',0,0,'L');

    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(40,10,'CODE',1,0,'C');
    $pdf->Cell(130,10,'SUBJECT TITLE',1,0,'C');
    $pdf->Cell(90,5,"GRADES",1,0,'C');
    $pdf->Cell(30,10,"CREDIT UNITS",1,0,'C');
    $pdf->Cell(50,10,"REMARKS",1,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(170,5,'',0,0,'C');
    $pdf->Cell(30,5,'MIDTERM','LBR',0,'C');
    $pdf->Cell(30,5,'FINAL','LBR',0,'C');
    $pdf->Cell(30,5,'RE-EX','LBR',0,'C');
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(40,130,30,30,30,30,50));
    $pdf->SetAligns(array('C','C','L','L','L','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $pdf->RowLegal(array(

          '',

          '',

          '',

          '',

          '',

          '',

          '',

        ));

      }

    }else{

      $pdf->Cell(340,5,'No data available.',1,1,'C');

    }

   

    $pdf->output();
    exit();
  
  }
  

  public function clearance_list(){

    $conditions = array();

    $conditions['student_id'] = '';

    if(!is_null($this->Session->read('Auth.User.studentId'))){

      $student_id = $this->Session->read('Auth.User.studentId');
      
      $conditions['student_id'] = "AND Account.student_id = $student_id";

    }

    $tmpData = $this->Account->query($this->Account->getAllAccount($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'STUDENT ACCOUNTABILITY CLEARANCE',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,10,'NO.',1,0,'C',1);
    $pdf->Cell(80,10,'ACCOUNTABILITY',1,0,'C',1);
    $pdf->Cell(50,10,'DATE CREATED',1,0,'C',1);
    $pdf->Cell(50,10,'STATUS',1,0,'C',1);
    $pdf->Cell(75,10,'HELD BY',1,0,'C',1);
    $pdf->Cell(75,10,'UNIT',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,80,50,50,75,75));
    $pdf->SetAligns(array('C','L','C','C','L','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $datas){

        $pdf->RowLegal(array(

          $key + 1,

          $datas['Account']['remarks'],

          fdate($datas['Account']['created'],'m/d/Y H:i A'),

          $datas['ClearanceStatus']['status'],

          $datas['User']['full_name'],

          $datas['User']['role']

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();

  }

  public function add_course(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $this->loadModel('AddCourse');

    $tmpData = $this->AddCourse->query($this->AddCourse->getAllStudent($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Student Details Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(25,5,'Student No.',1,0,'C',1);
    $pdf->Cell(25,5,'Last Name',1,0,'C',1);
    $pdf->Cell(30,5,'First Name',1,0,'C',1);
    $pdf->Cell(25,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(35,5,'College',1,0,'C',1);
    $pdf->Cell(35,5,'Program',1,0,'C',1);
    $pdf->Cell(35,5,'Department',1,0,'C',1);
    $pdf->Cell(30,5,'Year Level',1,0,'C',1);
    $pdf->Cell(30,5,'# of Registration',1,0,'C',1);
    $pdf->Cell(30,5,'Regular',1,0,'C',1);
    $pdf->Cell(30,5,'Active',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,25,30,25,35,35,35,30,30,30,30));
    $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Student'];

        if($tmp['regular_yes']){

          $regular  = 'True';

        }else{

          $regular  = 'False';

        }

        if($tmp['active']){

          $active  = 'True';

        }else{

          $active  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $tmp['last_name'],

          $tmp['first_name'],

          $tmp['middle_name'],

          $tmp['c_name'],

          $tmp['program_name'],

          $tmp['department_name'],

          $tmp['year_level'],

          $tmp['no_registration'],

          $regular,

          $active

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function student_subject_list(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $this->loadModel('StudentSubjectList');

    $tmpData = $this->StudentSubjectList->query($this->StudentSubjectList->getAllStudent($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Student Details Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(25,5,'Student No.',1,0,'C',1);
    $pdf->Cell(25,5,'Last Name',1,0,'C',1);
    $pdf->Cell(30,5,'First Name',1,0,'C',1);
    $pdf->Cell(25,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(35,5,'College',1,0,'C',1);
    $pdf->Cell(35,5,'Program',1,0,'C',1);
    $pdf->Cell(35,5,'Department',1,0,'C',1);
    $pdf->Cell(30,5,'Year Level',1,0,'C',1);
    $pdf->Cell(30,5,'# of Registration',1,0,'C',1);
    $pdf->Cell(30,5,'Regular',1,0,'C',1);
    $pdf->Cell(30,5,'Active',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,25,30,25,35,35,35,30,30,30,30));
    $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Student'];

        if($tmp['regular_yes']){

          $regular  = 'True';

        }else{

          $regular  = 'False';

        }

        if($tmp['active']){

          $active  = 'True';

        }else{

          $active  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $tmp['last_name'],

          $tmp['first_name'],

          $tmp['middle_name'],

          $tmp['c_name'],

          $tmp['program_name'],

          $tmp['department_name'],

          $tmp['year_level'],

          $tmp['no_registration'],

          $regular,

          $active

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function student_subject_list_view($id = null){

    $preConn['PreregistrationSubject.visible'] = true;

    if(isset($this->request->query['academic_term_id'])){

      $academic_term_id = $this->request->query['academic_term_id'];

      $preConn['PreregistrationSubject.academic_term_id'] = $academic_term_id;
    
    }

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'PreregistrationSubject' => array(
        
          'Course' => array(

            'conditions' => array(

              'Course.visible' => true

            ),

          ),
        
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true

            ),

          ),
        
          'CourseSchedule' => array(

            'conditions' => array(

              'CourseSchedule.visible' => true,

              'CourseSchedule.active' => true

            ),

          ),

          'conditions' => $preConn,

        ),
        
        'CollegeDepartmentProgram' => array(
        
          'CollegeDepartment' => array(
        
            'Department' => array(

              'conditions' => array(

                'Department.visible' => true,

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true,

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    $data['Student']['date_of_birth'] = !is_null($data['Student']['date_of_birth'])? date('m/d/Y', strtotime($data['Student']['date_of_birth'])):null;

    if(!empty($data['PreregistrationSubject'])){

      foreach ($data['PreregistrationSubject'] as $key => $value) {
        
        if(is_null($value['course_schedule_id'])){

          $data['PreregistrationSubject'][$key]['course_schedule_id'] = 'NULL';

        }else{

          $data['PreregistrationSubject'][$key]['course_schedule_id'] = $value['CourseSchedule']['class_name'];

        }
        
        if(is_null($value['course_id'])){

          $data['PreregistrationSubject'][$key]['course_code'] = 'NULL';

          $data['PreregistrationSubject'][$key]['course_title'] = 'NULL';
          
        }else{

          $data['PreregistrationSubject'][$key]['course_code'] = $value['Course']['code'];

          $data['PreregistrationSubject'][$key]['course_title'] = $value['Course']['title'];

        }

        $data['PreregistrationSubject'][$key]['academic_term'] = @$value['AcademicTerm']['school_year'].' - '.@$value['AcademicTerm']['semester'];

      }

    }

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->AddPage("P", "A4", 0);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'College : '.@$data['College']['code'].' - '.@$data['College']['name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Student No. : '.@$data['Student']['student_no'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Student Name : '.@$data['Student']['full_name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Program : '.@$data['CollegeProgram']['code'].' :: '.@$data['CollegeProgram']['name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Year Level : '.@$data['Student']['year_level'],0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->Cell(10,10,'#',1,0,'C');
    $pdf->Cell(30,5,'Subject','LTR',0,'C');
    $pdf->Cell(30,5,'Class Name and','LTR',0,'C');
    $pdf->Cell(35,5,'Course','LTR',0,'C');
    $pdf->Cell(50,5,'Course','LTR',0,'C');
    $pdf->Cell(40,5,'Academic','LTR',0,'C');
    $pdf->Ln(5);
    $pdf->Cell(10,5,'',0,0,'C');
    $pdf->Cell(30,5,'List ID','LBR',0,'C');
    $pdf->Cell(30,5,'Course Schedule ID','LBR',0,'C');
    $pdf->Cell(35,5,'Code','LBR',0,'C');
    $pdf->Cell(50,5,'Title','LBR',0,'C');
    $pdf->Cell(40,5,'Term','LBR',0,'C');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10,30,30,35,50,40));
    $pdf->SetAligns(array('C','C','C','C','L','C'));

    if(!empty($data['PreregistrationSubject'])){

      foreach ($data['PreregistrationSubject'] as $key => $data){

        $pdf->RowA4Por(array(

          $key + 1,

          $data['id'],

          $data['course_schedule_id'],

          $data['course_code'],

          $data['course_title'],

          $data['academic_term'],

        ));

      }

    }else{

      $pdf->Cell(195,5,'No data available.',1,1,'C');

    }

    $pdf->Ln(5);
    $pdf->output();
    exit();

  }

  public function admin_student_registrations(){

    $conditions = array();

    $header = '';

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = strtolower($search);

      $header .= ' SEARCH : '.$search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $search_date = $this->request->query['date'];

      $conditions['date'] = " AND DATE(Student.created) = '$search_date'"; 

      $header .= ' DATE : '.fdate($search_date,'F d, Y');

    }  

    //advance search

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate']; 

      $end = $this->request->query['endDate'];

      $conditions['date'] = " AND DATE(Student.created) >= '$start' AND DATE(Student.created) <= '$end'";

      $header .= ' RANGE : '.fdate($start,'F d, Y').' - '.fdate($end,'F d, Y');

    }

    $conditions['college_id'] = '';

    if (isset($this->request->query['college_id'])) {

      $college_id = $this->request->query['college_id'];

      $conditions['college_id'] = "AND Student.college_id = $college_id";

      $collegeData = $this->College->findById($college_id);

      $header .= ' COLLEGE : '.$collegeData['College']['name'];

    }

    $conditions['degree_id'] = '';

    if (isset($this->request->query['degree_id'])) {

      $degree_id = $this->request->query['degree_id'];

      $conditions['degree_id'] = "AND Student.degree_id = $degree_id";

      $degreeData = $this->Degree->findById($degree_id);

      $header .= ' DEGREE : '.$degreeData['Degree']['name'];

    }

    $this->loadModel('AdminStudentRegistration');

    $tmpData = $this->AdminStudentRegistration->query($this->AdminStudentRegistration->getAllStudent($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'Student Details Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(25,5,'Student No.',1,0,'C',1);
    $pdf->Cell(25,5,'Last Name',1,0,'C',1);
    $pdf->Cell(30,5,'First Name',1,0,'C',1);
    $pdf->Cell(25,5,'Middle Name',1,0,'C',1);
    $pdf->Cell(35,5,'College',1,0,'C',1);
    $pdf->Cell(35,5,'Program',1,0,'C',1);
    $pdf->Cell(35,5,'Department',1,0,'C',1);
    $pdf->Cell(30,5,'Year Level',1,0,'C',1);
    $pdf->Cell(30,5,'# of Registration',1,0,'C',1);
    $pdf->Cell(30,5,'Regular',1,0,'C',1);
    $pdf->Cell(30,5,'Active',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,25,30,25,35,35,35,30,30,30,30));
    $pdf->SetAligns(array('C','C','L','L','L','L','L','L','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Student'];

        if($tmp['regular_yes']){

          $regular  = 'True';

        }else{

          $regular  = 'False';

        }

        if($tmp['active']){

          $active  = 'True';

        }else{

          $active  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_no'],

          $tmp['last_name'],

          $tmp['first_name'],

          $tmp['middle_name'],

          $tmp['c_name'],

          $tmp['program_name'],

          $tmp['department_name'],

          $tmp['year_level'],

          $tmp['no_registration'],

          $regular,

          $active

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function admin_student_registrations_view($id = null){

    $data = $this->Student->find('first', array(

      'contain' => array(
        
        'StudentProfile' => array(

          'conditions' => array(

            'StudentProfile.visible' => true

          ),

        ),
        
        'College' => array(
        
          'Campus' => array(

            'conditions' => array(

              'Campus.visible' => true

            ),

          ),

          'conditions' => array(

            'College.visible' => true

          ),

        ),
        
        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),
        
        'StudentMonthlyFamilyIncome' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'Degree' => array(

          'conditions' => array(

            'StudentMonthlyFamilyIncome.visible' => true

          ),

        ),
        
        'StudentRegistration' => array(
      
          'YearLevelTerm' => array(

            'conditions' => array(

              'YearLevelTerm.visible' => true,

            ),

          ),
      
          'TableOfFee' => array(

            'conditions' => array(

              'TableOfFee.visible' => true,

            ),

          ),
      
          'AcademicTerm' => array(

            'conditions' => array(

              'AcademicTerm.visible' => true,

            ),

          ),

          'conditions' => array(

            'StudentRegistration.visible' => true,

          ),

        ),
        
        'CollegeDepartmentProgram' => array(
        
          'CollegeDepartment' => array(
        
            'Department' => array(

              'conditions' => array(

                'Department.visible' => true,

              ),

            ),

            'conditions' => array(

              'CollegeDepartment.visible' => true,

            ),

          ),

          'conditions' => array(

            'CollegeDepartmentProgram.visible' => true

          ),

        ),

        'CollegeProgram' => array(

          'conditions' => array(

            'CollegeProgram.visible' => true

          ),

        ),

        'Curriculum' => array(

          'conditions' => array(

            'Curriculum.visible' => true

          ),

        ),

      ),

      'conditions' => array(

        'Student.visible' => true,

        'Student.id'      => $id,

      )

    ));

    $data['Student']['date_of_birth'] = !is_null($data['Student']['date_of_birth'])? date('m/d/Y', strtotime($data['Student']['date_of_birth'])):null;

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $value) {

        if($value['year_level'] == 1){
  
          $data['StudentRegistration'][$key]['year_term'] = 'First Year'.' '.@$value['AcademicTerm']['semester'];
          
        }elseif($value['year_level'] == 2){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Second Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 3){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Third Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 4){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Fourth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 5){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Fifth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 6){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Sixth Year'.' '.@$value['AcademicTerm']['semester'];

        }elseif($value['year_level'] == 7){
  
          $data['StudentRegistration'][$key]['year_term'] = 'Seventh Year'.' '.@$value['AcademicTerm']['semester'];

        }
  
        $data['StudentRegistration'][$key]['template'] = $value['TableOfFee']['code'];

        $data['StudentRegistration'][$key]['academic_term'] = @$value['AcademicTerm']['school_year'].' - '.@$value['AcademicTerm']['semester'];

        if($value['outstanding_balance'] < 0){
  
          $data['StudentRegistration'][$key]['balance'] = -1 * float($value['outstanding_balance']);
          
        }else{
  
          $data['StudentRegistration'][$key]['balance'] = $value['outstanding_balance'];

        }

        if($value['transaction_type_id'] == 1){

          $scholar = $this->ScholarshipTagging->find('first',array(

            'contain' => array(

              'ScholarshipSub' => array(

                'conditions' => array(

                  'ScholarshipSub.visible' => true,

                ),

              ),

            ),

            'conditions' => array(

              'ScholarshipTagging.visible' => true,

              'ScholarshipTagging.student_id' => $id,

              'ScholarshipTagging.academic_term_id' => $value['academic_term_id']

            ),

          ));

          if(empty($scholar)){

            $sc = '-';

          }else{

            $sc = $scholar['ScholarshipSub']['subtype_name'];

          }

        }else{

          $sc = '-';

        }
  
        $data['StudentRegistration'][$key]['scholar'] = $sc;

      }

    }

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->AddPage("L", "A4", 0);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'College : '.@$data['College']['code'].' - '.@$data['College']['name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Student No. : '.@$data['Student']['student_no'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Student Name : '.@$data['Student']['full_name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Program : '.@$data['CollegeProgram']['code'].' :: '.@$data['CollegeProgram']['name'],0,0,'L');
    $pdf->Ln(8);
    $pdf->SetFont("Arial", 'B',9);
    $pdf->Cell(0,5,'Year Level : '.@$data['Student']['year_level'],0,0,'L');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->Cell(10,10,'#',1,0,'C');
    $pdf->Cell(25,10,'RegID',1,0,'C');
    $pdf->Cell(30,10,'Year and Term',1,0,'C');
    $pdf->Cell(32,5,'Template of','LTR',0,'C');
    $pdf->Cell(40,5,'Academic','LTR',0,'C');
    $pdf->Cell(30,10,'Ref. No.',1,0,'C');
    $pdf->Cell(30,10,'Assess Fee',1,0,'C');
    $pdf->Cell(30,5,'Actual','LTR',0,'C');
    $pdf->Cell(30,5,'Outstanding','LTR',0,'C');
    $pdf->Cell(30,10,'Scholarship',1,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(65,5,'',0,0,'C');
    $pdf->Cell(32,5,'Fees','LBR',0,'C');
    $pdf->Cell(40,5,'Term','LBR',0,'C');
    $pdf->Cell(30,5,'',0,0,'C');
    $pdf->Cell(30,5,'',0,0,'C');
    $pdf->Cell(30,5,'Payment','LBR',0,'C');
    $pdf->Cell(30,5,'Balance','LBR',0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10,25,30,32,40,30,30,30,30,30));
    $pdf->SetAligns(array('C','C','C','C','L','C','R','R','L','C'));

    if(!empty($data['StudentRegistration'])){

      foreach ($data['StudentRegistration'] as $key => $datas){

        $pdf->RowA4(array(

          $key + 1,

          @$datas['id'],

          @$datas['year_term'],

          @$datas['template'],

          @$datas['academic_term'],

          @$datas['payment_refno'],

          fnumber(@$datas['assess_fee'],2),

          fnumber(@$datas['actual_payment'],2),

          fnumber(@$datas['balance'],2),

          @$datas['scholar'],

        ));

      }

    }else{

      $pdf->Cell(195,5,'No data available.',1,1,'C');

    }

    $pdf->Ln(5);
    $pdf->output();
    exit();

  }

  public function logs(){
  
    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    // default conditions

    $this->UserLog->recursive = 0;

    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $conditions['search'] = $search;

    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND DATE(UserLog.created) = '$date'"; 

    }  

    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate'])); 

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND DATE(UserLog.created) >= '$start' AND DATE(UserLog.created) <= '$end'";

    }

    $tmpData = $this->UserLog->query($this->UserLog->getAllLogs($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10,10,10);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "Legal", 0);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',5,10,25 ,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'User Logs Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(10,5,'#',1,0,'C',1);
    $pdf->Cell(35,5,'DATE AND TIME',1,0,'C',1);
    $pdf->Cell(35,5,'FULL NAME',1,0,'C',1);
    $pdf->Cell(30,5,'ACTION',1,0,'C',1);
    $pdf->Cell(25,5,'REFERENCE NO',1,0,'C',1);
    $pdf->Cell(60,5,'DESCRIPTION',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10,35,35,30,25,60));
    $pdf->SetAligns(array('C','C','C','C','C','L'));

    if(!empty($tmpData)){

      $count = 0;

      foreach ($tmpData as $key => $data){

        $tmp = $data['UserLog'];

        $user = $data['User'];

        $pdf->Row2(array(

          $key + 1,

          date('M d, Y h:i:s A', strtotime($tmp['created'])),

          strtoupper($user['first_name'].' '.$user['middle_name'].' '.$user['last_name']),

          strtoupper($tmp['action']),

          strtoupper($tmp['code']),

          strtoupper($tmp['description']),

        ));

      }

    }else{

      $pdf->Cell(195,5,'No data available.',1,1,'C');

    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23,5,'Prepared By:',0,0,'L');
    $pdf->Cell(165,5,$this->Session->read('Auth.User.name'),0,0,'L');

    $pdf->output();
    exit();
  
  }

  public function student_log(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->StudentLog->query($this->StudentLog->getAllStudentLog($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/zam.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'STUDENT LOG',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(100,5,'Student Name',1,0,'C',1);
    $pdf->Cell(65,5,'Date',1,0,'C',1);
    $pdf->Cell(65,5,'Time',1,0,'C',1);
    $pdf->Cell(100,5,'Concern',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,100,65,65,100));
    $pdf->SetAligns(array('C','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['StudentLog'];


        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_name'],

          $tmp['date'],

          $tmp['time'],

          $tmp['concern'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function counseling_intake(){

    $conditions = array();

    $conditions['search'] = '';

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

    }

    $tmpData = $this->CounselingIntake->query($this->CounselingIntake->getAllCounselingIntake($conditions));

    $full_name = $this->Session->read('Auth.User.first_name').' '.$this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(true);
    $pdf->footerSystem = true;
    $pdf->AliasNbPages();
    $pdf->AddPage("L", "legal", 0);
    $pdf->Image($this->serverUrl() .'/assets/img/zam.png',85,10,25,25);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'Republic of the Philippines',0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,strtoupper($this->Global->Settings('lgu_name')),0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Times", '', 12);
    $pdf->Cell(0,5,$this->Global->Settings('address'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('telephone'),0,0,'C');
    $pdf->Ln(5);
    $pdf->Cell(0,5,$this->Global->Settings('website').' Email: '.$this->Global->Settings('email'),0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 12);
    $pdf->Cell(0,5,'COUNSELING INTAKE',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(100,5,'Student Name',1,0,'C',1);
    $pdf->Cell(65,5,'Yeal Level',1,0,'C',1);
    $pdf->Cell(65,5,'Current Address',1,0,'C',1);
    $pdf->Cell(100,5,'Contact no.',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,100,65,65,100));
    $pdf->SetAligns(array('C','L','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CounselingIntake'];


        $pdf->RowLegal(array(

          $key + 1,

          $tmp['student_name'],

          $tmp['year_level_term'],

          $tmp['address'],

          $tmp['contact_no'],

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function faculty_report_of_grades($id = null){

    $data = $this->CourseSchedule->find('first', array(

      'conditions' => array(

        'CourseSchedule.visible' => true,

        'CourseSchedule.id' => $id

      )

    ));

    $course = $this->Course->findById($data['CourseSchedule']['course_id']);

    $academic_term = $this->AcademicTerm->findById($data['CourseSchedule']['academic_term_id']);

    $tmp = $this->SubjectList->query("

      SELECT 

        SubjectList.*,

        CONCAT(IFNULL(Student.last_name,''),', ',IFNULL(Student.first_name,''),' ',IFNULL(LEFT(Student.middle_name, 1),'')) as full_name

      FROM  

        subject_lists as SubjectList LEFT JOIN 

        students as Student ON Student.id = SubjectList.student_id

      WHERE 

        Student.visible = true AND 

        SubjectList.visible = true AND 

        SubjectList.course_schedule_id = $id

      ORDER BY 

        full_name ASC

    ");

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(5,10,5);
    $pdf->SetFooter(false);
    $pdf->footerSystem = false;
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->SetFont("Arial", '', 6);
    $y = $pdf->GetY();
    $pdf->MultiCell(35,3,"(To be prepared in 3 copies; Original for the University Registrar, duplicate and     triplicate copies for the Colllege Registrar)",0,'L',0);
    $pdf->SetXY(0,$y);
    $pdf->SetFont("Times", '', 8);
    $pdf->Cell(0,5,'Republic of the Philippines',0,1,'C');
    $pdf->SetX(0);
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0,5,'BICOL UNIVERSITY',0,1,'C');
    $pdf->SetX(0);
    $pdf->SetFont("Times", '', 8);
    $pdf->Cell(0,5,'Legazpi City',0,1,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 10);
    $pdf->Cell(0,5,'REPORT OF GRADES',0,1,'C');
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(25,5,'Course Code :',0,0,'L');
    $pdf->Cell(90,5,$course['Course']['code'],0,0,'L');
    $pdf->Line(31,$pdf->getY()+4,120,$pdf->getY()+4);
    $pdf->Cell(11,5,'Units :',0,0,'L');
    $pdf->Cell(35,5,$course['Course']['credit_unit'],0,0,'L');
    $pdf->Line(132,$pdf->getY()+4,165,$pdf->getY()+4);
    $pdf->Cell(20,5,'School Year :',0,0,'L');
    $pdf->Cell(50,5,$academic_term['AcademicTerm']['school_year'],0,0,'L');
    $pdf->Ln();
    $pdf->Cell(25,5,'Descriptive Title :',0,0,'L');
    $pdf->Cell(90,5,$course['Course']['description'],0,0,'L');
    $pdf->Line(31,$pdf->getY()+4,120,$pdf->getY()+4);
    $pdf->Cell(11,10,'Time :',0,0,'L');
    $pdf->Cell(35,10,'',0,0,'L');
    $pdf->Line(132,$pdf->getY()+7,165,$pdf->getY()+7);

    

    $check1 = '';
    $check2 = '';
    $check3 = '';

    if($academic_term['AcademicTerm']['semester'] == '1st Semester'){

      $check1 = 8;

    }elseif($academic_term['AcademicTerm']['semester'] == '2nd Semester'){

      $check2 = 8;

    }elseif($academic_term['AcademicTerm']['semester'] == 'Summer'){

      $check3 = 8;

    }

    $pdf->Cell(1,5,'[    ]',0,0,'L');
    $pdf->SetFont('ZapfDingbats','', 10);
    $pdf->Cell(5,5,$check1,0,0,'L');
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(50,5,'1st Semester',0,0,'L');

    $pdf->Ln();
    $pdf->Cell(25,5,'Course & Year :',0,0,'L');
    $pdf->Cell(90,5,$course['Course']['title'].' - '.$academic_term['AcademicTerm']['school_year'],0,0,'L');
    $pdf->Line(31,$pdf->getY()+4,120,$pdf->getY()+4);
    $pdf->Cell(11,15,'Days :',0,0,'L');
    $pdf->Cell(35,15,'',0,0,'L');
    $pdf->Line(132,$pdf->getY()+9,165,$pdf->getY()+9);
    $pdf->Cell(1,5,'[    ]',0,0,'L');
    $pdf->SetFont('ZapfDingbats','', 10);
    $pdf->Cell(5,5,$check2,0,0,'L');
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(50,5,'2nd Semester',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(25,5,'Major & Section :',0,0,'L');
    $pdf->Cell(90,5,'',0,0,'L');
    $pdf->Line(31,$pdf->getY()+4,120,$pdf->getY()+4);
    $pdf->Cell(46,5,'',0,0,'L');
    $pdf->Cell(1,5,'[    ]',0,0,'L');
    $pdf->SetFont('ZapfDingbats','', 10);
    $pdf->Cell(5,5,$check3,0,0,'L');
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(50,5,'Summer',0,0,'L');
    $pdf->Ln(15);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->Cell(100,5,'Print Names',1,0,'C',0);
    $pdf->Cell(60,5,'Grades',1,0,'C',0);
    $pdf->Cell(45,13,'REMARKS',1,0,'C',0);
    $pdf->Ln(5);
    $pdf->SetFont("Arial", '', 7);
    $pdf->Cell(45,8,'(Family)','LBT',0,'C',0);
    $pdf->Cell(45,8,'(Given)','BT',0,'C',0);
    $pdf->Cell(10,8,'(M.I.)','BTR',0,'C',0);
    $pdf->Cell(20,8,'MID-TERM',1,0,'C',0);
    $pdf->Cell(20,4,'TENTATIVE ','',0,'C',0);
    $pdf->Cell(20,8,'FINAL',1,0,'C',0);
    $pdf->Ln(4);
    $pdf->Cell(120,4,' ','',0,'C',0);
    $pdf->Cell(20,4,'RATING ','B',0,'C',0);
    $pdf->SetFont("Arial", '', 8);
    $pdf->Ln(4);
    $pdf->SetWidths(array(100,20,20,20,45));
    $pdf->SetAligns(array('L','C','L','L','C'));

    if(!empty($tmp)){

      foreach ($tmp as $key => $datas){

        $pdf->RowLegal(array(

          $datas[0]['full_name'],

          '',

          '',

          '',

          '',

        ));

      }

      $pdf->Cell(205,4,'*** nothing follows ***',1,0,'C',0);

    }else{

      $pdf->Cell(205,5,'No data available.',1,1,'C');

    }

    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'B', 7);
    $pdf->Cell(45,5,'Grading System',0,1,'L',0);
    $pdf->SetFont("Arial", '', 7);
    $pdf->Cell(45,4,'1.0 -- 99-100%; 1.1 -- 98%; 1.2 -- 97%; 1.3 -- 96%; 1.4 -- 95% (Outstanding); 1.5 -- 94%;',0,1,'L',0);
    $pdf->Cell(45,4,'1.6 -- 93%; 1.7--92%(Superior); 1.8 -- 91%; 1.9 -- 90%; 2.0 -- 89%; 2.1 -- 88%; 2.2 -- 87%;',0,1,'L',0);
    $pdf->Cell(45,4,'2.3 -- 86%; 2.4--85%(Very Satisfactory); 2.5--84%; 2.6 -- 82-83%; 2.7 -- 80-81%(Satisfactory);',0,1,'L',0);
    $pdf->Cell(45,4,'2.8 -- 78-79%; 2.9 -- 76-77%; 3.0 -- 75%(Fair); 3.1-4.0 CONDITIONAL FAILURE (Lowest Possible',0,1,'L',0);
    $pdf->Cell(45,4,'Mid-Term Rating) 5.0 -- Failure; Inc. -- INCOMPLETE',0,1,'L',0);

    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->Cell(123,5,'',0,0,'L',0);
    $pdf->Line(115,$pdf->getY()+4,190,$pdf->getY()+4);
    $pdf->Cell(50,5,'LUISA RAGUERO',0,0,'C',0);

    $pdf->Ln(4);
    $pdf->SetFont("Arial", '', 7);
    $pdf->Cell(123,5,'',0,0,'L',0);
    $pdf->Cell(50,5,"Instructor's Professor 's Signature",0,0,'C',0);
    $pdf->Ln(3);
    $pdf->Cell(123,5,'',0,0,'L',0);
    $pdf->Cell(50,5,"over printed name",0,0,'C',0);

    $pdf->Ln(15);
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(110,5,'',0,0,'L',0);
    $pdf->Cell(50,5,"RECEIVED BY:",0,0,'L',0);
    $pdf->Cell(50,5,"",0,0,'L',0);
    $pdf->Line(140,$pdf->getY()+4,190,$pdf->getY()+4);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->Cell(110,5,'',0,0,'L',0);
    $pdf->Cell(50,5,"DATE:",0,0,'L',0);
    $pdf->Cell(50,5,"",0,0,'L',0);
    $pdf->Line(140,$pdf->getY()+4,190,$pdf->getY()+4);

    $pdf->output();
    exit();
  
  }

}