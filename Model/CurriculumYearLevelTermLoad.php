<?php

class CurriculumYearLevelTermLoad extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'YearLevelTerm' => array(

      'foreignKey' => 'year_term_id'

    ),

  );
  
}