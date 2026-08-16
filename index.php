<?php
   $bagunas_average = 72;
   
   if($bagunas_average >= 90){
       $letter_grade = "A";
   }
   else if($bagunas_average >= 80){
       $letter_grade = "B";
   }
   else if($bagunas_average >= 70){
       $letter_grade = "C";
   }
   else if($bagunas_average >= 60){
       $letter_grade = "D";
   }
   else { $letter_grade = "F";}
   
   if($bagunas_average >= 74.5){
       $remarks = "Passed";
   }
       else {
           $remarks = "Failed";
       }
       
       echo "Average: $bagunas_average<br>";
       echo "Remarks: $letter_grade - $remarks";
   
    
    ?>