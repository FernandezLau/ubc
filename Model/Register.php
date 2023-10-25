<?php

class Register extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'CollegeProgram' => array(

      'foreignKey' => 'college_id'

    ),

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'

    ),

    'YearLevelTerm' => array(

      'foreignKey' => 'year_term_id'

    ),

    'Campus' => array(

      'foreignKey' => 'campus_id'

    ),

  );

  public function getAllRegister($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Register.*,

        Campus.name,

        CollegeProgram.name,

        YearLevelTerm.description,

        College.name

      FROM

        registers as Register LEFT JOIN

        campuses as Campus ON Campus.id = Register.campus_id LEFT JOIN 

        colleges as College ON College.id = Register.college_id LEFT JOIN 

        college_programs as CollegeProgram ON CollegeProgram.id = Register.program_id LEFT JOIN

        year_level_terms as YearLevelTerm ON YearLevelTerm.id = Register.year_term_id

      WHERE

        Register.visible = true  AND

        (

          Register.student_no       LIKE  '%$search%' OR

          Register.student_name       LIKE  '%$search%' 

        )

      ORDER BY 

        Register.id ASC
        
    ";

  }

  public function countAllRegister($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        registers as Register LEFT JOIN

        campuses as Campus ON Campus.id = Register.campus_id LEFT JOIN 

        colleges as College ON College.id = Register.college_id LEFT JOIN 

        college_programs as CollegeProgram ON CollegeProgram.id = Register.program_id LEFT JOIN

        year_level_terms as YearLevelTerm ON YearLevelTerm.id = Register.year_term_id

      WHERE

        Register.visible = true  AND

        (

          Register.student_no       LIKE  '%$search%' OR

          Register.student_name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRegister($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRegister($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}