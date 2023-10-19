<?php

class SubjectList extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    ),

    'CourseSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),

  );

}