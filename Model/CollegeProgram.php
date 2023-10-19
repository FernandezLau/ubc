<?php

class CollegeProgram extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'ProgramTerm' => array(

      'foreignKey' => 'program_term_id'

    ),

    'College' => array(

      'foreignKey' => 'college_id'

    ),

  );

  public function getAllCollegeProgram($conditions=array()){

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    return "SELECT * FROM (

      SELECT

        CollegeProgram.*,

        ProgramTerm.term,

        CONCAT(IFNULL(College.short_name,''),' :: ',IFNULL(College.name,'')) as college_name

      FROM

        college_programs as CollegeProgram LEFT JOIN

        program_terms as ProgramTerm ON CollegeProgram.program_term_id = ProgramTerm.id LEFT JOIN

        colleges as College ON CollegeProgram.college_id = College.id

      WHERE

        CollegeProgram.visible = true $college_id AND

        ProgramTerm.visible = true AND

        College.visible = true AND

        (

          CollegeProgram.code       LIKE  '%$search%' OR

          CollegeProgram.name       LIKE  '%$search%' OR

          CollegeProgram.short_name LIKE  '%$search%' OR

          College.name              LIKE  '%$search%' OR

          ProgramTerm.term          LIKE  '%$search%' 

        )

      GROUP BY

        CollegeProgram.id

      ORDER BY 

        CollegeProgram.code ASC
        
    ) as CollegeProgram ";

  }

  public function countAllCollegeProgram($conditions = array()) {

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        CollegeProgram.id

      FROM

        college_programs as CollegeProgram LEFT JOIN

        program_terms as ProgramTerm ON CollegeProgram.program_term_id = ProgramTerm.id LEFT JOIN

        colleges as College ON CollegeProgram.college_id = College.id

      WHERE

        CollegeProgram.visible = true $college_id AND

        ProgramTerm.visible = true AND

        College.visible = true AND

        (

          CollegeProgram.code       LIKE  '%$search%' OR

          CollegeProgram.name       LIKE  '%$search%' OR

          CollegeProgram.short_name LIKE  '%$search%' OR

          College.name              LIKE  '%$search%' OR

          ProgramTerm.term          LIKE  '%$search%' 

        )

      GROUP BY

        CollegeProgram.id
        
    ) as CollegeProgram ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCollegeProgram($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCollegeProgram($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}