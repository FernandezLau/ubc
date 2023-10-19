<?php

class Course extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCourse($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Course.*

      FROM

        courses as Course

      WHERE

        Course.visible = true  AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          Course.description       LIKE  '%$search%'

        )

      ORDER BY 

        Course.code ASC
        
    ";

  }

  public function countAllCourse($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        courses as Course

      WHERE

        Course.visible = true  AND

        (

          Course.code       LIKE  '%$search%' OR

          Course.title       LIKE  '%$search%' OR

          Course.description       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourse($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourse($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}