<?php

class Campus extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCampus($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Campus.*

      FROM

        campuses as Campus

      WHERE

        Campus.visible = true  AND

        (

          Campus.code       LIKE  '%$search%' OR

          Campus.name       LIKE  '%$search%' OR

          Campus.short_name       LIKE  '%$search%' OR

          Campus.address       LIKE  '%$search%'

        )

      ORDER BY 

        Campus.code ASC
        
    ";

  }

  public function countAllCampus($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        campuses as Campus

      WHERE

        Campus.visible = true  AND

        (

          Campus.code       LIKE  '%$search%' OR

          Campus.name       LIKE  '%$search%' OR

          Campus.short_name       LIKE  '%$search%' OR

          Campus.address       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCampus($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCampus($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}