<?php

class Curriculum extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'CurriculumCourse' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'CurriculumYearLevelTermLoad' => array(

      'foreignKey' => 'curriculum_id'

    ),

  );

  public function getAllCurriculum($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Curriculum.*

      FROM

        curriculums as Curriculum

      WHERE

        Curriculum.visible = true  AND

        (

          Curriculum.code       LIKE  '%$search%' OR

          Curriculum.description       LIKE  '%$search%' OR

          Curriculum.educational_level       LIKE  '%$search%'

        )

      ORDER BY 

        Curriculum.id DESC
        
    ";

  }

  public function countAllCurriculum($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        curriculums as Curriculum

      WHERE

        Curriculum.visible = true  AND

        (

          Curriculum.code       LIKE  '%$search%' OR

          Curriculum.description       LIKE  '%$search%' OR

          Curriculum.educational_level       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCurriculum($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCurriculum($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}