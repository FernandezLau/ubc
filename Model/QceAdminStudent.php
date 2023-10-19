<?php

class QceAdminStudent extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllStudent($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        Student.*,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name

      FROM

        students as Student 

      WHERE

        Student.visible = true AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%'

        )

      GROUP BY

        Student.id

      ORDER BY

        Student.student_no ASC
        
    ) as Student ";

  }

  public function countAllStudent($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Student.id

      FROM

        students as Student 

      WHERE

        Student.visible = true AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%'

        )

      GROUP BY

        Student.id
        
    ) as Student ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudent($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudent($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}