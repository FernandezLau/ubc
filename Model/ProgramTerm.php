<?php

class ProgramTerm extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllProgramTerm($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        ProgramTerm.*

      FROM

        program_terms as ProgramTerm

      WHERE

        ProgramTerm.visible = true  AND

        (

          ProgramTerm.term       LIKE  '%$search%' OR

          ProgramTerm.remarks       LIKE  '%$search%'

        )

      ORDER BY 

        ProgramTerm.id DESC
        
    ";

  }

  public function countAllProgramTerm($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        program_terms as ProgramTerm

      WHERE

        ProgramTerm.visible = true  AND

        (

          ProgramTerm.term       LIKE  '%$search%' OR

          ProgramTerm.remarks       LIKE  '%$search%'

        )


    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllProgramTerm($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllProgramTerm($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}