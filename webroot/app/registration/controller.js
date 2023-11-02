app.controller('RegistrationController', function($scope) {

  $scope.today = Date.parse('today').toString('MM/dd/yyyy');

  $('.datepicker').datepicker({
   
    format: 'mm/dd/yyyy',
   
    autoclose: true,
   
    todayHighlight: true
  
  });

  $scope.print2 = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2?print=1');

    }

  }

  $scope.print2a = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2a?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2a?print=1');

    }

  }

  $scope.print2b = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/He2b?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/He2b?print=1');

    }

  }

  $scope.printCor = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/cor_data_elements?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/cor_data_elements?print=1');

    }

  }

  $scope.printFree = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/free_He?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/free_He?print=1');

    }

  }

  $scope.printReports = function(report_id){

   if(report_id == 0){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/enrollment_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/enrollment_report?print=1');

    }

   }else if(report_id == 1){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/list_enrolled?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/list_enrolled?print=1');

    }

   }else if(report_id == 2){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/enrolled_student_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/enrolled_student_report?print=1');

    }

   }else if(report_id == 3){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/summary_enrollment_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/summary_enrollment_report?print=1');

    }

   }else if(report_id == 4){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/summary_registration_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/summary_registration_report?print=1');

    }

   }else if(report_id == 5){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/report_on_enrollment?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/report_on_enrollment?print=1');

    }

   }else if(report_id == 6){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/geographical_dist_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/geographical_dist_report?print=1');

    }

   }else if(report_id == 7){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/student_directory?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/student_directory?print=1');

    }

   }else if(report_id == 8){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/admission_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/admission_report?print=1');

    }

   }else if(report_id == 9){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/list_of_officially_dropped?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/list_of_officially_dropped?print=1');

    }

   }else if(report_id == 10){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/list_of_changing_transaction?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/list_of_changing_transaction?print=1');

    }

   }else if(report_id == 11){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/list_of_adding_transaction?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/list_of_adding_transaction?print=1');

    }

   }else if(report_id == 12){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/weighted_enrolled_units?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/weighted_enrolled_units?print=1');

    }

   }else if(report_id == 13){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/unofficially_enrolled_students?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/unofficially_enrolled_students?print=1');

    }

   }else if(report_id == 14){
    
    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/scholars_list?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/scholars_list?print=1');

    }

   }

  }

  $scope.printFreeTuition = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/freetuition_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/freetuition_report?print=1');

    }

  }

  $scope.printTesReport = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/tes_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/tes_report?print=1');

    }

  }

  $scope.printStudentList = function(){

    if ($scope.conditionsPrint !== '') {
    
      printTable(base + 'print/incoming_student_report?print=1' + $scope.conditionsPrint);

    }else{

      printTable(base + 'print/incoming_student_report?print=1');

    }

  }


});