<?php

class CourseLevel extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCourseLevel($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CourseLevel.*

      FROM

        course_levels as CourseLevel

      WHERE

        CourseLevel.visible = true  AND

        (

          CourseLevel.level       LIKE  '%$search%'

        )

      ORDER BY 

        CourseLevel.id DESC
        
    ";

  }

  public function countAllCourseLevel($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        course_levels as CourseLevel

      WHERE

        CourseLevel.visible = true  AND

        (

          CourseLevel.level       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourseLevel($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourseLevel($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}