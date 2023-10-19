<?php

class College extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Campus' => array(

      'foreignKey' => 'campus_id'

    ),

  );

  public function getAllCollege($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        College.*,

        Campus.name as campus_name

      FROM

        Colleges as College LEFT JOIN

        campuses as Campus ON College.campus_id = Campus.id

      WHERE

        College.visible = true AND

        College.active = true AND

        Campus.visible = true AND

        (

          College.code       LIKE  '%$search%' OR

          College.name       LIKE  '%$search%' OR

          Campus.name       LIKE  '%$search%' OR

          College.short_name LIKE  '%$search%'

        )

      GROUP BY

        College.id

      ORDER BY 

        College.code ASC
        
    ) as College ";

  }

  public function countAllCollege($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        College.id

      FROM

        Colleges as College LEFT JOIN

        campuses as Campus ON College.campus_id = Campus.id

      WHERE

        College.visible = true AND

        College.active = true AND

        Campus.visible = true AND

        (

          College.code       LIKE  '%$search%' OR

          College.name       LIKE  '%$search%' OR

          Campus.name       LIKE  '%$search%' OR

          College.short_name LIKE  '%$search%'

        )

      GROUP BY

        College.id
        
    ) as College ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCollege($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCollege($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}