<?php

class Building extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'Campus' => array(

      'foreignKey' => 'campus_id'

    ),

    'College' => array(

      'foreignKey' => 'college_id'
    )

  );

  public function getAllBuilding($conditions=array()){

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    return "SELECT

        Building.*,

        Campus.name,

        College.name

      FROM

        buildings as Building LEFT JOIN

        campuses as Campus ON Building.campus_id = Campus.id LEFT JOIN

        colleges as College ON Building.college_id = College.id

      WHERE

        Building.visible = true $college_id AND

        Campus.visible = true AND

        College.visible = true AND

        (

          Building.code         LIKE  '%$search%' OR

          Building.name         LIKE  '%$search%' OR

          Building.short_name   LIKE  '%$search%' OR
 
          Building.description  LIKE  '%$search%'  OR

          Campus.name          LIKE  '%$search%' OR

          College.name  LIKE  '%$search%'

        )

      GROUP BY

        Building.id
        
      ORDER BY 

        Building.code ASC
        
    ";

  }

  public function countAllBuilding($conditions = array()) {

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    return "SELECT

        count(*) as total

       FROM

        buildings as Building LEFT JOIN

        campuses as Campus ON Building.campus_id = Campus.id LEFT JOIN

        colleges as College ON Building.college_id = College.id

      WHERE

        Building.visible = true $college_id AND

        Campus.visible = true AND

        College.visible = true AND

        (

          Building.code         LIKE  '%$search%' OR

          Building.name         LIKE  '%$search%' OR

          Building.short_name   LIKE  '%$search%' OR
 
          Building.description  LIKE  '%$search%'  OR

          Campus.name          LIKE  '%$search%' OR

          College.name         LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllBuilding($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllBuilding($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}