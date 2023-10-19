<?php

class YearLevelTerm extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllYearLevelTerm($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        YearLevelTerm.*

      FROM

        year_level_terms as YearLevelTerm

      WHERE

        YearLevelTerm.visible = true  AND

        (

          YearLevelTerm.description       LIKE  '%$search%' OR

          YearLevelTerm.educational_level       LIKE  '%$search%'

        )

      ORDER BY 

        YearLevelTerm.description ASC
        
    ";

  }

  public function countAllYearLevelTerm($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        year_level_terms as YearLevelTerm

      WHERE

        YearLevelTerm.visible = true  AND

        (

          YearLevelTerm.description       LIKE  '%$search%' OR

          YearLevelTerm.educational_level       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllYearLevelTerm($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllYearLevelTerm($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}