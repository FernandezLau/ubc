<?php

class StudentAdvising extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'Curriculum' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'
    ),

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

  );

  public function getAllStudentAdvising($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        StudentAdvising.*,

        Curriculum.code,

        AcademicTerm.school_year,

        Course.code,

        Student.student_applicant_id

      FROM

        student_advisings as StudentAdvising LEFT JOIN

        curriculums as Curriculum ON StudentAdvising.curriculum_id = Curriculum.id LEFT JOIN

        academic_terms as AcademicTerm ON StudentAdvising.academic_term_id = AcademicTerm.id LEFT JOIN

        courses as Course ON StudentAdvising.course_id = Course.id LEFT JOIN

        students as Student ON StudentAdvising.student_id = Student.id


      WHERE

        StudentAdvising.visible = true  AND

        (

          StudentAdvising.curriculum_id         LIKE  '%$search%' OR

          StudentAdvising.academic_term_id      LIKE  '%$search%' OR 

          StudentAdvising.course_id		          LIKE  '%$search%' OR

          StudentAdvising.student_id            LIKE  '%$search%'


        )

      ORDER BY 

        StudentAdvising.curriculum_id ASC
        
    ";

  }

  public function countAllStudentAdvising($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        student_advisings as StudentAdvising LEFT JOIN

        curriculums as Curriculum ON StudentAdvising.curriculum_id = Curriculum.id LEFT JOIN

        academic_terms as AcademicTerm ON StudentAdvising.academic_term_id = AcademicTerm.id LEFT JOIN

        courses as Course ON StudentAdvising.course_id = Course.id LEFT JOIN

        students as Student ON StudentAdvising.student_id = Student.id


      WHERE

        StudentAdvising.visible = true  AND

        (

          StudentAdvising.curriculum_id          LIKE  '%$search%' OR

          StudentAdvising.academic_term_id       LIKE  '%$search%' OR 

          StudentAdvising.course_id              LIKE  '%$search%' OR

          StudentAdvising.student_id             LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentAdvising($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentAdvising($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}