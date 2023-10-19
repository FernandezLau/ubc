<?php

class CollegeDepartmentProgram extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

   'CollegeDepartment' => array(

      'foreignKey' => 'college_department_id'

    ),

    'Curriculum' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'
    )

  );

  public function getAllCollegeDepartmentProgram($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CollegeDepartmentProgram.*,

        Curriculum.curriculum,

        CollegeDepartment.department,

        CollegeProgram.program

      FROM

        college_department_programs as CollegeDepartmentProgram LEFT JOIN

        (

          SELECT 

            Curriculum.id,

            CONCAT(Curriculum.code,'::',Curriculum.description) as curriculum

          FROM

            curriculums as Curriculum 

          WHERE

            Curriculum.visible = true

        ) as Curriculum ON Curriculum.id = CollegeDepartmentProgram.curriculum_id LEFT JOIN

        (

          SELECT 

            CollegeDepartment.id,

            CONCAT(College.name,'::',Department.name) as department

          FROM

            college_departments as CollegeDepartment LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

        ) as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

        (

          SELECT 

            CollegeProgram.id,

            CONCAT(CollegeProgram.code,'::',CollegeProgram.name) as program

          FROM

            college_programs as CollegeProgram 

          WHERE

            CollegeProgram.visible = true

        ) as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id


      WHERE

        CollegeDepartmentProgram.visible = true AND

        (

          Curriculum.curriculum        LIKE  '%$search%' OR

          CollegeDepartment.department LIKE  '%$search%' OR

          CollegeProgram.program       LIKE  '%$search%'

        )

      ORDER BY 

        CollegeDepartmentProgram.id ASC
        
    ";

  }

  public function countAllCollegeDepartmentProgram($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        college_department_programs as CollegeDepartmentProgram  LEFT JOIN

        (

          SELECT 

            Curriculum.id,

            CONCAT(Curriculum.code,'::',Curriculum.description) as curriculum

          FROM

            curriculums as Curriculum 

          WHERE

            Curriculum.visible = true

        ) as Curriculum ON Curriculum.id = CollegeDepartmentProgram.curriculum_id LEFT JOIN

        (

          SELECT 

            CollegeDepartment.id,

            CONCAT(College.name,'::',Department.name) as department

          FROM

            college_departments as CollegeDepartment LEFT JOIN

            colleges as College ON College.id = CollegeDepartment.college_id LEFT JOIN

            departments as Department ON Department.id = CollegeDepartment.department_id

          WHERE

            CollegeDepartment.visible = true AND

            College.visible = true AND

            Department.visible = true

        ) as CollegeDepartment ON CollegeDepartment.id = CollegeDepartmentProgram.college_department_id LEFT JOIN

        (

          SELECT 

            CollegeProgram.id,

            CONCAT(CollegeProgram.code,'::',CollegeProgram.name) as program

          FROM

            college_programs as CollegeProgram 

          WHERE

            CollegeProgram.visible = true

        ) as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id

      WHERE

        CollegeDepartmentProgram.visible = true  AND

        (

          Curriculum.curriculum        LIKE  '%$search%' OR

          CollegeDepartment.department LIKE  '%$search%' OR

          CollegeProgram.program       LIKE  '%$search%'

        )


    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCollegeDepartmentProgram($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCollegeDepartmentProgram($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}