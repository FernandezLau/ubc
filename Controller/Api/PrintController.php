<?php

class PrintController extends AppController {

  public $uses = array(

    'Course',

    'Campus',

    'College',
    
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

    'AccountClassification'

  );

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
    $pdf->Cell(0,5,'College Management',0,0,'C');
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
    $pdf->Cell(0,5,'College Management',0,0,'C');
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
    $pdf->Cell(25,5,'Code',1,0,'C',1);
    $pdf->Cell(50,5,'Name',1,0,'C',1);
    $pdf->Cell(50,5,'Short Name',1,0,'C',1);
    $pdf->Cell(50,5,'Description',1,0,'C',1);
    $pdf->Cell(10,5,'Floors',1,0,'C',1);
    $pdf->Cell(50,5,'Campus',1,0,'C',1);
    $pdf->Cell(60,5,'College',1,0,'C',1);
    $pdf->Cell(30,5,'Active ?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,50,50,50,10,50,60,30));
    $pdf->SetAligns(array('C','C','L','L','L','C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Building'];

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

          strtoupper($tmp['description']),

          strtoupper($tmp['floors']),

          strtoupper($data['Campus']['name']),

          strtoupper($data['College']['name']),

          $status

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
  }

  public function rooms(){

    $conditions = array();

    $conditions['search'] = '';

    // search conditions

    if(isset($this->request->query['search'])){

      $search = $this->request->query['search'];

      $search = strtolower($search);

      $conditions['search'] = $search;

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
    $pdf->Cell(25,5,'Room Code',1,0,'C',1);
    $pdf->Cell(80,5,'Room Name',1,0,'C',1);
    $pdf->Cell(45,5,'Short Name',1,0,'C',1);
    $pdf->Cell(95,5,'Building',1,0,'C',1);
    $pdf->Cell(20,5,'Capacity',1,0,'C',1);
    $pdf->Cell(45,5,'Remarks',1,0,'C',1);
    $pdf->Cell(20,5,'Active ?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,25,80,45,95,20,45,20));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Room'];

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

          strtoupper($data['Building']['name']),

          strtoupper($tmp['capacity']),

          strtoupper($data['Room']['remarks']),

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
    $pdf->Cell(0,5,'Department Management',0,0,'C');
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
    $pdf->Cell(0,5,'College Department Program Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(125,5,'Department',1,0,'C',1);
    $pdf->Cell(125,5,'Curriculum',1,0,'C',1);
    $pdf->Cell(80,5,'Program',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,125,125,80));
    $pdf->SetAligns(array('C','L','L','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['CollegeDepartmentProgram'];

        $pdf->RowLegal(array(

          $key + 1,

          strtoupper($data['Curriculum']['curriculum']),

          strtoupper($data['CollegeDepartment']['department']),

          strtoupper($data['CollegeProgram']['program'])

        ));

      }

    }else{

      $pdf->Cell(345,5,'No data available.',1,1,'C');

    }

    $pdf->output();
    exit();
  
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

  public function curriculum(){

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
    $pdf->Cell(70,5,'Curriculum Code',1,0,'C',1);
    $pdf->Cell(180,5,'Curriculum Description',1,0,'C',1);
    $pdf->Cell(40,5,'Locked ?',1,0,'C',1);
    $pdf->Cell(40,5,'Active ?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,70,180,40,40));
    $pdf->SetAligns(array('C','L','L','C','C'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Curriculum'];

        if($tmp['active']){

          $status  = 'True';

        }else{

          $status  = 'False';

        }

        if($tmp['locked']){

          $statusLocked  = 'True';

        }else{

          $statusLocked  = 'False';

        }

        $pdf->RowLegal(array(

          $key + 1,

          strtoupper($tmp['code']),

          strtoupper($tmp['description']),

          $status,

          $statusLocked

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
    $pdf->Cell(0,5,'Degree Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(55,5,'Code',1,0,'C',1);
    $pdf->Cell(95,5,'Name',1,0,'C',1);
    $pdf->Cell(95,5,'Short Name',1,0,'C',1);
    $pdf->Cell(85,5,'Active ?',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,55,95,95,85));
    $pdf->SetAligns(array('C','C','L','L','L'));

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

          $status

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
    $pdf->Cell(0,5,'Faculty Management',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(40,5,'Employee No.',1,0,'C',1);
    $pdf->Cell(40,5,'Faculty Name',1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,40,40));
    $pdf->SetAligns(array('C','C','L'));

    if(!empty($tmpData)){

      foreach ($tmpData as $key => $data){

        $tmp = $data['Employee'];

        $pdf->RowLegal(array(

          $key + 1,

          $tmp['code'],

          $tmp['full_name'],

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
    $pdf->Image($this->serverUrl() .'/assets/img/bu-logo.png',65,10,25,25);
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
    $pdf->Cell(0,5,'Student Management',0,0,'C');
    $pdf->Ln(5);
    $pdf->SetFont("Arial", 'I', 10);
    $pdf->Cell(0,5,$header,0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Arial", 'B', 8);
    $pdf->SetFillColor(217,237,247);
    $pdf->Cell(15,5,'No.',1,0,'C',1);
    $pdf->Cell(75,5,'Student No.',1,0,'C',1);
    $pdf->Cell(250,5,"Student's Name",1,0,'C',1);
    $pdf->Ln();
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(15,75,250));
    $pdf->SetAligns(array('C','C','C'));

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
    $pdf->Cell(100,5,'Student No. :',0,0,'L');
    $pdf->Cell(100,5,'College :',0,0,'L');
    $pdf->Cell(100,5,'School Year :',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Name :',0,0,'L');
    $pdf->Cell(100,5,'Program :',0,0,'L');
    $pdf->Cell(100,5,'Curriculum :',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Gender :',0,0,'L');
    $pdf->Cell(100,5,'Major :',0,0,'L');
    $pdf->Cell(100,5,'Scholarship :',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(100,5,'Age :',0,0,'L');
    $pdf->Cell(100,5,'Year Level :',0,0,'L');



    $pdf->Ln(10);
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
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
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(30,40,55,25,25,25,60,60,));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(40,5,'TOTALS :',0,0,'C');
    $pdf->Ln(15);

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

    $pdf->Cell(5,5,'',0,0,'L');

    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(334.5,5,'Partial Payment Breakdown',1,0,'C');
    $pdf->Ln();

    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(111.5,5,'First Payment :',1,0,'L');
    $pdf->Cell(111.5,5,'Second Payment :',1,0,'L');
    $pdf->Cell(111.5,5,'Third Payment :',1,0,'L');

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
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'Gender',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'School Year',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'College',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'Year Level',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(50,5,'Name',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');
    $pdf->Cell(50,5,'Student No.',0,0,'L');
    $pdf->Cell(150,5,':',0,0,'L');



    $pdf->Ln(10);
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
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
    $pdf->SetFont("Arial", '', 8);
    $pdf->SetWidths(array(30,40,55,25,25,25,60,60,));
    $pdf->SetAligns(array('C','C','C','C','C','C','C','C'));
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30,5,'',0,0,'L');
    $pdf->Cell(40,5,'TOTALS :',0,0,'C');
    $pdf->Ln(15);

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

    $pdf->Cell(5,5,'',0,0,'L');

    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(334.5,5,'Partial Payment Breakdown',1,0,'C');
    $pdf->Ln();

    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(111.5,5,'First Payment :',1,0,'L');
    $pdf->Cell(111.5,5,'Second Payment :',1,0,'L');
    $pdf->Cell(111.5,5,'Third Payment :',1,0,'L');

    $pdf->Ln();

   

    $pdf->output();
    exit();
  
  }

  public function actual_load($id = null){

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
    $pdf->Cell(0,5,'UPDATED CERTFICATE OF REGISTRATION',0,0,'C');
    $pdf->Ln(8);

    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'Registration Number :',0,1,'L');
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(55,5,'STUDENT GENERAL INFORMATION',0,0,'L',1);
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Student No',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'College',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'School Year',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Name',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Program',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Curriculum',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Gender',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Major',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Age',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Year Level',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Scholarship',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');

    $pdf->Ln(10);
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(21,5,'SUBJECT(S)',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 9);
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
    $pdf->Cell(40,5,'TOTAL ::',0,0,'C');
    $pdf->Ln(15);

    $pdf->Rect(6,$pdf->getY() + 2,150,70); // change value of 90, must base on count of assessed fees
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(56,5,'REGISTRATION ASSESSED FEES',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(50,5,'Account ',0,0,'C');
    $pdf->Cell(50,5,'Amount',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total Payment :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Outstanding Balance :',0,0,'L');
    $pdf->SetAligns(array('C','C','C'));
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(510,-65,'PLEDGE UPON ADMISSION ',0,0,'C');
    $pdf->SetFont("Times", 'I', 9);
    $pdf->Cell(-510,-55,'"As a student of Bicol University, I do solemnly promise that I will comply with the rules and regulations of the Institution."',0,0,'C');
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(500,-30,'STUDENT NAME',0,0,'C');
    $pdf->Line(285,$pdf->getY()+-13,225,$pdf->getY()+-13);
    $pdf->Cell(-500,-20,'Student`s Signature',0,0,'C');
    $pdf->SetWidths(array(43,130,130));
    $pdf->Cell(350,10,'APPROVED BY :',0,0,'C');
    $pdf->Cell(-198,25,'REGISTRAR NAME',0,0,'C');
    $pdf->Cell(200,35,'Registrar',0,0,'C');
    $pdf->Line(285,$pdf->getY()+15,225,$pdf->getY()+15);

    $pdf->output();
    exit();
  
  }

  public function ched_actual_load($id = null){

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
    $pdf->Cell(0,5,'UPDATED CERTFICATE OF REGISTRATION',0,0,'C');
    $pdf->Ln(8);

    $pdf->Ln(10);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'Registration Number :',0,1,'L');
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(55,5,'STUDENT GENERAL INFORMATION',0,0,'L',1);
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Student No',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'College',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'School Year',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Name',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Program',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Curriculum',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Gender',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Major',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Ln(6);
    $pdf->SetFont("Times", '', 9);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->Cell(20,5,'Age',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Year Level',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');
    $pdf->Cell(20,5,'Scholarship',0,0,'L');
    $pdf->Cell(100,5,':',0,0,'L');

    $pdf->Ln(10);
    $pdf->Rect(6,$pdf->getY() + 2,343,30); // change value of 30, must base on count of subjects
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(21,5,'SUBJECT(S)',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 9);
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
    $pdf->Cell(40,5,'TOTAL ::',0,0,'C');
    $pdf->Ln(15);

    $pdf->Rect(6,$pdf->getY() + 2,150,70); // change value of 90, must base on count of assessed fees
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(5,5,'',0,0,'L');
    $pdf->SetFillColor(255,255,255);
    $pdf->Cell(56,5,'REGISTRATION ASSESSED FEES',0,0,'L',1);
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(50,5,'Account ',0,0,'C');
    $pdf->Cell(50,5,'Amount',0,0,'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Total Payment :',0,0,'L');
    $pdf->Ln();
    $pdf->Cell(10,5,'',0,0,'L');
    $pdf->Cell(130,5,'Outstanding Balance :',0,0,'L');
    $pdf->SetAligns(array('C','C','C'));
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(510,-65,'PLEDGE UPON ADMISSION ',0,0,'C');
    $pdf->SetFont("Times", 'I', 9);
    $pdf->Cell(-510,-55,'"As a student of Bicol University, I do solemnly promise that I will comply with the rules and regulations of the Institution."',0,0,'C');
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(500,-30,'',0,0,'C');
    $pdf->Line(285,$pdf->getY()+-13,225,$pdf->getY()+-13);
    $pdf->Cell(-500,-20,'Student`s Signature',0,0,'C');
    $pdf->SetWidths(array(43,130,130));
    $pdf->Cell(350,10,'APPROVED BY :',0,0,'C');
    $pdf->Cell(-198,25,'',0,0,'C');
    $pdf->Cell(200,35,'Registrar',0,0,'C');
    $pdf->Line(285,$pdf->getY()+15,225,$pdf->getY()+15);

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

        if(!is_null($value['year_term_id'])){
  
          $data['StudentRegistration'][$key]['year_term'] = @$value['YearLevelTerm']['description'];
          
        }else{
  
          $data['StudentRegistration'][$key]['year_term'] = '-';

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

              'ScholarshipSubtype' => array(

                'conditions' => array(

                  'ScholarshipSubtype.visible' => true,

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

            $sc = $scholar['ScholarshipSubtype']['scholarship_name'];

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

          $datas['id'],

          $datas['year_term'],

          $datas['template'],

          $datas['academic_term'],

          $datas['payment_refno'],

          fnumber($datas['assess_fee'],2),

          fnumber($datas['actual_payment'],2),

          fnumber($datas['balance'],2),

          $datas['scholar'],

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

}