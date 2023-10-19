<?php

class ProgramMajor extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'

    ),

  );

  public function getAllProgramMajor($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        ProgramMajor.*,

        CollegeProgram.name     

      FROM

        program_majors as ProgramMajor LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = ProgramMajor.program_id

      WHERE

        ProgramMajor.visible = true AND

        CollegeProgram.visible = true AND

        (

          ProgramMajor.code         LIKE  '%$search%' OR

          CollegeProgram.name         LIKE  '%$search%' OR

          ProgramMajor.short_name   LIKE  '%$search%' OR
 
          ProgramMajor.discipline   LIKE  '%$search%' OR

          ProgramMajor.description  LIKE  '%$search%' 

        )

      GROUP BY

        ProgramMajor.id

      ORDER BY 

        ProgramMajor.code ASC
        
    ) as ProgramMajor ";

  }

  public function countAllProgramMajor($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        ProgramMajor.id

      FROM

        program_majors as ProgramMajor LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = ProgramMajor.program_id

      WHERE

        ProgramMajor.visible = true AND

        CollegeProgram.visible = true AND

        (

          ProgramMajor.code         LIKE  '%$search%' OR

          CollegeProgram.name         LIKE  '%$search%' OR

          ProgramMajor.short_name   LIKE  '%$search%' OR

          ProgramMajor.discipline   LIKE  '%$search%' OR

          ProgramMajor.description  LIKE  '%$search%'

        )

      GROUP BY

        ProgramMajor.id
        
    ) as ProgramMajor ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllProgramMajor($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllProgramMajor($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}