<?php

class PaymentDetail extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'AccountFee' => array(

      'foreignKey' => 'account_id'

    ),

  );

}