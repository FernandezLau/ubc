<?php

class StudentAssessment extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

	 public $belongsTo = array (

    'YearLevelTerm' => array(

      'foreignKey' => 'year_term_id'

    ),

    'TableOfFee' => array(

      'foreignKey' => 'code'

    ),

    'StudentRegistration' => array(

      'foreignKey' => 'student_registration_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'term_id'

    ),

    'AccountFee' => array(

      'foreignKey' => 'account_fees_id'

    ),

    'Student' => array(

      'foreignKey' => 'student_id'

    )

  );

  // public $hasMany = array (

    


  // );

  public function getAllStudentAssessment($conditions=array()){

    $search = @$conditions['search'];

    $student_id = @$conditions['student'];

    return "SELECT * FROM (

      SELECT

        StudentRegistration.id,

        StudentRegistration.assess_fee,

        YearLevelTerm.description,

        TableOfFee.code,

        AcademicTerm.term

      FROM

        student_registrations as StudentRegistration LEFT JOIN

        (

          SELECT 

            YearLevelTerm.id,

            YearLevelTerm.description

          FROM 

            year_level_terms as YearLevelTerm

          WHERE

            YearLevelTerm.visible = true

        ) as YearLevelTerm ON YearLevelTerm.id = StudentRegistration.year_term_id LEFT JOIN

        (

          SELECT 

            TableOfFee.id,

            TableOfFee.code

          FROM 

            table_of_fees as TableOfFee

          WHERE

            TableOfFee.visible = true

        ) as TableOfFee ON TableOfFee.id = StudentRegistration.account_fees_id LEFT JOIN

        (

          SELECT 

            AcademicTerm.id,

            CONCAT(AcademicTerm.school_year,' - ',AcademicTerm.semester) as term

          FROM 

            academic_terms as AcademicTerm

          WHERE

            AcademicTerm.visible = true

        ) as AcademicTerm ON AcademicTerm.id = StudentRegistration.academic_term_id

      WHERE

        StudentRegistration.visible = true $student_id  AND

        (

          StudentRegistration.id    LIKE  '%$search%' OR

          YearLevelTerm.description    LIKE  '%$search%' OR

          AcademicTerm.term    LIKE  '%$search%' OR

          StudentRegistration.assess_fee    LIKE  '%$search%'

        )

      GROUP BY

        StudentRegistration.id

      ORDER BY 

        StudentRegistration.id ASC
        
    ) as StudentAssessment ";

  }

  public function countAllStudentAssessment($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        StudentRegistration.id

      FROM

        student_registrations as StudentRegistration LEFT JOIN

        (

          SELECT 

            YearLevelTerm.id,

            YearLevelTerm.description

          FROM 

            year_level_terms as YearLevelTerm

          WHERE

            YearLevelTerm.visible = true

        ) as YearLevelTerm ON YearLevelTerm.id = StudentRegistration.year_term_id LEFT JOIN

        (

          SELECT 

            TableOfFee.id,

            TableOfFee.code

          FROM 

            table_of_fees as TableOfFee

          WHERE

            TableOfFee.visible = true

        ) as TableOfFee ON TableOfFee.id = StudentRegistration.account_fees_id LEFT JOIN

        (

          SELECT 

            AcademicTerm.id,

            CONCAT(AcademicTerm.school_year,' - ',AcademicTerm.semester) as term

          FROM 

            academic_terms as AcademicTerm

          WHERE

            AcademicTerm.visible = true

        ) as AcademicTerm ON AcademicTerm.id = StudentRegistration.academic_term_id

      WHERE

        StudentRegistration.visible = true  AND

        (

          StudentRegistration.id    LIKE  '%$search%' OR

          YearLevelTerm.description    LIKE  '%$search%' OR

          AcademicTerm.term    LIKE  '%$search%' OR

          StudentRegistration.assess_fee    LIKE  '%$search%'

        )

      GROUP BY

        StudentRegistration.id
        
    ) as StudentAssessment ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentAssessment($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentAssessment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}