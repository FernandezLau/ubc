<?php

class CollegeBlock extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'College' => array(

      'foreignKey' => 'college_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'term_id'

    ),

    'CollegeDepartment' => array(

      'foreignKey' => 'department_id'

    ),

    'CollegeDepartmentProgram' => array(

      'foreignKey' => 'program_id'

    ),

    'YearLevelTerm' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'

    ),
    'Department' => array(

      'foreignKey' => 'department_id'

    ),

    'CourseSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),

  );

  public function getAllCollegeBlock($conditions=array()){

    $search = @$conditions['search'];

    $term_id = @$conditions['term_id'];

    $college_id = @$conditions['college_id'];

    $department_id = @$conditions['department_id'];

    $program_id = @$conditions['program_id'];

    return "SELECT * FROM (

      SELECT

        CollegeBlock.*,

        CONCAT(AcademicTerm.school_year,' - ',AcademicTerm.semester) as term        

      FROM

        college_blocks as CollegeBlock LEFT JOIN

        academic_terms as AcademicTerm ON CollegeBlock.term_id =  AcademicTerm.id

      WHERE

        CollegeBlock.visible = true $term_id $college_id $department_id $program_id AND

        AcademicTerm.visible = true AND

        (

          CollegeBlock.code         LIKE  '%$search%' OR

          AcademicTerm.school_year  LIKE  '%$search%' OR

          AcademicTerm.semester     LIKE  '%$search%' OR

          CollegeBlock.type        LIKE  '%$search%'

        )

      GROUP BY

        CollegeBlock.id

      ORDER BY 

        CollegeBlock.code ASC
        
    ) as CollegeBlock ";

  }

  public function countAllCollegeBlock($conditions = array()) {

    $search = @$conditions['search'];

    $term_id = @$conditions['term_id'];

    $college_id = @$conditions['college_id'];

    $department_id = @$conditions['department_id'];

    $program_id = @$conditions['program_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        CollegeBlock.id

      FROM

        college_blocks as CollegeBlock LEFT JOIN

        academic_terms as AcademicTerm ON CollegeBlock.term_id =  AcademicTerm.id

      WHERE

        CollegeBlock.visible = true $term_id $college_id $department_id $program_id AND

        AcademicTerm.visible = true AND

        (

          CollegeBlock.code         LIKE  '%$search%' OR

          AcademicTerm.school_year  LIKE  '%$search%' OR

          AcademicTerm.semester     LIKE  '%$search%' OR

          CollegeBlock.type         LIKE  '%$search%'

        )

      GROUP BY

        CollegeBlock.id
        
    ) as CollegeBlock ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCollegeBlock($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCollegeBlock($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}