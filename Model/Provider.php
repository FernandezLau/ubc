<?php

class Provider extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllProvider($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Provider.*

      FROM

        providers as Provider

      WHERE

        Provider.visible = true  AND

        (

          Provider.id       LIKE  '%$search%' OR

          Provider.name       LIKE  '%$search%' OR

          Provider.remarks       LIKE  '%$search%' OR

          Provider.active       LIKE  '%$search%'

        )

      ORDER BY 

        Provider.name ASC
        
    ";

  }

  public function countAllProvider($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        providers as Provider

      WHERE

        Provider.visible = true  AND

        (

          Provider.id       LIKE  '%$search%' OR

          Provider.name       LIKE  '%$search%' OR

          Provider.remarks       LIKE  '%$search%' OR

          Provider.active       LIKE  '%$search%'


        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllProvider($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllProvider($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}