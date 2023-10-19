<?php

class CurriculumCoursePrerequisite extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

  );
  
}