<?php

class StudentRegistration extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

    'TableOfFee' => array(

      'foreignKey' => 'account_fees_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    ),

    'YearLevelTerm' => array(

      'foreignKey' => 'year_term_id'

    ),

    'TransactionType' => array(

      'foreignKey' => 'transaction_type_id'

    ),

  );

  public $hasMany = array(

    'StudentAssessment' => array(

      'foreignKey' => 'student_registration_id'

    )

  );

}