<?php

class AcademicTerm extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllAcademicTerm($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        AcademicTerm.*

      FROM

        academic_terms as AcademicTerm

      WHERE

        AcademicTerm.visible = true  AND

        (

          AcademicTerm.school_year       LIKE  '%$search%' OR

          AcademicTerm.semester       LIKE  '%$search%'

        )

      ORDER BY 

        CAST(AcademicTerm.chronological_order AS DECIMAL) ASC
        
    ";

  }

  public function countAllAcademicTerm($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        academic_terms as AcademicTerm

      WHERE

        AcademicTerm.visible = true  AND

        (

          AcademicTerm.school_year       LIKE  '%$search%' OR

          AcademicTerm.semester       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAcademicTerm($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAcademicTerm($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}