<?php

App::uses('CakeEmail', 'Network/Email');

class ForgotPasswordController extends AppController {

	public $layout = null;
  
  public $uses = array(
    
    'User',

    'Employee'

  );
  
  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

    $this->Auth->allow('add');

  }

  public function index(){}

  public function add(){

  	$main = $this->request->data;

    if(!is_null(@$main['email']) && @$main['email'] !== "" && isset($main['email'])){

      $email = $main['email'];

      //EMAIL VERIFICATION

        $employee = $this->Employee->query("

          SELECT 

            User.*,

            CONCAT(Employee.lastName, ', ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as full_name,

            CONCAT(Employee.lastName, ' ', IFNULL(Employee.firstName,''),'', IFNULL(CONCAT(' ',Employee.middleName), '')) as name

          FROM

            employees as Employee LEFT JOIN

            users as User ON Employee.id = User.employeeId

          WHERE

            Employee.visible = true AND

            User.visible = true AND

            Employee.personal_email = '$email'

          GROUP BY

            User.id

        ");

        if(!empty($employee)){

          foreach ($employee as $key => $value) {

            $id = $value['User']['id'];

            $tmp_password = random_strings(8);

            $query = $this->User->query("

              UPDATE

                users as User

              SET

                User.tmp_password = '$tmp_password'

              WHERE

                User.id = $id
                
            ");
            
            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('user-forgot-password', 'mytemplate');

            $_SESSION['name'] = $value[0]['full_name']; 

            $_SESSION['username'] = $value['User']['username'];

            $_SESSION['email'] = $email; 

            $_SESSION['tmp_password'] = $tmp_password; 

            $Email->to($email,$value[0]['name']);

            $Email->subject('ZSCMST Forgot Password');

            $Email->from(array($this->Global->Settings('email') => 'ZSCMST - HRMIS'));

            $Email->send();

          }

        }

        $users = $this->User->query("

          SELECT 

            User.*,

            CONCAT(User.last_name, ', ', IFNULL(User.first_name,''),'', IFNULL(CONCAT(' ',User.middle_name), '')) as full_name,

            CONCAT(User.last_name, ' ', IFNULL(User.first_name,''),'', IFNULL(CONCAT(' ',User.middle_name), '')) as name

          FROM

            users as User 

          WHERE

            User.visible = true AND

            User.email = '$email'

        ");

        if(!empty($users) && empty($employee)){

          foreach ($users as $key => $value) {

            $id = $value['User']['id'];

            $tmp_password = random_strings(8);

            $query = $this->User->query("

              UPDATE

                users as User

              SET

                User.tmp_password = '$tmp_password'

              WHERE

                User.id = $id
                
            ");
            
            $Email = new CakeEmail();

            $Email->emailFormat('html');

            $Email->template('user-forgot-password', 'mytemplate');

            $_SESSION['name'] = $value[0]['full_name']; 

            $_SESSION['username'] = $value['User']['username'];

            $_SESSION['email'] = $email; 

            $_SESSION['tmp_password'] = $tmp_password; 

            $Email->to($email,$value[0]['name']);

            $Email->subject('ZSCMST Forgot Password');

            $Email->from(array($this->Global->Settings('email') => 'ZSCMST - HRMIS'));

            $Email->send();

          }

        }

      //EMAIL VERIFICATION

    }

    $response = array(

      'ok' => true,

      'msg' => 'A password reset link has been sent to your email.'

    );
    
    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }

}