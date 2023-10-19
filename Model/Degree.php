<?php

class Degree extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'TableOfFee' => array(

      'foreignKey' => 'fee_id'

    ),

    'TableOfFeeAdd' => array(

      'className' => 'TableOfFee',

      'foreignKey' => 'fee_id'

    ),

  );

  public function getAllDegree($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Degree.*

      FROM

        degrees as Degree

      WHERE

        Degree.visible = true  AND

        (

          Degree.code       LIKE  '%$search%' OR

          Degree.name       LIKE  '%$search%' OR

          Degree.short_name       LIKE  '%$search%'

        )

      ORDER BY 

        CAST(Degree.id AS DECIMAL) ASC
        
    ";

  }

  public function countAllDegree($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        degrees as Degree

      WHERE

        Degree.visible = true  AND

        (

          Degree.code       LIKE  '%$search%' OR

          Degree.name       LIKE  '%$search%' OR

          Degree.short_name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllDegree($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllDegree($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}