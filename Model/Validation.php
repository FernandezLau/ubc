<?php

class Validation extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Student' => array(

      'foreignKey' => 'student_id'

    )

  );




  public function getAllValidation($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Validation.*

      FROM

        validations as Validation 

      WHERE

        Validation.visible = true AND

        (

          Validation.code        LIKE  '%$search%'

        )

      ORDER BY 

        Validation.id DESC
        
    ";

  }

  public function countAllValidation($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        validations as Validation

      WHERE

        Validation.visible = true AND

        (

          Validation.code        LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllValidation($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllValidation($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}