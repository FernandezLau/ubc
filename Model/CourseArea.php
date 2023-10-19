<?php

class CourseArea extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCourseArea($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CourseArea.*

      FROM

        course_areas as CourseArea

      WHERE

        CourseArea.visible = true  AND

        (

          CourseArea.area       LIKE  '%$search%'

        )

      ORDER BY 

        CourseArea.id DESC
        
    ";

  }

  public function countAllCourseArea($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        course_areas as CourseArea

      WHERE

        CourseArea.visible = true  AND

        (

          CourseArea.area       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourseArea($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourseArea($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}