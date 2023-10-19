<?php

class CourseMode extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCourseMode($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CourseMode.*

      FROM

        course_modes as CourseMode

      WHERE

        CourseMode.visible = true  AND

        (

          CourseMode.mode       LIKE  '%$search%'

        )

      ORDER BY 

        CourseMode.id DESC
        
    ";

  }

  public function countAllCourseMode($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        course_modes as CourseMode

      WHERE

        CourseMode.visible = true  AND

        (

          CourseMode.mode       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourseMode($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourseMode($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}