<?php

class ScheduleCourseCurriculum extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllCurriculum($conditions=array()){

    $search = @$conditions['search'];

    $program_id = @$conditions['program_id'];

    return "SELECT

        Curriculum.*

      FROM

        colleges as College LEFT JOIN

        college_departments as CollegeDepartment ON College.id = CollegeDepartment.college_id LEFT JOIN

        college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.college_department_id = CollegeDepartment.id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id LEFT JOIN

        curriculums as Curriculum ON Curriculum.id = CollegeDepartmentProgram.curriculum_id

      WHERE

        Curriculum.visible = true $program_id AND

        CollegeProgram.visible = true AND

        Curriculum.visible = true AND

        CollegeDepartment.visible = true AND

        College.visible = true AND

        (

          Curriculum.code       LIKE  '%$search%' OR

          Curriculum.description       LIKE  '%$search%' OR

          Curriculum.educational_level       LIKE  '%$search%'

        )

      GROUP BY

        Curriculum.id

      ORDER BY 

        Curriculum.code ASC
        
    ";

  }

  public function countAllCurriculum($conditions = array()) {

    $search = @$conditions['search'];

    $program_id = @$conditions['program_id'];

    return "SELECT

        count(*) as total

       FROM

        colleges as College LEFT JOIN

        college_departments as CollegeDepartment ON College.id = CollegeDepartment.college_id LEFT JOIN

        college_department_programs as CollegeDepartmentProgram ON CollegeDepartmentProgram.college_department_id = CollegeDepartment.id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = CollegeDepartmentProgram.program_id LEFT JOIN

        curriculums as Curriculum ON Curriculum.id = CollegeDepartmentProgram.curriculum_id

      WHERE

        Curriculum.visible = true $program_id AND

        CollegeProgram.visible = true AND

        Curriculum.visible = true AND

        CollegeDepartment.visible = true AND

        College.visible = true AND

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