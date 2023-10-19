<?php

class CurriculumCourseFee extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'AccountFee' => array(

      'foreignKey' => 'fee_id'

    ),

  );
  
}