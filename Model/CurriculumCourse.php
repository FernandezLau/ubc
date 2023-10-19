<?php

class CurriculumCourse extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Curriculum' => array(

      'foreignKey' => 'curriculum_id'

    ),

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

    'YearLevelTerm' => array(

      'foreignKey' => 'year_term_id'

    ),

  );

  public $hasMany = array(

    'CurriculumCoursePrerequisite' => array(

      'foreignKey' => 'curriculum_course_id'

    ),

    'CurriculumCourseCorequisite' => array(

      'foreignKey' => 'curriculum_course_id'

    ),

    'CurriculumCourseEquivalency' => array(

      'foreignKey' => 'curriculum_course_id'

    ),

    'CurriculumCourseFee' => array(

      'foreignKey' => 'curriculum_course_id'

    ),

  );
  
}