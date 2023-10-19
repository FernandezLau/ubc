<?php

class Designation extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllDesignation($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Designation.*

      FROM

        designations as Designation

      WHERE

        Designation.visible = true  AND

        (

          Designation.name       LIKE  '%$search%' OR

          Designation.short_name       LIKE  '%$search%' OR

          Designation.wec       LIKE  '%$search%'

        )

      ORDER BY 

        Designation.id DESC
        
    ";

  }

  public function countAllDesignation($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        designations as Designation

      WHERE

        Designation.visible = true  AND

        (

          Designation.name       LIKE  '%$search%' OR

          Designation.short_name       LIKE  '%$search%' OR

          Designation.wec       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllDesignation($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllDesignation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}