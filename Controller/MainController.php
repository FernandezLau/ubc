<?php

class MainController extends AppController {
  
  public $layout = null;

  public $uses = array(

    'User',

    'UserLog',

    'Setting',

    'Member'

  );

  public function beforeFilter() {

    parent::beforeFilter();

    $this->Auth->allow(array(

      'login',

      'logout',

      'register',

      'password_request',

      'employee_login',

      'job_opportunities',

      'forgot_password', 

      'retrieve_password',

    ));

  }
    
  public function index() {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));

  }
  
  public function register() {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));

  }

  public function job_opportunities() {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));

  }

  public function forgot_password() {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));

  }

  public function retrieve_password() {

    $base = $this->serverUrl();

    $api  = $this->serverUrl() . 'api/';

    $tmp  = $this->serverUrl() . 'template/';

    $this->set(compact(

      'base',

      'api',

      'tmp'

    ));

  }

  public function login() {    

    // auto-update active year

    $this->Setting->save(array('id'=>13,'value'=>date('Y')));
        
    if ($this->request->is('post')) {

      if ($this->Auth->login()) {
            
        $this->UserLog->save(array(

          'userId'    =>  session('id'),

          'action'    =>  'Log In',

          'description'=> 'logged in - ' . session('name'),

          'code'       => ' ',

         ));

        return $this->redirect(array(

          'controller' => 'main',

          'action'     => 'index'

        )); 

      }

      unset($this->request->data['User']['password']);

    } else {

      if ($this->Auth->loggedIn()) {

        return $this->redirect(array(

          'controller' => 'main',

           'action'    => 'index'

        ));

      }

    }

  }

  public function logout() {
      
    $this->UserLog->save(array(

      'userId'    =>  session('id'),

      'action'    =>  'Log Out',

      'description'=> 'logged out - '. session('name'),

      'code'       => ' ',
      
    )); 

    $this->Session->destroy();

    $this->Session->delete('Auth');

    return $this->redirect($this->Auth->logout());

  }
  
}