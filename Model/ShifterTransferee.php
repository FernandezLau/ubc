<?php

class ShifterTransferee extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Curriculum' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    ),

    'CollegeProgram' => array(

      'foreignKey' => 'program_id'

    ),

  );

  public function getAllShifterTransferee($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];
    
    return "

      SELECT

        Student.*,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

        ShifterTransferee.type,

        ShifterTransferee.id,

        CollegeProgram.name as program_name,

        CONCAT(IFNULL(Curriculum.code,''),' ',IFNULL(Curriculum.description,'')) as curriculum,

        CONCAT(IFNULL(AcademicTerm.school_year,''),' ',IFNULL(AcademicTerm.semester,'')) as academic_term

      FROM

        shifter_transferees as ShifterTransferee LEFT JOIN

        students as Student ON ShifterTransferee.student_id = Student.id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = ShifterTransferee.program_id LEFT JOIN

        curriculums as Curriculum ON Curriculum.id = ShifterTransferee.curriculum_id LEFT JOIN

        academic_terms as AcademicTerm ON AcademicTerm.id = ShifterTransferee.academic_term_id

      WHERE

        Student.visible = true $date AND

        ShifterTransferee.visible = true AND 

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%'

        )
      
    ";

  }

  public function countAllShifterTransferee($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        Student.id

      FROM

        shifter_transferees as ShifterTransferee LEFT JOIN

        students as Student ON ShifterTransferee.student_id = Student.id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = ShifterTransferee.program_id LEFT JOIN

        curriculums as Curriculum ON Curriculum.id = ShifterTransferee.curriculum_id LEFT JOIN

        academic_terms as AcademicTerm ON AcademicTerm.id = ShifterTransferee.academic_term_id

      WHERE

        Student.visible = true $date AND

        ShifterTransferee.visible = true AND 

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

    $sql .= $this->getAllShifterTransferee($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllShifterTransferee($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}