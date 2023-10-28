<?php

class StudentLedger extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'Student' => array(

      'foreignKey' => 'student_id'

    ),


    'AcademicTerm' => array(

      'foreignKey' => 'term_id'

    ),

  );


}