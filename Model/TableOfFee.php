<?php

class TableOfFee extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'AcademicTerm' => array(

      'foreignKey' => 'term_id'

    ),

    'CollegeDepartmentProgram' => array(

      'foreignKey' => 'department_program_id'

    ),

  );

  public $hasMany = array(

    'TableOfFeeItem' => array(

      'foreignKey' => 'table_of_fee_id'

    ),

  );


  public function getAllTableOfFee($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        TableOfFee.*,

        CollegeDepartmentProgram.department_program,

        AcademicTerm.academic_term

      FROM

        table_of_fees as TableOfFee LEFT JOIN

        (

          SELECT

            CollegeDepartmentProgram.id,

            CONCAT(College.code,'::',Department.short_name,'::',CollegeProgram.name) as department_program

          FROM

            college_department_programs as CollegeDepartmentProgram LEFT JOIN

            college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id LEFT JOIN

            college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE

            CollegeDepartmentProgram.visible = true AND

            CollegeProgram.visible = true AND

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

          GROUP BY 

            CollegeDepartmentProgram.id

        ) as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = TableOfFee.department_program_id LEFT JOIN

        (

          SELECT

            AcademicTerm.id,
            
            CONCAT(AcademicTerm.school_year,' - ',AcademicTerm.semester) as academic_term

          FROM

            academic_terms as AcademicTerm

          WHERE

            AcademicTerm.visible = true

        ) as AcademicTerm ON AcademicTerm.id = TableOfFee.term_id

      WHERE

        TableOfFee.visible = true AND

        (

          TableOfFee.code        LIKE  '%$search%' OR

          TableOfFee.description LIKE  '%$search%' OR

          TableOfFee.year_level  LIKE  '%$search%' OR

          TableOfFee.remarks     LIKE  '%$search%' OR

          CollegeDepartmentProgram.department_program LIKE  '%$search%' 

        )

      ORDER BY 

        TableOfFee.id DESC
        
    ";

  }

  public function countAllTableOfFee($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        table_of_fees as TableOfFee LEFT JOIN

        (

          SELECT

            CollegeDepartmentProgram.id,

            CONCAT(College.code,'::',Department.short_name,'::',CollegeProgram.name) as department_program

          FROM

            college_department_programs as CollegeDepartmentProgram LEFT JOIN

            college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id LEFT JOIN

            college_departments as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE

            CollegeDepartmentProgram.visible = true AND

            CollegeProgram.visible = true AND

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

          GROUP BY 

            CollegeDepartmentProgram.id

        ) as CollegeDepartmentProgram ON CollegeDepartmentProgram.id = TableOfFee.department_program_id LEFT JOIN

        (

          SELECT

            AcademicTerm.id,
            
            CONCAT(AcademicTerm.school_year,' - ',AcademicTerm.semester) as academic_term

          FROM

            academic_terms as AcademicTerm

          WHERE

            AcademicTerm.visible = true

        ) as AcademicTerm ON AcademicTerm.id = TableOfFee.term_id

      WHERE

        TableOfFee.visible = true and

        (

          TableOfFee.code        LIKE  '%$search%' OR

          TableOfFee.description LIKE  '%$search%' OR

          TableOfFee.year_level  LIKE  '%$search%' OR

          TableOfFee.remarks     LIKE  '%$search%' OR

          CollegeDepartmentProgram.department_program LIKE  '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllTableOfFee($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllTableOfFee($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}