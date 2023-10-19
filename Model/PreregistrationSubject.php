<?php

class PreregistrationSubject extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

    'CourseSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    ),


  );

}