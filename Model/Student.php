<?php

class Student extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Curriculum' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'College' => array(

      'foreignKey' => 'college_id'

    ),

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'

    ),

    'Department' => array(

      'foreignKey' => 'department_id'

    ),

    'StudentMonthlyFamilyIncome' => array(

      'foreignKey' => 'income_id'

    ),


    'Degree' => array(

      'foreignKey' => 'degree_id'

    ),

    'CollegeDepartmentProgram' => array(

      'foreignKey' => 'department_id'

    ),

  );

  public $hasOne = array(

    'StudentProfile' => array(

      'foreignKey' => 'student_id'

    ),

  );

  public $hasMany = array(

    'PreregistrationSubject' => array(

      'foreignKey' => 'student_id'

    ),

    'SubjectList' => array(

      'foreignKey' => 'student_id'

    ),

    'StudentLedger' => array(

      'foreignKey' => 'student_id'

    ),

    'StudentRegistration' => array(

      'foreignKey' => 'student_id'

    ),

    'Payment' => array(

      'foreignKey' => 'student_id'

    ),

  );

  public $virtualFields = array(

    'full_name' => 'CONCAT(Student.last_name, ", ", IFNULL(Student.first_name,""),IFNULL(CONCAT(" ",Student.middle_name),""))',

    'proper_name' => 'CONCAT(Student.first_name," ",IFNULL(CONCAT(" ",Student.middle_name,"."),"")," ",Student.last_name)',

    'proper_name1' => 'CONCAT(Student.first_name," ",IFNULL(CONCAT(" ",SUBSTRING(Student.middle_name,1,1),"."),"")," ",Student.last_name)'

  ); 

  public function getAllStudent($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    $academic_term_id = @$conditions['academic_term_id'];

    $program_id = @$conditions['program_id'];

    $year_level = @$conditions['year_level'];

    if(@$conditions['view_by_student']){

      $order = "ORDER BY Student.last_name ASC,Student.first_name ASC,Student.middle_name ASC";

    }else{

      $order = "ORDER BY Student.student_no ASC";

    }
    
    return "SELECT * FROM (

      SELECT

        Student.*,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

        College.name as c_name,

        CollegeProgram.name as program_name,

        CollegeDepartmentProgram.department as department_name,

        IFNULL(StudentRegistration.total,0) as no_registration

      FROM

        students as Student LEFT JOIN

        (

          SELECT

            College.id,

            College.name

          FROM

            colleges as College

          WHERE 

            College.visible = true

        ) as College ON College.id = Student.college_id LEFT JOIN

        (

          SELECT

            CollegeProgram.id,

            CollegeProgram.name

          FROM

            college_programs as CollegeProgram

          WHERE 

            CollegeProgram.visible = true

        ) as CollegeProgram ON CollegeProgram.id = Student.program_id LEFT JOIN

        (

          SELECT

            CollegeDepartmentProgram.id,

            CONCAT(College.short_name,'::',Department.short_name) as department            

          FROM

            college_department_programs as CollegeDepartmentProgram LEFT JOIN

            college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE 

            CollegeDepartmentProgram.visible = true AND

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

        ) as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = Student.department_id LEFT JOIN

        (

          SELECT

            StudentRegistration.student_id,

            count(*) as total

          FROM

            student_registrations as StudentRegistration

          WHERE 

            StudentRegistration.visible = true

        ) as StudentRegistration ON StudentRegistration.student_id = Student.id 

      WHERE

        Student.visible = true $date $college_id $academic_term_id $year_level $program_id $degree_id AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%' OR

          College.name         LIKE  '%$search%' OR

          CollegeProgram.name  LIKE  '%$search%' OR

          CollegeDepartmentProgram.department  LIKE  '%$search%'

        )

      GROUP BY

        Student.id

      $order
        
    ) as Student ";

  }

  public function countAllStudent($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Student.id

      FROM

        students as Student LEFT JOIN

        (

          SELECT

            College.id,

            College.name

          FROM

            colleges as College

          WHERE 

            College.visible = true

        ) as College ON College.id = Student.college_id LEFT JOIN

        (

          SELECT

            CollegeProgram.id,

            CollegeProgram.name

          FROM

            college_programs as CollegeProgram

          WHERE 

            CollegeProgram.visible = true

        ) as CollegeProgram ON CollegeProgram.id = Student.program_id LEFT JOIN

        (

          SELECT

            CollegeDepartmentProgram.id,

            CONCAT(College.short_name,'::',Department.short_name) as department            

          FROM

            college_department_programs as CollegeDepartmentProgram LEFT JOIN

            college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE 

            CollegeDepartmentProgram.visible = true AND

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

        ) as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = Student.department_id

      WHERE

        Student.visible = true $date $college_id $degree_id AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%' OR

          College.name         LIKE  '%$search%' OR

          CollegeProgram.name  LIKE  '%$search%' OR

          CollegeDepartmentProgram.department  LIKE  '%$search%'

        )

      GROUP BY

        Student.id
        
    ) as Student ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudent($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudent($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}