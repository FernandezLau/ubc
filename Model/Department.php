<?php

class Department extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllDepartment($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Department.*

      FROM

        departments as Department

      WHERE

        Department.visible = true  AND

        (

          Department.code       LIKE  '%$search%' OR

          Department.name       LIKE  '%$search%' OR

          Department.short_name LIKE  '%$search%'

        )

      ORDER BY 

        Department.code ASC
        
    ";

  }

  public function countAllDepartment($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        departments as Department

      WHERE

        Department.visible = true  AND

        (

          Department.code       LIKE  '%$search%' OR

          Department.name       LIKE  '%$search%' OR

          Department.short_name LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllDepartment($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllDepartment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}