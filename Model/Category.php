<?php

class Category extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCategory($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Category.*

      FROM

        categories as Category

      WHERE

        Category.visible = true  AND

        (

          Category.id            LIKE  '%$search%' OR

          Category.name          LIKE  '%$search%' OR

          Category.remarks       LIKE  '%$search%'

        )

      ORDER BY 

        Category.name ASC
        
    ";

  }

  public function countAllCategory($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        categories as Category

      WHERE

        Category.visible = true  AND

        (

         Category.id            LIKE  '%$search%' OR

         Category.name          LIKE  '%$search%' OR

         Category.remarks       LIKE  '%$search%'
        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCategory($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCategory($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}